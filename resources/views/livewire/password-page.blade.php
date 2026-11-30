<x-ui.panel class="p-6 sm:p-9">
    <x-ui.heading :title="__('app.password_change')" :description="auth()->user()->must_change_password ? __('app.password_required') : __('app.password_hint')" />
    <form wire:submit="save" class="space-y-4">
        <x-ui.field name="currentPassword" :label="__('app.current_password')" type="password" autocomplete="current-password" wire:model="currentPassword" required maxlength="72" />
        <x-ui.field name="password" :label="__('app.new_password')" type="password" autocomplete="new-password" wire:model="password" required minlength="14" maxlength="72" />
        <x-ui.field name="password_confirmation" :label="__('app.confirm_password')" type="password" autocomplete="new-password" wire:model="password_confirmation" required minlength="14" maxlength="72" />
        <x-ui.button type="submit" class="w-full" wire:loading.attr="disabled">{{ __('app.save') }}</x-ui.button>
    </form>
    <div class="mt-5 flex justify-between gap-4">
        @unless(auth()->user()->must_change_password)
            <a href="{{ route('account') }}" wire:navigate class="text-sm font-semibold text-brand-dark hover:underline">{{ __('app.account') }}</a>
        @endunless
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="cursor-pointer text-sm font-semibold text-brand-dark hover:underline">{{ __('app.logout') }}</button>
        </form>
    </div>
</x-ui.panel>
