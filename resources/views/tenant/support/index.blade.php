<x-app-layout title="Support">
    <x-ui.page-hero eyebrow="Help" title="Support & helpdesk" subtitle="Submit issues or requests to the platform team. Your church context is attached automatically." />
    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_1fr] lg:items-start">
        <x-card title="My tickets" eyebrow="History" :padded="false">
            @if($tickets->count())
                <div class="divide-y divide-navy/10">
                    @foreach($tickets as $ticket)
                        <article class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-display text-xl text-navy">{{ $ticket->subject }}</h3>
                                <x-badge :tone="match($ticket->status){'resolved','closed'=>'emerald','in_progress'=>'gold',default=>'slate'}">{{ ucfirst(str_replace('_',' ',$ticket->status)) }}</x-badge>
                            </div>
                            <p class="mt-2 text-sm leading-7 text-ink/70 whitespace-pre-line">{{ $ticket->body }}</p>
                            @foreach($ticket->messages->skip(1) as $msg)
                                <div class="mt-3 rounded-[2px] bg-parchment/40 p-3 text-sm"><span class="font-semibold text-navy">Reply:</span> {{ $msg->body }}</div>
                            @endforeach
                        </article>
                    @endforeach
                </div>
                <div class="border-t border-navy/10 px-5 py-4">{{ $tickets->links() }}</div>
            @else
                <div class="p-6"><x-ui.empty-state title="No support tickets" message="Need help? Submit a ticket and the platform team will respond." /></div>
            @endif
        </x-card>
        <x-card title="Submit ticket" eyebrow="New request">
            <form method="POST" action="{{ route('support.store') }}" class="space-y-5">
                @csrf
                <x-form-input name="subject" label="Subject" :value="old('subject')" required />
                <x-form-input name="body" type="textarea" :rows="5" label="Details" :value="old('body')" required />
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Priority</label>
                    <select name="priority" class="mt-2 w-full rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">
                        @foreach(['low','normal','high','urgent'] as $p)<option value="{{ $p }}" @selected(old('priority','normal')===$p)>{{ ucfirst($p) }}</option>@endforeach
                    </select>
                </div>
                <x-button type="submit">Submit ticket</x-button>
            </form>
        </x-card>
    </div>
</x-app-layout>
