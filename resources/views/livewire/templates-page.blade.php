<div>
    <x-ui.heading :title="__('app.templates')" :description="__('app.templates_intro')">
        @can('edit-workspace')<x-ui.button wire:click="open">{{ __('app.new_template') }}</x-ui.button>@endcan
    </x-ui.heading>
    @if (session('status')) <x-ui.notice class="mb-5">{{ session('status') }}</x-ui.notice> @endif
    <x-ui.panel>
        <ul class="divide-y divide-edge">
            @forelse ($templates as $template)
                <li wire:key="template-{{ $template->id }}" class="flex items-center justify-between gap-4 p-5">
                    <div class="min-w-0">
                        <p class="truncate font-bold">{{ $template->name }}</p>
                        <p class="truncate text-sm text-muted">{{ $template->subject }}</p>
                    </div>
                    <x-ui.button variant="secondary" wire:click="open({{ $template->id }})">{{ __('app.open') }}</x-ui.button>
                </li>
            @empty
                <li class="p-6 text-muted">{{ __('app.empty_templates') }}</li>
            @endforelse
        </ul>
    </x-ui.panel>
    <div class="mt-5">{{ $templates->links() }}</div>

    @if($confirmDelete)
        <x-ui.modal id="delete-template" :title="__('app.delete_template')" close="cancelDelete">
            <p class="text-muted">{{ __('app.delete_question', ['name' => $name]) }}</p>
            <div class="mt-6 flex justify-end gap-3">
                <x-ui.button variant="secondary" wire:click="cancelDelete">{{ __('app.cancel') }}</x-ui.button>
                <x-ui.button variant="danger" wire:click="delete" wire:loading.attr="disabled">{{ __('app.delete') }}</x-ui.button>
            </div>
        </x-ui.modal>
    @elseif($editorOpen)
        <x-ui.modal id="template-editor" :title="$editing === null ? __('app.new_template') : __('app.open_template')" close="close" wide>
            @can('edit-workspace')
                <form wire:submit="save" class="space-y-4">
                    @if ($aiEnabled)
                        <div class="space-y-3 rounded-xl border border-edge bg-paper p-4">
                            <x-ui.field name="brief" :label="__('app.ai_brief')" type="textarea" :rows="3" wire:model="brief" maxlength="2000" />
                            <p class="text-sm text-muted">{{ __('app.ai_hint') }}</p>
                            <x-ui.button variant="secondary" wire:click="generate" wire:loading.attr="disabled">{{ __('app.generate') }}</x-ui.button>
                            <span wire:loading wire:target="generate" role="status" class="ml-2 text-sm text-muted">{{ __('app.generating') }}</span>
                        </div>
                    @endif
                    <x-ui.message-fields />
                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-edge pt-4">
                        @if ($editing !== null)
                            <x-ui.button class="mr-auto" variant="danger" wire:click="askDelete">{{ __('app.delete') }}</x-ui.button>
                        @endif
                        <x-ui.button variant="secondary" wire:click="close">{{ __('app.cancel') }}</x-ui.button>
                        <x-ui.button type="submit" wire:loading.attr="disabled">{{ __('app.save') }}</x-ui.button>
                    </div>
                </form>
            @else
                <h3 class="font-bold">{{ $name }}</h3>
                <p class="mt-2 font-semibold">{{ $subject }}</p>
                <p class="mt-3 whitespace-pre-wrap wrap-anywhere text-muted">{{ $body }}</p>
            @endcan
        </x-ui.modal>
    @endif
</div>
