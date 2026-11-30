@props(['icon', 'title', 'meta' => null])

<li {{ $attributes->class(['grid min-w-0 grid-cols-[minmax(0,1fr)_auto] items-center gap-3 px-4 py-3.5 transition-colors hover:bg-paper/70 sm:px-6 sm:py-4']) }}>
    <div class="flex min-w-0 items-center gap-3 sm:gap-3.5">
        <span class="grid size-9 shrink-0 place-items-center rounded-xl border border-indigo-100 bg-brand-soft text-xl text-brand sm:size-10">
            <x-ui.icon :name="$icon" />
        </span>
        <div class="min-w-0">
            <p class="wrap-anywhere text-sm leading-snug font-extrabold sm:text-base">{{ $title }}</p>
            @if ($meta)<p class="mt-1 wrap-anywhere text-xs leading-snug font-semibold text-muted sm:text-sm">{{ $meta }}</p>@endif
        </div>
    </div>
    <div class="flex flex-col items-end justify-end gap-2 sm:flex-row sm:items-center sm:gap-3">
        {{ $slot }}
    </div>
</li>
