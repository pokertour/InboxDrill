<x-ui.panel class="p-5 sm:p-9">
    <x-ui.heading :title="__('app.login')" :description="__('app.login_intro')" icon="sign-in" />
    @error('sso')<x-ui.notice error class="mb-5">{{ $message }}</x-ui.notice>@enderror
    <form wire:submit="login" class="space-y-5">
        <x-ui.field name="email" :label="__('app.email')" type="email" autocomplete="username" wire:model="email" required maxlength="254" />
        <x-ui.field name="password" :label="__('app.password')" type="password" autocomplete="current-password" wire:model="password" required maxlength="72" />
        <x-ui.button type="submit" icon="sign-in" class="min-h-12 w-full" wire:loading.attr="disabled">{{ __('app.login_button') }}</x-ui.button>
    </form>
    @if ($providers)
        <div class="mt-7 space-y-3 border-t border-edge pt-5">
            @foreach ($providers as $provider)
                <x-ui.button variant="secondary" :icon="$provider === 'microsoft' ? 'windows-logo' : 'shield-check'" :href="route('sso.start', $provider)" class="min-h-12 w-full">
                    {{ __('app.continue_sso', ['provider' => __('app.provider_'.$provider)]) }}
                </x-ui.button>
            @endforeach
        </div>
    @endif
</x-ui.panel>
