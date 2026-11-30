@props(['title', 'description' => null])

<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $title }}</h1>
        @if ($description)<p class="mt-2 max-w-2xl text-muted">{{ $description }}</p>@endif
    </div>
    {{ $slot }}
</div>
