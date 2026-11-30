@props(['title', 'close', 'id' => 'dialog', 'wide' => false, 'icon' => null])

<dialog wire:ignore.self wire:key="modal-{{ $id }}" x-data x-init="$el.showModal()" wire:cancel.prevent="{{ $close }}"
    aria-labelledby="{{ $id }}-title"
    @class(['fixed inset-0 m-auto max-h-[calc(100dvh-1.5rem)] w-[calc(100%-1.5rem)] overflow-y-auto overscroll-contain rounded-2xl border border-edge bg-white p-0 text-ink shadow-dialog backdrop:bg-sidebar/60 backdrop:backdrop-blur-[3px] sm:max-h-[90dvh] sm:w-[calc(100%-2rem)] sm:rounded-[1.5rem]', 'max-w-3xl' => $wide, 'max-w-lg' => !$wide])>
    <div class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b border-edge bg-white/95 px-4 py-3.5 backdrop-blur-md sm:px-6 sm:py-4">
        <div class="flex min-w-0 items-center gap-3">
            @if ($icon)<span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-soft text-xl text-brand"><x-ui.icon :name="$icon" /></span>@endif
            <h2 id="{{ $id }}-title" class="wrap-anywhere text-lg leading-tight font-extrabold tracking-[-.035em] sm:text-xl">{{ $title }}</h2>
        </div>
        <button type="button" wire:click="{{ $close }}" class="grid size-10 shrink-0 cursor-pointer place-items-center rounded-xl border border-edge text-xl text-muted hover:bg-paper hover:text-ink" aria-label="{{ __('app.close') }}">
            <x-ui.icon name="x" />
        </button>
    </div>
    <div class="p-4 sm:p-6">{{ $slot }}</div>
</dialog>
