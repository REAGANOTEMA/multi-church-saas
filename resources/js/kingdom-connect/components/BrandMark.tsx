import { brand } from '../brand';

interface BrandMarkProps {
    tone?: 'light' | 'dark';
    compact?: boolean;
    showSubtext?: boolean;
    showRecognition?: boolean;
    label?: string;
}

export function BrandMark({
    tone = 'dark',
    compact = false,
    showSubtext,
    showRecognition = false,
    label = brand.name,
}: BrandMarkProps) {
    const isLight = tone === 'light';
    const titleClass = isLight ? 'text-ivory' : 'text-navy';
    const subClass = isLight ? 'text-gold-soft' : 'text-gold';
    const quietClass = isLight ? 'text-ivory/50' : 'text-ink/50';
    const withSubtext = showSubtext ?? !compact;

    return (
        <span className="inline-flex min-w-0 items-center gap-3">
            <svg viewBox="0 0 192 192" className={`${compact ? 'size-9' : 'size-11'} shrink-0`} fill="none" aria-hidden="true">
                <rect width="192" height="192" rx="24" className="fill-navy-deep" />
                <rect x="16" y="16" width="160" height="160" rx="16" className="stroke-gold" strokeOpacity="0.55" strokeWidth="2" />
                <path
                    d="M96 38c28 20 45 44 45 70a45 45 0 0 1-90 0c0-26 17-50 45-70Z"
                    className="stroke-gold"
                    strokeWidth="5"
                    strokeLinejoin="round"
                />
                <path d="M96 66v60M70 96h52" className="stroke-ivory" strokeWidth="6" strokeLinecap="round" />
            </svg>
            <span className="min-w-0 leading-tight">
                <span className={`block truncate font-display ${compact ? 'text-base' : 'text-xl'} tracking-wide ${titleClass}`}>
                    {label}
                </span>
                {withSubtext && (
                    <span className={`block text-[10px] font-semibold uppercase tracking-[0.24em] ${subClass}`}>
                        A {brand.developer.replace(' Limited', '')}
                    </span>
                )}
                {showRecognition && (
                    <span className={`mt-1 block text-[9px] uppercase tracking-[0.16em] ${quietClass}`}>
                        <a href={brand.developerUrl} target="_blank" rel="noopener noreferrer" className="hover:text-gold">
                            {brand.developer}
                        </a>
                        <span aria-hidden="true"> · </span>
                        <a href={`tel:${brand.developerPhone}`} className="hover:text-gold">{brand.developerPhone}</a>
                    </span>
                )}
            </span>
        </span>
    );
}
