<div class="space-y-5 sm:space-y-6">
    <section class="relative isolate overflow-hidden rounded-[1.5rem] bg-hero text-white shadow-panel sm:rounded-[1.85rem]">
        <img src="{{ asset('images/inbox-hero.webp') }}" alt="" fetchpriority="high"
            class="absolute inset-y-0 right-0 -z-10 h-full w-[76%] object-cover object-center opacity-35 mask-[linear-gradient(to_right,transparent,black_57%)] sm:w-[61%] sm:opacity-70 lg:w-[54%] xl:opacity-100" />
        <div class="max-w-[35rem] px-5 py-8 sm:px-8 sm:py-10 xl:px-10 xl:py-12">
            <h1 class="text-[2.05rem] leading-[1.08] font-extrabold tracking-[-.055em] sm:text-[3rem] xl:text-[3.25rem]">{{ __('app.dashboard') }}</h1>
            <p class="mt-3 max-w-sm text-sm leading-relaxed font-medium text-indigo-100/90 sm:text-base">{{ __('app.dashboard_intro') }}</p>
            <div class="mt-6 flex flex-wrap gap-2.5 sm:gap-3">
                <x-ui.button variant="hero" icon="paper-plane-tilt" :href="route('campaigns')" wire:navigate>
                    <span class="sm:hidden">{{ __('app.campaigns') }}</span>
                    <span class="hidden sm:inline">{{ __('app.all_campaigns') }}</span>
                </x-ui.button>
                <x-ui.button variant="hero-secondary" icon="files" :href="route('templates')" wire:navigate>{{ __('app.templates') }}</x-ui.button>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-3 gap-2 sm:gap-4">
        @foreach ([
            ['campaign_count', $campaignCount, 'paper-plane-tilt', 'bg-indigo-50 text-indigo-700'],
            ['template_count', $templateCount, 'files', 'bg-violet-50 text-violet-700'],
            ['accepted_count', $acceptedCount, 'check-circle', 'bg-emerald-50 text-emerald-700'],
        ] as [$label, $count, $icon, $tone])
            <x-ui.panel class="p-2.5 min-[390px]:p-3 sm:p-5 xl:p-6">
                <span class="grid size-8 place-items-center rounded-xl text-lg sm:size-11 sm:rounded-[.9rem] sm:text-[1.4rem] {{ $tone }}"><x-ui.icon :name="$icon" /></span>
                <div class="mt-2 min-w-0 sm:mt-4">
                    <h2 class="min-h-[2.75em] text-xs leading-snug font-bold text-muted sm:min-h-0 sm:text-sm">{{ __('app.'.$label) }}</h2>
                    <p class="mt-1 text-[1.65rem] leading-tight font-extrabold tracking-[-.045em] tabular-nums sm:text-[2.35rem]">{{ $count }}</p>
                </div>
            </x-ui.panel>
        @endforeach
    </div>

    <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1.75fr)_minmax(16rem,1fr)] sm:gap-5">
        <x-ui.panel>
            <x-ui.panel-heading :title="__('app.recent_campaigns')" icon="clock-counter-clockwise" />
            <ul class="divide-y divide-edge overflow-hidden rounded-b-[1.25rem]">
                @forelse ($recent as $campaign)
                    <x-ui.record icon="paper-plane-tilt" :title="$campaign->name" :meta="trans_choice('app.recipient_count', $campaign->recipients_count)" wire:key="recent-{{ $campaign->id }}">
                        <x-ui.status :state="$campaign->launched_at ? 'launched' : 'draft'" />
                    </x-ui.record>
                @empty
                    <x-ui.empty icon="paper-plane-tilt" :message="__('app.empty_campaigns')" />
                @endforelse
            </ul>
        </x-ui.panel>
        <x-ui.panel>
            <x-ui.panel-heading :title="__('app.delivery_channels')" icon="plugs-connected" />
            <ul class="divide-y divide-edge overflow-hidden rounded-b-[1.25rem]">
                @foreach (['smtp' => 'envelope-simple', 'graph' => 'microsoft-outlook-logo'] as $channel => $icon)
                    <x-ui.record :icon="$icon" :title="__('app.transport_'.$channel)">
                        <x-ui.status :state="in_array($channel, $transports, true) ? 'enabled' : 'disabled'" />
                    </x-ui.record>
                @endforeach
            </ul>
        </x-ui.panel>
    </div>
</div>
