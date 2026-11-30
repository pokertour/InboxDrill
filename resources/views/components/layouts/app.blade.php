<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="same-origin">
    <meta name="theme-color" content="#f5f6fb">
    <title>{{ $title ?? 'InboxDrill' }}</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-[15.5rem_minmax(0,1fr)]">
        <aside class="sticky top-0 hidden h-dvh flex-col overflow-y-auto border-r border-white/5 bg-sidebar px-4 py-5 lg:flex xl:px-5">
            <a href="{{ route('dashboard') }}" wire:navigate class="mb-9 inline-flex self-start rounded-xl px-2 py-2 focus-visible:outline-indigo-300">
                <x-ui.brand dark />
            </a>
            <x-ui.navigation />
            <div class="mt-auto pt-8">
                <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/6 p-3">
                    <div class="grid size-9 shrink-0 place-items-center rounded-xl bg-indigo-300/20 font-extrabold text-indigo-100" aria-hidden="true">
                        {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-white" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs font-medium text-indigo-200/75">{{ __('app.role_'.auth()->user()->role->value) }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="{{ __('app.logout') }}" aria-label="{{ __('app.logout') }}" class="grid size-8 cursor-pointer place-items-center rounded-lg text-xl text-indigo-200 hover:bg-white/10 hover:text-white focus-visible:outline-indigo-300">
                            <x-ui.icon name="sign-out" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        <div class="min-w-0">
            <header class="sticky top-0 z-20 border-b border-edge bg-white/95 backdrop-blur-xl">
                <div class="mx-auto flex min-h-16 max-w-[96rem] items-center justify-between gap-4 px-4 sm:px-7 xl:px-10">
                    <a href="{{ route('dashboard') }}" wire:navigate class="rounded-xl lg:hidden"><x-ui.brand /></a>
                    <p class="hidden items-center gap-2.5 text-sm font-bold text-muted lg:flex">
                        <x-ui.icon name="circles-four" class="text-xl text-brand" />
                        {{ __('app.workspace') }}
                    </p>
                    <div class="flex items-center gap-2">
                        <x-ui.languages />
                        <form action="{{ route('logout') }}" method="POST" class="lg:hidden">
                            @csrf
                            <button type="submit" aria-label="{{ __('app.logout') }}" class="grid size-10 place-items-center rounded-xl border border-edge text-xl text-muted hover:bg-paper">
                                <x-ui.icon name="sign-out" />
                            </button>
                        </form>
                    </div>
                </div>
            </header>
            <main class="mx-auto max-w-[96rem] px-4 pt-6 pb-28 sm:px-7 sm:pt-8 lg:pb-10 xl:px-10">
                {{ $slot }}
            </main>
            <div class="fixed inset-x-0 bottom-0 z-20 border-t border-edge bg-white/95 px-2 pt-1.5 pb-[max(.375rem,env(safe-area-inset-bottom))] shadow-[0_-6px_24px_#1721430a] backdrop-blur-xl sm:px-6 lg:hidden">
                <x-ui.navigation mobile />
            </div>
        </div>
    </div>
    @livewireScripts
</body>
</html>
