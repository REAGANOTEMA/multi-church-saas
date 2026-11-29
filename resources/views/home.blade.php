<x-public-layout title="Home">
    <section class="brand-cinema relative isolate -mx-5 overflow-hidden px-5 py-14 text-ivory sm:-mx-8 sm:px-8 sm:py-20 lg:-mx-10 lg:px-10 lg:py-24">
        <x-brand-seal size="lg" class="pointer-events-none absolute -right-10 -top-10 opacity-40 sm:size-56" />
        <div class="relative mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:gap-20">
            <div class="min-w-0">
                <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-gold-soft">Church operations, held together</p>
                <h1 class="mt-6 max-w-2xl text-balance font-display text-[2.25rem] leading-[1.08] tracking-tight text-ivory sm:text-[3.25rem] xl:text-[4rem]">
                    Stewardship with clarity.<br>
                    <span class="text-gold-soft">Care with intention.</span>
                </h1>
                <p class="mt-7 max-w-xl text-base leading-8 text-ivory/70">
                    A calm, connected workspace for membership, giving, sermons, events and pastoral communication — designed for the way ministries actually serve people.
                </p>
                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <x-button :href="route('register')" size="lg">Begin your 14-day trial</x-button>
                    <a class="text-sm font-semibold text-ivory underline decoration-gold/60 underline-offset-4 hover:text-gold-soft" href="{{ route('features') }}">Explore the modules</a>
                </div>

                <dl class="mt-12 grid max-w-xl grid-cols-1 gap-5 border-t border-ivory/15 pt-7 sm:grid-cols-3 sm:gap-6">
                    <div>
                        <dt class="text-[10px] uppercase tracking-[0.16em] text-ivory/45">Trial</dt>
                        <dd class="mt-1 font-display text-2xl text-gold-soft">14 days</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] uppercase tracking-[0.16em] text-ivory/45">Billing</dt>
                        <dd class="mt-1 font-display text-2xl text-gold-soft">Monthly, quarterly, annual</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] uppercase tracking-[0.16em] text-ivory/45">Workspace</dt>
                        <dd class="mt-1 font-display text-2xl text-gold-soft">One connected home</dd>
                    </div>
                </dl>
            </div>

            <div class="relative min-w-0">
                <div class="brand-glow pointer-events-none absolute -right-8 -top-8 size-52" aria-hidden="true"></div>
                <div class="relative overflow-hidden rounded-t-[8rem] border border-gold/25 bg-navy/60 px-6 pb-9 pt-14 shadow-folio sm:rounded-t-[10rem] sm:px-10 sm:pt-16">
                    <x-brand-mark tone="light" size="md" />
                    <div class="rule-gold mt-8 pt-7">
                        <h2 class="font-display text-3xl leading-tight text-ivory">One place for the work of your church.</h2>
                        <ul class="mt-6 space-y-4 text-sm leading-7 text-ivory/70">
                            <li class="flex gap-3"><span class="mt-3 size-1.5 shrink-0 bg-gold" aria-hidden="true"></span>Members, families and pastoral notes</li>
                            <li class="flex gap-3"><span class="mt-3 size-1.5 shrink-0 bg-gold" aria-hidden="true"></span>Giving records, receipts and projects</li>
                            <li class="flex gap-3"><span class="mt-3 size-1.5 shrink-0 bg-gold" aria-hidden="true"></span>Sermons, events and communication</li>
                            <li class="flex gap-3"><span class="mt-3 size-1.5 shrink-0 bg-gold" aria-hidden="true"></span>Prayer requests and care follow-up</li>
                        </ul>
                    </div>
                </div>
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
                    {{ config('kingdom.name') }} keeps membership, giving, sermons, prayer and pastoral care together in one considered workspace, so your church can spend less time searching and more time serving.
                </p>
                <p class="rule-gold mt-9 pt-7 text-sm leading-7 text-ivory/60">
                    {{ config('kingdom.scriptures.body.0') }} — {{ config('kingdom.scriptures.body.1') }} ({{ config('kingdom.bible_translation') }})
                </p>
            </div>
            <div class="rule-gold grid grid-cols-1 gap-8 pt-10 sm:grid-cols-2">
                <div><p class="font-display text-2xl text-gold-soft">Membership</p><p class="mt-2 text-sm leading-7 text-ivory/60">People, families and ministries held with care.</p></div>
                <div><p class="font-display text-2xl text-gold-soft">Stewardship</p><p class="mt-2 text-sm leading-7 text-ivory/60">Giving, receipts and projects in one record.</p></div>
                <div><p class="font-display text-2xl text-gold-soft">Teaching</p><p class="mt-2 text-sm leading-7 text-ivory/60">Sermons and events your team can find quickly.</p></div>
                <div><p class="font-display text-2xl text-gold-soft">Pastoral care</p><p class="mt-2 text-sm leading-7 text-ivory/60">Prayer, visits and follow-up without scattered notes.</p></div>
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
