<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EntraSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_can_open_the_guide_and_its_examples_never_expose_secrets(): void
    {
        Http::preventStrayRequests();
        config([
            'app.url' => 'https://awareness.example.test',
            'inboxdrill.directory.tenant' => '5194b313-589c-4df4-9f10-b8d94ca0d28b',
            'inboxdrill.directory.client_id' => 'd82c24e2-ca89-47d2-b382-70e767032e95',
            'inboxdrill.directory.secret' => 'directory-secret-example',
            'inboxdrill.sso.microsoft' => [
                'issuer' => 'https://login.microsoftonline.com/5194b313-589c-4df4-9f10-b8d94ca0d28b/v2.0',
                'client_id' => 'd82c24e2-ca89-47d2-b382-70e767032e95',
                'secret' => 'sso-secret-example',
            ],
        ]);

        $this->get(route('entra.setup'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => Role::Editor]))
            ->get(route('entra.setup'))->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => Role::Admin]))
            ->withSession(['locale' => 'fr'])
            ->get(route('entra.setup'))->assertOk()
            ->assertSee('Configurer Microsoft Entra')
            ->assertSee('https://awareness.example.test/sso/microsoft/callback')
            ->assertSee('ENTRA_DIRECTORY_CLIENT_SECRET=')
            ->assertSee('MICROSOFT_SSO_CLIENT_SECRET=')
            ->assertDontSee('directory-secret-example')
            ->assertDontSee('sso-secret-example');

        $this->get(route('users'))->assertSee('Guide Microsoft Entra');

        $this->withSession(['locale' => 'en'])
            ->get(route('entra.setup'))->assertOk()
            ->assertSee('Set up Microsoft Entra');
        Http::assertNothingSent();
    }
}
