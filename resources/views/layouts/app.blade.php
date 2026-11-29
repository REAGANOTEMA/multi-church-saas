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
    <x-brand-head :title="$title" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-dvh bg-ivory paper-grain">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-navy focus:px-4 focus:py-2 focus:text-sm focus:text-ivory">Skip to content</a>

    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r border-white/10 bg-navy lg:block">
        <div class="flex h-full flex-col">
            <div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
                <x-brand-mark tone="light" size="sm" />
                <span class="text-[9px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Workspace</span>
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

    <aside id="workspace-sidebar" data-sidebar-panel hidden class="fixed inset-y-0 left-0 z-50 w-72 border-r border-white/10 bg-navy lg:hidden">
        <div class="flex h-full flex-col">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5">
                <x-brand-mark tone="light" size="sm" />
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
                        <p class="max-w-[10rem] truncate text-[10px] font-semibold uppercase tracking-[0.2em] text-gold sm:max-w-xs">{{ $currentChurch?->name ?? config('kingdom.name') }}</p>
                        <h1 class="max-w-[12rem] truncate font-display text-xl text-navy sm:max-w-lg sm:text-2xl">{{ $title }}</h1>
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

        <main id="main" class="mx-auto w-full max-w-7xl px-5 pb-28 pt-10 sm:px-8 lg:px-10 lg:pb-16">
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

        <nav aria-label="Primary mobile" class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-4 border-t border-navy/10 bg-ivory/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-sm lg:hidden">
            @php
                $mobileTabs = [
                    ['route' => 'dashboard', 'label' => 'Home', 'pattern' => 'dashboard', 'path' => 'M4 10.5 12 4l8 6.5V20H4v-9.5Z'],
                    ['route' => 'members.index', 'label' => 'Members', 'pattern' => 'members.*', 'permission' => 'members.view', 'path' => 'M16 19v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 17.5V19M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z'],
                    ['route' => 'giving.index', 'label' => 'Giving', 'pattern' => 'giving.*', 'permission' => 'giving.view', 'path' => 'M12 3v18M16 7.5c0-1.7-1.8-2.8-4-2.8S8 5.8 8 7.5s1.8 2.6 4 3 4 1.3 4 3.1-1.8 3-4 3-4-1.2-4-3'],
                    ['route' => 'sermons.index', 'label' => 'Sermons', 'pattern' => 'sermons.*', 'permission' => 'sermons.view', 'path' => 'M5 4h11a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4ZM9 8h6M9 12h6'],
                ];
            @endphp
            @foreach ($mobileTabs as $tab)
                @if (! isset($tab['permission']) || auth()->user()?->hasPermission($tab['permission']))
                    @php($active = request()->routeIs($tab['pattern']))
                    <a href="{{ route($tab['route']) }}" @if ($active) aria-current="page" @endif
                       class="flex min-h-14 flex-col items-center justify-center gap-1 border-t-2 px-1 text-[10px] font-semibold {{ $active ? 'border-gold text-navy' : 'border-transparent text-ink/55' }}">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="{{ $tab['path'] }}" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        {{ $tab['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <footer class="border-t border-navy/10 bg-white/60">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 pb-24 pt-6 text-xs text-ink/55 sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-10 lg:pb-6">
                <p>&copy; {{ date('Y') }} {{ config('kingdom.developer') }}</p>
                <p>
                    <a class="hover:text-gold" href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer">{{ parse_url(config('kingdom.developer_url'), PHP_URL_HOST) }}</a>
                    <span class="mx-2 text-navy/20">|</span>
                    <a class="hover:text-gold" href="tel:{{ config('kingdom.developer_phone') }}">{{ config('kingdom.developer_phone') }}</a>
                </p>
            </div>
        </footer>
    </div>
</body>
</html>
