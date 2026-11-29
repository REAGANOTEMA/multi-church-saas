import type { ReactNode } from 'react';

interface StatusNoticeProps {
    tone: 'success' | 'error' | 'info';
    children: ReactNode;
}

const tones = {
    success: 'border-emerald/25 bg-emerald/5 text-emerald',
    error: 'border-red-200 bg-red-50 text-red-700',
    info: 'border-navy/15 bg-white text-navy',
} as const;

export function StatusNotice({ tone, children }: StatusNoticeProps) {
    return (
        <div
            className={`rounded-[2px] border px-4 py-3 text-sm leading-6 ${tones[tone]}`}
            role={tone === 'error' ? 'alert' : 'status'}
        >
            {children}
        </div>
    );
}
