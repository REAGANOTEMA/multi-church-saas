@php
    $comments = $comments ?? collect();
    $authors = $authors ?? [];
@endphp

<x-app-layout :title="'Sermon discussion'">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Kingdom Connect</p>
            <h2 class="mt-2 font-display text-3xl text-navy">{{ $sermon->title }}</h2>
            <p class="mt-2 text-sm text-ink/55">{{ $sermon->scripture_reference ?? 'Scripture reference not recorded' }}</p>
        </div>
        <x-button :href="route('sermons.show', $sermon)" variant="secondary" size="sm">Back to sermon</x-button>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_300px] lg:items-start">
        <x-card title="Discussion" eyebrow="Conversation" description="{{ number_format($comments->count()) }} recorded comments.">
            @if ($comments->count())
                <div class="space-y-5">
                    @foreach ($comments as $comment)
                        <div class="border-b border-navy/10 pb-5 last:border-0 last:pb-0">
                            <p class="text-sm font-semibold text-navy">{{ $authors[$comment->user_id] ?? 'Church member' }}</p>
                            <p class="mt-0.5 text-[11px] text-ink/50">{{ $comment->created_at?->format('j M Y, g:i a') }}</p>
                            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink/75">{{ $comment->body }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state compact title="No comments yet" description="Begin the discussion with a question or reflection." />
            @endif

            <div class="mt-7 border-t border-navy/10 pt-6">
                <form method="POST" action="{{ route('sermon-discussions.store', $sermon) }}" class="space-y-4">
                    @csrf
                    <x-form-input name="body" type="textarea" label="Add to the discussion" :rows="4" placeholder="Share a question or reflection" required />
                    <x-button type="submit">Post comment</x-button>
                </form>
            </div>
        </x-card>

        <x-card title="About this message" eyebrow="Record">
            <dl class="space-y-4 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Status</dt><dd class="text-navy">{{ ucfirst($sermon->status ?? 'draft') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Format</dt><dd class="capitalize text-navy">{{ $sermon->format ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Published</dt><dd class="text-navy">{{ $sermon->published_at?->format('j M Y') ?? '—' }}</dd></div>
            </dl>
        </x-card>
    </div>
</x-app-layout>
