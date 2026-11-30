<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Livewire\GroupsPage;
use App\Livewire\ManageTrainingPage;
use App\Livewire\TrainingPage;
use App\Livewire\TrainingReportPage;
use App\Livewire\UsersPage;
use App\Models\AudienceGroup;
use App\Models\Campaign;
use App\Models\TrainingEnrollment;
use App\Models\TrainingModule;
use App\Models\TrainingRun;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class TrainingWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_assignment_is_deduplicated_and_learners_can_only_complete_their_own_exercise(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);
        $learner = User::factory()->create(['role' => Role::Learner]);
        $other = User::factory()->create(['role' => Role::Learner]);
        $group = AudienceGroup::create(['name' => 'Engineering']);
        $second = AudienceGroup::create(['name' => 'New hires']);
        $group->users()->attach([$learner->id, $other->id], ['source' => 'manual']);
        $second->users()->attach($learner->id, ['source' => 'manual']);

        $this->actingAs($admin)->get(route('training.manage'))->assertOk();
        $module = TrainingModule::firstOrFail();
        Livewire::test(ManageTrainingPage::class)->call('prepare', $module->id)
            ->set('groupIds', [$group->id, $second->id])->call('assign')->assertHasNoErrors();

        $run = TrainingRun::sole();
        $this->assertSame(2, $run->enrollments()->count());
        $own = TrainingEnrollment::where('user_id', $learner->id)->sole();
        $this->assertSame(2, $own->groups()->count());
        $otherEnrollment = TrainingEnrollment::where('user_id', $other->id)->sole();
        $module->update(['lesson' => array_replace($module->lesson, ['answer' => 2])]);

        $this->actingAs($learner)->get('/')->assertRedirect(route('training'));
        $this->get('/campaigns')->assertForbidden();
        $this->get('/templates')->assertForbidden();
        $this->get(route('training.reports'))->assertForbidden();
        Livewire::test(TrainingPage::class)->call('open', $otherEnrollment->id)->assertNotFound();

        $page = Livewire::test(TrainingPage::class)->call('open', $own->id);
        $page->set('choice', $run->lesson['answer'])->call('submit')->assertHasNoErrors();
        $page->set('choice', ($run->lesson['answer'] + 1) % 3)->call('submit');
        $this->assertTrue($own->fresh()->correct);
        $this->assertNotNull($own->fresh()->started_at);
        $this->assertNotNull($own->fresh()->completed_at);
        $this->assertNull($otherEnrollment->fresh()->started_at);

        $this->actingAs($admin);
        $report = Livewire::test(TrainingReportPage::class)->call('inspect', $run->id);
        foreach (['modules', 'groups', 'users', 'runs'] as $dimension) {
            $report->call('show', $dimension)->assertHasNoErrors();
        }
    }

    public function test_csv_import_preserves_existing_accounts_and_adds_new_learners_to_the_selected_group(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Admin]));
        $existing = User::factory()->create(['role' => Role::Editor, 'email' => 'editor@example.test']);
        $originalPassword = $existing->password;
        $group = AudienceGroup::create(['name' => 'Support']);
        $csv = UploadedFile::fake()->createWithContent('training.csv', "\xEF\xBB\xBFname;email\nEditor;EDITOR@example.test\nNew learner;new@example.test\n");

        Livewire::test(UsersPage::class)->call('openImport')->set('importGroup', $group->id)
            ->set('csv', $csv)->call('importCsv')->assertHasNoErrors();

        $this->assertSame(Role::Editor, $existing->fresh()->role);
        $this->assertSame($originalPassword, $existing->fresh()->password);
        $new = User::where('email', 'new@example.test')->sole();
        $this->assertSame(Role::Learner, $new->role);
        $this->assertTrue($new->must_change_password);
        $this->assertSame(2, $group->users()->count());

        Livewire::test(UsersPage::class)->call('edit', $new->id)->call('confirmReset')->call('resetPassword')->assertHasNoErrors();
        $this->assertNotSame($new->password, $new->fresh()->password);
    }

    public function test_entra_mapping_imports_direct_members_and_preserves_manual_memberships(): void
    {
        config([
            'inboxdrill.directory.tenant' => '5194b313-589c-4df4-9f10-b8d94ca0d28b',
            'inboxdrill.directory.client_id' => 'd82c24e2-ca89-47d2-b382-70e767032e95',
            'inboxdrill.directory.secret' => 'example-secret',
        ]);
        $group = AudienceGroup::create(['name' => 'Directory group', 'entra_group_id' => '4b5119c5-2899-456e-8d62-80ae4e24d132']);
        $manual = User::factory()->create();
        $obsolete = User::factory()->create();
        $group->users()->attach($manual->id, ['source' => 'manual']);
        $group->users()->attach($obsolete->id, ['source' => 'entra']);

        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'test-token']),
            'graph.microsoft.com/*' => Http::response(['value' => [
                ['displayName' => 'Member', 'mail' => 'entra@example.test', 'accountEnabled' => true, 'userType' => 'Member'],
                ['displayName' => 'Guest', 'mail' => 'guest@example.test', 'accountEnabled' => true, 'userType' => 'Guest'],
            ]]),
        ]);

        $this->actingAs(User::factory()->create(['role' => Role::Admin]));
        Livewire::test(GroupsPage::class)->call('sync', $group->id)->assertHasNoErrors();
        $this->assertSame(2, $group->users()->count());
        $this->assertDatabaseHas('audience_group_user', ['user_id' => $manual->id, 'source' => 'manual']);
        $this->assertDatabaseMissing('audience_group_user', ['user_id' => $obsolete->id, 'source' => 'entra']);
        $this->assertDatabaseHas('users', ['email' => 'entra@example.test', 'role' => 'learner']);
        $this->assertDatabaseMissing('users', ['email' => 'guest@example.test']);
    }

    public function test_invitation_uses_the_portal_and_is_only_queued_once(): void
    {
        config(['inboxdrill.smtp_enabled' => true, 'app.url' => 'https://awareness.example.test']);
        $this->actingAs(User::factory()->create(['role' => Role::Admin]));
        $learner = User::factory()->create(['role' => Role::Learner]);
        $group = AudienceGroup::create(['name' => 'Learners']);
        $group->users()->attach($learner->id, ['source' => 'manual']);
        $module = TrainingModule::where('locale', 'fr')->firstOrFail();

        Livewire::test(ManageTrainingPage::class)->call('prepare', $module->id)
            ->set('groupIds', [$group->id])->call('assign')->assertHasNoErrors();
        $run = TrainingRun::sole();
        $report = Livewire::test(TrainingReportPage::class)->call('inspect', $run->id);
        $report->set('transport', 'smtp')->call('sendInvitations')->assertHasNoErrors();
        $report->set('transport', 'smtp')->call('sendInvitations')->assertHasNoErrors();

        $campaign = Campaign::sole();
        $this->assertNotNull($campaign->launched_at);
        $this->assertStringContainsString('https://awareness.example.test/training', $campaign->body);
        $this->assertSame($learner->email, $campaign->recipients()->sole()->email);
        $this->assertDatabaseCount('jobs', 1);
    }
}
