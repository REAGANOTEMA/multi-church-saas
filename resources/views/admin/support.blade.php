<x-app-layout title="Support tickets">
    <x-ui.page-hero eyebrow="System" title="Support operations" subtitle="Review and respond to church support tickets.">
        <div class="mt-5"><x-badge tone="navy">{{ $tickets->total() }} tickets</x-badge></div>
    </x-ui.page-hero>
    <div class="mt-8 space-y-4">
        @forelse($tickets as $ticket)
            <x-card :title="$ticket->subject" :eyebrow="'#'.$ticket->id.' · '.ucfirst($ticket->priority)">
                <p class="text-sm text-ink/70 whitespace-pre-line">{{ $ticket->body }}</p>
                <div class="mt-3 flex flex-wrap gap-2 text-xs text-ink/55">
                    <span>Church: {{ $ticket->church_id }}</span><span>Status: {{ $ticket->status }}</span><span>{{ $ticket->created_at?->format('j M Y H:i') }}</span>
                </div>
                @if($ticket->messages->count())
                    <div class="mt-4 space-y-2 border-t border-navy/10 pt-4">
                        @foreach($ticket->messages as $msg)
                            <div class="rounded-[2px] bg-parchment/40 p-3 text-sm text-ink/75">{{ $msg->body }} <span class="text-xs text-ink/45">— {{ $msg->created_at?->format('j M H:i') }}</span></div>
                        @endforeach
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.support.reply', $ticket) }}" class="mt-4 grid gap-3 sm:grid-cols-[1fr_auto_auto] items-end">
                    @csrf
                    <x-form-input name="body" type="textarea" :rows="2" label="Reply" required />
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-[0.14em] text-navy">Status</label>
                        <select name="status" class="mt-2 rounded-[2px] border border-navy/20 bg-ivory px-3 py-2 text-sm">
                            @foreach(['open','in_progress','resolved','closed'] as $s)<option value="{{ $s }}" @selected($ticket->status===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach
                        </select>
                    </div>
                    <x-button type="submit" size="sm">Reply</x-button>
                </form>
            </x-card>
        @empty
            <x-ui.empty-state title="No support tickets" message="Tickets submitted by churches will appear here." />
        @endforelse
        <div>{{ $tickets->links() }}</div>
    </div>
</x-app-layout>
