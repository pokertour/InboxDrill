@props(['state'])
@php
    $colors = match ($state) {
        'accepted' => 'bg-emerald-50 text-emerald-900',
        'uncertain', 'failed' => 'bg-red-50 text-red-900',
        'launched', 'sending' => 'bg-sky-50 text-sky-900',
        default => 'bg-paper text-muted',
    };
@endphp
<span class="inline-flex rounded-md px-2.5 py-1 text-sm font-medium {{ $colors }}">{{ __('app.state_'.$state) }}</span>
