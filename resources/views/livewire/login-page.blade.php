<x-ui.panel class="p-6 sm:p-9">
    <x-ui.heading :title="__('app.login')" :description="__('app.login_intro')" />
    @error('sso') <x-ui.notice error class="mb-4">{{ $message }}</x-ui.notice> @enderror
    <form wire:submit="login" class="space-y-4">
        <x-ui.field name="email" :label="__('app.email')" type="email" autocomplete="username" wire:model="email" required maxlength="254" />
        <x-ui.field name="password" :label="__('app.password')" type="password" autocomplete="current-password" wire:model="password" required maxlength="72" />
        <x-ui.button type="submit" class="mt-2 w-full" wire:loading.attr="disabled">{{ __('app.login_button') }}</x-ui.button>
    </form>
    @if ($providers)
        <div class="mt-6 space-y-2 border-t border-edge pt-5">
            @foreach ($providers as $provider)
                <a href="{{ route('sso.start', $provider) }}" class="block rounded-lg border border-edge px-4 py-2.5 text-center text-sm font-semibold hover:bg-paper">{{ __('app.continue_sso', ['provider' => __('app.provider_'.$provider)]) }}</a>
            @endforeach
        </div>
    @endif
</x-ui.panel>
