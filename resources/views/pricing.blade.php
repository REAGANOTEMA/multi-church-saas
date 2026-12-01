<x-public-layout title="Pricing">
    <section class="max-w-3xl">
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">Plans & billing</p>
        <h1 class="mt-5 font-display text-5xl leading-[1.06] tracking-tight text-navy sm:text-6xl">Simple plans for steady growth.</h1>
        <p class="mt-6 text-base leading-8 text-ink/70">
            Every plan begins with a 14-day trial of the full workspace. Choose monthly, quarterly or annual billing - no hidden setup fees, no pressure.
        </p>
    </section>

    <section class="mt-14 grid gap-6 lg:grid-cols-3">
        @forelse (($plans ?? collect()) as $plan)
            <article class="flex flex-col rounded-[2px] border border-navy/12 bg-white/90 folio-shadow paper-grain">
                <div class="border-b border-navy/10 px-7 py-6">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold">{{ $plan->name }}</p>
                    @if ($plan->description)
                        <p class="mt-3 text-sm leading-6 text-ink/60">{{ $plan->description }}</p>
                    @endif
                </div>

                <div class="px-7 py-7">
                    <dl class="space-y-4">
                        <div class="flex items-baseline justify-between gap-4 border-b border-dashed border-navy/10 pb-4">
                            <dt class="text-xs uppercase tracking-[0.14em] text-ink/50">Monthly</dt>
                            <dd class="font-display text-2xl text-navy">{{ $plan->currency }} {{ number_format((float) $plan->monthly_price, 2) }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4 border-b border-dashed border-navy/10 pb-4">
                            <dt class="text-xs uppercase tracking-[0.14em] text-ink/50">Quarterly</dt>
                            <dd class="font-display text-2xl text-navy">{{ $plan->currency }} {{ number_format((float) $plan->quarterly_price, 2) }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4">
                            <dt class="text-xs uppercase tracking-[0.14em] text-ink/50">Annual</dt>
                            <dd class="font-display text-2xl text-navy">{{ $plan->currency }} {{ number_format((float) $plan->annual_price, 2) }}</dd>
                        </div>
                    </dl>

                    <div class="rule-gold mt-7 pt-6">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink/50">Included</p>
                        <ul class="mt-4 space-y-3 text-sm text-ink/70">
                            <li class="flex gap-3"><span class="mt-2 size-1.5 shrink-0 bg-gold" aria-hidden="true"></span>Up to {{ $plan->max_members ? number_format($plan->max_members) : 'unlimited' }} members</li>
                            <li class="flex gap-3"><span class="mt-2 size-1.5 shrink-0 bg-gold" aria-hidden="true"></span>{{ number_format($plan->max_branches) }} branch{{ $plan->max_branches === 1 ? '' : 'es' }}</li>
                            <li class="flex gap-3"><span class="mt-2 size-1.5 shrink-0 bg-gold" aria-hidden="true"></span>{{ number_format($plan->max_storage_mb) }} MB storage</li>
                            @forelse (($plan->features ?? []) as $feature)
                                <li class="flex gap-3"><span class="mt-2 size-1.5 shrink-0 bg-emerald" aria-hidden="true"></span>{{ $feature }}</li>
                            @empty
                                <li class="flex gap-3"><span class="mt-2 size-1.5 shrink-0 bg-emerald" aria-hidden="true"></span>All core ministry modules</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="mt-auto border-t border-navy/10 px-7 py-6">
                    <x-button :href="route('register').'?plan='.$plan->slug" :full="true" :variant="$loop->first ? 'gold' : 'secondary'">
                        Start with {{ $plan->name }}
                    </x-button>
                </div>
            </article>
        @empty
            <div class="lg:col-span-3">
                <x-empty-state title="No active plans right now" description="Plans are being updated. Contact our team and we will help you get started.">
                    <x-slot:action><x-button :href="route('contact')" variant="secondary">Contact us</x-button></x-slot:action>
                </x-empty-state>
            </div>
        @endforelse
    </section>

    <section class="mt-14 grid gap-8 border-y border-navy/12 py-12 md:grid-cols-3">
        <div><p class="font-display text-xl text-navy">Fourteen days</p><p class="mt-2 text-sm leading-7 text-ink/65">Try the workspace with your real church data before choosing a cycle.</p></div>
        <div><p class="font-display text-xl text-navy">Clear invoices</p><p class="mt-2 text-sm leading-7 text-ink/65">Every subscription generates an invoice your finance team can reference.</p></div>
        <div><p class="font-display text-xl text-navy">Room to grow</p><p class="mt-2 text-sm leading-7 text-ink/65">Move to another plan whenever your ministry needs change.</p></div>
    </section>

    <section class="mt-12 rounded-[2px] bg-navy px-8 py-10 text-ivory sm:px-12">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Built by</p>
                <p class="mt-2 font-display text-xl">{{ config('kingdom.developer') }}</p>
                <p class="mt-2 text-sm text-ivory/60">
                    <a class="hover:text-gold-soft" href="{{ config('kingdom.developer_url') }}" target="_blank" rel="noopener noreferrer">{{ config('kingdom.developer_url') }}</a>
                    <span class="mx-2 text-ivory/25">|</span>
                    <a class="hover:text-gold-soft" href="tel:{{ config('kingdom.developer_phone') }}">{{ config('kingdom.developer_phone') }}</a>
                </p>
            </div>
            <x-button :href="route('register')" variant="gold">Begin free trial</x-button>
        </div>
    </section>
</x-public-layout>
