<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="same-origin">
    <meta name="theme-color" content="#f5f6fb">
    <title>InboxDrill</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <div class="grid min-h-dvh lg:grid-cols-[minmax(0,1fr)_minmax(0,1.07fr)]">
        <aside class="relative isolate hidden overflow-hidden bg-hero px-10 py-9 text-white lg:flex lg:flex-col xl:px-14">
            <x-ui.brand dark class="relative z-10 self-start" />
            <img src="{{ asset('images/inbox-hero.webp') }}" alt="" fetchpriority="high" class="absolute inset-x-0 top-1/2 -z-10 h-[76%] w-full -translate-y-1/2 object-cover mask-[linear-gradient(to_bottom,transparent,black_16%,black_62%,transparent_98%)]" />
            <div class="mt-auto max-w-lg pt-[28rem] pb-8 xl:pb-12">
                <p class="max-w-md text-4xl font-extrabold leading-[1.1] tracking-[-.055em] xl:text-5xl">{{ __('app.auth_tagline') }}</p>
                <p class="mt-4 max-w-sm text-base leading-relaxed text-indigo-100/80">{{ __('app.auth_description') }}</p>
            </div>
        </aside>
        <div class="flex min-w-0 flex-col">
            <header class="flex items-center justify-between gap-4 px-5 py-5 sm:px-8 lg:justify-end lg:px-10 lg:py-7">
                <x-ui.brand class="lg:hidden" />
                <x-ui.languages />
            </header>
            <main class="mx-auto grid w-full max-w-[34rem] flex-1 content-center px-4 pt-6 pb-14 sm:px-8 lg:pb-22">
                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
