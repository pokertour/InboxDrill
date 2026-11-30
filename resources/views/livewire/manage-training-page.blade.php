<div>
    <x-ui.heading :title="__('training.manage')" :description="__('training.manage_intro')" icon="files">
        <div class="flex flex-wrap gap-2">
            <x-ui.button variant="secondary" :href="route('entra.setup')" wire:navigate>{{ __('entra.guide') }}</x-ui.button>
            <x-ui.button variant="secondary" :href="route('users')" wire:navigate>{{ __('app.users') }}</x-ui.button>
            <x-ui.button variant="secondary" :href="route('groups')" wire:navigate>{{ __('training.groups') }}</x-ui.button>
            <x-ui.button variant="secondary" :href="route('training.reports')" wire:navigate>{{ __('training.reports') }}</x-ui.button>
            <x-ui.button icon="plus" wire:click="edit">{{ __('training.create') }}</x-ui.button>
        </div>
    </x-ui.heading>
    @if(session('status'))<x-ui.notice class="mb-5">{{ session('status') }}</x-ui.notice>@endif
    <x-ui.panel class="overflow-hidden">
        <ul class="divide-y divide-edge">
            @foreach ($modules as $module)
                <x-ui.record icon="file-text" :title="$module->title" :meta="strtoupper($module->locale)" wire:key="module-{{ $module->id }}">
                    <x-ui.button variant="secondary" icon="pencil-simple" wire:click="edit({{ $module->id }})">{{ __('app.edit') }}</x-ui.button>
                    <x-ui.button icon="users-three" wire:click="prepare({{ $module->id }})">{{ __('training.assign') }}</x-ui.button>
                </x-ui.record>
            @endforeach
        </ul>
    </x-ui.panel>
    <div class="mt-5">{{ $modules->links('components.ui.pagination') }}</div>

    @if($dialog === 'edit')
        <x-ui.modal id="training-edit" :title="$moduleId ? __('training.edit') : __('training.create')" close="close" icon="note-pencil" wide>
            <form wire:submit="save" class="space-y-4">
                <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_8rem]">
                    <x-ui.field name="title" :label="__('training.title')" wire:model="title" required maxlength="140" />
                    <x-ui.field name="locale" :label="__('app.language')" type="select" wire:model="locale"><option value="fr">FR</option><option value="en">EN</option></x-ui.field>
                </div>
                <x-ui.field name="body" :label="__('training.lesson')" type="textarea" :rows="4" wire:model="body" required maxlength="10000" />
                <x-ui.field name="question" :label="__('training.question')" wire:model="question" required maxlength="300" />
                @foreach([0, 1, 2] as $index)
                    <x-ui.field :name="'options.'.$index" :label="__('training.option', ['number' => $index + 1])" wire:model="options.{{ $index }}" required maxlength="250" />
                @endforeach
                <x-ui.field name="answer" :label="__('training.right_option')" type="select" wire:model="answer">
                    @foreach([0, 1, 2] as $index)<option value="{{ $index }}">{{ __('training.option', ['number' => $index + 1]) }}</option>@endforeach
                </x-ui.field>
                <x-ui.field name="explanation" :label="__('training.explanation')" type="textarea" :rows="3" wire:model="explanation" required maxlength="3000" />
                <div class="flex flex-wrap justify-end gap-2.5"><x-ui.button variant="secondary" wire:click="close">{{ __('app.cancel') }}</x-ui.button><x-ui.button type="submit" wire:loading.attr="disabled">{{ __('app.save') }}</x-ui.button></div>
            </form>
        </x-ui.modal>
    @elseif($dialog === 'assign')
        <x-ui.modal id="training-assign" :title="__('training.new_run')" close="close" icon="users-three" wide>
            <form wire:submit="assign" class="space-y-4">
                <x-ui.field name="runName" :label="__('app.name')" wire:model="runName" required maxlength="140" />
                <fieldset class="space-y-2">
                    <legend class="mb-2 font-extrabold">{{ __('training.groups') }}</legend>
                    @forelse ($groups as $group)
                        <label class="flex items-center gap-2 rounded-xl border border-edge p-2.5">
                            <input type="checkbox" wire:model="groupIds" value="{{ $group->id }}" class="size-4 accent-brand">
                            {{ $group->name }}
                        </label>
                    @empty
                        <p class="text-sm text-muted">{{ __('training.no_groups') }}</p>
                        <x-ui.button variant="secondary" :href="route('groups')" wire:navigate>{{ __('training.groups') }}</x-ui.button>
                    @endforelse
                </fieldset>
                @error('groupIds')<x-ui.notice error>{{ $message }}</x-ui.notice>@enderror
                @error('groupIds.*')<x-ui.notice error>{{ $message }}</x-ui.notice>@enderror
                <x-ui.button type="submit" icon="check" :disabled="$groups->isEmpty()" wire:loading.attr="disabled">{{ __('training.assign') }}</x-ui.button>
            </form>
        </x-ui.modal>
    @endif
</div>
