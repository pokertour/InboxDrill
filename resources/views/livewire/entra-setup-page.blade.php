<div>
    <x-ui.heading :title="__('entra.title')" :description="__('entra.intro')" icon="windows-logo">
        <div class="flex flex-wrap gap-2">
            <x-ui.button variant="secondary" href="#entra-directory">{{ __('entra.directory') }}</x-ui.button>
            <x-ui.button variant="secondary" href="#entra-sso">{{ __('entra.sso') }}</x-ui.button>
        </div>
    </x-ui.heading>

    <div class="grid items-start gap-5 xl:grid-cols-2">
        @foreach (['directory' => $directoryConfigured, 'sso' => $ssoConfigured] as $section => $configured)
            <x-ui.panel :id="'entra-'.$section" class="scroll-mt-20">
                <x-ui.panel-heading :title="__('entra.'.$section)" :icon="$section === 'directory' ? 'users-three' : 'lock-key'">
                    <x-ui.status :state="$configured ? 'enabled' : 'disabled'" />
                </x-ui.panel-heading>
                <div class="p-4 sm:p-6">
                    <p class="mb-4 text-sm leading-relaxed text-muted">{{ __('entra.indicator_help') }}</p>
                    <ol class="space-y-5">
                        @foreach (__('entra.'.$section.'_steps') as $key => [$title, $description])
                            <li class="grid grid-cols-[2rem_minmax(0,1fr)] gap-3">
                                <span aria-hidden="true" class="grid size-8 place-items-center rounded-xl bg-brand-soft text-sm font-extrabold text-brand">{{ $loop->iteration }}</span>
                                <div>
                                    <h3 class="font-extrabold">{{ $title }}</h3>
                                    <p class="mt-1 text-sm leading-relaxed text-muted">{{ $description }}</p>

                                    @if($key === 'redirect')
                                        <code class="mt-2 block select-all wrap-anywhere rounded-xl border border-edge bg-paper p-3 text-sm">{{ $callback }}</code>
                                    @elseif($key === 'environment')
                                        <pre class="mt-2 select-all overflow-x-auto rounded-xl border border-edge bg-paper p-3 text-sm"><code>{{ __('entra.'.$section.'_environment') }}</code></pre>
                                    @elseif($key === 'portal')
                                        <x-ui.button variant="secondary" href="https://entra.microsoft.com/" class="mt-2">{{ __('entra.open_portal') }}</x-ui.button>
                                    @elseif($key === 'verify')
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @if($section === 'directory')
                                                <x-ui.button variant="secondary" :href="route('groups')" wire:navigate>{{ __('training.groups') }}</x-ui.button>
                                                <x-ui.button variant="secondary" :href="route('users')" wire:navigate>{{ __('app.users') }}</x-ui.button>
                                            @else
                                                <x-ui.button variant="secondary" :href="route('account')" wire:navigate>{{ __('app.account') }}</x-ui.button>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </x-ui.panel>
        @endforeach
    </div>

    <x-ui.panel class="mt-5">
        <x-ui.panel-heading :title="__('entra.help')" icon="warning-circle" />
        <div class="space-y-3 p-4 text-sm leading-relaxed text-muted sm:p-6">
            <p>{{ __('entra.directory_help') }}</p>
            <p>{{ __('entra.sso_help') }}</p>
            <div class="flex flex-wrap gap-2">
                <x-ui.button variant="secondary" href="https://learn.microsoft.com/entra/identity-platform/quickstart-register-app">{{ __('entra.registration_docs') }}</x-ui.button>
                <x-ui.button variant="secondary" href="https://learn.microsoft.com/entra/identity-platform/quickstart-configure-app-access-web-apis">{{ __('entra.permission_docs') }}</x-ui.button>
            </div>
        </div>
    </x-ui.panel>
</div>
