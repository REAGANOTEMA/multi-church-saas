@php
    $requests = $requests ?? collect();
@endphp

<x-app-layout title="Prayer requests">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Communication</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Prayer requests</h2>
            <p class="mt-2 text-sm text-ink/55">Pastoral care is handled confidentially and in line with child safety policy.</p>
        </div>
    </div>

    <div class="mt-7 grid gap-6 lg:grid-cols-[1.15fr_0.85fr] lg:items-start">
        <x-card title="Requests" eyebrow="Pastoral care" :padded="false">
            @if ($requests->count())
                <div class="divide-y divide-navy/10">
                    @foreach ($requests as $request)
                        <article class="p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-display text-lg text-navy">{{ $request->is_confidential ? 'Confidential request' : $request->title }}</h3>
                                    <p class="mt-1 text-xs text-ink/50">{{ $request->created_at?->format('j M Y, H:i') ?? '-' }}</p>
                                </div>
                                <x-badge :tone="$request->status === 'responded' ? 'emerald' : 'gold'">{{ ucfirst($request->status ?? 'open') }}</x-badge>
                            </div>
                            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink/70">{{ $request->body }}</p>

                            @if ($request->response)
                                <div class="mt-4 border-l-2 border-gold/50 bg-parchment/40 p-4">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-gold">Pastoral response</p>
                                    <p class="mt-2 whitespace-pre-line text-sm leading-7 text-ink/70">{{ $request->response }}</p>
                                    <p class="mt-2 text-xs text-ink/50">{{ $request->responded_at?->format('j M Y, H:i') ?? '' }}</p>
                                </div>
                            @else
                                <form method="POST" action="{{ route('prayer-requests.respond', $request) }}" class="mt-4 space-y-3 border-t border-navy/10 pt-4">
                                    @csrf
                                    <x-form-input name="response" type="textarea" :rows="2" label="Add a pastoral response" :value="old('response')" required />
                                    <x-button type="submit" size="sm" variant="emerald">Save response</x-button>
                                </form>
                            @endif
                        </article>
                    @endforeach
                </div>
                <div class="border-t border-navy/10 px-5 py-4">{{ $requests->links() }}</div>
            @else
                <div class="p-6"><x-empty-state compact title="No requests yet" description="Submit a request for pastoral follow-up." /></div>
            @endif
        </x-card>

        <x-card title="Submit a request" eyebrow="New request">
            <form method="POST" action="{{ route('prayer-requests.store') }}" class="space-y-5">
                @csrf
                <x-form-input name="member_id" type="number" label="Member ID" :value="old('member_id')" min="1" help="Required when the request relates to a member; pastoral care checks apply." />
                <x-form-input name="title" label="Short title" :value="old('title')" required />
                <x-form-input name="body" type="textarea" :rows="5" label="Request" :value="old('body')" required />
                <x-form-input name="is_confidential" type="checkbox" label="Keep this request confidential" :value="old('is_confidential', false)" />
                <x-button type="submit">Submit request</x-button>
            </form>
        </x-card>
    </div>
</x-app-layout>
