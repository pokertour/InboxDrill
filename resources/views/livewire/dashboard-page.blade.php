<div>
    <x-ui.heading :title="__('app.dashboard')" :description="__('app.dashboard_intro')" />
    <div class="grid gap-4 sm:grid-cols-3">
        @foreach (['campaign_count' => $campaignCount, 'template_count' => $templateCount, 'accepted_count' => $acceptedCount] as $label => $count)
            <x-ui.panel class="p-5 sm:p-6">
                <h2 class="text-sm font-semibold text-muted">{{ __('app.'.$label) }}</h2>
                <p class="mt-3 text-4xl font-extrabold tracking-tight tabular-nums">{{ $count }}</p>
            </x-ui.panel>
        @endforeach
    </div>
    <div class="mt-6 grid gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(16rem,1fr)]">
        <x-ui.panel class="min-w-0">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-edge p-5">
                <h2 class="text-lg font-bold">{{ __('app.recent_campaigns') }}</h2>
                <a href="{{ route('campaigns') }}" wire:navigate class="text-sm font-semibold text-brand-dark hover:underline">{{ __('app.all_campaigns') }}</a>
            </div>
            <ul class="divide-y divide-edge">
                @forelse ($recent as $campaign)
                    <li wire:key="recent-{{ $campaign->id }}" class="flex items-center justify-between gap-3 p-5">
                        <div class="min-w-0">
                            <p class="truncate font-semibold">{{ $campaign->name }}</p>
                            <p class="text-sm text-muted">{{ trans_choice('app.recipient_count', $campaign->recipients_count) }}</p>
                        </div>
                        <x-ui.status :state="$campaign->launched_at ? 'launched' : 'draft'" />
                    </li>
                @empty
                    <li class="p-5 text-muted">{{ __('app.empty_campaigns') }}</li>
                @endforelse
            </ul>
        </x-ui.panel>
        <x-ui.panel class="self-start p-5">
            <h2 class="text-lg font-bold">{{ __('app.delivery_channels') }}</h2>
            <ul class="mt-3 divide-y divide-edge">
                @foreach (['smtp', 'graph'] as $channel)
                    <li class="flex items-center justify-between gap-2 py-3 text-sm">
                        <span class="font-semibold">{{ __('app.transport_'.$channel) }}</span>
                        <span class="text-muted">{{ __(in_array($channel, $transports, true) ? 'app.enabled' : 'app.disabled') }}</span>
                    </li>
                @endforeach
            </ul>
        </x-ui.panel>
    </div>
</div>
