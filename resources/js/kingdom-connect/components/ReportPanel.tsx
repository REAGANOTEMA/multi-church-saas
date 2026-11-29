import { Link } from 'react-router-dom';
import { useDashboard } from '../hooks/useDashboard';
import { EmptyState } from './EmptyState';
import { StatusNotice } from './StatusNotice';

function isRecord(value: unknown): value is Record<string, unknown> {
    return typeof value === 'object' && value !== null && !Array.isArray(value);
}

function formatNumber(value: number): string {
    return new Intl.NumberFormat(undefined, { maximumFractionDigits: 2 }).format(value);
}

export function ReportPanel() {
    const { data, error, loading, token, reload } = useDashboard();

    if (!token) {
        return (
            <EmptyState
                title="Sign in to see your report"
                description="Live church figures are available after sign in. Nothing is shown here before then."
                action={
                    <Link
                        to="/app/login"
                        className="rounded-[2px] bg-navy px-5 py-2.5 text-sm font-semibold text-ivory transition-colors hover:bg-navy-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                    >
                        Sign in
                    </Link>
                }
            />
        );
    }

    if (loading) {
        return (
            <div className="rounded-[2px] border border-navy/10 bg-white px-6 py-10 text-center text-sm text-ink/55 folio-shadow" role="status">
                Loading the church report…
            </div>
        );
    }

    if (error) {
        return (
            <div className="space-y-4">
                <StatusNotice tone="error">
                    {error.status === 404
                        ? 'The reporting API is not available in this deployment.'
                        : `The report could not be loaded: ${error.message}`}
                </StatusNotice>
                <button
                    type="button"
                    onClick={reload}
                    className="rounded-[2px] border border-navy/20 bg-white px-4 py-2 text-sm font-semibold text-navy hover:border-gold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                >
                    Try again
                </button>
            </div>
        );
    }

    const church = isRecord(data?.church) ? data?.church : null;
    const churchName = typeof church?.name === 'string' ? church.name : 'Your church';
    const report = data?.report ?? null;
    const stats = report
        ? [
              { label: 'Members', value: report.members },
              { label: 'Sermons', value: report.sermons },
              { label: 'Upcoming events', value: report.upcoming_events },
              { label: 'Giving this month', value: report.giving_this_month },
          ].filter((item): item is { label: string; value: number } => typeof item.value === 'number')
        : [];
    const categories = Object.entries(report?.giving_by_category ?? {}).filter(([, value]) => typeof value === 'number');

    if (!report || stats.length === 0) {
        return (
            <EmptyState
                title="No report figures yet"
                description={`${churchName} has no report figures available from the API at this time.`}
            />
        );
    }

    return (
        <section className="space-y-6" aria-label="Church report">
            <div className="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p className="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Live report</p>
                    <h2 className="mt-2 font-display text-3xl text-navy">{churchName}</h2>
                </div>
                <p className="text-xs text-ink/50">Figures come directly from the API.</p>
            </div>

            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {stats.map((stat) => (
                    <article key={stat.label} className="rounded-[2px] border border-navy/10 bg-white p-5 folio-shadow">
                        <p className="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink/50">{stat.label}</p>
                        <p className="mt-3 font-display text-4xl text-navy">{formatNumber(stat.value)}</p>
                    </article>
                ))}
            </div>

            {categories.length > 0 && (
                <div className="rounded-[2px] border border-navy/10 bg-white p-5 folio-shadow">
                    <h3 className="font-display text-2xl text-navy">Giving by category</h3>
                    <ul className="mt-4 divide-y divide-navy/5">
                        {categories.map(([category, value]) => (
                            <li key={category} className="flex items-center justify-between gap-4 py-3 text-sm">
                                <span className="capitalize text-ink/70">{category}</span>
                                <span className="font-semibold text-navy">{formatNumber(value)}</span>
                            </li>
                        ))}
                    </ul>
                </div>
            )}
        </section>
    );
}
