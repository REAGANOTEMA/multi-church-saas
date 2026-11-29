import { useState } from 'react';
import type { FormEvent, ReactNode } from 'react';
import { Link } from 'react-router-dom';
import { ApiError, apiRequest } from '../api';
import { useAuth } from '../auth';
import { EmptyState } from '../components/EmptyState';
import { PageHeader } from '../components/PageHeader';
import { Pagination } from '../components/Pagination';
import { StatusNotice } from '../components/StatusNotice';
import { useCollection } from '../hooks/useCollection';
import type { FellowshipComment, FellowshipPost, PaginatedResponse } from '../types';

const kinds = ['encouragement', 'prayer', 'question', 'testimony', 'devotion', 'announcement'] as const;
const reactionKinds = ['amen', 'pray', 'love', 'praise', 'thanks', 'encourage'] as const;
const reportReasons = ['inappropriate', 'misinformation', 'spam', 'harassment', 'other'] as const;

interface ThreadState {
    comments: FellowshipComment[];
    loading: boolean;
    error: string | null;
}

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

function authorName(author: FellowshipPost['author']): string {
    return author?.name ?? 'Member';
}

export function Fellowship() {
    const { token } = useAuth();
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [term, setTerm] = useState('');
    const [kind, setKind] = useState('');
    const [body, setBody] = useState('');
    const [title, setTitle] = useState('');
    const [scripture, setScripture] = useState('');
    const [postKind, setPostKind] = useState<(typeof kinds)[number]>('encouragement');
    const [busy, setBusy] = useState(false);
    const [notice, setNotice] = useState<{ tone: 'success' | 'error' | 'info'; text: string } | null>(null);
    const [threads, setThreads] = useState<Record<string, ThreadState>>({});
    const [commentBody, setCommentBody] = useState<Record<string, string>>({});
    const [replyTo, setReplyTo] = useState<Record<string, string | null>>({});
    const [reportReason, setReportReason] = useState<Record<string, string>>({});
    const records = useCollection<FellowshipPost>('/fellowship/posts', {
        page,
        search,
        enabled: Boolean(token),
    });

    const posts = records.data?.data ?? [];

    const loadThread = async (postId: string | number): Promise<void> => {
        const key = String(postId);
        setThreads((current) => ({ ...current, [key]: { comments: [], loading: true, error: null } }));
        try {
            const result = await apiRequest<{ comments: FellowshipComment[] }>(`/fellowship/posts/${postId}`);
            setThreads((current) => ({
                ...current,
                [key]: { comments: result.comments ?? [], loading: false, error: null },
            }));
        } catch (error) {
            setThreads((current) => ({
                ...current,
                [key]: { comments: [], loading: false, error: messageOf(error) },
            }));
        }
    };

    const toggleThread = (postId: string | number): void => {
        const key = String(postId);
        if (threads[key]) {
            setThreads((current) => {
                const next = { ...current };
                delete next[key];
                return next;
            });
            return;
        }
        void loadThread(postId);
    };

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

    const publishPost = (event: FormEvent<HTMLFormElement>): void => {
        event.preventDefault();
        if (body.trim() === '') return;
        void runMutation(
            () =>
                apiRequest('/fellowship/posts', {
                    method: 'POST',
                    body: {
                        kind: postKind,
                        title: title.trim() || undefined,
                        body: body.trim(),
                        scripture_reference: scripture.trim() || undefined,
                    },
                }),
            'Post published.',
            () => {
                setBody('');
                setTitle('');
                setScripture('');
                records.reload();
            },
        );
    };

    const react = (post: FellowshipPost, reaction: (typeof reactionKinds)[number]): void => {
        void runMutation(
            () =>
                apiRequest(`/fellowship/posts/${post.id}/reactions`, {
                    method: 'POST',
                    body: { reaction },
                }),
            'Reaction updated.',
            records.reload,
        );
    };

    const bookmark = (post: FellowshipPost): void => {
        void runMutation(
            () =>
                apiRequest(`/fellowship/posts/${post.id}/bookmarks`, {
                    method: 'POST',
                    body: {},
                }),
            post.bookmarked ? 'Bookmark removed.' : 'Post saved.',
            records.reload,
        );
    };

    const addComment = (event: FormEvent<HTMLFormElement>, post: FellowshipPost): void => {
        event.preventDefault();
        const text = (commentBody[String(post.id)] ?? '').trim();
        if (text === '') return;
        const parentRaw = replyTo[String(post.id)];
        void runMutation(
            () =>
                apiRequest(`/fellowship/posts/${post.id}/comments`, {
                    method: 'POST',
                    body: {
                        body: text,
                        parent_id: parentRaw ? Number(parentRaw) : undefined,
                    },
                }),
            'Comment added.',
            () => {
                setCommentBody((current) => ({ ...current, [String(post.id)]: '' }));
                setReplyTo((current) => ({ ...current, [String(post.id)]: null }));
                void loadThread(post.id);
            },
        );
    };

    const removeComment = (post: FellowshipPost, commentId: string | number): void => {
        void runMutation(
            () =>
                apiRequest(`/fellowship/posts/${post.id}/comments/${commentId}`, {
                    method: 'DELETE',
                }),
            'Comment removed.',
            () => void loadThread(post.id),
        );
    };

    const reportPost = (post: FellowshipPost): void => {
        const reason = reportReason[String(post.id)] ?? 'inappropriate';
        void runMutation(
            () =>
                apiRequest('/fellowship/reports', {
                    method: 'POST',
                    body: { post_id: post.id, reason },
                }),
            'Report submitted for review.',
        );
    };

    const renderComments = (comments: FellowshipComment[], post: FellowshipPost, depth = 0): ReactNode => {
        return comments.map((comment) => (
            <article
                key={`${comment.id}-${depth}`}
                className={`rounded-[2px] border border-navy/10 bg-parchment/25 px-4 py-3 ${depth > 0 ? 'ml-5 mt-3' : 'mt-3'}`}
            >
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <p className="text-xs font-semibold text-navy">{authorName(comment.author)}</p>
                    <p className="text-[11px] text-ink/45">{formatDate(comment.created_at)}</p>
                </div>
                <p className="mt-2 whitespace-pre-wrap text-sm leading-6 text-ink/75">{comment.body}</p>
                <div className="mt-3 flex flex-wrap gap-3 text-xs font-semibold text-navy/70">
                    <button
                        type="button"
                        onClick={() =>
                            setReplyTo((current) => ({ ...current, [String(post.id)]: String(comment.id) }))
                        }
                        className="underline decoration-gold underline-offset-4"
                    >
                        Reply
                    </button>
                    {comment.is_owner && (
                        <button
                            type="button"
                            onClick={() => removeComment(post, comment.id)}
                            disabled={busy}
                            className="text-crimson underline underline-offset-4 disabled:opacity-40"
                        >
                            Remove
                        </button>
                    )}
                </div>
                {comment.replies && comment.replies.length > 0 && renderComments(comment.replies, post, depth + 1)}
            </article>
        ));
    };

    if (!token) {
        return (
            <div className="space-y-8">
                <PageHeader
                    eyebrow="Life together"
                    title="Fellowship"
                    description="Posts, comments, reactions, and reports are connected to the church API and require sign in."
                />
                <EmptyState
                    title="Sign in to join fellowship"
                    description="Use your church account to read and share live fellowship posts."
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

    return (
        <div className="space-y-8">
            <PageHeader
                eyebrow="Life together"
                title="Fellowship"
                description="Posts, comments, reactions, and reports are written to your church database. Acts 2:42 reminds us that shared life belongs at the centre of church."
            />

            {notice && <StatusNotice tone={notice.tone}>{notice.text}</StatusNotice>}

            <form onSubmit={publishPost} className="rounded-[2px] border border-navy/10 bg-white p-5 folio-shadow">
                <div className="flex flex-wrap items-end gap-3">
                    <label className="min-w-[12rem] flex-1">
                        <span className="block text-xs font-semibold text-navy">Kind</span>
                        <select
                            value={postKind}
                            onChange={(event) => setPostKind(event.target.value as (typeof kinds)[number])}
                            className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm capitalize text-ink"
                        >
                            {kinds.map((kind) => (
                                <option key={kind} value={kind}>
                                    {kind}
                                </option>
                            ))}
                        </select>
                    </label>
                    <label className="min-w-[14rem] flex-1">
                        <span className="block text-xs font-semibold text-navy">Title (optional)</span>
                        <input
                            value={title}
                            onChange={(event) => setTitle(event.target.value)}
                            maxLength={191}
                            className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm"
                        />
                    </label>
                    <label className="min-w-[12rem] flex-1">
                        <span className="block text-xs font-semibold text-navy">Scripture (optional)</span>
                        <input
                            value={scripture}
                            onChange={(event) => setScripture(event.target.value)}
                            maxLength={255}
                            placeholder="e.g. Colossians 3:17"
                            className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm"
                        />
                    </label>
                </div>
                <label className="mt-4 block">
                    <span className="block text-xs font-semibold text-navy">Message</span>
                    <textarea
                        value={body}
                        onChange={(event) => setBody(event.target.value)}
                        rows={4}
                        maxLength={20000}
                        required
                        className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm"
                    />
                </label>
                <button
                    type="submit"
                    disabled={busy || body.trim() === ''}
                    className="mt-4 rounded-[2px] bg-navy px-5 py-2.5 text-sm font-semibold text-ivory transition-colors hover:bg-navy-soft disabled:opacity-40"
                >
                    Publish post
                </button>
            </form>

            <form
                className="flex flex-wrap items-end gap-3"
                onSubmit={(event) => {
                    event.preventDefault();
                    setPage(1);
                    setSearch(term);
                }}
            >
                <label className="min-w-[16rem] flex-1">
                    <span className="block text-xs font-semibold text-navy">Search fellowship</span>
                    <input
                        type="search"
                        value={term}
                        onChange={(event) => setTerm(event.target.value)}
                        className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm"
                    />
                </label>
                <label>
                    <span className="block text-xs font-semibold text-navy">Filter</span>
                    <select
                        value={kind}
                        onChange={(event) => {
                            setKind(event.target.value);
                            setPage(1);
                        }}
                        className="mt-2 block rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm capitalize"
                    >
                        <option value="">All kinds</option>
                        {kinds.map((value) => (
                            <option key={value} value={value}>
                                {value}
                            </option>
                        ))}
                    </select>
                </label>
                <button
                    type="submit"
                    className="rounded-[2px] border border-navy/20 bg-white px-4 py-2.5 text-sm font-semibold text-navy hover:border-gold"
                >
                    Apply
                </button>
            </form>

            {records.loading && (
                <div className="rounded-[2px] border border-navy/10 bg-white px-6 py-10 text-center text-sm text-ink/55">
                    Loading fellowship…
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

            {!records.loading && !records.error && posts.length === 0 && (
                <EmptyState
                    title="No fellowship posts"
                    description="No published posts match this view. Publish the first post above or change the filter."
                />
            )}

            <div className="space-y-5">
                {posts.map((post) => {
                    const thread = threads[String(post.id)];
                    return (
                        <article
                            key={post.id}
                            className="rounded-[2px] border border-navy/10 bg-white p-5 folio-shadow"
                        >
                            <div className="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p className="text-[11px] font-semibold uppercase tracking-[0.16em] text-gold">
                                        {post.kind ?? post.type ?? 'post'}
                                    </p>
                                    <p className="mt-1 text-sm font-semibold text-navy">{authorName(post.author)}</p>
                                </div>
                                <p className="text-xs text-ink/45">{formatDate(post.published_at ?? post.created_at)}</p>
                            </div>
                            {post.title && <h2 className="mt-4 font-display text-2xl text-navy">{post.title}</h2>}
                            {post.scripture_reference && (
                                <p className="mt-3 text-xs font-semibold uppercase tracking-[0.12em] text-emerald">
                                    {post.scripture_reference}
                                </p>
                            )}
                            <p className="mt-3 whitespace-pre-wrap text-sm leading-7 text-ink/75">{post.body}</p>

                            <div className="mt-5 flex flex-wrap items-center gap-2 border-t border-navy/5 pt-4">
                                {reactionKinds.map((reaction) => (
                                    <button
                                        key={reaction}
                                        type="button"
                                        onClick={() => react(post, reaction)}
                                        disabled={busy}
                                        aria-pressed={post.viewer_reaction === reaction}
                                        className={`rounded-full border px-3 py-1.5 text-xs font-semibold transition-colors disabled:opacity-40 ${
                                            post.viewer_reaction === reaction
                                                ? 'border-gold bg-gold/10 text-navy'
                                                : 'border-navy/15 text-navy/70 hover:border-gold'
                                        }`}
                                    >
                                        {reaction} · {post.reactions?.[reaction] ?? 0}
                                    </button>
                                ))}
                                <button
                                    type="button"
                                    onClick={() => bookmark(post)}
                                    disabled={busy}
                                    className="rounded-full border border-navy/15 px-3 py-1.5 text-xs font-semibold text-navy/70 hover:border-gold disabled:opacity-40"
                                >
                                    {post.bookmarked ? 'Saved' : 'Save'}
                                </button>
                                <button
                                    type="button"
                                    onClick={() => toggleThread(post.id)}
                                    className="rounded-full border border-navy/15 px-3 py-1.5 text-xs font-semibold text-navy/70 hover:border-gold"
                                >
                                    {thread ? 'Hide comments' : `Comments · ${post.comment_count ?? 0}`}
                                </button>
                            </div>

                            {thread && (
                                <div className="mt-5 rounded-[2px] border border-navy/10 bg-parchment/20 p-4">
                                    {thread.loading && <p className="text-sm text-ink/55">Loading comments…</p>}
                                    {thread.error && <StatusNotice tone="error">{thread.error}</StatusNotice>}
                                    {!thread.loading &&
                                        !thread.error &&
                                        thread.comments.length === 0 && (
                                            <p className="text-sm text-ink/55">No comments yet.</p>
                                        )}
                                    {!thread.loading && renderComments(thread.comments, post)}

                                    <form onSubmit={(event) => addComment(event, post)} className="mt-5 space-y-3">
                                        {replyTo[String(post.id)] && (
                                            <p className="text-xs text-navy/70">
                                                Replying to comment {replyTo[String(post.id)]}.{' '}
                                                <button
                                                    type="button"
                                                    onClick={() =>
                                                        setReplyTo((current) => ({
                                                            ...current,
                                                            [String(post.id)]: null,
                                                        }))
                                                    }
                                                    className="font-semibold underline decoration-gold"
                                                >
                                                    Cancel
                                                </button>
                                            </p>
                                        )}
                                        <textarea
                                            value={commentBody[String(post.id)] ?? ''}
                                            onChange={(event) =>
                                                setCommentBody((current) => ({
                                                    ...current,
                                                    [String(post.id)]: event.target.value,
                                                }))
                                            }
                                            rows={3}
                                            required
                                            className="block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm"
                                            placeholder="Add a grace-filled comment"
                                        />
                                        <button
                                            type="submit"
                                            disabled={busy}
                                            className="rounded-[2px] bg-navy px-4 py-2 text-xs font-semibold text-ivory disabled:opacity-40"
                                        >
                                            Add comment
                                        </button>
                                    </form>

                                    <div className="mt-5 flex flex-wrap items-end gap-3 border-t border-navy/10 pt-4">
                                        <label>
                                            <span className="block text-xs font-semibold text-navy">Report reason</span>
                                            <select
                                                value={reportReason[String(post.id)] ?? 'inappropriate'}
                                                onChange={(event) =>
                                                    setReportReason((current) => ({
                                                        ...current,
                                                        [String(post.id)]: event.target.value,
                                                    }))
                                                }
                                                className="mt-2 block rounded-[2px] border border-navy/15 bg-white px-3 py-2 text-xs capitalize"
                                            >
                                                {reportReasons.map((value) => (
                                                    <option key={value} value={value}>
                                                        {value}
                                                    </option>
                                                ))}
                                            </select>
                                        </label>
                                        <button
                                            type="button"
                                            onClick={() => reportPost(post)}
                                            disabled={busy}
                                            className="rounded-[2px] border border-crimson/30 px-3 py-2 text-xs font-semibold text-crimson disabled:opacity-40"
                                        >
                                            Report post
                                        </button>
                                    </div>
                                </div>
                            )}
                        </article>
                    );
                })}
            </div>

            {records.data && <Pagination data={records.data} onPageChange={setPage} />}
        </div>
    );
}
