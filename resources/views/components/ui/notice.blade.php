@props(['error' => false, 'warning' => false])

<div role="{{ $error ? 'alert' : 'status' }}" {{ $attributes->class([
    'flex items-start gap-3 rounded-xl border px-4 py-3.5 text-sm leading-relaxed font-semibold',
    'border-rose-200 bg-rose-50 text-rose-900' => $error,
    'border-amber-200 bg-amber-50 text-amber-950' => $warning,
    'border-emerald-200 bg-emerald-50 text-emerald-900' => !$error && !$warning,
]) }}>
    <x-ui.icon :name="$error || $warning ? 'warning-circle' : 'check-circle'" class="mt-0.5 text-lg" />
    <div class="min-w-0 flex-1">{{ $slot }}</div>
</div>
