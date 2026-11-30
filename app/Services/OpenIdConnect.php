<?php

namespace App\Services;

use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use UnexpectedValueException;

class OpenIdConnect
{
    public function providers(): array
    {
        return array_keys(array_filter(config('inboxdrill.sso'), function (array $settings): bool {
            return $this->isHttpsUrl($settings['issuer']) && filled($settings['client_id']) && filled($settings['secret']);
        }));
    }

    public function authorization(string $provider): array
    {
        $settings = $this->settings($provider);
        $metadata = $this->discover($settings['issuer']);
        $flow = [
            'provider' => $provider,
            'state' => Str::random(48),
            'nonce' => Str::random(48),
            'verifier' => Str::random(64),
            'expires' => time() + 600,
        ];

        $query = http_build_query([
            'client_id' => $settings['client_id'],
            'response_type' => 'code',
            'response_mode' => 'query',
            'redirect_uri' => $this->callbackUrl($provider),
            'scope' => 'openid',
            'state' => $flow['state'],
            'nonce' => $flow['nonce'],
            'code_challenge' => JWT::urlsafeB64Encode(hash('sha256', $flow['verifier'], true)),
            'code_challenge_method' => 'S256',
        ], '', '&', PHP_QUERY_RFC3986);

        $separator = str_contains($metadata['authorization_endpoint'], '?') ? '&' : '?';

        return [$metadata['authorization_endpoint'].$separator.$query, $flow];
    }

    public function identity(string $provider, string $code, array $flow): string
    {
        $settings = $this->settings($provider);
        $metadata = $this->discover($settings['issuer']);
        $client = $this->http()->asForm();

        $form = [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->callbackUrl($provider),
            'code_verifier' => $flow['verifier'],
        ];

        if (in_array('client_secret_post', $metadata['token_endpoint_auth_methods_supported'] ?? [], true)) {
            $form['client_id'] = $settings['client_id'];
            $form['client_secret'] = $settings['secret'];
        } else {
            $client->withBasicAuth(urlencode($settings['client_id']), urlencode($settings['secret']));
        }

        $token = $client->post($metadata['token_endpoint'], $form)->throw()->json('id_token');
        $keys = $this->http()->get($metadata['jwks_uri'])->throw()->json();
        $keys['keys'] = array_values(array_filter($keys['keys'] ?? [], fn ($key) => ($key['kty'] ?? null) === 'RSA'
            && ($key['use'] ?? 'sig') === 'sig' && ($key['alg'] ?? 'RS256') === 'RS256'));
        $claims = JWT::decode($token, JWK::parseKeySet($keys, 'RS256'));
        $audiences = (array) ($claims->aud ?? []);
        $clientId = $settings['client_id'];

        if (($claims->iss ?? null) !== $metadata['issuer']
            || ! in_array($clientId, $audiences, true)
            || ((count($audiences) > 1 || isset($claims->azp)) && ($claims->azp ?? null) !== $clientId)
            || ($claims->nonce ?? null) !== $flow['nonce']
            || ! is_int($claims->exp ?? null)
            || ! is_int($claims->iat ?? null)
            || ! is_string($claims->sub ?? null)
            || $claims->sub === '') {
            throw new UnexpectedValueException('Invalid OpenID Connect claims.');
        }

        return hash('sha256', json_encode([$claims->iss, $clientId, $claims->sub], JSON_THROW_ON_ERROR));
    }

    private function callbackUrl(string $provider): string
    {
        return rtrim(config('app.url'), '/').route('sso.callback', $provider, absolute: false);
    }

    private function settings(string $provider): array
    {
        if (! in_array($provider, $this->providers(), true)) {
            throw new UnexpectedValueException('Unknown OpenID Connect provider.');
        }

        return config('inboxdrill.sso.'.$provider);
    }

    private function discover(string $issuer): array
    {
        $metadata = $this->http()->get(rtrim($issuer, '/').'/.well-known/openid-configuration')->throw()->json();

        if (($metadata['issuer'] ?? null) !== $issuer) {
            throw new UnexpectedValueException('OpenID Connect issuer mismatch.');
        }

        foreach (['authorization_endpoint', 'token_endpoint', 'jwks_uri'] as $endpoint) {
            if (! $this->isHttpsUrl($metadata[$endpoint] ?? null)) {
                throw new UnexpectedValueException('Invalid OpenID Connect endpoint.');
            }
        }

        return $metadata;
    }

    private function http(): PendingRequest
    {
        return Http::acceptJson()->timeout(8)->connectTimeout(3)->withoutRedirecting();
    }

    private function isHttpsUrl(mixed $url): bool
    {
        if (! is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $parts = parse_url($url);

        return $parts['scheme'] === 'https' && ! isset($parts['user']) && ! isset($parts['fragment']);
    }
}
