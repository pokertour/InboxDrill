<div>
    <x-ui.heading :title="__('app.users')" :description="__('app.users_intro')" icon="users-three">
        <x-ui.button icon="user-plus" wire:click="create">{{ __('app.new_user') }}</x-ui.button>
    </x-ui.heading>
    @if (session('status')) <x-ui.notice class="mb-5">{{ session('status') }}</x-ui.notice> @endif
    @if ($issuedPassword)
        <x-ui.notice class="mb-5">
            {{ __('app.share_password') }}
            <code class="mt-2 block select-all break-all font-semibold">{{ $issuedPassword }}</code>
        </x-ui.notice>
    @endif
    <x-ui.panel class="overflow-hidden">
        <ul class="divide-y divide-edge">
            @foreach ($users as $user)
                <x-ui.record icon="user-circle" :title="$user->name" :meta="$user->email" wire:key="user-{{ $user->id }}">
                    <span class="rounded-full bg-brand-soft px-2.5 py-1 text-xs font-extrabold text-brand-dark">{{ __('app.role_'.$user->role->value) }}</span>
                    @unless($user->active)
                        <x-ui.status state="inactive" />
                    @endunless
                    @if ($user->role !== App\Enums\Role::Admin)
                        <x-ui.button variant="secondary" icon="pencil-simple" wire:click="edit({{ $user->id }})">{{ __('app.edit') }}</x-ui.button>
                    @endif
                </x-ui.record>
            @endforeach
        </ul>
    </x-ui.panel>
    <div class="mt-5">{{ $users->links('components.ui.pagination') }}</div>

    @if ($editorOpen)
        <x-ui.modal id="user-editor" :title="$editing === null ? __('app.new_user') : __('app.edit_user')" close="close" icon="user-circle">
            <form wire:submit="save" class="space-y-5">
                <x-ui.field name="name" :label="__('app.name')" wire:model="name" required maxlength="120" />
                <x-ui.field name="email" :label="__('app.email')" type="email" wire:model="email" required maxlength="254" />
                <x-ui.field name="role" :label="__('app.role')" type="select" wire:model="role">
                    @foreach ($roles as $option)
                        <option value="{{ $option->value }}">{{ __('app.role_'.$option->value) }}</option>
                    @endforeach
                </x-ui.field>
                <label class="flex min-h-12 items-center gap-3 rounded-xl border border-edge bg-paper px-3 text-sm font-bold">
                    <input type="checkbox" wire:model="active" class="size-4 accent-brand">
                    {{ __('app.active_account') }}
                </label>
                <div class="flex flex-wrap justify-end gap-2.5 border-t border-edge pt-4">
                    <x-ui.button variant="secondary" wire:click="close">{{ __('app.cancel') }}</x-ui.button>
                    <x-ui.button type="submit" wire:loading.attr="disabled">{{ __('app.save') }}</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    @endif
</div>
