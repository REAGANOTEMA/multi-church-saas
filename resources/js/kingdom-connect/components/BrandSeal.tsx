interface BrandSealProps {
    className?: string;
}

export function BrandSeal({ className = '' }: BrandSealProps) {
    return (
        <span className={`brand-seal size-40 ${className}`} aria-hidden="true">
            <svg viewBox="0 0 192 192" className="size-full" fill="none">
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
        </span>
    );
}
