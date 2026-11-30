@props(['title', 'description' => null, 'icon' => null])

<div class="mb-6 flex flex-wrap items-end justify-between gap-4 sm:mb-8">
    <div class="min-w-0">
        @if ($icon)
            <span class="mb-3 grid size-11 place-items-center rounded-[.9rem] border border-indigo-100 bg-brand-soft text-[1.4rem] text-brand">
                <x-ui.icon :name="$icon" />
            </span>
        @endif
        <h1 class="text-3xl leading-tight font-extrabold tracking-[-.045em] sm:text-[2.45rem]">{{ $title }}</h1>
        @if ($description)<p class="mt-2 max-w-2xl text-sm leading-relaxed font-medium text-muted sm:text-base">{{ $description }}</p>@endif
    </div>
    {{ $slot }}
</div>
