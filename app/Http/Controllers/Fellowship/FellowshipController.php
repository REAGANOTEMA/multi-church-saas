<?php

namespace App\Http\Controllers\Fellowship;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostBookmark;
use App\Models\PostComment;
use App\Models\PostReaction;
use App\Models\PostReport;
use App\Models\PrayerParticipation;
use App\Models\PrayerRequest;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FellowshipController extends Controller
{
    private const TYPES = ['encouragement', 'prayer', 'question', 'testimony', 'devotion', 'announcement'];

    private const STATUSES = ['published', 'pending', 'draft', 'hidden', 'flagged'];

    private const REACTIONS = ['amen', 'pray', 'love', 'hope'];

    private const REPORT_REASONS = ['inappropriate', 'misinformation', 'spam', 'harassment', 'other'];

    public function index(Request $request)
    {
        $churchId = $this->churchId();

        $filters = $request->validate([
            'type' => ['nullable', 'string', 'max:40', Rule::in(self::TYPES)],
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $type = $filters['type'] ?? '';
        $search = trim($filters['search'] ?? '');

        $posts = Post::where('church_id', $churchId)
            ->where('status', 'published')
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%")
                        ->orWhere('scripture_reference', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('pinned_at')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $postIds = $posts->pluck('id')->all();
        $authorIds = $posts->pluck('user_id')->unique()->all();

        $authors = User::where('church_id', $churchId)
            ->whereIn('id', $authorIds)
            ->pluck('name', 'id')
            ->all();

        $commentCounts = PostComment::where('church_id', $churchId)
            ->where('status', 'published')
            ->whereIn('post_id', $postIds)
            ->selectRaw('post_id, COUNT(*) as count')
            ->groupBy('post_id')
            ->pluck('count', 'post_id')
            ->all();

        $reactionCounts = PostReaction::where('church_id', $churchId)
            ->whereIn('post_id', $postIds)
            ->selectRaw('post_id, COUNT(*) as count')
            ->groupBy('post_id')
            ->pluck('count', 'post_id')
            ->all();

        $reactionRows = PostReaction::where('church_id', $churchId)
            ->whereIn('post_id', $postIds)
            ->get(['post_id', 'reaction']);

        $reactionTypeCounts = [];
        foreach ($reactionRows as $reaction) {
            $reactionTypeCounts[$reaction->post_id][$reaction->reaction] = ($reactionTypeCounts[$reaction->post_id][$reaction->reaction] ?? 0) + 1;
        }

        $bookmarkedIds = PostBookmark::where('church_id', $churchId)
            ->where('user_id', auth()->id())
            ->whereIn('post_id', $postIds)
            ->pluck('post_id')
            ->all();

        $myReactions = PostReaction::where('church_id', $churchId)
            ->where('user_id', auth()->id())
            ->whereIn('post_id', $postIds)
            ->pluck('reaction', 'post_id')
            ->all();

        $types = Post::where('church_id', $churchId)
            ->where('status', 'published')
            ->distinct()
            ->orderBy('type')
            ->pluck('type', 'type')
            ->all();

        $stats = [
            'posts' => Post::where('church_id', $churchId)->where('status', 'published')->count(),
            'comments' => PostComment::where('church_id', $churchId)->where('status', 'published')->count(),
            'reactions' => PostReaction::where('church_id', $churchId)->count(),
            'bookmarks' => PostBookmark::where('church_id', $churchId)->count(),
        ];

        $canModerate = $this->canModerate();

        $pendingPosts = $canModerate
            ? Post::where('church_id', $churchId)->where('status', 'pending')->latest()->take(5)->get(['id', 'title', 'body', 'type', 'created_at'])
            : collect();

        $openReports = $canModerate
            ? PostReport::where('church_id', $churchId)->where('status', 'open')->count()
            : 0;

        $prayerRequests = PrayerRequest::where('church_id', $churchId)
            ->where('is_confidential', false)
            ->where('status', 'open')
            ->latest()
            ->take(3)
            ->get(['id', 'title', 'created_at']);

        $prayerCounts = PrayerParticipation::where('church_id', $churchId)
            ->whereIn('prayer_request_id', $prayerRequests->pluck('id')->all())
            ->selectRaw('prayer_request_id, COUNT(*) as count')
            ->groupBy('prayer_request_id')
            ->pluck('count', 'prayer_request_id')
            ->all();

        return view('fellowship.index', compact(
            'posts',
            'authors',
            'commentCounts',
            'reactionCounts',
            'reactionTypeCounts',
            'bookmarkedIds',
            'myReactions',
            'types',
            'stats',
            'type',
            'search',
            'canModerate',
            'pendingPosts',
            'openReports',
            'prayerRequests',
            'prayerCounts'
        ));
    }

    public function store(Request $request)
    {
        $churchId = $this->churchId();

        $data = $request->validate([
            'type' => ['required', 'string', 'max:40', Rule::in(self::TYPES)],
            'title' => ['nullable', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:20000'],
            'scripture_reference' => ['nullable', 'string', 'max:255'],
            'media' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf'],
            'media_caption' => ['nullable', 'string', 'max:255'],
        ]);

        $mediaPath = $request->hasFile('media')
            ? $request->file('media')->store('fellowship', 'public')
            : null;

        Post::create([
            'church_id' => $churchId,
            'user_id' => auth()->id(),
            'type' => $data['type'],
            'title' => $data['title'] ?? null,
            'body' => $data['body'],
            'scripture_reference' => $data['scripture_reference'] ?? null,
            'media_path' => $mediaPath,
            'media_caption' => $data['media_caption'] ?? null,
            'visibility' => 'church',
            'status' => 'published',
            'published_at' => now(),
        ]);

        return redirect()->back()->with('status', 'Post published to fellowship.');
    }

    public function show(Post $post)
    {
        $churchId = $this->churchId();
        $post = $this->tenantPost($post->getKey(), $churchId);

        $isOwner = (int) $post->user_id === (int) auth()->id();
        $canModerate = $this->canModerate();

        abort_unless($post->status === 'published' || $isOwner || $canModerate, 404);

        $comments = PostComment::where('church_id', $churchId)
            ->where('post_id', $post->id)
            ->where('status', 'published')
            ->orderBy('created_at')
            ->get();

        $authorIds = $comments->pluck('user_id')->push($post->user_id)->unique()->all();

        $authors = User::where('church_id', $churchId)
            ->whereIn('id', $authorIds)
            ->pluck('name', 'id')
            ->all();

        $reactionCounts = PostReaction::where('church_id', $churchId)
            ->where('post_id', $post->id)
            ->selectRaw('reaction, COUNT(*) as count')
            ->groupBy('reaction')
            ->pluck('count', 'reaction')
            ->all();

        $myReaction = PostReaction::where('church_id', $churchId)
            ->where('post_id', $post->id)
            ->where('user_id', auth()->id())
            ->value('reaction');

        $bookmarked = PostBookmark::where('church_id', $churchId)
            ->where('post_id', $post->id)
            ->where('user_id', auth()->id())
            ->exists();

        $commentsByParent = $comments->groupBy(fn ($comment) => $comment->parent_id ?? 0);

        return view('fellowship.show', compact(
            'post',
            'comments',
            'commentsByParent',
            'authors',
            'reactionCounts',
            'myReaction',
            'bookmarked',
            'canModerate',
            'isOwner'
        ));
    }

    public function updateStatus(Request $request, Post $post)
    {
        $churchId = $this->churchId();
        abort_unless($this->canModerate(), 403);

        $post = $this->tenantPost($post->getKey(), $churchId);

        $data = $request->validate([
            'status' => ['required', 'string', 'max:20', Rule::in(self::STATUSES)],
        ]);

        $publishedAt = $data['status'] === 'published'
            ? ($post->published_at ?: now())
            : $post->published_at;

        $post->update([
            'status' => $data['status'],
            'published_at' => $publishedAt,
        ]);

        return redirect()->back()->with('status', 'Post status updated.');
    }

    public function status(Request $request, Post $post)
    {
        return $this->updateStatus($request, $post);
    }

    public function destroy(Post $post)
    {
        $churchId = $this->churchId();
        $post = $this->tenantPost($post->getKey(), $churchId);

        abort_unless($this->canModerate() || (int) $post->user_id === (int) auth()->id(), 403);

        $post->delete();

        return redirect()->back()->with('status', 'Post removed.');
    }

    public function bookmark(Post $post)
    {
        $churchId = $this->churchId();
        $post = $this->tenantPost($post->getKey(), $churchId, true);

        $bookmark = PostBookmark::where('church_id', $churchId)
            ->where('post_id', $post->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($bookmark) {
            $bookmark->delete();

            return redirect()->back()->with('status', 'Bookmark removed.');
        }

        PostBookmark::create([
            'church_id' => $churchId,
            'post_id' => $post->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('status', 'Post bookmarked.');
    }

    public function toggleBookmark(Post $post)
    {
        return $this->bookmark($post);
    }

    public function report(Request $request, Post $post)
    {
        $churchId = $this->churchId();
        $post = $this->tenantPost($post->getKey(), $churchId, true);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:100', Rule::in(self::REPORT_REASONS)],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $attributes = [
            'church_id' => $churchId,
            'post_id' => $post->id,
            'reporter_id' => auth()->id(),
        ];

        $report = PostReport::where($attributes)->where('status', 'open')->first();

        if ($report) {
            $report->update([
                'reason' => $data['reason'],
                'details' => $data['details'] ?? null,
            ]);
        } else {
            PostReport::create($attributes + [
                'reason' => $data['reason'],
                'details' => $data['details'] ?? null,
                'status' => 'open',
            ]);
        }

        return redirect()->back()->with('status', 'Report submitted for review.');
    }

    private function churchId(): int
    {
        $church = app(TenantContext::class)->current();
        abort_unless($church, 403);

        return (int) $church->id;
    }

    private function tenantPost(int|string $id, int $churchId, bool $publishedOnly = false): Post
    {
        $query = Post::where('church_id', $churchId)->where('id', $id);

        if ($publishedOnly) {
            $query->where('status', 'published');
        }

        $post = $query->first();
        abort_unless($post, 404);

        return $post;
    }

    private function canModerate(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        return $user->hasRole('senior_pastor')
            || $user->hasRole('pastor')
            || $user->hasRole('church_admin')
            || $user->hasRole('super_admin');
    }
}
