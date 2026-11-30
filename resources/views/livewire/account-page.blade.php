<div>
    <x-ui.heading :title="__('app.account')" :description="__('app.account_intro')" icon="user-circle" />
    @if (session('status'))<x-ui.notice class="mb-5">{{ session('status') }}</x-ui.notice>@endif
    @error('sso')<x-ui.notice error class="mb-5">{{ $message }}</x-ui.notice>@enderror

    <div class="grid items-start gap-4 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)]">
        <x-ui.panel class="overflow-hidden">
            <x-ui.panel-heading :title="__('app.profile')" icon="identification-card" />
            <div class="p-4 sm:p-6">
                <div class="flex items-start gap-4">
                    <span class="grid size-13 shrink-0 place-items-center rounded-2xl bg-brand-soft text-2xl font-extrabold text-brand" aria-hidden="true">
                        {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
                    </span>
                    <div class="min-w-0">
                        <p class="wrap-anywhere text-lg font-extrabold">{{ auth()->user()->name }}</p>
                        <p class="mt-0.5 wrap-anywhere text-sm text-muted">{{ auth()->user()->email }}</p>
                        <span class="mt-2 inline-flex rounded-full bg-brand-soft px-2.5 py-1 text-xs font-extrabold text-brand-dark">{{ __('app.role_'.auth()->user()->role->value) }}</span>
                    </div>
                </div>
                <div class="mt-5 border-t border-edge pt-5">
                    <x-ui.button variant="secondary" icon="lock-key" :href="route('password.change')" wire:navigate>{{ __('app.password_change') }}</x-ui.button>
                </div>
            </div>
        </x-ui.panel>

        <x-ui.panel class="overflow-hidden">
            <x-ui.panel-heading :title="__('app.sso')" icon="shield-check" />
            @forelse ($providers as $provider)
                <div @class(['p-4 sm:p-6', 'border-t border-edge' => !$loop->first])>
                    <h3 class="flex items-center gap-2 font-extrabold">
                        <x-ui.icon :name="$provider === 'microsoft' ? 'windows-logo' : 'shield-check'" class="text-lg text-brand" />
                        {{ __('app.provider_'.$provider) }}
                    </h3>
                    @if(in_array($provider, $linked, true))
                        <p class="mt-3 inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-800"><x-ui.icon name="check-circle" />{{ __('app.sso_linked') }}</p>
                    @else
                        <form action="{{ route('sso.link', $provider) }}" method="POST" class="mt-4 flex flex-wrap items-end gap-3">
                            @csrf
                            <x-ui.field name="current_password" :id="'password-'.$provider" :label="__('app.current_password')" type="password" autocomplete="current-password" required maxlength="72" />
                            <x-ui.button type="submit" variant="secondary" icon="link-simple">{{ __('app.link_sso') }}</x-ui.button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="flex items-center gap-3 p-4 sm:p-6">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-paper text-lg text-muted"><x-ui.icon name="plug" /></span>
                    <p class="text-sm leading-relaxed font-semibold text-muted">{{ __('app.no_sso') }}</p>
                </div>
            @endforelse
        </x-ui.panel>
    </div>
</div>
