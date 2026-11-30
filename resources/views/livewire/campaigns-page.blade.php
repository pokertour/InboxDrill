<div>
    <x-ui.heading :title="__('app.campaigns')" :description="__('app.campaigns_intro')" icon="paper-plane-tilt">
        @can('edit-workspace')
            @if ($transports)<x-ui.button icon="plus" wire:click="create">{{ __('app.new_campaign') }}</x-ui.button>@endif
        @endcan
    </x-ui.heading>
    @if (session('status')) <x-ui.notice class="mb-5">{{ session('status') }}</x-ui.notice> @endif
    @unless ($transports)
        <x-ui.notice warning class="mb-5">{{ __('app.transport_hint') }}</x-ui.notice>
    @endunless

    <x-ui.panel class="overflow-hidden">
        <ul class="divide-y divide-edge">
            @forelse ($campaigns as $campaign)
                <x-ui.record icon="paper-plane-tilt" :title="$campaign->name" :meta="trans_choice('app.recipient_count', $campaign->recipients_count).' · '.__('app.transport_'.$campaign->transport)" wire:key="campaign-{{ $campaign->id }}">
                    <x-ui.status :state="$campaign->launched_at ? 'launched' : 'draft'" />
                    <x-ui.button variant="secondary" icon="eye" wire:click="inspect({{ $campaign->id }})">{{ __('app.open') }}</x-ui.button>
                </x-ui.record>
            @empty
                <x-ui.empty icon="paper-plane-tilt" :message="__('app.empty_campaigns')" />
            @endforelse
        </ul>
    </x-ui.panel>
    <div class="mt-5">{{ $campaigns->links('components.ui.pagination') }}</div>

    @if ($editorOpen)
        <x-ui.modal id="campaign-editor" :title="$selected ? __('app.edit_campaign') : __('app.new_campaign')" close="close" icon="paper-plane-tilt" wide>
            <form wire:submit="save" class="space-y-5">
                @if ($templates->isNotEmpty())
                    <x-ui.field name="templateId" :label="__('app.use_template')" type="select" wire:model="templateId" wire:change="loadTemplate">
                        <option value="">{{ __('app.select_template') }}</option>
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                        @endforeach
                    </x-ui.field>
                @endif
                <x-ui.message-fields />
                <x-ui.field name="transport" :label="__('app.transport')" type="select" wire:model="transport" required>
                    <option value="">{{ __('app.select_transport') }}</option>
                    @foreach ($transports as $channel)
                        <option value="{{ $channel }}">{{ __('app.transport_'.$channel) }}</option>
                    @endforeach
                </x-ui.field>
                <x-ui.field name="addresses" :label="__('app.recipients')" type="textarea" wire:model="addresses" aria-describedby="recipient-help" required maxlength="30000" />
                <p id="recipient-help" class="text-sm text-muted">{{ __('app.recipient_help') }}</p>
                <div class="flex flex-wrap justify-end gap-2.5 border-t border-edge pt-4">
                    <x-ui.button variant="secondary" wire:click="close">{{ __('app.cancel') }}</x-ui.button>
                    <x-ui.button type="submit" wire:loading.attr="disabled">{{ __('app.save_draft') }}</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    @elseif ($record && $confirmLaunch)
        <x-ui.modal id="campaign-confirm" :title="__('app.confirm_launch')" close="cancelLaunch" icon="paper-plane-tilt">
            <p class="text-muted">{{ __('app.launch_question', ['count' => $record->recipients->count(), 'transport' => __('app.transport_'.$record->transport)]) }}</p>
            @error('transport') <x-ui.notice error class="mt-4">{{ $message }}</x-ui.notice> @enderror
            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <x-ui.button variant="secondary" wire:click="cancelLaunch">{{ __('app.cancel') }}</x-ui.button>
                <x-ui.button variant="danger" icon="paper-plane-tilt" wire:click="launch" wire:loading.attr="disabled">{{ __('app.launch') }}</x-ui.button>
            </div>
        </x-ui.modal>
    @elseif ($record)
        <x-ui.modal id="campaign-detail" :title="$record->name" close="close" icon="paper-plane-tilt" wide>
            <div @if ($record->launched_at && $record->recipients->contains(fn ($item) => in_array($item->status, ['queued', 'sending'], true))) wire:poll.5s.visible @endif class="space-y-5">
                @error('revision') <x-ui.notice error>{{ $message }}</x-ui.notice> @enderror
                <div class="flex flex-wrap items-center gap-3">
                    <x-ui.status :state="$record->launched_at ? 'launched' : 'draft'" />
                    <p class="text-sm text-muted">{{ __('app.transport_'.$record->transport) }}</p>
                </div>
                <div class="rounded-2xl border border-edge bg-paper p-4 sm:p-5">
                    <p class="wrap-anywhere font-extrabold">{{ $record->subject }}</p>
                    <p class="mt-2 whitespace-pre-wrap wrap-anywhere leading-relaxed text-muted">{{ $record->body }}</p>
                </div>
                <h3 class="font-bold">{{ trans_choice('app.recipient_count', $record->recipients->count()) }}</h3>
                <ul class="max-h-60 divide-y divide-edge overflow-auto rounded-2xl border border-edge">
                    @foreach ($record->recipients as $recipient)
                        <li wire:key="recipient-{{ $recipient->id }}" class="flex flex-wrap items-center justify-between gap-2 px-4 py-2 text-sm">
                            <span class="wrap-anywhere">{{ $recipient->email }}</span>
                            <x-ui.status :state="$record->launched_at ? $recipient->status : 'draft'" />
                        </li>
                    @endforeach
                </ul>
                @can('edit-workspace')
                    @unless($record->launched_at)
                        <div class="flex flex-wrap justify-end gap-3">
                            <x-ui.button variant="secondary" icon="pencil-simple" wire:click="edit">{{ __('app.edit_campaign') }}</x-ui.button>
                            <x-ui.button icon="paper-plane-tilt" wire:click="prepareLaunch">{{ __('app.launch') }}</x-ui.button>
                        </div>
                    @endunless
                @endcan
            </div>
        </x-ui.modal>
    @endif
</div>
