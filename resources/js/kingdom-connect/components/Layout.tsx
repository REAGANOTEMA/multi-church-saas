import { useEffect, useRef, useState } from 'react';
import { Link, NavLink, Outlet, useLocation } from 'react-router-dom';
import { useAuth } from '../auth';
import { brand } from '../brand';
import { visibleNav } from '../navigation';
import { BrandMark } from './BrandMark';

export function Layout() {
    const { token, me, loading, signOut } = useAuth();
    const { pathname } = useLocation();
    const [mobileOpen, setMobileOpen] = useState(false);
    const mobileButtonRef = useRef<HTMLButtonElement>(null);
    const items = visibleNav(me?.roles ?? null);
    const roleLabel = me?.roles[0]?.replaceAll('_', ' ');
    const tabKeys = ['dashboard', 'members', 'giving', 'sermons'];
    const tabs = items.filter((item) => tabKeys.includes(item.key));

    useEffect(() => {
        setMobileOpen(false);
    }, [pathname]);

    useEffect(() => {
        const onKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape' && mobileOpen) {
                setMobileOpen(false);
                mobileButtonRef.current?.focus();
            }
        };
        window.addEventListener('keydown', onKeyDown);
        return () => window.removeEventListener('keydown', onKeyDown);
    }, [mobileOpen]);

    useEffect(() => {
        document.body.style.overflow = mobileOpen ? 'hidden' : '';
        return () => {
            document.body.style.overflow = '';
        };
    }, [mobileOpen]);

    return (
        <div className="min-h-dvh bg-ivory text-ink">
            <a
                href="#main"
                className="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-navy focus:px-4 focus:py-2 focus:text-ivory"
            >
                Skip to content
            </a>

            <header className="sticky top-0 z-40 flex h-16 items-center justify-between gap-4 border-b border-gold/20 bg-navy-deep/95 px-4 text-ivory backdrop-blur sm:px-6">
                <div className="flex min-w-0 items-center gap-3">
                    <button
                        ref={mobileButtonRef}
                        type="button"
                        className="grid size-10 shrink-0 place-items-center rounded-[2px] border border-gold/30 text-gold-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold lg:hidden"
                        aria-controls="kc-sidebar"
                        aria-expanded={mobileOpen}
                        aria-label={mobileOpen ? 'Close navigation' : 'Open navigation'}
                        onClick={() => setMobileOpen((open) => !open)}
                    >
                        <svg viewBox="0 0 24 24" className="size-5" fill="none" stroke="currentColor" strokeWidth="1.6" aria-hidden="true">
                            <path d={mobileOpen ? 'M6 6l12 12M18 6 6 18' : 'M4 7h16M4 12h16M4 17h16'} strokeLinecap="round" />
                        </svg>
                    </button>
                    <Link to="/app" className="shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                        <BrandMark tone="light" compact />
                    </Link>
                </div>

                <div className="flex shrink-0 items-center gap-3">
                    {me ? (
                        <div className="hidden text-right sm:block">
                            <p className="truncate text-sm font-medium text-ivory">{me.name}</p>
                            <p className="truncate text-[11px] uppercase tracking-[0.14em] text-gold-soft">
                                {roleLabel ?? 'Church member'}
                            </p>
                        </div>
                    ) : (
                        <Link
                            to="/app/login"
                            className="rounded-[2px] border border-gold/40 px-3 py-2 text-xs font-semibold text-gold-soft transition-colors hover:bg-gold/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        >
                            Sign in
                        </Link>
                    )}
                    {token && (
                        <button
                            type="button"
                            onClick={signOut}
                            className="rounded-[2px] px-3 py-2 text-xs font-semibold text-ivory/65 transition-colors hover:text-ivory focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        >
                            Sign out
                        </button>
                    )}
                </div>
            </header>

            {mobileOpen && (
                <button
                    type="button"
                    className="fixed inset-x-0 bottom-0 top-16 z-40 bg-navy-deep/65 lg:hidden"
                    aria-label="Close navigation"
                    onClick={() => {
                        setMobileOpen(false);
                        mobileButtonRef.current?.focus();
                    }}
                />
            )}

            <div className="lg:pl-[17.5rem]">
                <aside
                    id="kc-sidebar"
                    className={`${mobileOpen ? 'block' : 'hidden'} fixed bottom-0 left-0 top-16 z-50 flex w-[17.5rem] min-h-0 flex-col overflow-y-auto border-r border-gold/15 bg-navy-deep px-5 py-7 text-ivory scrollbar-slim lg:block`}
                >
                    <div className="px-2">
                        <p className="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Workspace</p>
                        <p className="mt-2 font-display text-2xl text-ivory">Serve with confidence.</p>
                    </div>

                    <nav className="mt-8 space-y-1" aria-label="Workspace navigation">
                        {items.map((item) => (
                            <NavLink
                                key={item.key}
                                to={item.to}
                                end={item.key === 'overview'}
                                className={({ isActive }) =>
                                    `flex items-center gap-3 rounded-[2px] px-3 py-2.5 text-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold ${
                                        isActive
                                            ? 'bg-gold/15 text-ivory ring-1 ring-inset ring-gold/35'
                                            : 'text-ivory/65 hover:bg-white/5 hover:text-ivory'
                                    }`
                                }
                            >
                                <svg viewBox="0 0 24 24" className="size-5 shrink-0 text-gold-soft" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                    <path d={item.icon} strokeLinecap="round" strokeLinejoin="round" />
                                </svg>
                                <span className="min-w-0">
                                    <span className="block truncate font-medium">{item.label}</span>
                                    <span className="block truncate text-[11px] text-ivory/40">{item.description}</span>
                                </span>
                            </NavLink>
                        ))}
                    </nav>

                    {token && !me && !loading && (
                        <p className="mt-6 rounded-[2px] border border-gold/20 bg-white/5 px-3 py-2 text-[11px] leading-5 text-ivory/55">
                            Role details are unavailable. Showing general navigation.
                        </p>
                    )}

                    <div className="mt-auto border-t border-gold/15 pt-6">
                        <BrandMark tone="light" compact showSubtext showRecognition />
                        <p className="mt-4 font-display text-sm italic text-ivory/40">
                            {brand.scriptureReference} — {brand.scriptureText}
                        </p>
                    </div>
                </aside>

                <main id="main" className="mx-auto w-full max-w-6xl px-4 pb-28 pt-8 sm:px-6 lg:px-10 lg:pb-12 lg:pt-12">
                    <Outlet />
                </main>

                <nav
                    aria-label="Primary mobile"
                    className="fixed inset-x-0 bottom-0 z-40 grid grid-cols-4 border-t border-navy/10 bg-ivory/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-sm lg:hidden"
                >
                    {tabs.map((item) => (
                        <NavLink
                            key={item.key}
                            to={item.to}
                            className={({ isActive }) =>
                                `flex min-h-14 flex-col items-center justify-center gap-1 border-t-2 px-1 text-[10px] font-semibold ${
                                    isActive ? 'border-gold text-navy' : 'border-transparent text-ink/55'
                                }`
                            }
                        >
                            <svg viewBox="0 0 24 24" className="size-5" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                <path d={item.icon} strokeLinecap="round" strokeLinejoin="round" />
                            </svg>
                            {item.label}
                        </NavLink>
                    ))}
                </nav>
            </div>
        </div>
    );
}
