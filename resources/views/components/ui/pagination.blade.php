@if ($paginator->hasPages())
    <nav aria-label="{{ __('app.pagination') }}" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-edge bg-white px-4 py-3.5 shadow-panel sm:px-6">
        <p class="text-sm font-bold text-muted">{{ __('app.page_of', ['page' => $paginator->currentPage(), 'total' => $paginator->lastPage()]) }}</p>
        <div class="flex flex-wrap gap-2">
            <x-ui.button variant="secondary" wire:click="previousPage('{{ $paginator->getPageName() }}')" :disabled="$paginator->onFirstPage()" wire:loading.attr="disabled">
                {{ __('app.previous_page') }}
            </x-ui.button>
            <x-ui.button variant="secondary" wire:click="nextPage('{{ $paginator->getPageName() }}')" :disabled="!$paginator->hasMorePages()" wire:loading.attr="disabled">
                {{ __('app.next_page') }}
            </x-ui.button>
        </div>
    </nav>
@endif
