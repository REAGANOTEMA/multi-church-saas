import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ApiError, apiRequest } from '../api';
import { useAuth } from '../auth';
import { EmptyState } from '../components/EmptyState';
import { PageHeader } from '../components/PageHeader';
import { Pagination } from '../components/Pagination';
import { StatusNotice } from '../components/StatusNotice';
import { useCollection } from '../hooks/useCollection';
import type { NotificationRecord } from '../types';

function messageOf(error: unknown): string {
    if (error instanceof ApiError) return error.message;
    if (error instanceof Error) return error.message;
    return 'The request could not be completed.';
}

function formatDate(value: unknown): string {
    if (typeof value !== 'string') return '—';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '—';
    return new Intl.DateTimeFormat(undefined, { dateStyle: 'medium', timeStyle: 'short' }).format(date);
}

export function Notifications() {
    const { token } = useAuth();
    const [page, setPage] = useState(1);
    const [busy, setBusy] = useState(false);
    const [notice, setNotice] = useState<string | null>(null);
    const records = useCollection<NotificationRecord>('/notifications', { page, enabled: Boolean(token) });

    const mutate = async (path: string, method: string, success: string): Promise<void> => {
        setBusy(true);
        setNotice(null);
        try {
            const result = await apiRequest<{ message?: string }>(path, { method, body: {} });
            setNotice(result.message ?? success);
            records.reload();
        } catch (error) {
            setNotice(messageOf(error));
        } finally {
            setBusy(false);
        }
    };

    if (!token) {
        return (
            <div className="space-y-8">
                <PageHeader
                    eyebrow="Communication"
                    title="Notices"
                    description="Personal church notices are read live from the API after sign in."
                />
                <EmptyState
                    title="Sign in to view notices"
                    description="Your notices are private to your account."
                    action={
                        <Link
                            to="/app/login"
                            className="rounded-[2px] bg-navy px-5 py-2.5 text-sm font-semibold text-ivory hover:bg-navy-soft"
                        >
                            Go to sign in
                        </Link>
                    }
                />
            </div>
        );
    }

    const rows = records.data?.data ?? [];

    return (
        <div className="space-y-8">
            <PageHeader
                eyebrow="Communication"
                title="Notices"
                description="Notices belong to your account and are stored by your church. Sensitive messages are never cached by the offline service worker."
                actions={
                    <button
                        type="button"
                        disabled={busy}
                        onClick={() => void mutate('/notifications/read-all', 'POST', 'Notices marked as read.')}
                        className="rounded-[2px] border border-navy/20 bg-white px-4 py-2.5 text-sm font-semibold text-navy hover:border-gold disabled:opacity-40"
                    >
                        Mark all read
                    </button>
                }
            />

            {notice && <StatusNotice tone="info">{notice}</StatusNotice>}
            {records.loading && (
                <div className="rounded-[2px] border border-navy/10 bg-white px-6 py-10 text-center text-sm text-ink/55">
                    Loading notices…
                </div>
            )}
            {!records.loading && records.error && (
                <StatusNotice tone="error">
                    {records.error.message}
                    <button type="button" onClick={records.reload} className="ml-2 font-semibold underline">
                        Try again
                    </button>
                </StatusNotice>
            )}
            {!records.loading && !records.error && rows.length === 0 && (
                <EmptyState title="No notices" description="There are no notices available for your account." />
            )}

            <div className="space-y-3">
                {rows.map((record) => (
                    <article
                        key={record.id}
                        className={`rounded-[2px] border bg-white p-5 folio-shadow ${
                            record.read_at ? 'border-navy/10' : 'border-gold/40'
                        }`}
                    >
                        <div className="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p className="text-[11px] font-semibold uppercase tracking-[0.16em] text-gold">
                                    {record.type ?? 'notice'}
                                </p>
                                <h2 className="mt-2 font-display text-xl text-navy">{record.title ?? 'Notice'}</h2>
                            </div>
                            <p className="text-xs text-ink/45">{formatDate(record.created_at)}</p>
                        </div>
                        <p className="mt-3 whitespace-pre-wrap text-sm leading-7 text-ink/70">{record.body}</p>
                        {!record.read_at && (
                            <button
                                type="button"
                                disabled={busy}
                                onClick={() =>
                                    void mutate(
                                        `/notifications/${record.id}/read`,
                                        'PATCH',
                                        'Notice marked as read.',
                                    )
                                }
                                className="mt-4 rounded-[2px] border border-emerald/30 px-3 py-1.5 text-xs font-semibold text-emerald disabled:opacity-40"
                            >
                                Mark as read
                            </button>
                        )}
                    </article>
                ))}
            </div>

            {records.data && <Pagination data={records.data} onPageChange={setPage} />}
        </div>
    );
}
