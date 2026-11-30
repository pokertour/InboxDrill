@props(['title', 'description' => null, 'icon' => null])

<div class="flex flex-wrap items-center justify-between gap-3 border-b border-edge px-4 py-4 sm:px-6 sm:py-5">
    <div class="flex min-w-0 items-center gap-3">
        @if ($icon)
            <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-brand-soft text-lg text-brand"><x-ui.icon :name="$icon" /></span>
        @endif
        <div class="min-w-0">
            <h2 class="text-base font-extrabold tracking-[-.025em] sm:text-lg">{{ $title }}</h2>
            @if ($description)<p class="mt-0.5 text-sm text-muted">{{ $description }}</p>@endif
        </div>
    </div>
    {{ $slot }}
</div>
