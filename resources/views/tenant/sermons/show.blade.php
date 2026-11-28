<x-app-layout title="Sermon">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Message archive</p>
            <h2 class="mt-1 font-display text-3xl text-navy">{{ $sermon->title }}</h2>
            <p class="mt-2 text-sm text-ink/55">{{ $sermon->scripture_reference ?? 'Scripture reference not recorded' }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button :href="route('sermons.edit', $sermon)" variant="secondary" size="sm">Edit</x-button>
            <form method="POST" action="{{ route('sermons.destroy', $sermon) }}">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger" size="sm" onclick="return confirm('Archive this sermon?')">Archive</x-button>
            </form>
        </div>
    </div>

    <div class="mt-7 grid gap-6 lg:grid-cols-[1.3fr_0.7fr] lg:items-start">
        <x-card title="Message" eyebrow="Archive" description="{{ $sermon->summary ?: 'No summary recorded.' }}">
            @if ($sermon->body)
                <div class="whitespace-pre-line text-sm leading-8 text-ink/75">{{ $sermon->body }}</div>
            @else
                <x-empty-state compact title="No notes or transcript" description="Add notes from the edit screen to keep this message searchable." />
            @endif
        </x-card>

        <div class="space-y-6">
            <x-card title="Details" eyebrow="Record">
                <dl class="space-y-4 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-ink/55">Status</dt><dd><x-badge :tone="$sermon->status === 'published' ? 'emerald' : 'slate'">{{ ucfirst($sermon->status ?? 'draft') }}</x-badge></dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-ink/55">Format</dt><dd class="capitalize text-navy">{{ $sermon->format ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-ink/55">Category</dt><dd class="capitalize text-navy">{{ $sermon->category ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-ink/55">Duration</dt><dd class="text-navy">{{ $sermon->duration_minutes ? $sermon->duration_minutes.' min' : '—' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-ink/55">Published</dt><dd class="text-navy">{{ $sermon->published_at?->format('j M Y') ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-ink/55">Views</dt><dd class="text-navy">{{ number_format($sermon->views ?? 0) }}</dd></div>
                </dl>
            </x-card>

            <x-card title="Media" eyebrow="Listen & read">
                <div class="space-y-3 text-sm">
                    @if ($sermon->media_url)
                        <a class="block font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold" href="{{ $sermon->media_url }}" target="_blank" rel="noopener noreferrer">Open audio or video</a>
                    @else
                        <p class="text-ink/55">No media uploaded.</p>
                    @endif
                    @if ($sermon->attachment_path)
                        <a class="block font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($sermon->attachment_path) }}" target="_blank" rel="noopener noreferrer">Open attachment</a>
                    @endif
                </div>
            </x-card>
        </div>
    </div>

    <div class="mt-8"><x-button :href="route('sermons.index')" variant="ghost">← Back to all sermons</x-button></div>
</x-app-layout>
