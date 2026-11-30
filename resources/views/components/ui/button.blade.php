@props(['variant' => 'primary', 'type' => 'button'])

@php
    $colors = match ($variant) {
        'secondary' => 'border border-edge bg-white text-ink hover:bg-paper',
        'danger' => 'bg-red-800 text-white hover:bg-red-900',
        default => 'bg-brand text-white hover:bg-brand-dark',
    };
@endphp

<button type="{{ $type }}" {{ $attributes->class(['inline-flex min-h-10 cursor-pointer items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold disabled:cursor-wait disabled:opacity-60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand', $colors]) }}>
    {{ $slot }}
</button>
