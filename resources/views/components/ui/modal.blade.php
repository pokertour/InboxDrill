@props(['title', 'close', 'id' => 'dialog', 'wide' => false])

<dialog wire:ignore.self wire:key="modal-{{ $id }}" x-data x-init="$el.showModal()" wire:cancel.prevent="{{ $close }}"
    aria-labelledby="{{ $id }}-title"
    @class(['fixed inset-0 m-auto max-h-[92dvh] w-[calc(100%-2rem)] overflow-y-auto rounded-2xl border border-edge bg-white p-0 text-ink shadow-xl backdrop:bg-ink/45', 'max-w-3xl' => $wide, 'max-w-lg' => !$wide])>
    <div class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b border-edge bg-white px-5 py-4 sm:px-6">
        <h2 id="{{ $id }}-title" class="text-lg font-bold">{{ $title }}</h2>
        <button type="button" wire:click="{{ $close }}" class="grid size-9 cursor-pointer place-items-center rounded-lg text-xl text-muted hover:bg-paper" aria-label="{{ __('app.close') }}">×</button>
    </div>
    <div class="p-5 sm:p-6">{{ $slot }}</div>
</dialog>
