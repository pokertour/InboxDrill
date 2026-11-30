@props(['name', 'label', 'type' => 'text', 'rows' => 5, 'id' => null])

@php
    $fieldId = $id ?? $name;
    $classes = 'w-full rounded-lg border border-edge bg-white px-3 py-2.5 text-base text-ink outline-none focus:border-brand focus:ring-1 focus:ring-brand disabled:bg-paper';
@endphp

<div class="space-y-1.5">
    <label for="{{ $fieldId }}" class="block text-sm font-semibold">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $name }}" rows="{{ $rows }}" @error($name) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @enderror {{ $attributes->class([$classes]) }}></textarea>
    @elseif ($type === 'select')
        <div class="relative">
            <select id="{{ $fieldId }}" name="{{ $name }}" @error($name) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @enderror {{ $attributes->class([$classes, 'appearance-none pr-10']) }}>
                {{ $slot }}
            </select>
            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-4 grid place-items-center">⌄</span>
        </div>
    @else
        <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" @error($name) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @enderror {{ $attributes->class([$classes]) }}>
    @endif
    @error($name)<p id="{{ $fieldId }}-error" class="text-sm text-red-800" role="alert">{{ $message }}</p>@enderror
</div>
