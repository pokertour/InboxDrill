<div aria-label="{{ __('app.language') }}" class="inline-flex shrink-0 items-center gap-0.5 rounded-full border border-edge bg-paper p-1 text-xs font-extrabold">
    @foreach (['fr', 'en'] as $language)
        <a href="{{ route('language', $language) }}" hreflang="{{ $language }}"
            @if (app()->isLocale($language)) aria-current="true" @endif
            @class(['rounded-full px-2.5 py-1.5 transition-colors', 'bg-white text-brand shadow-xs' => app()->isLocale($language), 'text-muted hover:text-ink' => !app()->isLocale($language)])>
            {{ strtoupper($language) }}
        </a>
    @endforeach
</div>
