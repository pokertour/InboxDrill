<div>
    <x-ui.heading :title="__('training.reports')" :description="__('training.reports_intro')" icon="squares-four">
        <x-ui.button variant="secondary" :href="route('training.manage')" wire:navigate>{{ __('training.manage') }}</x-ui.button>
    </x-ui.heading>
    <div class="mb-4 flex flex-wrap gap-2">
        @foreach(['runs', 'modules', 'groups', 'users'] as $item)
            <x-ui.button :variant="$dimension === $item ? 'primary' : 'secondary'" wire:click="show('{{ $item }}')" :aria-pressed="$dimension === $item ? 'true' : 'false'">
                {{ __('training.'.$item) }}
            </x-ui.button>
        @endforeach
    </div>
    <x-ui.panel class="overflow-hidden">
        <ul class="divide-y divide-edge">
            @forelse($rows as $row)
                <li class="grid gap-3 p-4 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.6fr)] lg:items-center" wire:key="report-{{ $dimension }}-{{ $row->id }}">
                    <div class="min-w-0">
                        <p class="wrap-anywhere font-extrabold">{{ $row->name ?? $row->title }}</p>
                        @if($dimension === 'runs')
                            <p class="mt-1 wrap-anywhere text-sm text-muted">{{ $row->groups->pluck('name')->implode(' · ') }}</p>
                            <x-ui.button variant="secondary" class="mt-2" wire:click="inspect({{ $row->id }})">{{ __('app.open') }}</x-ui.button>
                        @endif
                    </div>
                    <dl class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach(['assigned' => 'enrollments_count', 'started' => 'started_count', 'completed' => 'completed_count', 'correct' => 'correct_count'] as $label => $column)
                            <div class="rounded-xl bg-paper px-2.5 py-2">
                                <dt class="wrap-anywhere text-xs font-bold text-muted">{{ __('training.'.$label) }}</dt>
                                <dd class="text-lg font-extrabold tabular-nums">{{ $row->$column }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </li>
            @empty
                <x-ui.empty icon="squares-four" :message="__('training.empty_reports')" />
            @endforelse
        </ul>
    </x-ui.panel>
    <div class="mt-5">{{ $rows->links('components.ui.pagination') }}</div>

    @if($run)
        <x-ui.modal id="training-report" :title="$run->name" close="close" icon="users-three" wide>
            @if(session('status'))<x-ui.notice class="mb-4">{{ session('status') }}</x-ui.notice>@endif
            @if($run->invitation_campaign_id)
                <p class="mb-4 text-sm font-bold text-muted">{{ __('training.invitations_queued') }}</p>
            @elseif($transports)
                <form wire:submit="sendInvitations" class="mb-5 space-y-3 rounded-2xl border border-edge bg-paper p-4">
                    <p class="text-sm text-muted">{{ __('training.invite_help') }}</p>
                    <x-ui.field name="transport" :label="__('app.transport')" type="select" wire:model="transport" required>
                        <option value="">{{ __('app.select_transport') }}</option>
                        @foreach($transports as $channel)<option value="{{ $channel }}">{{ __('app.transport_'.$channel) }}</option>@endforeach
                    </x-ui.field>
                    <x-ui.button type="submit" icon="paper-plane-tilt" wire:loading.attr="disabled">{{ __('training.send_invite') }}</x-ui.button>
                </form>
            @endif
            <ul class="divide-y divide-edge">
                @foreach($participants as $person)
                    <x-ui.record icon="user-circle" :title="$person->user->name" :meta="$person->user->email" wire:key="participant-{{ $person->id }}">
                        <span class="rounded-full bg-brand-soft px-2.5 py-1 text-xs font-bold text-brand-dark">
                            {{ __('training.'.($person->completed_at ? ($person->correct ? 'answer_right' : 'answer_review') : ($person->started_at ? 'started' : 'pending'))) }}
                        </span>
                    </x-ui.record>
                @endforeach
            </ul>
            <div class="mt-4">{{ $participants->links('components.ui.pagination') }}</div>
        </x-ui.modal>
    @endif
</div>
