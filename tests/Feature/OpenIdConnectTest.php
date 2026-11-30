<?php

namespace Tests\Feature;

use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OpenIdConnectTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_a_linked_identity_with_valid_state_signature_and_nonce_can_sign_in(): void
    {
        $issuer = 'https://id.example.com';
        config(['inboxdrill.sso.oidc' => [
            'issuer' => $issuer,
            'client_id' => 'inboxdrill-client',
            'secret' => 'client-secret',
        ]]);
        $key = openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_RSA, 'private_key_bits' => 2048]);
        $rsa = openssl_pkey_get_details($key)['rsa'];

        $nonce = '';
        Http::fake([
            "$issuer/.well-known/openid-configuration" => Http::response([
                'issuer' => $issuer,
                'authorization_endpoint' => "$issuer/authorize",
                'token_endpoint' => "$issuer/token",
                'jwks_uri' => "$issuer/keys",
            ]),
            "$issuer/keys" => Http::response(['keys' => [[
                'kid' => 'test-key',
                'kty' => 'RSA',
                'n' => JWT::urlsafeB64Encode($rsa['n']),
                'e' => JWT::urlsafeB64Encode($rsa['e']),
            ]]]),
            "$issuer/token" => function (Request $request) use ($issuer, $key, &$nonce) {
                $this->assertNotEmpty($request['code_verifier']);

                return Http::response(['id_token' => JWT::encode([
                    'sub' => 'person-42',
                    'iss' => $issuer,
                    'aud' => 'inboxdrill-client',
                    'exp' => time() + 300,
                    'iat' => time(),
                    'nonce' => $nonce,
                ], $key, 'RS256', 'test-key')]);
            },
        ]);

        $user = User::factory()->create();
        $start = $this->get('/sso/oidc/start');
        parse_str(parse_url($start->headers->get('Location'), PHP_URL_QUERY), $authorization);
        $nonce = $authorization['nonce'];
        $this->get('/sso/oidc/callback?'.http_build_query(['state' => $authorization['state'], 'code' => 'unlinked']))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $start = $this->actingAs($user)->post('/sso/oidc/link', ['current_password' => 'password']);
        parse_str(parse_url($start->headers->get('Location'), PHP_URL_QUERY), $authorization);
        $nonce = $authorization['nonce'];
        $this->get('/sso/oidc/callback?'.http_build_query(['state' => $authorization['state'], 'code' => 'link']))
            ->assertRedirect(route('account'));
        $this->assertDatabaseHas('sso_identities', ['user_id' => $user->id, 'provider' => 'oidc']);
        Auth::logout();

        $start = $this->get('/sso/oidc/start');
        parse_str(parse_url($start->headers->get('Location'), PHP_URL_QUERY), $authorization);
        $this->assertSame('S256', $authorization['code_challenge_method']);
        $this->get('/sso/oidc/callback?'.http_build_query(['state' => $authorization['state'], 'code' => 'wrong-nonce']))
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $start = $this->get('/sso/oidc/start');
        parse_str(parse_url($start->headers->get('Location'), PHP_URL_QUERY), $authorization);
        $nonce = $authorization['nonce'];
        $this->get('/sso/oidc/callback?'.http_build_query(['state' => $authorization['state'], 'code' => 'login']))
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}
