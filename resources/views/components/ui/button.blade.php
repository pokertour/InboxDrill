@props(['variant' => 'primary', 'type' => 'button', 'icon' => null, 'href' => null])

@php
    $colors = match ($variant) {
        'secondary' => 'border border-edge bg-white text-ink hover:border-indigo-200 hover:bg-brand-soft hover:text-brand',
        'danger' => 'border border-transparent bg-rose-700 text-white hover:bg-rose-800',
        'hero' => 'border border-transparent bg-white text-brand-dark hover:bg-indigo-100 focus-visible:outline-white',
        'hero-secondary' => 'border border-white/25 bg-white/8 text-white hover:bg-white/18 focus-visible:outline-white',
        default => 'border border-transparent bg-brand text-white shadow-sm shadow-indigo-900/20 hover:bg-brand-dark',
    };
    $buttonClasses = $attributes->class(['inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl px-4 py-2 text-center text-sm font-extrabold transition-colors disabled:cursor-wait disabled:opacity-60', $colors]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $buttonClasses }}>
        @if ($icon)<x-ui.icon :name="$icon" class="text-base" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $buttonClasses }}>
        @if ($icon)<x-ui.icon :name="$icon" class="text-base" />@endif
        {{ $slot }}
    </button>
@endif
