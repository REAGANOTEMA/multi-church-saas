<x-public-layout title="Legal">
    <section class="max-w-3xl">
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Legal & safeguarding</p>
        <h1 class="mt-5 font-display text-5xl leading-[1.06] tracking-tight text-navy sm:text-6xl">Trust, in writing.</h1>
        <p class="mt-6 text-base leading-8 text-ink/70">
            These notes explain how KINGDOM CONNECT handles church information and how we think about the safety of children and vulnerable people. Last updated {{ date('F Y') }}.
        </p>
    </section>

    <div class="mt-14 grid gap-8 lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-start">
        <div class="space-y-12">
            <section id="privacy">
                <h2 class="font-display text-3xl text-navy">Privacy</h2>
                <div class="mt-5 space-y-4 text-sm leading-7 text-ink/70">
                    <p>We collect only the information your church chooses to record: contact details, membership records, giving history, sermon archives and communication notes. Church administrators control access within their own workspace.</p>
                    <p>Information is used to deliver the service you requested, generate receipts and reports, and provide support. We do not sell church data or use it for advertising.</p>
                    <ul class="list-disc space-y-2 pl-5">
                        <li>Church data is separated by workspace and linked to the church that owns it.</li>
                        <li>Payment details are handled by the payment provider; card numbers are not stored in the workspace.</li>
                        <li>You may request export or deletion of your church data by contacting us.</li>
                    </ul>
                </div>
            </section>

            <section id="terms" class="rule-gold pt-10">
                <h2 class="font-display text-3xl text-navy">Terms of use</h2>
                <div class="mt-5 space-y-4 text-sm leading-7 text-ink/70">
                    <p>KINGDOM CONNECT is provided as a subscription service with a fourteen-day trial. Plans, billing cycles and limits are shown before you subscribe.</p>
                    <p>You are responsible for the accuracy of records entered into your workspace, for the conduct of your users, and for maintaining appropriate consent before publishing personal information.</p>
                    <p>Access tokens, user accounts and API credentials must be kept confidential. Notify us promptly if you believe any credential has been compromised.</p>
                </div>
            </section>

            <section id="child-safety" class="rule-gold pt-10">
                <h2 class="font-display text-3xl text-navy">Child-safety statement</h2>
                <div class="mt-5 space-y-4 text-sm leading-7 text-ink/70">
                    <p>We design for safeguarding by default. Minor records can be marked explicitly, directory visibility can be switched off, and pastoral communication is separated from public announcements.</p>
                    <p>Guardian consent should be recorded before a minor's information is used beyond basic membership administration. Churches remain responsible for their own safeguarding policies and legal obligations.</p>
                    <p>Concerns about a child's safety should be reported to church leadership and local authorities directly; this platform is not an emergency service.</p>
                </div>
            </section>
        </div>

        <aside class="rounded-[2px] border border-navy/12 bg-parchment/50 p-7">
            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">On this page</p>
            <nav aria-label="Legal sections" class="mt-4 space-y-3 text-sm">
                <a class="block text-navy hover:text-gold" href="#privacy">Privacy</a>
                <a class="block text-navy hover:text-gold" href="#terms">Terms of use</a>
                <a class="block text-navy hover:text-gold" href="#child-safety">Child-safety statement</a>
            </nav>
            <div class="rule-gold mt-8 pt-6 text-xs leading-6 text-ink/60">
                <p class="font-semibold uppercase tracking-[0.14em] text-navy">Questions?</p>
                <p class="mt-2">{{ config('kingdom.developer') }}</p>
                <a class="hover:text-gold" href="tel:{{ config('kingdom.developer_phone') }}">{{ config('kingdom.developer_phone') }}</a>
            </div>
        </aside>
    </div>
</x-public-layout>
