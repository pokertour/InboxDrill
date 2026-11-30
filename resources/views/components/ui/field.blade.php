@props(['name', 'label', 'type' => 'text', 'rows' => 5, 'id' => null])

@php
    $fieldId = $id ?? $name;
    $invalid = $errors->has($name);
    $describedBy = trim($attributes->get('aria-describedby', '').($invalid ? ' '.$fieldId.'-error' : ''));
    $classes = 'w-full rounded-xl border bg-paper/70 px-3.5 py-2.5 text-base font-semibold text-ink outline-none transition-colors placeholder:text-muted/80 focus:border-brand focus:bg-white focus:ring-3 focus:ring-brand/12 disabled:opacity-60';
    $inputAttributes = $attributes->except(['aria-describedby'])->class([$classes, 'border-rose-400' => $invalid, 'border-edge' => !$invalid])
        ->merge(['aria-describedby' => $describedBy ?: null, 'aria-invalid' => $invalid ? 'true' : null]);
@endphp

<div class="min-w-0 space-y-1.5">
    <label for="{{ $fieldId }}" class="block text-sm font-extrabold">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $name }}" rows="{{ $rows }}" {{ $inputAttributes->class('block resize-y') }}></textarea>
    @elseif ($type === 'select')
        <div class="relative">
            <select id="{{ $fieldId }}" name="{{ $name }}" {{ $inputAttributes->class('min-h-11 appearance-none pr-10') }}>{{ $slot }}</select>
            <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-4 grid place-items-center text-muted"><x-ui.icon name="caret-down" /></span>
        </div>
    @else
        <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" {{ $inputAttributes->class('min-h-11') }}>
    @endif
    @error($name)<p id="{{ $fieldId }}-error" class="text-sm font-semibold text-rose-800" role="alert">{{ $message }}</p>@enderror
</div>
