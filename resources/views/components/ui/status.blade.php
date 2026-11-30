@props(['state'])

@php
    [$colors, $icon] = match ($state) {
        'accepted', 'enabled' => ['bg-emerald-50 text-emerald-800 ring-emerald-200/75', 'check-circle'],
        'uncertain' => ['bg-amber-50 text-amber-900 ring-amber-200/75', 'warning'],
        'failed' => ['bg-rose-50 text-rose-800 ring-rose-200/75', 'x-circle'],
        'launched', 'sending' => ['bg-indigo-50 text-indigo-800 ring-indigo-200/75', 'paper-plane-tilt'],
        'queued' => ['bg-sky-50 text-sky-900 ring-sky-200/75', 'clock'],
        'inactive', 'disabled' => ['bg-slate-100 text-slate-700 ring-slate-200', 'minus-circle'],
        default => ['bg-slate-100 text-slate-700 ring-slate-200', 'note-pencil'],
    };
@endphp
<span class="inline-flex max-w-full items-center gap-1.5 rounded-full px-2.5 py-1 text-left text-xs font-extrabold ring-1 ring-inset {{ $colors }}">
    <x-ui.icon :name="$icon" class="text-sm" />
    {{ __((in_array($state, ['enabled', 'disabled'], true) ? 'app.' : 'app.state_').$state) }}
</span>
