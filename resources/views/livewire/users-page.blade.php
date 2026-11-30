<div>
    <x-ui.heading :title="__('app.users')" :description="__('app.users_intro')">
        <x-ui.button wire:click="create">{{ __('app.new_user') }}</x-ui.button>
    </x-ui.heading>
    @if (session('status')) <x-ui.notice class="mb-5">{{ session('status') }}</x-ui.notice> @endif
    @if ($issuedPassword)
        <x-ui.notice class="mb-5">
            {{ __('app.share_password') }}
            <code class="mt-2 block select-all break-all font-semibold">{{ $issuedPassword }}</code>
        </x-ui.notice>
    @endif
    <x-ui.panel>
        <ul class="divide-y divide-edge">
            @foreach ($users as $user)
                <li wire:key="user-{{ $user->id }}" class="flex flex-wrap items-center justify-between gap-3 p-5">
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-bold">{{ $user->name }}</p>
                        <p class="truncate text-sm text-muted">{{ $user->email }}</p>
                    </div>
                    <span class="rounded-md bg-paper px-2.5 py-1 text-sm text-muted">{{ __('app.role_'.$user->role->value) }}</span>
                    @unless($user->active)
                        <x-ui.status state="inactive" />
                    @endunless
                    @if ($user->role !== App\Enums\Role::Admin)
                        <x-ui.button variant="secondary" wire:click="edit({{ $user->id }})">{{ __('app.edit') }}</x-ui.button>
                    @endif
                </li>
            @endforeach
        </ul>
    </x-ui.panel>
    <div class="mt-5">{{ $users->links() }}</div>

    @if ($editorOpen)
        <x-ui.modal id="user-editor" :title="$editing === null ? __('app.new_user') : __('app.edit_user')" close="close">
            <form wire:submit="save" class="space-y-4">
                <x-ui.field name="name" :label="__('app.name')" wire:model="name" required maxlength="120" />
                <x-ui.field name="email" :label="__('app.email')" type="email" wire:model="email" required maxlength="254" />
                <x-ui.field name="role" :label="__('app.role')" type="select" wire:model="role">
                    @foreach ($roles as $option)
                        <option value="{{ $option->value }}">{{ __('app.role_'.$option->value) }}</option>
                    @endforeach
                </x-ui.field>
                <label class="flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" wire:model="active" class="size-4 accent-brand">
                    {{ __('app.active_account') }}
                </label>
                <div class="flex justify-end gap-3 border-t border-edge pt-4">
                    <x-ui.button variant="secondary" wire:click="close">{{ __('app.cancel') }}</x-ui.button>
                    <x-ui.button type="submit" wire:loading.attr="disabled">{{ __('app.save') }}</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    @endif
</div>
