<div>
    <x-ui.heading :title="__('training.groups')" :description="__('training.groups_intro')" icon="users-three">
        <div class="flex flex-wrap gap-2">
            <x-ui.button variant="secondary" icon="windows-logo" :href="route('entra.setup')" wire:navigate>{{ __('entra.guide') }}</x-ui.button>
            <x-ui.button icon="plus" wire:click="edit">{{ __('training.new_group') }}</x-ui.button>
        </div>
    </x-ui.heading>
    @if(session('status'))<x-ui.notice class="mb-5">{{ session('status') }}</x-ui.notice>@endif
    @error('sync')<x-ui.notice error class="mb-5">{{ $message }}</x-ui.notice>@enderror
    <x-ui.panel class="overflow-hidden">
        <ul class="divide-y divide-edge">
            @forelse($groups as $group)
                <x-ui.record icon="users-three" :title="$group->name" :meta="$group->entra_group_id ? __('training.mapped') : __('training.local_group')" wire:key="audience-{{ $group->id }}">
                    @if($directoryEnabled && $group->entra_group_id)
                        <x-ui.button variant="secondary" wire:click="sync({{ $group->id }})" wire:loading.attr="disabled">{{ __('training.sync') }}</x-ui.button>
                    @endif
                    <x-ui.button variant="secondary" icon="pencil-simple" wire:click="edit({{ $group->id }})">{{ __('app.edit') }}</x-ui.button>
                </x-ui.record>
            @empty
                <x-ui.empty icon="users-three" :message="__('training.no_groups')" />
            @endforelse
        </ul>
    </x-ui.panel>
    <div class="mt-5">{{ $groups->links('components.ui.pagination') }}</div>

    @if($open)
        <x-ui.modal id="group-editor" :title="$groupId ? __('training.edit_group') : __('training.new_group')" close="close" icon="users-three">
            <form wire:submit="save" class="space-y-4">
                <x-ui.field name="name" :label="__('app.name')" wire:model="name" required maxlength="120" />
                <x-ui.field name="members" :label="__('training.manual_members')" type="textarea" wire:model="members" aria-describedby="manual-members-help" />
                <p id="manual-members-help" class="text-sm text-muted">{{ __('training.manual_members_help') }}</p>
                <x-ui.field name="entra" :label="__('training.entra_group')" wire:model="entra" maxlength="36" />
                <x-ui.button type="submit" wire:loading.attr="disabled">{{ __('app.save') }}</x-ui.button>
            </form>
        </x-ui.modal>
    @endif
</div>
