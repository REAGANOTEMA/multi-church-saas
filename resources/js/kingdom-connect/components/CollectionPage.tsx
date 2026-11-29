import { useState } from 'react';
import type { ReactNode } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../auth';
import { useCollection } from '../hooks/useCollection';
import { EmptyState } from './EmptyState';
import { PageHeader } from './PageHeader';
import { Pagination } from './Pagination';
import { StatusNotice } from './StatusNotice';

export interface CollectionColumn<T> {
    key: string;
    label: string;
    render?: (row: T) => ReactNode;
}

interface CollectionPageProps<T> {
    path: string;
    eyebrow: string;
    title: string;
    description: string;
    columns: readonly CollectionColumn<T>[];
    emptyTitle: string;
    emptyDescription: string;
    unavailableDescription?: string;
    searchPlaceholder?: string;
    actions?: ReactNode;
}

const datePattern = /^\d{4}-\d{2}-\d{2}/;

export function displayValue(value: unknown): string {
    if (value === null || value === undefined || value === '') return '—';
    if (typeof value === 'boolean') return value ? 'Yes' : 'No';
    if (typeof value === 'number') return new Intl.NumberFormat(undefined, { maximumFractionDigits: 2 }).format(value);
    if (typeof value === 'string') {
        if (datePattern.test(value)) {
            const date = new Date(value);
            if (!Number.isNaN(date.getTime())) {
                return new Intl.DateTimeFormat(undefined, { dateStyle: 'medium' }).format(date);
            }
        }
        return value;
    }
    if (Array.isArray(value)) return value.map(displayValue).join(', ');
    if (typeof value === 'object') {
        const record = value as Record<string, unknown>;
        const candidate = record.name ?? record.title ?? record.full_name ?? record.email;
        if (candidate !== undefined) return displayValue(candidate);
    }
    return '—';
}

export function CollectionPage<T extends object>({
    path,
    eyebrow,
    title,
    description,
    columns,
    emptyTitle,
    emptyDescription,
    unavailableDescription = 'This workspace does not expose an API endpoint for this view yet. No records are shown until one is available.',
    searchPlaceholder = 'Search records',
    actions,
}: CollectionPageProps<T>) {
    const { token } = useAuth();
    const [page, setPage] = useState(1);
    const [term, setTerm] = useState('');
    const [search, setSearch] = useState('');
    const { data, loading, error, reload } = useCollection<T>(path, { page, search, enabled: Boolean(token) });

    const unavailable = error !== null && [404, 405, 501].includes(error.status);
    const rows = data?.data ?? [];

    return (
        <div className="space-y-8">
            <PageHeader eyebrow={eyebrow} title={title} description={description} actions={actions} />

            {!token ? (
                <EmptyState
                    title="Sign in to view records"
                    description="This workspace uses its API for live records. Sign in with a Bearer token to continue."
                    action={
                        <Link
                            to="/app/login"
                            className="rounded-[2px] bg-navy px-5 py-2.5 text-sm font-semibold text-ivory transition-colors hover:bg-navy-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        >
                            Go to sign in
                        </Link>
                    }
                />
            ) : (
                <>
                    <form
                        className="flex flex-wrap items-end gap-3"
                        onSubmit={(event) => {
                            event.preventDefault();
                            setPage(1);
                            setSearch(term);
                        }}
                    >
                        <label className="min-w-[16rem] flex-1">
                            <span className="block text-xs font-semibold text-navy">{searchPlaceholder}</span>
                            <input
                                type="search"
                                value={term}
                                onChange={(event) => setTerm(event.target.value)}
                                placeholder={searchPlaceholder}
                                className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                            />
                        </label>
                        <button
                            type="submit"
                            className="rounded-[2px] border border-navy/20 bg-white px-4 py-2.5 text-sm font-semibold text-navy transition-colors hover:border-gold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                        >
                            Search
                        </button>
                    </form>

                    {loading && (
                        <div className="rounded-[2px] border border-navy/10 bg-white px-6 py-10 text-center text-sm text-ink/55 folio-shadow" role="status">
                            Loading records…
                        </div>
                    )}

                    {!loading && unavailable && (
                        <EmptyState title="Nothing available here yet" description={unavailableDescription} />
                    )}

                    {!loading && error && !unavailable && (
                        <StatusNotice tone="error">
                            <p>{error.message}</p>
                            <button
                                type="button"
                                onClick={reload}
                                className="mt-2 font-semibold underline decoration-gold underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                            >
                                Try again
                            </button>
                        </StatusNotice>
                    )}

                    {!loading && !error && rows.length === 0 && (
                        <EmptyState title={emptyTitle} description={emptyDescription} />
                    )}

                    {!loading && !error && rows.length > 0 && (
                        <section className="overflow-hidden rounded-[2px] border border-navy/10 bg-white folio-shadow">
                            <div className="overflow-x-auto scrollbar-slim">
                                <table className="w-full min-w-[42rem] border-collapse text-left text-sm">
                                    <thead className="bg-parchment/45 text-[11px] uppercase tracking-[0.14em] text-ink/55">
                                        <tr>
                                            {columns.map((column) => (
                                                <th key={column.key} scope="col" className="border-b border-navy/10 px-4 py-3 font-semibold">
                                                    {column.label}
                                                </th>
                                            ))}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {rows.map((row, index) => (
                                            <tr key={index} className="border-b border-navy/5 last:border-0 hover:bg-parchment/25">
                                                {columns.map((column) => (
                                                    <td key={column.key} className="px-4 py-3 align-top text-ink/75">
                                                        {column.render
                                                            ? column.render(row)
                                                            : displayValue((row as Record<string, unknown>)[column.key])}
                                                    </td>
                                                ))}
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                            <div className="px-4 pb-4">
                                <Pagination data={data!} onPageChange={setPage} />
                            </div>
                        </section>
                    )}
                </>
            )}
        </div>
    );
}
