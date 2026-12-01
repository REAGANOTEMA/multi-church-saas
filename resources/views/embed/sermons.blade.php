<x-layouts.embed :title="'Sermons'" :church="$church" :embedType="$embedType">
    <div class="space-y-4">
        @forelse($sermons as $sermon)
            <article class="border-b border-navy/10 pb-4">
                <h2 class="font-display text-2xl text-navy">
                    <a href="{{ route('public-site.sermon', [$church, $sermon]) }}" target="_blank" rel="noopener noreferrer" class="hover:text-gold">{{ $sermon->title }}</a>
                </h2>
                @if($sermon->scripture_reference)<p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-gold">{{ $sermon->scripture_reference }}</p>@endif
                @if($sermon->summary)<p class="mt-2 text-sm leading-7 text-ink/70">{{ $sermon->summary }}</p>@endif
                <p class="mt-2 text-xs uppercase tracking-[0.14em] text-navy/50">{{ optional($sermon->published_at)->format('j M Y') }}</p>
            </article>
        @empty
            <p class="rounded-[2px] border border-dashed border-navy/20 bg-parchment/40 px-5 py-8 text-sm text-ink/70">No sermons published yet.</p>
        @endforelse
    </div>
</x-layouts.embed>
