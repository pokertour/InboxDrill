<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="same-origin">
    <title>InboxDrill</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <header class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-6">
        <x-ui.brand />
        <x-ui.languages />
    </header>
    <main class="mx-auto w-full max-w-lg px-5 py-10 sm:py-20">
        {{ $slot }}
    </main>
    @livewireScripts
</body>
</html>
