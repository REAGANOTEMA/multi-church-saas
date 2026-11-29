<x-public-layout title="Home">
    <section class="grid items-center gap-14 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:gap-20">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-gold">Church operations, held together</p>
            <h1 class="mt-6 font-display text-[3.25rem] leading-[1.04] tracking-tight text-navy sm:text-6xl xl:text-[4.25rem]">
                Stewardship with clarity.<br>
                <span class="text-gold">Care with intention.</span>
            </h1>
            <p class="mt-7 max-w-xl text-base leading-8 text-ink/70">
                A calm, connected workspace for membership, giving, sermons, events and pastoral communication — designed for the way ministries actually serve people.
            </p>
            <div class="mt-9 flex flex-wrap items-center gap-3">
                <x-button :href="route('register')" size="lg">Begin your 14-day trial</x-button>
                <x-button :href="route('features')" variant="secondary" size="lg">Explore the modules</x-button>
            </div>

            <dl class="mt-12 grid max-w-xl grid-cols-3 gap-6 border-t border-navy/12 pt-7">
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Trial</dt>
                    <dd class="mt-1 font-display text-2xl text-navy">14 days</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Modules</dt>
                    <dd class="mt-1 font-display text-2xl text-navy">Nine</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.16em] text-ink/50">Workspace</dt>
                    <dd class="mt-1 font-display text-2xl text-navy">One home</dd>
                </div>
            </dl>
        </div>

        <div class="relative">
            <div class="absolute -right-6 -top-6 size-40 rounded-full border border-gold/30" aria-hidden="true"></div>
            <div class="absolute -bottom-8 -left-8 size-56 rounded-full border border-navy/10" aria-hidden="true"></div>
            <div class="relative overflow-hidden rounded-t-[12rem] border border-navy/15 bg-navy px-8 pb-10 pt-24 text-ivory shadow-[0_30px_80px_-50px_rgba(11,31,58,0.9)] sm:px-12">
                <div class="pointer-events-none absolute inset-0 opacity-25" aria-hidden="true"
                     style="background-image: repeating-linear-gradient(90deg, transparent 0 39px, rgba(201,162,39,.22) 40px), repeating-linear-gradient(0deg, transparent 0 39px, rgba(201,162,39,.12) 40px);"></div>
                <div class="relative">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold-soft">This week in your church</p>
                    <h2 class="mt-4 font-display text-3xl leading-tight">Sunday, remembered well.</h2>
                    <div class="rule-gold mt-7 pt-7">
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <p class="font-display text-3xl text-gold-soft">428</p>
                                <p class="mt-1 text-xs text-ivory/60">Members connected</p>
                            </div>
                            <div>
                                <p class="font-display text-3xl text-gold-soft">UGX 4.2m</p>
                                <p class="mt-1 text-xs text-ivory/60">Giving this month</p>
                            </div>
                            <div>
                                <p class="font-display text-3xl text-gold-soft">12</p>
                                <p class="mt-1 text-xs text-ivory/60">Sermons archived</p>
                            </div>
                            <div>
                                <p class="font-display text-3xl text-gold-soft">7</p>
                                <p class="mt-1 text-xs text-ivory/60">Events upcoming</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 flex items-center gap-3 border-t border-white/10 pt-6 text-xs text-ivory/60">
                        <span class="grid size-8 place-items-center rounded-full bg-gold/20 text-gold-soft">GM</span>
                        <p>Grace Ministries · Main Campus</p>
                    </div>
                </div>
            </div>
            <div class="absolute -bottom-6 right-4 max-w-[15rem] rounded-[2px] border border-navy/10 bg-ivory px-5 py-4 folio-shadow sm:right-10">
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-gold">Pastoral care</p>
                <p class="mt-2 text-sm leading-6 text-navy">Every prayer request has a response.</p>
            </div>
        </div>
    </section>

    <section class="mt-28">
        <x-section-heading eyebrow="The foundation" title="A church office that feels unhurried." description="Nine considered modules replace scattered spreadsheets, chat threads and shoebox receipts — without adding noise to your day." />

        <div class="mt-12 grid gap-x-10 gap-y-12 md:grid-cols-3">
            @foreach ([
                ['01', 'Know your people', 'Members, families, ministries and pastoral notes live together with clear consent and child-safety boundaries.'],
                ['02', 'Steward every shilling', 'Record giving, link gifts to projects, issue receipts and see monthly faithfulness at a glance.'],
                ['03', 'Share the message', 'Archive sermons, schedule services and communicate with the right audience at the right time.'],
            ] as $pillar)
                <article class="rule-gold pt-6">
                    <p class="font-display text-4xl text-gold/70">{{ $pillar[0] }}</p>
                    <h3 class="mt-5 font-display text-2xl text-navy">{{ $pillar[1] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-ink/65">{{ $pillar[2] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mt-28 grid gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20">
        <x-section-heading eyebrow="How it works" title="From first Sunday to a full archive." description="A simple rhythm: set up your church, invite your team, and let the records build themselves as you serve." />
        <ol class="divide-y divide-navy/10 border-y border-navy/10">
            @foreach ([
                ['Register your church', 'Add your details, choose a plan and begin a 14-day trial with no commitment.'],
                ['Invite your team', 'Give administrators, pastors and finance leads only the access they need.'],
                ['Serve with confidence', 'Record members, giving and sermons in one place your whole team can trust.'],
            ] as $index => $step)
                <li class="grid gap-4 py-7 sm:grid-cols-[3rem_1fr]">
                    <span class="font-display text-2xl text-gold">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <div>
                        <h3 class="font-display text-xl text-navy">{{ $step[0] }}</h3>
                        <p class="mt-2 text-sm leading-7 text-ink/65">{{ $step[1] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="mt-28 overflow-hidden rounded-[2px] bg-navy px-8 py-14 text-ivory sm:px-14">
        <div class="grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:gap-20">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold-soft">One Body</p>
                <h2 class="mt-6 font-display text-3xl leading-tight sm:text-4xl">Technology should serve fellowship, not replace it.</h2>
                <p class="mt-7 text-base leading-8 text-ivory/70">
                    KINGDOM CONNECT keeps membership, giving, sermons, prayer and pastoral care together in one considered workspace, so your church can spend less time searching and more time serving.
                </p>
                <p class="rule-gold mt-9 pt-7 text-sm leading-7 text-ivory/60">
                    “For just as the body is one and has many members, and all the members of the body, though many, are one body, so it is with Christ.” — 1 Corinthians 12:12 (ESV)
                </p>
            </div>
            <div class="rule-gold grid grid-cols-2 gap-x-8 gap-y-10 pt-10">
                <div><p class="font-display text-4xl text-gold-soft">14</p><p class="mt-2 text-xs uppercase tracking-[0.14em] text-ivory/55">Days to try</p></div>
                <div><p class="font-display text-4xl text-gold-soft">4</p><p class="mt-2 text-xs uppercase tracking-[0.14em] text-ivory/55">Subscription plans</p></div>
                <div><p class="font-display text-4xl text-gold-soft">3</p><p class="mt-2 text-xs uppercase tracking-[0.14em] text-ivory/55">Billing cycles</p></div>
                <div><p class="font-display text-4xl text-gold-soft">1</p><p class="mt-2 text-xs uppercase tracking-[0.14em] text-ivory/55">Connected workspace</p></div>
            </div>
        </div>
    </section>

    <section class="mt-28">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-heading eyebrow="Plans" title="A plan for every season of ministry." description="Start with a 14-day trial. Move between monthly, quarterly and annual billing as your church grows." />
            <x-button :href="route('pricing')" variant="secondary">Compare all plans</x-button>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @forelse (($plans ?? collect()) as $plan)
                <article class="flex flex-col rounded-[2px] border border-navy/12 bg-white/90 p-7 folio-shadow paper-grain">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">{{ $plan->name }}</p>
                    <p class="mt-5 font-display text-4xl text-navy">{{ $plan->currency }} {{ number_format((float) $plan->monthly_price, 0) }}</p>
                    <p class="mt-1 text-xs text-ink/55">per month · billed monthly</p>
                    @if ($plan->description)
                        <p class="mt-5 text-sm leading-7 text-ink/65">{{ $plan->description }}</p>
                    @endif
                    <ul class="mt-6 flex-1 space-y-3 text-sm text-ink/70">
                        @forelse (($plan->features ?? []) as $feature)
                            <li class="flex gap-3"><span class="mt-2 size-1.5 shrink-0 bg-gold" aria-hidden="true"></span>{{ $feature }}</li>
                        @empty
                            <li class="text-ink/50">Core church workspace included.</li>
                        @endforelse
                    </ul>
                    <x-button :href="route('register').'?plan='.$plan->slug" variant="secondary" class="mt-8">Choose {{ $plan->name }}</x-button>
                </article>
            @empty
                <div class="lg:col-span-3">
                    <x-empty-state title="Plans are being prepared" description="Our team is finalising the current plans. Please contact us and we will help you choose the right fit.">
                        <x-slot:action><x-button :href="route('contact')" variant="secondary">Contact us</x-button></x-slot:action>
                    </x-empty-state>
                </div>
            @endforelse
        </div>
    </section>

    <section class="mt-28 flex flex-col items-start justify-between gap-8 border-y border-navy/12 py-12 sm:flex-row sm:items-center">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Ready when you are</p>
            <h2 class="mt-2 font-display text-3xl text-navy sm:text-4xl">Give your ministry a calmer home.</h2>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button :href="route('register')" size="lg">Start free trial</x-button>
            <x-button :href="route('contact')" variant="secondary" size="lg">Talk to us</x-button>
        </div>
    </section>
</x-public-layout>
