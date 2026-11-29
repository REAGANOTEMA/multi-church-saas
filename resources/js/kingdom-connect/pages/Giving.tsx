import { useState } from 'react';
import type { FormEvent } from 'react';
import { Link } from 'react-router-dom';
import { ApiError, apiRequest } from '../api';
import { useAuth } from '../auth';
import { displayValue } from '../components/CollectionPage';
import { EmptyState } from '../components/EmptyState';
import { PageHeader } from '../components/PageHeader';
import { Pagination } from '../components/Pagination';
import { StatusNotice } from '../components/StatusNotice';
import { useCollection } from '../hooks/useCollection';
import type { GivingRecord, GivingStoreResponse } from '../types';

interface GiftForm {
    category: string;
    amount: string;
    currency: string;
    donor_name: string;
    donor_email: string;
    payment_method: string;
}

interface Feedback {
    tone: 'success' | 'error' | 'info';
    message: string;
}

const initialGift: GiftForm = {
    category: 'Tithe',
    amount: '',
    currency: 'UGX',
    donor_name: '',
    donor_email: '',
    payment_method: '',
};

function formatMoney(amount: number | string | null | undefined, currency: string | null | undefined): string {
    const value = displayValue(amount);
    if (value === '—') return value;
    return currency ? `${currency} ${value}` : value;
}

