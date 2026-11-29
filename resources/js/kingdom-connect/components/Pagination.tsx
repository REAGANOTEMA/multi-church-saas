import type { PaginatedResponse } from '../types';

interface PaginationProps<T> {
    data: PaginatedResponse<T>;
    onPageChange: (page: number) => void;
}

function pageFromUrl(url: string | null | undefined): number | null {
    if (!url) return null;
    try {
        const value = new URL(url, window.location.origin).searchParams.get('page');
        return value ? Number(value) : null;
    } catch {
        return null;
    }
}

export function Pagination<T>({ data, onPageChange }: PaginationProps<T>) {
    const { meta, links } = data;
    const previous = pageFromUrl(links.prev) ?? (meta.current_page > 1 ? meta.current_page - 1 : null);
    const next = pageFromUrl(links.next) ?? (meta.current_page < meta.last_page ? meta.current_page + 1 : null);

    if (meta.last_page <= 1) return null;

    return (
        <div className="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-navy/10 pt-5">
            <p className="text-xs text-ink/55">
                Page {meta.current_page} of {meta.last_page} · {meta.total} record{meta.total === 1 ? '' : 's'}
            </p>
            <div className="flex gap-2">
                <button
                    type="button"
                    className="rounded-[2px] border border-navy/20 bg-white px-3 py-2 text-xs font-semibold text-navy transition-colors hover:border-gold disabled:cursor-not-allowed disabled:opacity-40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                    disabled={previous === null}
                    onClick={() => previous !== null && onPageChange(previous)}
                >
                    Previous
                </button>
                <button
                    type="button"
                    className="rounded-[2px] border border-navy/20 bg-white px-3 py-2 text-xs font-semibold text-navy transition-colors hover:border-gold disabled:cursor-not-allowed disabled:opacity-40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold"
                    disabled={next === null}
                    onClick={() => next !== null && onPageChange(next)}
                >
                    Next
                </button>
            </div>
        </div>
    );
}
