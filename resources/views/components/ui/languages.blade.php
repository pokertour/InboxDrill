<div aria-label="{{ __('app.language') }}" class="flex items-center gap-1 rounded-lg border border-edge bg-white p-1 text-sm font-semibold">
    @foreach (['fr', 'en'] as $language)
        <a href="{{ route('language', $language) }}"
            hreflang="{{ $language }}"
            @if (app()->isLocale($language)) aria-current="true" @endif
            @class(['rounded-md px-2 py-1', 'bg-ink text-white' => app()->isLocale($language), 'text-muted hover:bg-paper' => !app()->isLocale($language)])>
            {{ strtoupper($language) }}
        </a>
    @endforeach
</div>