export function Giving() {
    const { token } = useAuth();
    const [page, setPage] = useState(1);
    const [gift, setGift] = useState<GiftForm>(initialGift);
    const [giftConsent, setGiftConsent] = useState(false);
    const [busy, setBusy] = useState(false);
    const [feedback, setFeedback] = useState<Feedback | null>(null);
    const [income, setIncome] = useState('');
    const [calculatorConsent, setCalculatorConsent] = useState(false);
    const records = useCollection<GivingRecord>('/giving', { page, enabled: Boolean(token) });

    const numericIncome = Number(income);
    const incomeIsValid = income.trim() !== '' && Number.isFinite(numericIncome) && numericIncome >= 0;
    const estimate = calculatorConsent && incomeIsValid ? numericIncome * 0.1 : null;

    const updateGift = (field: keyof GiftForm, value: string) => {
        setGift((current) => ({ ...current, [field]: value }));
    };

    const handleGiftSubmit = async (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        setFeedback(null);

        if (!token) {
            setFeedback({ tone: 'error', message: 'Sign in before recording a contribution.' });
            return;
        }
        if (!giftConsent) {
            setFeedback({ tone: 'error', message: 'Please confirm that this contribution is voluntary and accurate.' });
            return;
        }

        const amount = Number(gift.amount);
        if (!Number.isFinite(amount) || amount < 1) {
            setFeedback({ tone: 'error', message: 'Enter an amount of at least 1.' });
            return;
        }

        setBusy(true);
        try {
            const result = await apiRequest<GivingStoreResponse>('/giving', {
                method: 'POST',
                body: {
                    category: gift.category.trim() || 'Offering',
                    amount,
                    currency: gift.currency.trim() || undefined,
                    donor_name: gift.donor_name.trim() || undefined,
                    donor_email: gift.donor_email.trim() || undefined,
                    payment_method: gift.payment_method.trim() || undefined,
                },
            });

            if (result.success === false || result.status === 'failed') {
                setFeedback({
                    tone: 'error',
                    message: result.message ?? 'The contribution was not completed. Please review the record below before trying again.',
                });
                return;
            }

            if (result.success === true || result.status === 'completed') {
                setFeedback({
                    tone: 'success',
                    message: result.receipt_no
                        ? `Contribution recorded. Receipt ${result.receipt_no}.`
                        : 'Contribution recorded.',
                });
                setGift((current) => ({ ...current, amount: '' }));
                setGiftConsent(false);
                records.reload();
                return;
            }

            setFeedback({
                tone: 'info',
                message: `The API returned status “${displayValue(result.status)}”. Check the giving records below before treating this as complete.`,
            });
        } catch (reason) {
            if (reason instanceof ApiError && reason.status === 404) {
                setFeedback({
                    tone: 'error',
                    message: 'The giving API endpoint is not available in this deployment.',
                });
            } else {
                setFeedback({
                    tone: 'error',
                    message: reason instanceof Error ? reason.message : 'The contribution could not be recorded.',
                });
            }
        } finally {
            setBusy(false);
        }
    };

    return (
        <div className="space-y-10">
            <PageHeader
                eyebrow="Stewardship"
                title="Giving"
                description="Contributions are recorded through the API with care and integrity. Financial details are never shown as examples or placeholders."
            />

            <div className="grid gap-6 lg:grid-cols-[minmax(0,1.25fr)_minmax(0,0.75fr)]">
                <section className="rounded-[2px] border border-navy/10 bg-white p-6 folio-shadow sm:p-8">
                    <h2 className="font-display text-3xl text-navy">Record a contribution</h2>
                    <p className="mt-2 text-sm leading-7 text-ink/60">
                        Fields map to the v1 giving endpoint. The server generates a unique payment reference for every attempt; a receipt appears only after the provider confirms payment.
                    </p>

                    {!token && (
                        <div className="mt-6">
                            <StatusNotice tone="info">
                                Sign in with an API token before recording giving. <Link to="/app/login" className="font-semibold underline decoration-gold underline-offset-4">Go to sign in</Link>.
                            </StatusNotice>
                        </div>
                    )}

                    {feedback && (
                        <div className="mt-6">
                            <StatusNotice tone={feedback.tone}>{feedback.message}</StatusNotice>
                        </div>
                    )}

                    <form className="mt-7 space-y-5" onSubmit={handleGiftSubmit}>
                        <div className="grid gap-5 sm:grid-cols-2">
                            <label className="block">
                                <span className="block text-xs font-semibold text-navy">Category</span>
                                <select
                                    value={gift.category}
                                    onChange={(event) => updateGift('category', event.target.value)}
                                    className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                                >
                                    <option>Tithe</option>
                                    <option>Offering</option>
                                    <option>Missions</option>
                                    <option>Building</option>
                                    <option>Benevolence</option>
                                </select>
                            </label>
                            <label className="block">
                                <span className="block text-xs font-semibold text-navy">Amount</span>
                                <input
                                    type="number"
                                    min="1"
                                    step="0.01"
                                    value={gift.amount}
                                    onChange={(event) => updateGift('amount', event.target.value)}
                                    placeholder="0.00"
                                    required
                                    className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                                />
                            </label>
                            <label className="block">
                                <span className="block text-xs font-semibold text-navy">Currency</span>
                                <input
                                    type="text"
                                    maxLength={10}
                                    value={gift.currency}
                                    onChange={(event) => updateGift('currency', event.target.value)}
                                    placeholder="UGX"
                                    className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                                />
                            </label>
                            <label className="block">
                                <span className="block text-xs font-semibold text-navy">Payment method</span>
                                <select
                                    value={gift.payment_method}
                                    onChange={(event) => updateGift('payment_method', event.target.value)}
                                    className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                                >
                                    <option value="">Select if applicable</option>
                                    <option>Cash</option>
                                    <option>Bank Transfer</option>
                                    <option>Card</option>
                                    <option>Mobile Money</option>
                                </select>
                            </label>
                            <label className="block">
                                <span className="block text-xs font-semibold text-navy">Donor name <span className="font-normal text-ink/45">(optional)</span></span>
                                <input
                                    type="text"
                                    value={gift.donor_name}
                                    onChange={(event) => updateGift('donor_name', event.target.value)}
                                    autoComplete="name"
                                    className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                                />
                            </label>
                            <label className="block">
                                <span className="block text-xs font-semibold text-navy">Donor email <span className="font-normal text-ink/45">(optional)</span></span>
                                <input
                                    type="email"
                                    value={gift.donor_email}
                                    onChange={(event) => updateGift('donor_email', event.target.value)}
                                    autoComplete="email"
                                    className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm text-ink focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                                />
                            </label>
                        </div>

                        <label className="flex items-start gap-3 text-sm leading-6 text-ink/70">
                            <input
                                type="checkbox"
                                checked={giftConsent}
                                onChange={(event) => setGiftConsent(event.target.checked)}
                                required
                                className="mt-1 size-4 rounded-[2px] border-navy/25 text-emerald focus:ring-emerald/30"
                            />
                            <span>I confirm this contribution is voluntary and that the details entered are accurate.</span>
                        </label>

                        <button
                            type="submit"
                            disabled={busy}
                            className="w-full rounded-[2px] bg-navy px-6 py-3 text-sm font-semibold text-ivory transition-colors hover:bg-navy-soft disabled:cursor-not-allowed disabled:opacity-60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2"
                        >
                            {busy ? 'Recording…' : 'Record contribution'}
                        </button>
                    </form>
                </section>

                <aside className="rounded-[2px] border border-gold/30 bg-parchment/45 p-6 folio-shadow sm:p-8">
                    <p className="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Private calculator</p>
                    <h2 className="mt-3 font-display text-3xl text-navy">Illustrative tithe</h2>
                    <p className="mt-3 text-sm leading-7 text-ink/65">
                        This is a local illustration at 10%. It is not financial advice, a pledge, or a record of giving.
                    </p>

                    <label className="mt-7 block">
                        <span className="block text-xs font-semibold text-navy">Your income</span>
                        <input
                            type="number"
                            min="0"
                            step="0.01"
                            inputMode="decimal"
                            autoComplete="off"
                            value={income}
                            onChange={(event) => setIncome(event.target.value)}
                            placeholder="Enter privately"
                            className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                        />
                    </label>

                    <label className="mt-5 flex items-start gap-3 text-xs leading-6 text-ink/65">
                        <input
                            type="checkbox"
                            checked={calculatorConsent}
                            onChange={(event) => setCalculatorConsent(event.target.checked)}
                            className="mt-1 size-4 rounded-[2px] border-navy/25 text-emerald focus:ring-emerald/30"
                        />
                        <span>
                            I understand that this calculation is illustrative, that my income stays in this browser,
                            and that no amount is saved or transmitted by this calculator.
                        </span>
                    </label>

                    <div className="rule-gold mt-7 pt-6">
                        <p className="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink/50">Illustrative 10%</p>
                        {estimate === null ? (
                            <p className="mt-3 text-sm leading-7 text-ink/55">
                                Acknowledge the disclaimer and enter an income to see the illustration.
                            </p>
                        ) : (
                            <p className="mt-3 font-display text-5xl text-navy">
                                {new Intl.NumberFormat(undefined, { maximumFractionDigits: 2 }).format(estimate)}
                            </p>
                        )}
                        <p className="mt-3 text-xs leading-6 text-ink/50">
                            Calculated locally at 10%. Nothing here is sent to the church or stored.
                        </p>
                    </div>
                </aside>
            </div>

            <section>
                <div className="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p className="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Records</p>
                        <h2 className="mt-2 font-display text-3xl text-navy">Recent giving</h2>
                    </div>
                    <p className="text-xs text-ink/50">Live API records only.</p>
                </div>

                <div className="mt-6">
                    {!token ? (
                        <EmptyState
                            title="Sign in to view giving records"
                            description="Contribution records are available to signed-in users with an API token."
                        />
                    ) : records.loading ? (
                        <div className="rounded-[2px] border border-navy/10 bg-white px-6 py-10 text-center text-sm text-ink/55 folio-shadow" role="status">
                            Loading giving records…
                        </div>
                    ) : records.error ? (
                        <EmptyState
                            title="Giving records unavailable"
                            description={
                                [404, 405, 501].includes(records.error.status)
                                    ? 'No v1 giving records API is configured for this workspace.'
                                    : records.error.message
                            }
                        />
                    ) : (records.data?.data.length ?? 0) === 0 ? (
                        <EmptyState
                            title="No contributions recorded"
                            description="There are no giving records available from the API at this time."
                        />
                    ) : (
                        <div className="overflow-hidden rounded-[2px] border border-navy/10 bg-white folio-shadow">
                            <div className="overflow-x-auto scrollbar-slim">
                                <table className="w-full min-w-[44rem] border-collapse text-left text-sm">
                                    <thead className="bg-parchment/45 text-[11px] uppercase tracking-[0.14em] text-ink/55">
                                        <tr>
                                            <th scope="col" className="border-b border-navy/10 px-4 py-3 font-semibold">Receipt</th>
                                            <th scope="col" className="border-b border-navy/10 px-4 py-3 font-semibold">Donor</th>
                                            <th scope="col" className="border-b border-navy/10 px-4 py-3 font-semibold">Category</th>
                                            <th scope="col" className="border-b border-navy/10 px-4 py-3 font-semibold">Amount</th>
                                            <th scope="col" className="border-b border-navy/10 px-4 py-3 font-semibold">Status</th>
                                            <th scope="col" className="border-b border-navy/10 px-4 py-3 font-semibold">Given</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {records.data?.data.map((record, index) => (
                                            <tr key={index} className="border-b border-navy/5 last:border-0 hover:bg-parchment/25">
                                                <td className="px-4 py-3 text-ink/75">{displayValue(record.receipt_no)}</td>
                                                <td className="px-4 py-3 text-ink/75">{displayValue(record.donor_name)}</td>
                                                <td className="px-4 py-3 text-ink/75">{displayValue(record.category)}</td>
                                                <td className="px-4 py-3 font-semibold text-navy">{formatMoney(record.amount, record.currency)}</td>
                                                <td className="px-4 py-3 text-ink/75">{displayValue(record.status)}</td>
                                                <td className="px-4 py-3 text-ink/75">{displayValue(record.given_at)}</td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                            {records.data && (
                                <div className="px-4 pb-4">
                                    <Pagination data={records.data} onPageChange={setPage} />
                                </div>
                            )}
                        </div>
                    )}
                </div>
            </section>
        </div>
    );
}
