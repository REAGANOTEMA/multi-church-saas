import type { ReactNode } from 'react';

interface EmptyStateProps {
    title: string;
    description: string;
    icon?: string;
    action?: ReactNode;
    compact?: boolean;
}

export function EmptyState({ title, description, icon, action, compact = false }: EmptyStateProps) {
    return (
        <div className={`rounded-[2px] border border-navy/10 bg-white text-center folio-shadow ${compact ? 'px-5 py-7' : 'px-6 py-12 sm:px-10'}`}>
            <span className="mx-auto grid size-12 place-items-center rounded-full border border-gold/35 bg-parchment/40 text-gold" aria-hidden="true">
                <svg viewBox="0 0 24 24" className="size-5" fill="none" stroke="currentColor" strokeWidth="1.5">
                    <path d={icon ?? 'M12 4v16M4 12h16'} strokeLinecap="round" />
                </svg>
            </span>
            <h2 className={`font-display text-navy ${compact ? 'mt-4 text-2xl' : 'mt-5 text-3xl'}`}>{title}</h2>
            <p className="mx-auto mt-3 max-w-lg text-sm leading-7 text-ink/60">{description}</p>
            {action && <div className="mt-6 flex flex-wrap justify-center gap-3">{action}</div>}
        </div>
    );
}
