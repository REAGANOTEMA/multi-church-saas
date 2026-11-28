@php
    $testimonies = $testimonies ?? collect();
    $authors = $authors ?? [];
    $counts = $counts ?? [];
    $canApprove = $canApprove ?? false;
@endphp

<x-app-layout :title="'Testimonies'">
    <div class="flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Kingdom Connect</p>
            <h2 class="mt-2 font-display text-3xl text-navy sm:text-4xl">Testimonies of grace.</h2>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-ink/60">What the Lord has done among us, told plainly and held in trust.</p>
        </div>
        <x-button :href="route('testimonies.create')">Share your testimony</x-button>
    </div>

    <section class="mt-8 grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Public testimonies" :value="number_format($counts['public'] ?? 0)" hint="Approved for the church" />
        <x-stat-card label="Your submissions" :value="number_format($counts['mine'] ?? 0)" hint="Your own record" tone="gold" />
        @if ($canApprove)
            <x-stat-card label="Awaiting review" :value="number_format($counts['pending'] ?? 0)" hint="Ready for pastoral care" tone="dark" />
        @endif
    </section>

    <div class="mt-8">
        @if ($testimonies->count())
            <div class="grid gap-5 lg:grid-cols-2">
                @foreach ($testimonies as $testimony)
                    <x-card>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <x-badge :tone="$testimony->status === 'approved' ? 'emerald' : ($testimony->status === 'rejected' ? 'rose' : 'gold')">{{ ucfirst($testimony->status) }}</x-badge>
                            @if ($testimony->is_public)
                                <x-badge tone="parchment">Public</x-badge>
                            @endif
                        </div>
                        <h3 class="mt-5 font-display text-2xl text-navy">{{ $testimony->title }}</h3>
                        @if ($testimony->scripture_reference)
                            <p class="mt-2 text-xs font-semibold uppercase tracking-[0.14em] text-gold">{{ $testimony->scripture_reference }}</p>
                        @endif
                        <p class="mt-4 whitespace-pre-line text-sm leading-7 text-ink/75">{{ \Illuminate\Support\Str::limit($testimony->body, 420) }}</p>
                        <p class="mt-5 text-xs text-ink/50">
                            {{ $authors[$testimony->user_id] ?? 'Church member' }}
                            <span class="mx-2 text-navy/20">·</span>
                            {{ $testimony->created_at?->format('j M Y') }}
                        </p>

                        @if ($canApprove && $testimony->status === 'pending')
                            <div class="mt-6 flex flex-wrap gap-3 border-t border-navy/10 pt-5">
                                <form method="POST" action="{{ route('testimonies.approve', $testimony) }}">
                                    @csrf
                                    <x-button type="submit" size="sm" variant="emerald">Approve</x-button>
                                </form>
                                <form method="POST" action="{{ route('testimonies.reject', $testimony) }}" data-confirm="Return this testimony for revision?">
                                    @csrf
                                    <x-button type="submit" size="sm" variant="danger">Return</x-button>
                                </form>
                            </div>
                        @endif
                    </x-card>
                @endforeach
            </div>

            <div class="mt-6">{{ $testimonies->links() }}</div>
        @else
            <x-card>
                <x-empty-state title="No testimonies recorded yet" description="Approved public testimonies and your own submissions will appear here.">
                    <x-slot:action><x-button :href="route('testimonies.create')" size="sm">Share your testimony</x-button></x-slot:action>
                </x-empty-state>
            </x-card>
        @endif
    </div>
</x-app-layout>
