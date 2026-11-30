<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Jobs\DeliverCampaignMessage;
use App\Livewire\CampaignsPage;
use App\Livewire\LoginPage;
use App\Livewire\PasswordPage;
use App\Livewire\TemplatesPage;
use App\Models\Campaign;
use App\Models\MessageTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class WorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_bootstrap_is_idempotent_and_admin_must_change_password(): void
    {
        $this->artisan('inboxdrill:bootstrap')
            ->expectsOutput('InboxDrill initial administrator: admin@inboxdrill.local')
            ->assertSuccessful();
        $this->artisan('inboxdrill:bootstrap')->doesntExpectOutput('InboxDrill initial administrator: admin@inboxdrill.local')->assertSuccessful();

        $admin = User::sole();
        $this->assertSame(Role::Admin, $admin->role);
        $this->assertTrue($admin->must_change_password);
        $admin->update(['password' => 'Temporary password 01']);

        $this->get('/')->assertRedirect(route('login'));
        Livewire::test(LoginPage::class)
            ->set('email', $admin->email)
            ->set('password', 'Temporary password 01')
            ->call('login')
            ->assertRedirect(route('password.change'));

        $this->get('/templates')->assertRedirect(route('password.change'));
        Livewire::test(PasswordPage::class)
            ->set('currentPassword', 'Temporary password 01')
            ->set('password', 'New strong password 02')
            ->set('password_confirmation', 'New strong password 02')
            ->call('save')
            ->assertRedirect(route('account'));

        $this->assertFalse($admin->fresh()->must_change_password);
        $this->get('/')->assertOk()->assertSee('InboxDrill');
    }

    public function test_viewer_can_browse_but_cannot_change_templates_or_manage_users(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/templates')->assertOk();
        $this->get('/users')->assertForbidden();
        Livewire::test(TemplatesPage::class)->call('save')->assertForbidden();
    }

    public function test_editor_can_generate_then_save_a_reviewed_template(): void
    {
        config(['inboxdrill.ai.key' => 'test-key']);
        Http::fake([
            'api.openai.com/v1/responses' => Http::response([
                'output' => [['type' => 'message', 'content' => [[
                    'type' => 'output_text',
                    'text' => json_encode(['subject' => 'Company update', 'body' => 'Draft body']),
                ]]]],
            ]),
        ]);
        $this->actingAs(User::factory()->create(['role' => Role::Editor]));

        Livewire::test(TemplatesPage::class)->call('open')
            ->set('brief', 'Write an internal update about the new office.')
            ->call('generate')->assertSet('body', 'Draft body')
            ->set('name', 'Office update')->set('body', 'Reviewed by the editor.')
            ->call('save')->assertHasNoErrors();

        $this->assertDatabaseHas('message_templates', ['subject' => 'Company update', 'body' => 'Reviewed by the editor.']);
    }

    public function test_campaign_snapshots_copy_and_only_queues_once(): void
    {
        config(['inboxdrill.smtp_enabled' => true]);
        Mail::fake();
        $this->actingAs(User::factory()->create(['role' => Role::Editor]));
        $template = MessageTemplate::create(['name' => 'Update', 'subject' => 'News', 'body' => 'Original body']);

        $page = Livewire::test(CampaignsPage::class)->call('create')
            ->set('templateId', $template->id)->call('loadTemplate')
            ->set('name', 'Monthly news')->set('transport', 'smtp')
            ->set('addresses', "one@example.com\nONE@example.com,two@example.com")
            ->call('save')->assertHasNoErrors();

        $campaign = Campaign::sole();
        $this->assertSame(2, $campaign->recipients()->count());
        $this->assertDatabaseEmpty('jobs');
        $template->update(['body' => 'Changed after draft']);
        $this->assertSame('Original body', $campaign->body);

        $otherPage = Livewire::test(CampaignsPage::class)->call('inspect', $campaign->id)->call('prepareLaunch');
        $page->call('prepareLaunch')->call('launch')->assertHasNoErrors();
        $otherPage->call('launch')->assertHasNoErrors();
        $this->assertDatabaseCount('jobs', 2);

        $job = new DeliverCampaignMessage($campaign->recipients()->firstOrFail()->id);
        app()->call([$job, 'handle']);
        app()->call([$job, 'handle']);
        $this->assertSame(1, $campaign->recipients()->where('status', 'accepted')->count());
    }

    public function test_health_endpoint_returns_json_without_a_session(): void
    {
        $this->get('/up')->assertOk()->assertExactJson(['status' => 'up']);
    }

    public function test_language_switch_persists_for_navigation(): void
    {
        $this->from('/login')->get('/language/fr')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Se connecter')->assertSee('lang="fr"', false);
        $this->from('/login')->get('/language/en')->assertRedirect('/login');
        $this->get('/login')->assertSee('Sign in')->assertSee('lang="en"', false);
    }
}
