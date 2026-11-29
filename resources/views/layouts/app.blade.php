@props(['title' => 'Workspace'])

@php
    $currentChurch = app(\App\Support\TenantContext::class)->current() ?: auth()->user()?->church;
    $currentUser = auth()->user();
    $userInitials = collect(preg_split('/\s+/', trim((string) ($currentUser?->displayName() ?? 'User'))))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B1F3A">
    <title>{{ $title }} — KINGDOM CONNECT</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-ivory paper-grain">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-navy focus:px-4 focus:py-2 focus:text-sm focus:text-ivory">Skip to content</a>

    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r border-white/10 bg-navy lg:block">
        <div class="flex h-full flex-col">
            <div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
                <span class="grid size-9 place-items-center rounded-[2px] bg-gold text-navy">
                    <svg viewBox="0 0 32 32" class="size-5" fill="none" aria-hidden="true">
                        <path d="M16 3.5c5.2 3.7 8.5 8.2 8.5 13.3A8.5 8.5 0 0 1 16 25.3a8.5 8.5 0 0 1-8.5-8.5C7.5 11.7 10.8 7.2 16 3.5Z" stroke="currentColor" stroke-width="1.4"/>
                        <path d="M16 9.5v13M10.8 15.6h10.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-base text-ivory">KINGDOM CONNECT</span>
                    <span class="block text-[9px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Workspace</span>
                </span>
            </div>

            <div class="border-b border-white/10 px-5 py-4">
                <p class="text-[10px] uppercase tracking-[0.16em] text-gold-soft">Current church</p>
                <p class="mt-1 truncate text-sm font-medium text-ivory">{{ $currentChurch?->name ?? 'No church selected' }}</p>
            </div>

            <x-workspace-nav class="flex-1" />

            <div class="border-t border-white/10 px-5 py-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 text-left text-xs text-ivory/55 transition-colors hover:text-gold-soft">
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M10 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h5M14 16l4-4-4-4M18 12H9" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div id="sidebar-overlay" data-sidebar-overlay hidden class="fixed inset-0 z-40 bg-navy-deep/60 lg:hidden"></div>

    <aside id="workspace-sidebar" data-sidebar-panel class="fixed inset-y-0 left-0 z-50 hidden w-72 border-r border-white/10 bg-navy lg:hidden">
        <div class="flex h-full flex-col">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5">
                <div class="flex items-center gap-3">
                    <span class="grid size-9 place-items-center rounded-[2px] bg-gold text-navy">
                        <svg viewBox="0 0 32 32" class="size-5" fill="none" aria-hidden="true">
                            <path d="M16 3.5c5.2 3.7 8.5 8.2 8.5 13.3A8.5 8.5 0 0 1 16 25.3a8.5 8.5 0 0 1-8.5-8.5C7.5 11.7 10.8 7.2 16 3.5Z" stroke="currentColor" stroke-width="1.4"/>
                            <path d="M16 9.5v13M10.8 15.6h10.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="font-display text-base text-ivory">KINGDOM CONNECT</span>
                </div>
                <button type="button" data-sidebar-close class="grid size-9 place-items-center rounded-[2px] text-ivory/70 hover:bg-white/10" aria-label="Close navigation menu">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke-linecap="round"/></svg>
                </button>
            </div>

            <div class="border-b border-white/10 px-5 py-4">
                <p class="text-[10px] uppercase tracking-[0.16em] text-gold-soft">Current church</p>
                <p class="mt-1 truncate text-sm font-medium text-ivory">{{ $currentChurch?->name ?? 'No church selected' }}</p>
            </div>

            <x-workspace-nav class="flex-1" />

            <div class="border-t border-white/10 px-5 py-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 text-left text-xs text-ivory/55 hover:text-gold-soft">
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M10 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h5M14 16l4-4-4-4M18 12H9" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="border-b border-navy/10 bg-ivory/95">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8 lg:px-10">
                <div class="flex min-w-0 items-center gap-4">
                    <button type="button" data-sidebar-open class="grid size-10 shrink-0 place-items-center rounded-[2px] border border-navy/20 text-navy lg:hidden" aria-label="Open navigation menu" aria-expanded="false" aria-controls="workspace-sidebar">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
                    </button>
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">{{ $currentChurch?->name ?? 'KINGDOM CONNECT' }}</p>
                        <h1 class="truncate font-display text-xl text-navy sm:text-2xl">{{ $title }}</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-4">
                    <button type="button" data-notifications-toggle class="relative grid size-10 place-items-center rounded-[2px] border border-navy/15 bg-white text-navy transition-colors hover:border-gold" aria-label="Notifications" aria-expanded="false" aria-controls="notifications-panel">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M18 9a6 6 0 1 0-12 0c0 5-2 6-2 6h16s-2-1-2-6ZM10 19a2 2 0 0 0 4 0" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="absolute right-2 top-2 size-1.5 rounded-full bg-emerald" aria-hidden="true"></span>
                    </button>

                    <div class="hidden items-center gap-3 border-l border-navy/10 pl-4 sm:flex">
                        <span class="grid size-9 place-items-center rounded-full bg-navy text-xs font-semibold text-gold-soft" aria-hidden="true">{{ $userInitials }}</span>
                        <span class="leading-tight">
                            <span class="block text-sm font-medium text-navy">{{ $currentUser?->displayName() ?? 'Guest' }}</span>
                            <span class="block text-[11px] text-ink/55">{{ $currentUser?->isSuperAdmin() ? 'Platform admin' : (collect($currentUser?->roleSlugs() ?? [])->map(fn ($role) => str_replace('_', ' ', ucfirst($role)))->implode(', ') ?: 'Church member') }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <div id="notifications-panel" data-notifications-panel hidden class="border-t border-navy/10 bg-white px-5 py-4 sm:px-8 lg:px-10">
                <p class="text-sm font-medium text-navy">Notifications</p>
                <p class="mt-1 text-sm text-ink/60">You are all caught up. New ministry updates will appear here.</p>
            </div>
        </header>

        <main id="main" class="mx-auto w-full max-w-7xl px-5 pb-16 pt-10 sm:px-8 lg:px-10">
            @if (session('status'))
                <div class="mb-8"><x-alert type="success" :message="session('status')" /></div>
            @endif

            @if (session('error'))
                <div class="mb-8"><x-alert type="error" :message="session('error')" /></div>
            @endif

            @if ($errors->any())
                <div class="mb-8">
                    <x-alert type="error" title="Please review the highlighted fields">
                        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-alert>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="border-t border-navy/10 bg-white/60">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-6 text-xs text-ink/55 sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-10">
                <p>&copy; {{ date('Y') }} REAGANSOFT INNOVATION LIMITED</p>
                <p>
                    <a class="hover:text-gold" href="https://reagansoftinnovation.com" target="_blank" rel="noopener noreferrer">reagansoftinnovation.com</a>
                    <span class="mx-2 text-navy/20">|</span>
                    <a class="hover:text-gold" href="tel:0772514889">0772514889</a>
                </p>
            </div>
        </footer>
    </div>

    <script>
        var sidebar = document.getElementById('workspace-sidebar');
        var overlay = document.getElementById('sidebar-overlay');
        var openButton = document.querySelector('[data-sidebar-open]');
        var closeButton = document.querySelector('[data-sidebar-close]');

        function setSidebar(open) {
            if (!sidebar || !overlay || !openButton) return;
            sidebar.classList.toggle('hidden', !open);
            overlay.hidden = !open;
            openButton.setAttribute('aria-expanded', String(open));
        }

        openButton?.addEventListener('click', function () { setSidebar(true); });
        closeButton?.addEventListener('click', function () { setSidebar(false); });
        overlay?.addEventListener('click', function () { setSidebar(false); });
        sidebar?.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () { setSidebar(false); });
        });

        var notificationButton = document.querySelector('[data-notifications-toggle]');
        var notificationPanel = document.getElementById('notifications-panel');
        notificationButton?.addEventListener('click', function () {
            if (!notificationPanel) return;
            var open = !notificationPanel.hidden;
            notificationPanel.hidden = open;
            notificationButton.setAttribute('aria-expanded', String(!open));
        });

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') return;
            setSidebar(false);
            if (notificationPanel) notificationPanel.hidden = true;
            notificationButton?.setAttribute('aria-expanded', 'false');
        });
    </script>
</body>
</html>
