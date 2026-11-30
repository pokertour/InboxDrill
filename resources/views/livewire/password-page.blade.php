<x-ui.panel class="p-5 sm:p-9">
    <x-ui.heading :title="__('app.password_change')" :description="auth()->user()->must_change_password ? __('app.password_required') : __('app.password_hint')" icon="lock-key" />
    <form wire:submit="save" class="space-y-5">
        <x-ui.field name="currentPassword" :label="__('app.current_password')" type="password" autocomplete="current-password" wire:model="currentPassword" required maxlength="72" />
        <x-ui.field name="password" :label="__('app.new_password')" type="password" autocomplete="new-password" wire:model="password" required minlength="14" maxlength="72" />
        <x-ui.field name="password_confirmation" :label="__('app.confirm_password')" type="password" autocomplete="new-password" wire:model="password_confirmation" required minlength="14" maxlength="72" />
        <x-ui.button type="submit" icon="check" class="min-h-12 w-full" wire:loading.attr="disabled">{{ __('app.save') }}</x-ui.button>
    </form>
    <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-edge pt-4">
        @unless(auth()->user()->must_change_password)
            <a href="{{ route('account') }}" wire:navigate class="rounded-md text-sm font-extrabold text-brand-dark hover:underline">{{ __('app.account') }}</a>
        @endunless
        <form action="{{ route('logout') }}" method="POST" class="ml-auto">
            @csrf
            <button type="submit" class="flex cursor-pointer items-center gap-1.5 rounded-md text-sm font-extrabold text-muted hover:text-ink"><x-ui.icon name="sign-out" />{{ __('app.logout') }}</button>
        </form>
    </div>
</x-ui.panel>
