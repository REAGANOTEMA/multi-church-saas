@php
    $conversations = $conversations ?? collect();
@endphp

<x-app-layout title="Messages">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Communication</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Internal messages</h2>
            <p class="mt-2 text-sm text-ink/55">Secure church-scoped conversations between staff and members.</p>
        </div>
        <x-button :href="route('messages.create')">New message</x-button>
    </div>

    <x-card class="mt-7" title="Conversations" eyebrow="Inbox" :padded="false">
        @if ($conversations->count())
            <div class="divide-y divide-navy/10">
                @foreach ($conversations as $conversation)
                    @php
                        $lastMessage = $conversation->messages->first();
                        $participantNames = $conversation->participants->pluck('user.name')->filter()->values();
                    @endphp
                    <article class="p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-display text-lg text-navy">{{ $conversation->subject ?: 'Direct conversation' }}</h3>
                                <p class="mt-1 text-xs text-ink/50">{{ $participantNames->implode(', ') }}</p>
                            </div>
                            <p class="text-xs text-ink/45">{{ $lastMessage?->created_at?->format('j M Y, H:i') ?? $conversation->updated_at?->format('j M Y, H:i') }}</p>
                        </div>
                        <p class="mt-3 text-sm leading-7 text-ink/70">{{ \Illuminate\Support\Str::limit($lastMessage?->body ?? 'No messages yet.', 180) }}</p>
                        @if($lastMessage?->sender)
                            <p class="mt-2 text-xs text-ink/45">Last message by {{ $lastMessage->sender->name }}</p>
                        @endif
                        <form method="POST" action="{{ route('messages.reply', $conversation->id) }}" class="mt-4 space-y-3 border-t border-navy/10 pt-4">
                            @csrf
                            <x-form-input name="body" type="textarea" :rows="2" label="Reply" :value="old('body')" required />
                            <x-button type="submit" size="sm" variant="secondary">Send reply</x-button>
                        </form>
                    </article>
                @endforeach
            </div>
            <div class="border-t border-navy/10 px-5 py-4">{{ $conversations->links() }}</div>
        @else
            <div class="p-6"><x-empty-state title="No conversations yet" description="Start a direct message to coordinate ministry operations."><x-slot:action><x-button :href="route('messages.create')" size="sm">New message</x-button></x-slot:action></x-empty-state></div>
        @endif
    </x-card>
</x-app-layout>
