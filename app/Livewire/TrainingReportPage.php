<?php

namespace App\Livewire;

use App\Models\AudienceGroup;
use App\Models\TrainingModule;
use App\Models\TrainingRun;
use App\Models\User;
use App\Services\CampaignDelivery;
use App\Services\TrainingInvitation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class TrainingReportPage extends Component
{
    use WithPagination;

    #[Locked]
    public string $dimension = 'runs';

    #[Locked]
    public ?int $runId = null;

    public string $transport = '';

    public function show(string $dimension): void
    {
        Gate::authorize('manage-users');
        abort_unless(in_array($dimension, ['runs', 'modules', 'groups', 'users'], true), 404);
        $this->dimension = $dimension;
        $this->resetPage();
    }

    public function inspect(int $id): void
    {
        Gate::authorize('manage-users');
        $this->runId = TrainingRun::findOrFail($id)->id;
        $this->reset('transport');
        $this->resetValidation();
        $this->resetPage('participants');
    }

    public function close(): void
    {
        $this->reset('runId');
    }

    public function sendInvitations(CampaignDelivery $delivery, TrainingInvitation $invitations): void
    {
        Gate::authorize('manage-users');
        abort_unless($this->runId, 409);
        $data = $this->validate(['transport' => ['required', Rule::in($delivery->transports())]]);
        $invitations->queue($this->runId, $data['transport'], auth()->user());
        $this->reset('transport');
        session()->flash('status', __('app.queued_notice'));
    }

    public function render(CampaignDelivery $delivery)
    {
        Gate::authorize('manage-users');

        $query = match ($this->dimension) {
            'modules' => TrainingModule::query(),
            'groups' => AudienceGroup::query(),
            'users' => User::query(),
            default => TrainingRun::with('groups:id,name'),
        };
        $rows = $query->withCount([
            'enrollments',
            'enrollments as started_count' => fn ($query) => $query->whereNotNull('started_at'),
            'enrollments as completed_count' => fn ($query) => $query->whereNotNull('completed_at'),
            'enrollments as correct_count' => fn ($query) => $query->where('correct', true),
        ])->latest('id')->paginate(15);
        $run = $this->runId ? TrainingRun::findOrFail($this->runId) : null;

        return view('livewire.training-report-page', [
            'rows' => $rows, 'run' => $run, 'transports' => $run ? $delivery->transports() : [],
            'participants' => $run?->enrollments()->with('user:id,name,email')->orderBy('id')->paginate(15, pageName: 'participants'),
        ]);
    }
}
