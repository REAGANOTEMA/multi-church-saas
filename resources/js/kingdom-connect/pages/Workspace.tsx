import { Link } from 'react-router-dom';
import { useAuth } from '../auth';
import { brand } from '../brand';
import { BrandSeal } from '../components/BrandSeal';
import { ReportPanel } from '../components/ReportPanel';
import { PageHeader } from '../components/PageHeader';
import { visibleNav } from '../navigation';

export function Workspace() {
    const { token, me } = useAuth();
    const links = visibleNav(me?.roles ?? null).filter((item) => item.key !== 'overview');

    return (
        <div className="space-y-10">
            <PageHeader
                eyebrow={brand.name}
                title="A quiet place for sacred work."
                description="Membership, stewardship, teaching and pastoral care, held together in one considered workspace. Every record serves a person, and every task is an opportunity to honour Christ."
            />

            <section className="brand-cinema relative isolate overflow-hidden rounded-[2px] px-6 py-10 text-ivory folio-shadow sm:px-10 sm:py-14">
                <div className="brand-glow pointer-events-none absolute -right-24 -top-24 size-72" aria-hidden="true" />
                <div className="pointer-events-none absolute -right-16 -top-10 hidden opacity-45 sm:block">
                    <BrandSeal />
                </div>
                <div className="relative max-w-2xl">
                    <p className="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold-soft">Built for ministry</p>
                    <h2 className="mt-5 font-display text-4xl leading-[1.08] sm:text-5xl">One workspace, one shared purpose.</h2>
                    <p className="mt-5 text-sm leading-8 text-ivory/70 sm:text-base">
                        {brand.name} helps your church serve faithfully with clear information and unhurried tools.
                        {brand.scriptureReference}: {brand.scriptureText}.
                    </p>
                    <div className="mt-8 flex flex-wrap gap-3">
                        <Link
                            to={token ? '/app/dashboard' : '/app/login'}
                            className="rounded-[2px] bg-gold px-5 py-2.5 text-sm font-semibold text-navy transition-colors hover:bg-gold-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2 focus-visible:ring-offset-navy-deep"
                        >
                            {token ? 'Open dashboard' : 'Sign in to your workspace'}
                        </Link>
                        <a
                            href={brand.developerUrl}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="rounded-[2px] border border-gold/40 px-5 py-2.5 text-sm font-semibold text-ivory transition-colors hover:bg-white/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        >
                            About the maker
                        </a>
                    </div>
                </div>
            </section>

            <ReportPanel />

            <section>
                <div className="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p className="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Explore</p>
                        <h2 className="mt-2 font-display text-3xl text-navy">Your workspace</h2>
                    </div>
                    <p className="text-xs text-ink/50">Links reflect the role returned by the API.</p>
                </div>
                <div className="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    {links.map((item) => (
                        <Link
                            key={item.key}
                            to={item.to}
                            className="group rounded-[2px] border border-navy/10 bg-white p-5 transition-colors hover:border-gold/60 folio-shadow focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        >
                            <span className="grid size-10 place-items-center rounded-[2px] border border-gold/30 bg-parchment/40 text-gold" aria-hidden="true">
                                <svg viewBox="0 0 24 24" className="size-5" fill="none" stroke="currentColor" strokeWidth="1.5">
                                    <path d={item.icon} strokeLinecap="round" strokeLinejoin="round" />
                                </svg>
                            </span>
                            <h3 className="mt-4 font-display text-2xl text-navy">{item.label}</h3>
                            <p className="mt-2 text-sm leading-6 text-ink/60">{item.description}</p>
                            <span className="mt-4 inline-block text-xs font-semibold text-gold transition-colors group-hover:text-navy">
                                Open →
                            </span>
                        </Link>
                    ))}
                </div>
            </section>
        </div>
    );
}
