interface BrandMarkProps {
    tone?: 'light' | 'dark';
    compact?: boolean;
}

export function BrandMark({ tone = 'dark', compact = false }: BrandMarkProps) {
    const isLight = tone === 'light';
    const titleClass = isLight ? 'text-ivory' : 'text-navy';
    const subClass = isLight ? 'text-gold-soft' : 'text-gold';

    return (
        <span className="flex items-center gap-3">
            <span className={`grid ${compact ? 'size-9' : 'size-11'} place-items-center rounded-[2px] border border-gold/45 bg-navy-deep text-gold`}>
                <svg viewBox="0 0 32 32" className={compact ? 'size-5' : 'size-6'} fill="none" aria-hidden="true">
                    <path d="M16 3.5c5.2 3.7 8.5 8.2 8.5 13.3A8.5 8.5 0 0 1 16 25.3a8.5 8.5 0 0 1-8.5-8.5C7.5 11.7 10.8 7.2 16 3.5Z" stroke="currentColor" strokeWidth="1.4" />
                    <path d="M16 9.5v13M10.8 15.6h10.4" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
                </svg>
            </span>
            <span className="leading-tight">
                <span className={`block font-display ${compact ? 'text-base' : 'text-xl'} tracking-wide ${titleClass}`}>
                    KINGDOM CONNECT
                </span>
                {!compact && (
                    <span className={`block text-[10px] font-semibold uppercase tracking-[0.24em] ${subClass}`}>
                        A Reagansoft Innovation
                    </span>
                )}
            </span>
        </span>
    );
}
