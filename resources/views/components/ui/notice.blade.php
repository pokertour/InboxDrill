@props(['error' => false])

<div role="{{ $error ? 'alert' : 'status' }}" {{ $attributes->class(['rounded-lg border px-4 py-3 text-sm', 'border-red-200 bg-red-50 text-red-900' => $error, 'border-emerald-200 bg-emerald-50 text-emerald-900' => !$error]) }}>
    {{ $slot }}
</div>
