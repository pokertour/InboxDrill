<div>
    <x-ui.heading :title="__('app.templates')" :description="__('app.templates_intro')" icon="files">
        @can('edit-workspace')
            <x-ui.button icon="plus" wire:click="open">{{ __('app.new_template') }}</x-ui.button>
        @endcan
    </x-ui.heading>
    @if (session('status'))<x-ui.notice class="mb-5">{{ session('status') }}</x-ui.notice>@endif

    <x-ui.panel class="overflow-hidden">
        <ul class="divide-y divide-edge">
            @forelse ($templates as $template)
                <x-ui.record icon="file-text" :title="$template->name" :meta="$template->subject" wire:key="template-{{ $template->id }}">
                    <x-ui.button variant="secondary" icon="eye" wire:click="open({{ $template->id }})">{{ __('app.open') }}</x-ui.button>
                </x-ui.record>
            @empty
                <x-ui.empty icon="files" :message="__('app.empty_templates')" />
            @endforelse
        </ul>
    </x-ui.panel>
    <div class="mt-5">{{ $templates->links('components.ui.pagination') }}</div>

    @if($confirmDelete)
        <x-ui.modal id="delete-template" :title="__('app.delete_template')" close="cancelDelete" icon="trash">
            <p class="text-sm leading-relaxed text-muted sm:text-base">{{ __('app.delete_question', ['name' => $name]) }}</p>
            <div class="mt-6 flex flex-wrap justify-end gap-2.5">
                <x-ui.button variant="secondary" wire:click="cancelDelete">{{ __('app.cancel') }}</x-ui.button>
                <x-ui.button variant="danger" icon="trash" wire:click="delete" wire:loading.attr="disabled">{{ __('app.delete') }}</x-ui.button>
            </div>
        </x-ui.modal>
    @elseif($editorOpen)
        <x-ui.modal id="template-editor" :title="$editing === null ? __('app.new_template') : __('app.open_template')" close="close" icon="note-pencil" wide>
            @can('edit-workspace')
                <form wire:submit="save" class="space-y-5">
                    @if ($aiEnabled)
                        <section class="space-y-3 rounded-2xl border border-indigo-100 bg-linear-to-br from-brand-soft to-white p-4">
                            <div class="flex items-center gap-2.5 font-extrabold text-brand-dark">
                                <x-ui.icon name="sparkle" class="text-xl" />
                                <h3>{{ __('app.ai_assistant') }}</h3>
                            </div>
                            <x-ui.field name="brief" :label="__('app.ai_brief')" type="textarea" :rows="3" wire:model="brief" maxlength="2000" />
                            <p class="text-sm leading-relaxed text-muted">{{ __('app.ai_hint') }}</p>
                            <div class="flex flex-wrap items-center gap-3">
                                <x-ui.button variant="secondary" icon="sparkle" wire:click="generate" wire:loading.attr="disabled">{{ __('app.generate') }}</x-ui.button>
                                <span wire:loading wire:target="generate" role="status" class="text-sm text-muted">{{ __('app.generating') }}</span>
                            </div>
                        </section>
                    @endif
                    <x-ui.message-fields />
                    <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-edge pt-4">
                        @if ($editing !== null)
                            <x-ui.button class="mr-auto" variant="danger" icon="trash" wire:click="askDelete">{{ __('app.delete') }}</x-ui.button>
                        @endif
                        <x-ui.button variant="secondary" wire:click="close">{{ __('app.cancel') }}</x-ui.button>
                        <x-ui.button type="submit" icon="floppy-disk" wire:loading.attr="disabled">{{ __('app.save') }}</x-ui.button>
                    </div>
                </form>
            @else
                <h3 class="text-lg font-extrabold">{{ $name }}</h3>
                <div class="mt-3 rounded-2xl border border-edge bg-paper p-4">
                    <p class="wrap-anywhere font-extrabold">{{ $subject }}</p>
                    <p class="mt-3 whitespace-pre-wrap wrap-anywhere leading-relaxed text-muted">{{ $body }}</p>
                </div>
            @endcan
        </x-ui.modal>
    @endif
</div>
