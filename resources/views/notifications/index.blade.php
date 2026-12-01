@php
    $notifications = $notifications ?? collect();
    $unread = $unread ?? 0;
@endphp

<x-app-layout title="Notifications">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Inbox</p>
            <h2 class="mt-1 font-display text-3xl text-navy">Notifications</h2>
            <p class="mt-2 text-sm text-ink/55">{{ number_format($unread) }} unread for your account.</p>
        </div>
        @if ($unread > 0)
            <form method="POST" action="{{ url('/notifications/mark-all-read') }}">
                @csrf
                <x-button type="submit" variant="secondary" size="sm">Mark all as read</x-button>
            </form>
        @endif
    </div>

    @if (session('status'))
        <div class="mt-6"><x-alert type="success">{{ session('status') }}</x-alert></div>
    @endif

    <x-card class="mt-7" :padded="false" title="Your notifications" eyebrow="Personal" description="Only notifications addressed to your account are shown.">
        @if ($notifications->count())
            <div class="divide-y divide-navy/10">
                @foreach ($notifications as $notification)
                    <article class="flex flex-wrap items-start justify-between gap-4 px-6 py-5">
                        <div class="min-w-0 max-w-3xl">
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="font-display text-lg text-navy">{{ $notification->title }}</h3>
                                @if ($notification->read_at)
                                    <x-badge tone="slate">Read</x-badge>
                                @else
                                    <x-badge tone="gold">Unread</x-badge>
                                @endif
                            </div>
                            @if ($notification->body)
                                <p class="mt-2 text-sm leading-6 text-ink/65">{{ $notification->body }}</p>
                            @endif
                            <p class="mt-2 text-xs text-ink/50">
                                {{ $notification->created_at?->format('j M Y, H:i') ?? '-' }}
                                <span class="mx-2 text-ink/25">·</span>
                                {{ str_replace('_', ' ', $notification->type) }}
                            </p>
                        </div>
                        @if (! $notification->read_at)
                            <form method="POST" action="{{ url('/notifications/'.$notification->id.'/read') }}">
                                @csrf
                                <x-button type="submit" variant="ghost" size="sm">Mark as read</x-button>
                            </form>
                        @endif
                    </article>
                @endforeach
            </div>
            <div class="border-t border-navy/10 px-5 py-4">{{ $notifications->links() }}</div>
        @else
            <div class="p-6">
                <x-empty-state title="No notifications" description="Messages and alerts sent to your account will appear here." />
            </div>
        @endif
    </x-card>
</x-app-layout>
