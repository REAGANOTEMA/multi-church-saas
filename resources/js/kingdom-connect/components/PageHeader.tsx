import type { ReactNode } from 'react';

interface PageHeaderProps {
    eyebrow: string;
    title: string;
    description?: string;
    actions?: ReactNode;
    children?: ReactNode;
}

export function PageHeader({ eyebrow, title, description, actions, children }: PageHeaderProps) {
    return (
        <header className="animate-rise">
            <div className="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div className="max-w-2xl">
                    <p className="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">{eyebrow}</p>
                    <h1 className="mt-3 font-display text-4xl leading-[1.1] text-navy sm:text-5xl">{title}</h1>
                    {description && <p className="mt-4 text-sm leading-7 text-ink/65 sm:text-base">{description}</p>}
                </div>
                {actions && <div className="flex flex-wrap items-center gap-3">{actions}</div>}
            </div>
            {children}
        </header>
    );
}
