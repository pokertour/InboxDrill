@props(['mobile' => false])

@php
    $sections = [
        'dashboard' => ['squares-four', 'app.dashboard', 'app.nav_dashboard', 'view-workspace'],
        'campaigns' => ['paper-plane-tilt', 'app.campaigns', 'app.campaigns', 'view-workspace'],
        'templates' => ['files', 'app.templates', 'app.templates', 'view-workspace'],
        'training' => ['file-text', 'training.mine', 'training.nav', null],
        'users' => ['users-three', 'app.users', null, 'manage-users'],
        'groups' => ['users-three', 'training.groups', null, 'manage-users'],
        'training.manage' => ['note-pencil', 'training.manage', 'training.nav_admin', 'manage-users'],
        'account' => ['user-circle', 'app.account', 'app.nav_account', null],
    ];
@endphp

<nav aria-label="{{ __('app.navigation') }}"
    @class(['grid grid-flow-col auto-cols-[minmax(4rem,1fr)] gap-1 overflow-x-auto' => $mobile, 'space-y-1.5' => !$mobile])>
    @foreach ($sections as $section => [$icon, $label, $shortLabel, $gate])
        @continue(($gate && Gate::denies($gate)) || ($mobile && !$shortLabel))
        @php($active = request()->routeIs($section) || ($section === 'training.manage' && request()->routeIs('training.reports', 'entra.setup')))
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
            <span @class(['truncate' => $mobile])>{{ __($mobile ? $shortLabel : $label) }}</span>
        </a>
    @endforeach
</nav>
