<div>
    <x-ui.heading :title="__('app.users')" :description="__('app.users_intro')" icon="users-three">
        <div class="flex flex-wrap gap-2">
            <x-ui.button variant="secondary" icon="windows-logo" :href="route('entra.setup')" wire:navigate>{{ __('entra.guide') }}</x-ui.button>
            <x-ui.button variant="secondary" icon="file-text" wire:click="openImport">{{ __('training.import') }}</x-ui.button>
            <x-ui.button icon="user-plus" wire:click="create">{{ __('app.new_user') }}</x-ui.button>
        </div>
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

    @if ($importOpen)
        <x-ui.modal id="directory-import" :title="__('training.import')" close="closeImport" icon="file-text">
            <form wire:submit="importCsv" class="space-y-4">
                <x-ui.field name="csv" :label="__('training.csv')" type="file" wire:model="csv" accept=".csv,.txt" required aria-describedby="csv-help" />
                <p id="csv-help" class="text-sm text-muted">{{ __('training.csv_help') }}</p>
                <x-ui.field name="importGroup" :label="__('training.optional_group')" type="select" wire:model="importGroup">
                    <option value="">{{ __('training.no_group') }}</option>
                    @foreach($groups as $group)<option value="{{ $group->id }}">{{ $group->name }}</option>@endforeach
                </x-ui.field>
                <x-ui.button type="submit" wire:loading.attr="disabled">{{ __('training.import_csv') }}</x-ui.button>
            </form>
            @if($directoryEnabled)
                <div class="mt-5 border-t border-edge pt-5">
                    @error('directory')<x-ui.notice error class="mb-4">{{ $message }}</x-ui.notice>@enderror
                    <x-ui.button variant="secondary" icon="windows-logo" wire:click="importEntra" wire:loading.attr="disabled">{{ __('training.import_entra') }}</x-ui.button>
                </div>
            @endif
        </x-ui.modal>
    @elseif($resetOpen)
        <x-ui.modal id="user-reset-password" :title="__('training.reset_password')" close="cancelReset" icon="lock-key">
            <p class="mb-5 text-muted">{{ __('training.reset_explanation') }}</p>
            <div class="flex flex-wrap justify-end gap-2">
                <x-ui.button variant="secondary" wire:click="cancelReset">{{ __('app.cancel') }}</x-ui.button>
                <x-ui.button variant="danger" wire:click="resetPassword" wire:loading.attr="disabled">{{ __('training.reset_password') }}</x-ui.button>
            </div>
        </x-ui.modal>
    @elseif ($editorOpen)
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
                    @if($editing)
                        <x-ui.button variant="secondary" icon="lock-key" wire:click="confirmReset">{{ __('training.reset_password') }}</x-ui.button>
                    @endif
                    <x-ui.button variant="secondary" wire:click="close">{{ __('app.cancel') }}</x-ui.button>
                    <x-ui.button type="submit" wire:loading.attr="disabled">{{ __('app.save') }}</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    @endif
</div>
