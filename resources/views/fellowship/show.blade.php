@php
    $comments = $comments ?? collect();
    $commentsByParent = $commentsByParent ?? collect();
    $authors = $authors ?? [];
    $reactionCounts = $reactionCounts ?? [];
    $reactionLabels = ['amen' => 'Amen', 'pray' => 'Praying', 'love' => 'Love', 'hope' => 'Hope'];
    $canDelete = $canModerate || $isOwner;
@endphp

<x-app-layout :title="'Fellowship post'">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-gold">Kingdom Connect</p>
            <h2 class="mt-2 font-display text-3xl text-navy">{{ $post->title ?: 'A note from fellowship' }}</h2>
            <p class="mt-2 text-xs text-ink/55">
                {{ $authors[$post->user_id] ?? 'Church member' }}
                <span class="mx-2 text-navy/20">·</span>
                {{ $post->published_at?->format('j M Y, g:i a') ?? $post->created_at?->format('j M Y, g:i a') }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-badge tone="gold">{{ strtoupper($post->type) }}</x-badge>
            <x-badge :tone="$post->status === 'published' ? 'emerald' : 'slate'">{{ ucfirst($post->status) }}</x-badge>
        </div>
    </div>

    <div class="mt-7 grid gap-6 lg:grid-cols-[1fr_300px] lg:items-start">
        <div class="space-y-6">
            <x-card title="Post" eyebrow="Fellowship">
                @if ($post->scripture_reference)
                    <p class="mb-5 border-l-2 border-gold pl-4 font-display text-lg text-navy">{{ $post->scripture_reference }}</p>
                @endif
                <div class="whitespace-pre-line text-sm leading-8 text-ink/80">{{ $post->body }}</div>

                @if ($post->media_path)
                    <div class="mt-7 border-t border-navy/10 pt-6">
                        @if (in_array(pathinfo($post->media_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'webp']))
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->media_path) }}" alt="{{ $post->media_caption ?: 'Post attachment' }}" class="w-full rounded-[2px] border border-navy/10">
                        @else
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->media_path) }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-navy underline decoration-gold underline-offset-4 hover:text-gold">Open attachment</a>
                        @endif
                        @if ($post->media_caption)
                            <p class="mt-2 text-xs text-ink/55">{{ $post->media_caption }}</p>
                        @endif
                    </div>
                @endif
            </x-card>

            <x-card title="Comments" eyebrow="Conversation" description="{{ number_format($comments->count()) }} recorded responses.">
                @if ($comments->count())
                    <div class="space-y-6">
                        @foreach ($commentsByParent->get(0, collect()) as $comment)
                            <div class="border-b border-navy/10 pb-5 last:border-0 last:pb-0">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-navy">{{ $authors[$comment->user_id] ?? 'Church member' }}</p>
                                        <p class="mt-0.5 text-[11px] text-ink/50">{{ $comment->created_at?->format('j M Y, g:i a') }}</p>
                                    </div>
                                    @if ((int) $comment->user_id === (int) auth()->id() || $canModerate)
                                        <form method="POST" action="{{ route('fellowship.comments.destroy', $comment) }}" data-confirm="Remove this comment?">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="ghost" size="sm">Remove</x-button>
                                        </form>
                                    @endif
                                </div>
                                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-ink/75">{{ $comment->body }}</p>

                                @foreach ($commentsByParent->get($comment->id, collect()) as $reply)
                                    <div class="mt-4 ml-4 border-l border-gold/40 pl-4">
                                        <p class="text-xs font-semibold text-navy">{{ $authors[$reply->user_id] ?? 'Church member' }} <span class="font-normal text-ink/45">{{ $reply->created_at?->format('j M Y') }}</span></p>
                                        <p class="mt-1 text-sm leading-7 text-ink/70">{{ $reply->body }}</p>
                                    </div>
                                @endforeach

                                <x-button type="button" variant="ghost" size="sm" data-toggle-target="#reply-{{ $comment->id }}">Reply</x-button>
                                <div id="reply-{{ $comment->id }}" hidden class="mt-3">
                                    <form method="POST" action="{{ route('fellowship.comments.store', $post) }}" class="space-y-3">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                        <x-form-input name="body" type="textarea" label="Reply" :rows="3" required />
                                        <x-button type="submit" size="sm">Post reply</x-button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state compact title="No comments yet" description="Begin the conversation with a gracious response." />
                @endif

                <div class="mt-7 border-t border-navy/10 pt-6">
                    <form method="POST" action="{{ route('fellowship.comments.store', $post) }}" class="space-y-4">
                        @csrf
                        <x-form-input name="body" type="textarea" label="Add a comment" :rows="4" placeholder="Write a response" required />
                        <x-button type="submit">Post comment</x-button>
                    </form>
                </div>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Respond" eyebrow="Reactions">
                <div class="space-y-2">
                    @foreach ($reactionLabels as $key => $label)
                        <button type="button"
                                data-reaction="{{ $key }}"
                                data-url="{{ route('fellowship.reactions.toggle', $post) }}"
                                aria-pressed="{{ $myReaction === $key ? 'true' : 'false' }}"
                                class="flex w-full items-center justify-between rounded-[2px] border border-navy/15 px-3 py-2 text-sm font-semibold text-navy transition-colors hover:border-gold {{ $myReaction === $key ? 'is-active border-gold bg-parchment/60' : '' }}">
                            <span>{{ $label }}</span>
                            <span data-reaction-count>{{ number_format($reactionCounts[$key] ?? 0) }}</span>
                        </button>
                    @endforeach
                </div>
            </x-card>

            <x-card title="Actions" eyebrow="Keep this post">
                <div class="space-y-3">
                    <form method="POST" action="{{ route('fellowship.posts.bookmark', $post) }}">
                        @csrf
                        <x-button type="submit" variant="secondary" :full="true">{{ $bookmarked ? 'Remove bookmark' : 'Bookmark post' }}</x-button>
                    </form>

                    <form method="POST" action="{{ route('fellowship.posts.report', $post) }}" class="space-y-3">
                        @csrf
                        <label for="report-reason" class="block text-xs font-semibold text-navy">Report reason</label>
                        <select id="report-reason" name="reason" class="block w-full rounded-[2px] border border-navy/15 bg-white px-3 py-2 text-sm">
                            @foreach (['inappropriate' => 'Inappropriate', 'misinformation' => 'Misinformation', 'spam' => 'Spam', 'harassment' => 'Harassment', 'other' => 'Other'] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-form-input name="details" type="textarea" label="Details" :rows="3" placeholder="Optional context" />
                        <x-button type="submit" variant="ghost" :full="true">Submit report</x-button>
                    </form>

                    @if ($canModerate)
                        <div class="border-t border-navy/10 pt-4">
                            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.16em] text-gold">Moderation</p>
                            <div class="space-y-2">
                                <form method="POST" action="{{ route('fellowship.posts.status', $post) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="published">
                                    <x-button type="submit" variant="emerald" :full="true" size="sm">Publish</x-button>
                                </form>
                                <form method="POST" action="{{ route('fellowship.posts.status', $post) }}" data-confirm="Flag this post?">
                                    @csrf
                                    <input type="hidden" name="status" value="flagged">
                                    <x-button type="submit" variant="secondary" :full="true" size="sm">Flag</x-button>
                                </form>
                                <form method="POST" action="{{ route('fellowship.posts.status', $post) }}" data-confirm="Hide this post?">
                                    @csrf
                                    <input type="hidden" name="status" value="hidden">
                                    <x-button type="submit" variant="secondary" :full="true" size="sm">Hide</x-button>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if ($canDelete)
                        <form method="POST" action="{{ route('fellowship.posts.destroy', $post) }}" data-confirm="Remove this post permanently?">
                            @csrf
                            @method('DELETE')
                            <x-button type="submit" variant="danger" :full="true" size="sm">Remove post</x-button>
                        </form>
                    @endif
                </div>
            </x-card>

            <x-button :href="route('fellowship.index')" variant="ghost">← Back to fellowship</x-button>
        </div>
    </div>
</x-app-layout>
