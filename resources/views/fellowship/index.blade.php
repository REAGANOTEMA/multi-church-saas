@php
    $posts = $posts ?? collect();
    $authors = $authors ?? [];
    $commentCounts = $commentCounts ?? [];
    $reactionCounts = $reactionCounts ?? [];
    $reactionTypeCounts = $reactionTypeCounts ?? [];
    $bookmarkedIds = $bookmarkedIds ?? [];
    $myReactions = $myReactions ?? [];
    $types = $types ?? [];
    $stats = $stats ?? [];
    $canModerate = $canModerate ?? false;
    $pendingPosts = $pendingPosts ?? collect();
    $openReports = $openReports ?? 0;
    $prayerRequests = $prayerRequests ?? collect();
    $prayerCounts = $prayerCounts ?? [];
    $reactionLabels = ['amen' => 'Amen', 'pray' => 'Praying', 'love' => 'Love', 'hope' => 'Hope'];
    $typeOptions = ['encouragement' => 'Encouragement', 'prayer' => 'Prayer', 'question' => 'Question', 'testimony' => 'Testimony', 'devotion' => 'Devotion', 'announcement' => 'Announcement'];
@endphp

<x-app-layout :title="'Fellowship'">
    <div class="flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Kingdom Connect</p>
            <h2 class="mt-2 font-display text-3xl text-navy sm:text-4xl">Fellowship, in days and seasons.</h2>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-ink/60">A quiet place to share what the church is living, praying and learning together.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <x-button :href="route('testimonies.index')" variant="secondary" size="sm">Testimonies</x-button>
            <x-button :href="route('devotionals.index')" variant="secondary" size="sm">Devotionals</x-button>
            <x-button type="button" data-toggle-target="#fellowship-composer" size="sm">Share a post</x-button>
        </div>
    </div>

    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Published posts" :value="number_format($stats['posts'] ?? 0)" hint="Visible to the church" />
        <x-stat-card label="Comments" :value="number_format($stats['comments'] ?? 0)" hint="Conversation in fellowship" tone="gold" />
        <x-stat-card label="Reactions" :value="number_format($stats['reactions'] ?? 0)" hint="Recorded responses" tone="emerald" />
        <x-stat-card label="Bookmarks" :value="number_format($stats['bookmarks'] ?? 0)" hint="Saved by members" tone="dark" />
    </section>

    <div id="fellowship-composer" hidden class="mt-6">
        <x-card title="Share with the church" eyebrow="New post" description="Keep it specific, gracious and rooted in what God is doing.">
            <form method="POST" action="{{ route('fellowship.posts.store') }}" class="space-y-5" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-5 sm:grid-cols-3">
                    <x-form-select name="type" label="Kind of post" :options="$typeOptions" value="encouragement" required />
                    <x-form-input name="title" label="Title" placeholder="A short heading" maxlength="191" />
                    <x-form-input name="scripture_reference" label="Scripture" placeholder="e.g. Psalm 23:1" maxlength="255" />
                </div>
                <x-form-input name="body" type="textarea" label="Your post" :rows="5" placeholder="Write your encouragement, prayer request or question" required />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-form-input name="media" type="file" label="Attachment" accept="image/jpeg,image/png,image/webp,application/pdf" help="Optional image or PDF, up to 10 MB." />
                    <x-form-input name="media_caption" label="Attachment caption" placeholder="Describe the attachment" maxlength="255" />
                </div>
                <div class="flex justify-end">
                    <x-button type="submit">Publish post</x-button>
                </div>
            </form>
        </x-card>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_300px] lg:items-start">
        <div>
            <x-card :padded="false">
                <x-slot:actions>
                    <form method="GET" action="{{ route('fellowship.index') }}" class="flex flex-wrap gap-2" role="search">
                        <x-form-select name="type" label="Type" :options="['' => 'All types'] + $types" :value="$type" />
                        <div class="w-44">
                            <x-form-input name="search" type="search" label="Search" :value="$search" placeholder="Words or scripture" />
                        </div>
                        <div class="self-end">
                            <x-button type="submit" size="sm">Filter</x-button>
                        </div>
                    </form>
                </x-slot:actions>

                @if ($posts->count())
                    <div class="divide-y divide-navy/10">
                        @foreach ($posts as $post)
                            <article class="px-6 py-7">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-badge tone="gold">{{ strtoupper($post->type) }}</x-badge>
                                    @if ($post->scripture_reference)
                                        <span class="text-xs font-medium text-navy/60">{{ $post->scripture_reference }}</span>
                                    @endif
                                    @if (in_array($post->id, $bookmarkedIds))
                                        <x-badge tone="emerald">Saved</x-badge>
                                    @endif
                                </div>

                                @if ($post->title)
                                    <h3 class="mt-4 font-display text-2xl text-navy">
                                        <a href="{{ route('fellowship.posts.show', $post) }}" class="hover:text-gold">{{ $post->title }}</a>
                                    </h3>
                                @endif

                                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink/75">{{ \Illuminate\Support\Str::limit($post->body, 360) }}</p>

                                <p class="mt-4 text-xs text-ink/50">
                                    {{ $authors[$post->user_id] ?? 'Church member' }}
                                    <span class="mx-2 text-navy/20">·</span>
                                    {{ $post->published_at?->format('j M Y') ?? $post->created_at?->format('j M Y') }}
                                </p>

                                <div class="mt-5 flex flex-wrap items-center gap-2">
                                    @foreach ($reactionLabels as $key => $label)
                                        <button type="button"
                                                data-reaction="{{ $key }}"
                                                data-url="{{ route('fellowship.reactions.toggle', $post) }}"
                                                aria-pressed="{{ ($myReactions[$post->id] ?? '') === $key ? 'true' : 'false' }}"
                                                class="inline-flex items-center gap-1.5 rounded-[2px] border border-navy/15 px-2.5 py-1.5 text-xs font-semibold text-navy transition-colors hover:border-gold {{ ($myReactions[$post->id] ?? '') === $key ? 'is-active border-gold bg-parchment/60' : '' }}">
                                            {{ $label }}
                                            <span data-reaction-count>{{ number_format($reactionTypeCounts[$post->id][$key] ?? 0) }}</span>
                                        </button>
                                    @endforeach

                                    <span class="ml-1 text-xs text-ink/55">{{ number_format($commentCounts[$post->id] ?? 0) }} comments</span>
                                    <span class="text-xs text-ink/55">{{ number_format($reactionCounts[$post->id] ?? 0) }} reactions</span>
                                </div>

                                <div class="mt-5 flex flex-wrap items-center gap-3 border-t border-navy/10 pt-4">
                                    <x-button :href="route('fellowship.posts.show', $post)" variant="ghost" size="sm">Read post</x-button>
                                    <form method="POST" action="{{ route('fellowship.posts.bookmark', $post) }}">
                                        @csrf
                                        <x-button type="submit" variant="secondary" size="sm">{{ in_array($post->id, $bookmarkedIds) ? 'Remove bookmark' : 'Bookmark' }}</x-button>
                                    </form>
                                    <form method="POST" action="{{ route('fellowship.posts.report', $post) }}" class="flex items-center gap-2">
                                        @csrf
                                        <label class="sr-only" for="reason-{{ $post->id }}">Report reason</label>
                                        <select id="reason-{{ $post->id }}" name="reason" class="rounded-[2px] border border-navy/15 bg-white px-2 py-1.5 text-xs text-ink">
                                            @foreach (['inappropriate' => 'Inappropriate', 'misinformation' => 'Misinformation', 'spam' => 'Spam', 'harassment' => 'Harassment', 'other' => 'Other'] as $value => $label)
                                                <option value="{{ $value }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <x-button type="submit" variant="ghost" size="sm">Report</x-button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="border-t border-navy/10 px-6 py-4">{{ $posts->links() }}</div>
                @else
                    <div class="p-6">
                        <x-empty-state :title="$search !== '' ? 'No posts match your filter' : 'The fellowship feed is quiet'" :description="$search !== '' ? 'Try another word or type.' : 'Be the first to share an encouragement with the church.'">
                            <x-slot:action><x-button type="button" data-toggle-target="#fellowship-composer" size="sm">Share a post</x-button></x-slot:action>
                        </x-empty-state>
                    </div>
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Prayer together" eyebrow="Open requests" description="Requests marked public by the church.">
                @if ($prayerRequests->count())
                    <div class="space-y-4">
                        @foreach ($prayerRequests as $request)
                            <div class="border-b border-navy/10 pb-4 last:border-0 last:pb-0">
                                <p class="text-sm font-semibold text-navy">{{ $request->title }}</p>
                                <p class="mt-1 text-xs text-ink/55">{{ number_format($prayerCounts[$request->id] ?? 0) }} praying</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state compact title="No public requests" description="Open prayer requests will appear here." />
                @endif
            </x-card>

            @if ($canModerate)
                <x-card title="Moderation" eyebrow="Church care" description="Keep the fellowship feed faithful and safe.">
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between"><dt class="text-ink/55">Awaiting review</dt><dd class="font-semibold text-navy">{{ number_format($pendingPosts->count()) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Open reports</dt><dd class="font-semibold text-navy">{{ number_format($openReports) }}</dd></div>
                    </dl>

                    @if ($pendingPosts->count())
                        <div class="mt-5 space-y-4 border-t border-navy/10 pt-5">
                            @foreach ($pendingPosts as $pending)
                                <div>
                                    <p class="text-sm font-semibold text-navy">{{ $pending->title ?: \Illuminate\Support\Str::limit($pending->body, 70) }}</p>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('fellowship.posts.status', $pending) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="published">
                                            <x-button type="submit" size="sm" variant="emerald">Publish</x-button>
                                        </form>
                                        <form method="POST" action="{{ route('fellowship.posts.status', $pending) }}" data-confirm="Hide this post?">
                                            @csrf
                                            <input type="hidden" name="status" value="hidden">
                                            <x-button type="submit" size="sm" variant="danger">Hide</x-button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </x-card>
            @endif
        </div>
    </div>
</x-app-layout>
