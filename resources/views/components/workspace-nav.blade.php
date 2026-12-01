@php
    $workspaceLinks = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'patterns' => ['dashboard'], 'paths' => ['M4 10.5 12 4l8 6.5V20H4v-9.5Z', 'M9.5 20v-6h5v6']],
        ['route' => 'members.index', 'label' => 'Members', 'patterns' => ['members.*'], 'permission' => 'members.view', 'paths' => ['M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19', 'M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z', 'M17 8h4M19 6v4']],
        ['route' => 'giving.index', 'label' => 'Giving', 'patterns' => ['giving.*'], 'permission' => 'giving.view', 'paths' => ['M12 3v18', 'M16 7.5c0-1.7-1.8-2.8-4-2.8S8 5.8 8 7.5s1.8 2.6 4 3 4 1.3 4 3.1-1.8 3-4 3-4-1.2-4-3']],
        ['route' => 'sermons.index', 'label' => 'Sermons', 'patterns' => ['sermons.*'], 'permission' => 'sermons.view', 'paths' => ['M5 4h11a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4Z', 'M9 8h6M9 12h6M9 16h4']],
        ['route' => 'events.index', 'label' => 'Events', 'patterns' => ['events.*'], 'permission' => 'events.manage', 'paths' => ['M7 3v3M17 3v3M4 9h16', 'M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z', 'M9 13h2v2H9zM15 13h2v2h-2z']],
        ['route' => 'projects.index', 'label' => 'Projects', 'patterns' => ['projects.*'], 'paths' => ['M4 20h16', 'M6 20V9l6-5 6 5v11', 'M10 20v-6h4v6']],
        ['route' => 'bookstore.index', 'label' => 'Bookstore', 'patterns' => ['bookstore.*'], 'paths' => ['M4 5h6a2 2 0 0 1 2 2v13a2 2 0 0 0-2-2H4V5Z', 'M20 5h-6a2 2 0 0 0-2 2v13a2 2 0 0 1 2-2h6V5Z']],
        ['route' => 'fellowship.index', 'label' => 'Fellowship', 'patterns' => ['fellowship.*'], 'permission' => 'fellowship.manage', 'paths' => ['M4 5h7a2 2 0 0 1 2 2v12a2 2 0 0 0-2-2H4V5Z', 'M20 5h-7a2 2 0 0 0-2 2v12a2 2 0 0 1 2-2h7V5Z']],
        ['route' => 'messages.index', 'label' => 'Messages', 'patterns' => ['messages.*'], 'permission' => 'messages.view', 'paths' => ['M4 5h16v11H8l-4 3V5Z', 'M8 9h8M8 12h5']],
        ['route' => 'testimonies.index', 'label' => 'Testimonies', 'patterns' => ['testimonies.*'], 'permission' => 'fellowship.manage', 'paths' => ['M12 3l2.4 5 5.6.8-4 3.9 1 5.5-5-2.7-5 2.7 1-5.5-4-3.9 5.6-.8L12 3Z']],
        ['route' => 'devotionals.index', 'label' => 'Devotionals', 'patterns' => ['devotionals.*'], 'permission' => 'fellowship.manage', 'paths' => ['M5 4h11a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4Z', 'M9 8h6M9 12h6']],
        ['route' => 'pastoral.index', 'label' => 'Pastoral care', 'patterns' => ['pastoral.*'], 'permission' => 'pastoral.manage', 'paths' => ['M12 20s-7-4.4-7-9a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 4.6-7 9-7 9Z']],
        ['route' => 'appointments.index', 'label' => 'Appointments', 'patterns' => ['appointments.*'], 'permission' => 'pastoral.manage', 'paths' => ['M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z']],
        ['route' => 'attendance.index', 'label' => 'Attendance', 'patterns' => ['attendance.*'], 'permission' => 'events.manage', 'paths' => ['M5 20V9l7-5 7 5v11', 'M9 20v-6h6v6']],
        ['route' => 'ministry.volunteers.index', 'label' => 'Volunteers', 'patterns' => ['ministry.volunteers.*'], 'permission' => 'ministries.manage', 'paths' => ['M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19', 'M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z']],
        ['route' => 'ministry.service-roles.index', 'label' => 'Service roles', 'patterns' => ['ministry.service-roles.*'], 'permission' => 'ministries.manage', 'paths' => ['M4 6h16M4 12h16M4 18h16', 'M7 6v12M17 6v12']],
        ['route' => 'ministry.registrations.index', 'label' => 'Registrations', 'patterns' => ['ministry.registrations.*'], 'permission' => 'ministries.manage', 'paths' => ['M5 4h14v16H5V4Z', 'M9 8h6M9 12h6M9 16h4']],
        ['route' => 'finance.index', 'label' => 'Finance', 'patterns' => ['finance.*'], 'permission' => 'finance.view', 'paths' => ['M4 6h16v12H4V6Z', 'M4 10h16M8 14h3']],
        ['route' => 'reports.index', 'label' => 'Reports', 'patterns' => ['reports.*'], 'permission' => 'reports.view', 'paths' => ['M5 20V10M12 20V4M19 20v-7']],
        ['route' => 'announcements.index', 'label' => 'Announcements', 'patterns' => ['announcements.*'], 'paths' => ['M4 6h16v11H8l-4 3V6Z', 'M8 10h8M8 13h5']],
        ['route' => 'prayer-requests.index', 'label' => 'Prayer requests', 'patterns' => ['prayer-requests.*'], 'paths' => ['M12 20s-7-4.4-7-9a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 4.6-7 9-7 9Z']],
        ['route' => 'notifications.index', 'label' => 'Notifications', 'patterns' => ['notifications.*'], 'paths' => ['M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9', 'M10 21h4']],
        ['route' => 'support.index', 'label' => 'Support', 'patterns' => ['support.*'], 'paths' => ['M4 5h16v11H8l-4 3V5Z', 'M8 9h8M8 12h6']],
    ];

    $manageLinks = [
        ['route' => 'settings.church', 'label' => 'Church profile', 'patterns' => ['settings.church*'], 'permission' => 'settings.manage', 'paths' => ['M12 12a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z', 'M5 20a7 7 0 0 1 14 0']],
        ['route' => 'settings.tokens', 'label' => 'API tokens', 'patterns' => ['settings.tokens*'], 'permission' => 'settings.manage', 'paths' => ['M8 10V8a4 4 0 0 1 8 0v2', 'M6 10h12v10H6V10Z']],
        ['route' => 'settings.password', 'label' => 'Change password', 'patterns' => ['settings.password*'], 'paths' => ['M8 10V8a4 4 0 0 1 8 0v2', 'M5 10h14v10H5V10Z', 'M12 14v2']],
        ['route' => 'mfa.setup', 'label' => 'Security', 'patterns' => ['mfa.*'], 'paths' => ['M12 3 5 6v6c0 4.2 2.9 7.7 7 9 4.1-1.3 7-4.8 7-9V6l-7-3Z', 'M9 12l2 2 4-4']],
        ['route' => 'subscribe', 'label' => 'Subscription', 'patterns' => ['subscribe*'], 'permission' => 'subscriptions.manage', 'paths' => ['M4 7h16v12H4V7Z', 'M4 11h16M8 15h3']],
    ];

    $adminLinks = [
        ['route' => 'admin.dashboard', 'label' => 'Overview', 'patterns' => ['admin.dashboard'], 'paths' => ['M4 12h6V4H4v8Zm0 8h6v-6H4v6Zm10 0h6v-9h-6v9Zm0-13h6V4h-6v3Z']],
        ['route' => 'admin.churches', 'label' => 'Churches', 'patterns' => ['admin.churches'], 'paths' => ['M4 21V6l8-3 8 3v15', 'M9 21v-5h6v5']],
        ['route' => 'admin.plans', 'label' => 'Plans', 'patterns' => ['admin.plans'], 'paths' => ['M5 4h14v16H5V4Z', 'M9 8h6M9 12h6M9 16h3']],
        ['route' => 'admin.subscriptions', 'label' => 'Subscriptions', 'patterns' => ['admin.subscriptions'], 'paths' => ['M3 7h18v10H3V7Z', 'M3 12h18', 'M7 17v2M17 17v2']],
        ['route' => 'admin.users', 'label' => 'Users & passwords', 'patterns' => ['admin.users*'], 'paths' => ['M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19', 'M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z', 'M17 8h4M19 6v4']],
        ['route' => 'admin.announcements', 'label' => 'Announcements', 'patterns' => ['admin.announcements*'], 'paths' => ['M4 6h16v11H8l-4 3V6Z', 'M8 10h8M8 13h5']],
        ['route' => 'admin.support', 'label' => 'Support tickets', 'patterns' => ['admin.support*'], 'paths' => ['M4 5h16v14H4V5Z', 'M8 9h8M8 13h5']],
        ['route' => 'admin.audit-logs', 'label' => 'Audit logs', 'patterns' => ['admin.audit-logs*'], 'paths' => ['M5 4h14v16H5V4Z', 'M8 8h8M8 12h8M8 16h5']],
    ];

    $visibleLinks = function (array $links): array {
        $user = auth()->user();

        return array_values(array_filter($links, fn (array $link) => ! isset($link['permission']) || $user?->hasPermission($link['permission'])));
    };
    $workspaceLinks = $visibleLinks($workspaceLinks);
    $manageLinks = $visibleLinks($manageLinks);

    $renderLink = function (array $link): string {
        $active = collect($link['patterns'])->contains(fn ($pattern) => request()->routeIs($pattern));

        return '<a href="'.e(route($link['route'])).'"'
            .($active ? ' aria-current="page" class="group flex items-center gap-3 border-l-2 border-gold bg-white/5 px-4 py-2.5 text-sm font-medium text-ivory"' : ' class="group flex items-center gap-3 border-l-2 border-transparent px-4 py-2.5 text-sm text-ivory/60 transition-colors hover:bg-white/5 hover:text-ivory"')
            .'><svg viewBox="0 0 24 24" class="size-4 shrink-0 '.($active ? 'text-gold-soft' : 'text-ivory/45 group-hover:text-gold-soft').'" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">'
            .implode('', array_map(fn ($path) => '<path d="'.$path.'" stroke-linecap="round" stroke-linejoin="round"/>', $link['paths']))
            .'</svg><span>'.e($link['label']).'</span></a>';
    };
@endphp

<nav {{ $attributes->merge(['class' => 'scrollbar-slim h-full min-h-0 overflow-y-auto py-6']) }} aria-label="Workspace navigation">
    <p class="px-4 pb-3 text-[10px] font-semibold uppercase tracking-[0.22em] text-gold/80">Workspace</p>
    <div class="space-y-0.5">
        @foreach ($workspaceLinks as $link)
            {!! $renderLink($link) !!}
        @endforeach
    </div>

    <p class="px-4 pb-3 pt-8 text-[10px] font-semibold uppercase tracking-[0.22em] text-gold/80">Manage</p>
    <div class="space-y-0.5">
        @foreach ($manageLinks as $link)
            {!! $renderLink($link) !!}
        @endforeach
    </div>

    @if (auth()->user()?->isSuperAdmin())
        <p class="px-4 pb-3 pt-8 text-[10px] font-semibold uppercase tracking-[0.22em] text-gold/80">Platform admin</p>
        <div class="space-y-0.5">
            @foreach ($adminLinks as $link)
                {!! $renderLink($link) !!}
            @endforeach
        </div>
    @endif
</nav>


