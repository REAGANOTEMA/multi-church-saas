import { useState } from 'react';
import type { FormEvent } from 'react';
import { Link } from 'react-router-dom';
import { ApiError, apiRequest } from '../api';
import { useAuth } from '../auth';
import { EmptyState } from '../components/EmptyState';
import { PageHeader } from '../components/PageHeader';
import { Pagination } from '../components/Pagination';
import { StatusNotice } from '../components/StatusNotice';
import { useCollection } from '../hooks/useCollection';
import type { PaginatedResponse, PrayerRequestRecord, TestimonyRecord } from '../types';

function messageOf(error: unknown): string {
    if (error instanceof ApiError) return error.message;
    if (error instanceof Error) return error.message;
    return 'The request could not be completed.';
}

function formatDate(value: unknown): string {
    if (typeof value !== 'string') return '—';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '—';
    return new Intl.DateTimeFormat(undefined, { dateStyle: 'medium' }).format(date);
}

export function Prayer() {
    const { token } = useAuth();
    const [page, setPage] = useState(1);
    const [testimonyPage, setTestimonyPage] = useState(1);
    const [title, setTitle] = useState('');
    const [body, setBody] = useState('');
    const [isPublic, setIsPublic] = useState(false);
    const [followUp, setFollowUp] = useState(false);
    const [testimonyTitle, setTestimonyTitle] = useState('');
    const [testimonyBody, setTestimonyBody] = useState('');
    const [scripture, setScripture] = useState('');
    const [publicTestimony, setPublicTestimony] = useState(false);
    const [busy, setBusy] = useState(false);
    const [notice, setNotice] = useState<{ tone: 'success' | 'error' | 'info'; text: string } | null>(null);
    const requests = useCollection<PrayerRequestRecord>('/prayer-requests', {
        page,
        enabled: Boolean(token),
    });
    const testimonies = useCollection<TestimonyRecord>('/testimonies', {
        page: testimonyPage,
        enabled: Boolean(token),
    });

    const runMutation = async (
        action: () => Promise<unknown>,
        success: string,
        after?: () => void,
    ): Promise<void> => {
        setBusy(true);
        setNotice(null);
        try {
            await action();
            setNotice({ tone: 'success', text: success });
            after?.();
        } catch (error) {
            setNotice({ tone: 'error', text: messageOf(error) });
        } finally {
            setBusy(false);
        }
    };

    const submitRequest = (event: FormEvent<HTMLFormElement>): void => {
        event.preventDefault();
        if (title.trim() === '' || body.trim() === '') return;
        void runMutation(
            () =>
                apiRequest('/prayer-requests', {
                    method: 'POST',
                    body: {
                        title: title.trim(),
                        body: body.trim(),
                        is_public: isPublic,
                        pastoral_follow_up: followUp,
                    },
                }),
            isPublic ? 'Prayer request shared with the church.' : 'Private prayer request submitted.',
            () => {
                setTitle('');
                setBody('');
                setIsPublic(false);
                setFollowUp(false);
                requests.reload();
            },
        );
    };

    const participate = (request: PrayerRequestRecord): void => {
        void runMutation(
            () =>
                apiRequest(`/prayer-requests/${request.id}/participate`, {
                    method: 'POST',
                    body: {},
                }),
            request.participating ? 'Prayer participation removed.' : 'Marked as prayed.',
            requests.reload,
        );
    };

    const submitTestimony = (event: FormEvent<HTMLFormElement>): void => {
        event.preventDefault();
        if (testimonyTitle.trim() === '' || testimonyBody.trim() === '') return;
        void runMutation(
            () =>
                apiRequest('/testimonies', {
                    method: 'POST',
                    body: {
                        title: testimonyTitle.trim(),
                        body: testimonyBody.trim(),
                        scripture_reference: scripture.trim() || undefined,
                        is_public: publicTestimony,
                    },
                }),
            'Testimony submitted for moderation.',
            () => {
                setTestimonyTitle('');
                setTestimonyBody('');
                setScripture('');
                setPublicTestimony(false);
            },
        );
    };

    if (!token) {
        return (
            <div className="space-y-8">
                <PageHeader
                    eyebrow="Pastoral care"
                    title="Prayer"
                    description="Prayer requests and testimonies are connected to the church API and require sign in."
                />
                <EmptyState
                    title="Sign in for prayer"
                    description="Use your church account to share requests and join in prayer."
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

    const rows = requests.data?.data ?? [];
    const testimonyRows = testimonies.data?.data ?? [];

    return (
        <div className="space-y-8">
            <PageHeader
                eyebrow="Pastoral care"
                title="Prayer"
                description="Requests, participation, and testimonies are stored in your church database. Private requests are visible only to their owner and authorised pastoral staff."
            />

            {notice && <StatusNotice tone={notice.tone}>{notice.text}</StatusNotice>}

            <form onSubmit={submitRequest} className="rounded-[2px] border border-navy/10 bg-white p-5 folio-shadow">
                <h2 className="font-display text-2xl text-navy">Share a request</h2>
                <div className="mt-4 grid gap-3 sm:grid-cols-2">
                    <label>
                        <span className="block text-xs font-semibold text-navy">Title</span>
                        <input
                            value={title}
                            onChange={(event) => setTitle(event.target.value)}
                            maxLength={191}
                            required
                            className="mt-2 block w-full rounded-[2px] border border-navy/15 px-3.5 py-2.5 text-sm"
                        />
                    </label>
                    <label className="flex items-end gap-5 pb-2.5 text-sm text-ink/75">
                        <span className="flex items-center gap-2">
                            <input
                                type="checkbox"
                                checked={isPublic}
                                onChange={(event) => setIsPublic(event.target.checked)}
                            />
                            Share publicly
                        </span>
                        <span className="flex items-center gap-2">
                            <input
                                type="checkbox"
                                checked={followUp}
                                onChange={(event) => setFollowUp(event.target.checked)}
                            />
                            Pastoral follow-up
                        </span>
                    </label>
                </div>
                <label className="mt-4 block">
                    <span className="block text-xs font-semibold text-navy">Request</span>
                    <textarea
                        value={body}
                        onChange={(event) => setBody(event.target.value)}
                        rows={4}
                        required
                        maxLength={20000}
                        className="mt-2 block w-full rounded-[2px] border border-navy/15 px-3.5 py-2.5 text-sm"
                    />
                </label>
                <button
                    type="submit"
                    disabled={busy || title.trim() === '' || body.trim() === ''}
                    className="mt-4 rounded-[2px] bg-navy px-5 py-2.5 text-sm font-semibold text-ivory hover:bg-navy-soft disabled:opacity-40"
                >
                    Submit request
                </button>
            </form>

            {requests.loading && (
                <div className="rounded-[2px] border border-navy/10 bg-white px-6 py-10 text-center text-sm text-ink/55">
                    Loading prayer requests…
                </div>
            )}
            {!requests.loading && requests.error && (
                <StatusNotice tone="error">
                    {requests.error.message}
                    <button type="button" onClick={requests.reload} className="ml-2 font-semibold underline">
                        Try again
                    </button>
                </StatusNotice>
            )}
            {!requests.loading && !requests.error && rows.length === 0 && (
                <EmptyState
                    title="No prayer requests"
                    description="No visible requests are available from the API at this time."
                />
            )}

            <div className="space-y-4">
                {rows.map((request) => (
                    <article key={request.id} className="rounded-[2px] border border-navy/10 bg-white p-5 folio-shadow">
                        <div className="flex flex-wrap items-center justify-between gap-3">
                            <h3 className="font-display text-2xl text-navy">{request.title ?? 'Prayer request'}</h3>
                            <p className="text-xs text-ink/45">{formatDate(request.created_at)}</p>
                        </div>
                        <p className="mt-2 text-xs font-semibold uppercase tracking-[0.12em] text-gold">
                            {request.author?.name ?? 'Member'} · {request.is_public ? 'Public' : 'Private'}
                            {request.pastoral_follow_up ? ' · Pastoral follow-up' : ''}
                        </p>
                        <p className="mt-3 whitespace-pre-wrap text-sm leading-7 text-ink/75">{request.body}</p>
                        {request.response && (
                            <p className="mt-3 rounded-[2px] border-l-2 border-emerald bg-emerald/5 px-4 py-3 text-sm text-ink/70">
                                {request.response}
                            </p>
                        )}
                        <div className="mt-4 flex flex-wrap items-center gap-3 border-t border-navy/5 pt-4">
                            <button
                                type="button"
                                onClick={() => participate(request)}
                                disabled={busy || request.status === 'closed'}
                                className={`rounded-full border px-4 py-2 text-xs font-semibold disabled:opacity-40 ${
                                    request.participating
                                        ? 'border-emerald bg-emerald/10 text-emerald'
                                        : 'border-navy/15 text-navy/70 hover:border-gold'
                                }`}
                            >
                                {request.participating ? 'Prayed' : 'Pray with them'} ·{' '}
                                {request.participant_count ?? 0}
                            </button>
                            <span className="text-xs capitalize text-ink/50">{request.status ?? 'open'}</span>
                        </div>
                    </article>
                ))}
            </div>

            {requests.data && (
                <div className="rounded-[2px] border border-navy/10 bg-white px-5 pb-5 folio-shadow">
                    <Pagination data={requests.data} onPageChange={setPage} />
                </div>
            )}

            <section className="space-y-5 border-t border-navy/10 pt-8">
                <div>
                    <p className="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold">Testimonies</p>
                    <h2 className="mt-2 font-display text-3xl text-navy">What God has done</h2>
                    <p className="mt-2 text-sm text-ink/60">
                        Approved public testimonies are shown here. New submissions await moderation.
                    </p>
                </div>

                <form onSubmit={submitTestimony} className="rounded-[2px] border border-navy/10 bg-white p-5 folio-shadow">
                    <div className="grid gap-3 sm:grid-cols-2">
                        <label>
                            <span className="block text-xs font-semibold text-navy">Title</span>
                            <input
                                value={testimonyTitle}
                                onChange={(event) => setTestimonyTitle(event.target.value)}
                                maxLength={191}
                                required
                                className="mt-2 block w-full rounded-[2px] border border-navy/15 px-3.5 py-2.5 text-sm"
                            />
                        </label>
                        <label>
                            <span className="block text-xs font-semibold text-navy">Scripture (optional)</span>
                            <input
                                value={scripture}
                                onChange={(event) => setScripture(event.target.value)}
                                maxLength={255}
                                className="mt-2 block w-full rounded-[2px] border border-navy/15 px-3.5 py-2.5 text-sm"
                            />
                        </label>
                    </div>
                    <label className="mt-4 block">
                        <span className="block text-xs font-semibold text-navy">Testimony</span>
                        <textarea
                            value={testimonyBody}
                            onChange={(event) => setTestimonyBody(event.target.value)}
                            rows={4}
                            required
                            maxLength={20000}
                            className="mt-2 block w-full rounded-[2px] border border-navy/15 px-3.5 py-2.5 text-sm"
                        />
                    </label>
                    <label className="mt-3 flex items-center gap-2 text-sm text-ink/75">
                        <input
                            type="checkbox"
                            checked={publicTestimony}
                            onChange={(event) => setPublicTestimony(event.target.checked)}
                        />
                        Request public sharing after approval
                    </label>
                    <button
                        type="submit"
                        disabled={busy || testimonyTitle.trim() === '' || testimonyBody.trim() === ''}
                        className="mt-4 rounded-[2px] bg-navy px-5 py-2.5 text-sm font-semibold text-ivory hover:bg-navy-soft disabled:opacity-40"
                    >
                        Submit testimony
                    </button>
                </form>

                {testimonies.loading && <p className="text-sm text-ink/55">Loading testimonies…</p>}
                {!testimonies.loading && testimonies.error && (
                    <StatusNotice tone="error">{testimonies.error.message}</StatusNotice>
                )}
                {!testimonies.loading && !testimonies.error && testimonyRows.length === 0 && (
                    <EmptyState
                        compact
                        title="No approved testimonies"
                        description="Approved public testimonies will appear here when available."
                    />
                )}
                <div className="grid gap-4 lg:grid-cols-2">
                    {testimonyRows.map((testimony) => (
                        <article
                            key={testimony.id}
                            className="rounded-[2px] border border-navy/10 bg-parchment/25 p-5 folio-shadow"
                        >
                            <h3 className="font-display text-xl text-navy">{testimony.title ?? 'Testimony'}</h3>
                            {testimony.scripture_reference && (
                                <p className="mt-2 text-xs font-semibold uppercase tracking-[0.12em] text-emerald">
                                    {testimony.scripture_reference}
                                </p>
                            )}
                            <p className="mt-3 whitespace-pre-wrap text-sm leading-7 text-ink/70">{testimony.body}</p>
                            <p className="mt-4 text-xs text-ink/45">
                                {testimony.author?.name ?? 'Member'} · {formatDate(testimony.approved_at)}
                            </p>
                        </article>
                    ))}
                </div>
                {testimonies.data && (
                    <div className="rounded-[2px] border border-navy/10 bg-white px-5 pb-5 folio-shadow">
                        <Pagination data={testimonies.data} onPageChange={setTestimonyPage} />
                    </div>
                )}
            </section>
        </div>
    );
}
