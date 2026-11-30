@props(['mobile' => false])

@php
    $sections = [
        'dashboard' => ['squares-four', 'nav_dashboard'],
        'campaigns' => ['paper-plane-tilt', 'campaigns'],
        'templates' => ['files', 'templates'],
        'users' => ['users-three', 'nav_users'],
        'account' => ['user-circle', 'nav_account'],
    ];
@endphp

<nav aria-label="{{ __('app.navigation') }}"
    @class(['grid grid-flow-col auto-cols-fr gap-1' => $mobile, 'space-y-1.5' => !$mobile])>
    @foreach ($sections as $section => [$icon, $shortLabel])
        @continue($section === 'users' && Gate::denies('manage-users'))
        @php($active = request()->routeIs($section))
        <a href="{{ route($section) }}" wire:navigate @if($active) aria-current="page" @endif
            @class([
                'flex min-w-0 items-center rounded-xl font-bold transition-colors',
                'min-h-13 flex-col justify-center gap-0.5 px-1 py-1 text-xs' => $mobile,
                'gap-3 px-3.5 py-3 text-sm' => !$mobile,
                'bg-brand-soft text-brand' => $mobile && $active,
                'text-muted hover:bg-paper hover:text-ink' => $mobile && !$active,
                'bg-white/12 text-white ring-1 ring-white/10' => !$mobile && $active,
                'text-indigo-100/75 hover:bg-white/8 hover:text-white' => !$mobile && !$active,
            ])>
            <x-ui.icon :name="$icon" @class(['text-[1.25rem]', 'text-indigo-300' => !$mobile && $active]) />
            <span @class(['truncate' => $mobile])>{{ __('app.'.($mobile ? $shortLabel : $section)) }}</span>
        </a>
    @endforeach
</nav>
