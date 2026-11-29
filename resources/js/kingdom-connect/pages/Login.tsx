import { useState } from 'react';
import type { FormEvent } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { ApiError, apiRequest, extractMe, extractToken } from '../api';
import { useAuth } from '../auth';
import type { LoginResponse } from '../types';
import { BrandMark } from '../components/BrandMark';
import { StatusNotice } from '../components/StatusNotice';

export function Login() {
    const { token, signIn } = useAuth();
    const navigate = useNavigate();
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [remember, setRemember] = useState(true);
    const [busy, setBusy] = useState(false);
    const [error, setError] = useState<string | null>(null);

    const handleSubmit = async (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        setBusy(true);
        setError(null);

        try {
            const payload = await apiRequest<LoginResponse>('/auth/login', {
                method: 'POST',
                body: { email, password, remember },
                skipUnauthorizedRedirect: true,
            });
            const accessToken = extractToken(payload);
            if (!accessToken) {
                setError('The sign-in response did not include an access token.');
                return;
            }

            await signIn(accessToken, extractMe(payload) ?? undefined);
            navigate('/app/dashboard', { replace: true });
        } catch (reason) {
            if (reason instanceof ApiError && reason.status === 404) {
                setError('API sign-in is unavailable in this deployment. Use the existing Blade sign-in page instead.');
            } else {
                setError(reason instanceof Error ? reason.message : 'Sign in could not be completed.');
            }
        } finally {
            setBusy(false);
        }
    };

    return (
        <div className="min-h-screen bg-ivory">
            <div className="grid min-h-screen lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)]">
                <section className="hero-canvas relative hidden flex-col justify-between overflow-hidden px-12 py-12 text-ivory lg:flex">
                    <div className="pointer-events-none absolute -right-32 -top-32 size-[30rem] rounded-full border border-gold/15" aria-hidden="true" />
                    <div className="relative">
                        <Link to="/app" className="inline-block focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                            <BrandMark tone="light" />
                        </Link>
                    </div>
                    <div className="relative max-w-lg">
                        <p className="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold-soft">Welcome back</p>
                        <h1 className="mt-6 font-display text-5xl leading-[1.08]">Serve faithfully, with everything in its place.</h1>
                        <p className="mt-6 text-base leading-8 text-ivory/70">
                            Sign in to continue your church&apos;s work with clarity and care. Reflection: Colossians 3:17.
                        </p>
                    </div>
                    <p className="relative text-[10px] leading-5 text-ivory/45">
                        KINGDOM CONNECT — A Reagansoft Innovation Limited Product —{' '}
                        <a
                            href="https://reagansoftinnovation.com"
                            target="_blank"
                            rel="noopener noreferrer"
                            className="text-gold-soft underline decoration-gold/40 underline-offset-2"
                        >
                            https://reagansoftinnovation.com
                        </a>
                    </p>
                </section>

                <main id="main" className="flex flex-col px-5 py-8 sm:px-10 lg:px-14">
                    <div className="flex items-center justify-between gap-4">
                        <Link to="/app" className="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold lg:hidden">
                            <BrandMark compact />
                        </Link>
                        <Link to="/app" className="ml-auto text-sm text-ink/55 hover:text-navy hover:underline hover:decoration-gold hover:underline-offset-4">
                            ← Workspace overview
                        </Link>
                    </div>

                    <div className="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">
                        <div>
                            <p className="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Sign in</p>
                            <h2 className="mt-4 font-display text-4xl leading-tight text-navy">Enter your workspace.</h2>
                            <p className="mt-4 text-sm leading-7 text-ink/65">
                                Use the email address your church administrator registered for you.
                            </p>
                        </div>

                        {token && (
                            <div className="mt-7">
                                <StatusNotice tone="success">
                                    You are signed in. <Link to="/app/dashboard" className="font-semibold underline decoration-gold underline-offset-4">Open the dashboard</Link>.
                                </StatusNotice>
                            </div>
                        )}

                        {error && (
                            <div className="mt-7" id="login-error">
                                <StatusNotice tone="error">{error}</StatusNotice>
                            </div>
                        )}

                        <form className="mt-9 space-y-6" onSubmit={handleSubmit}>
                            <label className="block">
                                <span className="block text-xs font-semibold text-navy">Email address</span>
                                <input
                                    type="email"
                                    value={email}
                                    onChange={(event) => setEmail(event.target.value)}
                                    autoComplete="email"
                                    required
                                    placeholder="you@church.org"
                                    className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-3 text-sm text-ink placeholder:text-ink/35 focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                                />
                            </label>

                            <label className="block">
                                <span className="block text-xs font-semibold text-navy">Password</span>
                                <input
                                    type="password"
                                    value={password}
                                    onChange={(event) => setPassword(event.target.value)}
                                    autoComplete="current-password"
                                    required
                                    placeholder="Your password"
                                    className="mt-2 block w-full rounded-[2px] border border-navy/15 bg-white px-3.5 py-3 text-sm text-ink placeholder:text-ink/35 focus:border-emerald focus:outline-none focus:ring-2 focus:ring-emerald/15"
                                />
                            </label>

                            <label className="flex items-start gap-3 text-sm text-ink">
                                <input
                                    type="checkbox"
                                    checked={remember}
                                    onChange={(event) => setRemember(event.target.checked)}
                                    className="mt-0.5 size-4 rounded-[2px] border-navy/25 text-emerald focus:ring-emerald/30"
                                />
                                <span>Keep me signed in</span>
                            </label>

                            <button
                                type="submit"
                                disabled={busy}
                                className="w-full rounded-[2px] bg-navy px-6 py-3 text-sm font-semibold text-ivory transition-colors hover:bg-navy-soft disabled:cursor-not-allowed disabled:opacity-60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2"
                            >
                                {busy ? 'Signing in…' : 'Sign in'}
                            </button>
                        </form>

                        <div className="rule-gold mt-10 pt-7 text-sm leading-7 text-ink/60">
                            <p>
                                The existing <a href="/login" className="font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold">Blade sign-in</a> remains available while API sign-in is being enabled.
                            </p>
                            <p className="mt-2">If your account uses two-factor authentication, the existing sign-in flow will request your code.</p>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    );
}
