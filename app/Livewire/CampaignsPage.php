<?php

namespace App\Livewire;

use App\Jobs\DeliverCampaignMessage;
use App\Models\Campaign;
use App\Models\MessageTemplate;
use App\Services\CampaignDelivery;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class CampaignsPage extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $selected = null;

    #[Locked]
    public bool $editorOpen = false;

    #[Locked]
    public bool $confirmLaunch = false;

    #[Locked]
    public ?int $revision = null;

    public ?int $templateId = null;

    public string $name = '';

    public string $subject = '';

    public string $body = '';

    public string $transport = '';

    public string $addresses = '';

    public function create(): void
    {
        Gate::authorize('edit-workspace');
        $this->close();
        $this->editorOpen = true;
    }

    public function edit(): void
    {
        Gate::authorize('edit-workspace');
        $campaign = Campaign::with('recipients')->whereNull('launched_at')->findOrFail($this->selected);
        $this->resetValidation();
        $this->name = $campaign->name;
        $this->subject = $campaign->subject;
        $this->body = $campaign->body;
        $this->transport = $campaign->transport;
        $this->addresses = $campaign->recipients->pluck('email')->implode("\n");
        $this->revision = $campaign->revision;
        $this->editorOpen = true;
    }

    public function inspect(int $id): void
    {
        $this->close();
        $this->selected = Campaign::findOrFail($id)->id;
    }

    public function close(): void
    {
        $this->reset('selected', 'editorOpen', 'confirmLaunch', 'revision', 'templateId', 'name', 'subject', 'body', 'transport', 'addresses');
        $this->resetValidation();
    }

    public function loadTemplate(): void
    {
        Gate::authorize('edit-workspace');
        $template = MessageTemplate::find($this->templateId);

        if ($template) {
            $this->subject = $template->subject;
            $this->body = $template->body;
        }
    }

    public function save(CampaignDelivery $delivery): void
    {
        Gate::authorize('edit-workspace');
        $data = $this->validate([
            'name' => 'required|string|max:120',
            'subject' => ['required', 'string', 'max:180', 'not_regex:/[\r\n]/'],
            'body' => 'required|string|max:12000',
            'transport' => ['required', Rule::in($delivery->transports())],
            'addresses' => 'required|string|max:30000',
        ]);

        $emails = collect(preg_split('/[\r\n,;]+/', $data['addresses']))
            ->map(fn (string $email) => strtolower(trim($email)))->filter()->unique()->values()->all();

        $validator = Validator::make(['emails' => $emails], [
            'emails' => 'required|array|min:1|max:500',
            'emails.*' => 'required|email:rfc|max:254',
        ]);
        if ($validator->fails()) {
            $this->addError('addresses', __('app.recipient_error'));

            return;
        }

        unset($data['addresses']);
        $campaign = DB::transaction(function () use ($data, $emails) {
            if ($this->selected === null) {
                $campaign = Campaign::create($data + ['created_by' => auth()->id()]);
            } else {
                $updated = Campaign::whereKey($this->selected)
                    ->whereNull('launched_at')
                    ->where('revision', $this->revision)
                    ->update($data + ['revision' => $this->revision + 1]);
                abort_unless($updated, 409);
                $campaign = Campaign::findOrFail($this->selected);
                $campaign->recipients()->delete();
            }

            foreach (array_chunk($emails, 100) as $chunk) {
                DB::table('campaign_recipients')->insert(array_map(fn (string $email) => [
                    'campaign_id' => $campaign->id,
                    'email' => $email,
                    'updated_at' => now(),
                ], $chunk));
            }

            return $campaign;
        });

        $this->resetPage();
        $this->inspect($campaign->id);
        session()->flash('status', __('app.saved'));
    }

    public function prepareLaunch(): void
    {
        Gate::authorize('edit-workspace');
        $this->revision = Campaign::whereNull('launched_at')->findOrFail($this->selected)->revision;
        $this->confirmLaunch = true;
    }

    public function cancelLaunch(): void
    {
        $this->revision = null;
        $this->confirmLaunch = false;
    }

    public function launch(CampaignDelivery $delivery): void
    {
        Gate::authorize('edit-workspace');
        abort_unless($this->confirmLaunch && $this->selected, 409);
        $campaign = Campaign::findOrFail($this->selected);

        if ($campaign->revision !== $this->revision) {
            $this->cancelLaunch();
            $this->addError('revision', __('app.draft_changed'));

            return;
        }

        if (! in_array($campaign->transport, $delivery->transports(), true)) {
            $this->addError('transport', __('app.transport_unavailable'));

            return;
        }

        $queued = DB::transaction(function () use ($campaign): bool {
            $launched = Campaign::whereKey($campaign->id)
                ->whereNull('launched_at')
                ->where('revision', $this->revision)
                ->update(['launched_at' => now()]);
            if (! $launched) {
                return Campaign::whereKey($campaign->id)->whereNotNull('launched_at')->exists();
            }

            foreach ($campaign->recipients()->pluck('id') as $id) {
                Bus::dispatch((new DeliverCampaignMessage($id))->onConnection('database')->beforeCommit());
            }

            return true;
        });

        $this->cancelLaunch();
        if ($queued) {
            session()->flash('status', __('app.queued_notice'));
        } else {
            $this->addError('revision', __('app.draft_changed'));
        }
    }

    public function render(CampaignDelivery $delivery)
    {
        Gate::authorize('view-workspace');

        return view('livewire.campaigns-page', [
            'campaigns' => Campaign::withCount('recipients')->latest('id')->paginate(12),
            'record' => $this->selected ? Campaign::with('recipients')->findOrFail($this->selected) : null,
            'transports' => $delivery->transports(),
            'templates' => $this->editorOpen ? MessageTemplate::orderBy('name')->get(['id', 'name']) : collect(),
        ]);
    }
}
