<div class="space-y-5">
    <x-ui.heading :title="__('app.account')" />
    @if (session('status')) <x-ui.notice>{{ session('status') }}</x-ui.notice> @endif
    @error('sso') <x-ui.notice error>{{ $message }}</x-ui.notice> @enderror
    <x-ui.panel class="flex flex-wrap items-center justify-between gap-4 p-5 sm:p-6">
        <div>
            <h2 class="font-bold">{{ auth()->user()->name }}</h2>
            <p class="mt-1 text-muted">{{ auth()->user()->email }}</p>
        </div>
        <a href="{{ route('password.change') }}" wire:navigate class="rounded-lg border border-edge px-4 py-2.5 text-sm font-semibold hover:bg-paper">{{ __('app.password_change') }}</a>
    </x-ui.panel>
    <x-ui.panel class="space-y-4 p-5 sm:p-6">
        <h2 class="text-lg font-bold">{{ __('app.sso') }}</h2>
        @forelse ($providers as $provider)
            <div class="rounded-xl border border-edge p-4">
                <h3 class="font-semibold">{{ __('app.provider_'.$provider) }}</h3>
                @if(in_array($provider, $linked, true))
                    <p class="mt-1 text-sm text-muted">{{ __('app.sso_linked') }}</p>
                @else
                    <form action="{{ route('sso.link', $provider) }}" method="POST" class="mt-3 flex flex-wrap items-end gap-3">
                        @csrf
                        <x-ui.field name="current_password" :id="'password-'.$provider" :label="__('app.current_password')" type="password" autocomplete="current-password" required maxlength="72" />
                        <x-ui.button type="submit" variant="secondary">{{ __('app.link_sso') }}</x-ui.button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-muted">{{ __('app.no_sso') }}</p>
        @endforelse
    </x-ui.panel>
</div>
