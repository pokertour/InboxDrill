<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="same-origin">
    <title>{{ $title ?? 'InboxDrill' }}</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <div class="mx-auto grid min-h-screen max-w-[1600px] md:grid-cols-[15rem_minmax(0,1fr)]">
        <aside class="border-b border-edge bg-white px-5 py-5 md:sticky md:top-0 md:flex md:h-screen md:flex-col md:border-r md:border-b-0 md:px-6 md:py-8">
            <a href="{{ route('dashboard') }}" wire:navigate class="inline-block"><x-ui.brand /></a>
            <nav aria-label="{{ __('app.navigation') }}" class="mt-5 flex flex-wrap gap-1 md:mt-11 md:flex-col md:gap-2">
                @foreach (['dashboard', 'templates', 'campaigns', 'account', 'users'] as $section)
                    @if ($section !== 'users' || Gate::allows('manage-users'))
                        <a href="{{ route($section) }}" wire:navigate
                            @if (request()->routeIs($section)) aria-current="page" @endif
                            @class(['rounded-lg px-3 py-2.5 text-sm font-semibold', 'bg-red-50 text-brand-dark' => request()->routeIs($section), 'text-muted hover:bg-paper hover:text-ink' => !request()->routeIs($section)])>
                            {{ __('app.'.$section) }}
                        </a>
                    @endif
                @endforeach
            </nav>
            <div class="mt-4 flex items-center gap-3 border-t border-edge pt-4 md:mt-auto md:flex-wrap">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-muted">{{ __('app.role_'.auth()->user()->role->value) }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="cursor-pointer text-sm font-semibold text-brand-dark hover:underline">{{ __('app.logout') }}</button>
                </form>
            </div>
        </aside>
        <div class="min-w-0">
            <header class="flex items-center justify-between gap-4 border-b border-edge px-5 py-4 sm:px-8 xl:px-12">
                <p class="text-sm font-semibold text-muted">{{ __('app.workspace') }}</p>
                <x-ui.languages />
            </header>
            <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 lg:py-10 xl:px-12">
                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
