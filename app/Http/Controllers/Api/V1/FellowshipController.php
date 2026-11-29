<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostBookmark;
use App\Models\PostComment;
use App\Models\PostReaction;
use App\Models\PostReport;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FellowshipController extends Controller
{
    private const KINDS = ['encouragement', 'prayer', 'question', 'testimony', 'devotion', 'announcement'];

    private const REACTIONS = ['amen', 'pray', 'love', 'praise', 'thanks', 'encourage'];

    private const REPORT_REASONS = ['inappropriate', 'misinformation', 'spam', 'harassment', 'other'];

    public function index(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        $filters = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'kind' => ['sometimes', 'string', 'max:40', Rule::in(self::KINDS)],
            'type' => ['sometimes', 'string', 'max:40', Rule::in(self::KINDS)],
            'search' => ['sometimes', 'string', 'max:120'],
        ]);

        $kind = $filters['kind'] ?? $filters['type'] ?? null;
        $search = trim((string) ($filters['search'] ?? ''));
        $perPage = (int) ($filters['per_page'] ?? 15);

        $posts = Post::forChurch($churchId)
            ->where('status', 'published')
            ->when($kind, fn ($query) => $query->where('type', $kind))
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
            ->paginate($perPage)
            ->withQueryString();

        $postIds = $posts->pluck('id')->map(fn ($id) => (int) $id)->all();
        $authors = $this->authors($churchId, $posts->pluck('user_id')->all());
        $commentCounts = $this->commentCounts($churchId, $postIds);
        $reactionCounts = $this->reactionCounts($churchId, $postIds);
        $viewerReactions = PostReaction::forChurch($churchId)
            ->where('user_id', $user->id)
            ->whereIn('post_id', $postIds)
            ->pluck('reaction', 'post_id')
            ->all();
        $bookmarkedIds = PostBookmark::forChurch($churchId)
            ->where('user_id', $user->id)
            ->whereIn('post_id', $postIds)
            ->pluck('post_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return response()->json($posts->through(function (Post $post) use (
            $authors,
            $commentCounts,
            $reactionCounts,
            $viewerReactions,
            $bookmarkedIds
        ): array {
            $id = (int) $post->id;

            return $this->postPayload(
                $post,
                $authors[(int) $post->user_id] ?? null,
                (int) ($commentCounts[$id] ?? 0),
                $reactionCounts[$id] ?? [],
                $viewerReactions[$id] ?? null,
                in_array($id, $bookmarkedIds, true)
            );
        }));
    }

    public function show(Request $request, TenantContext $context, int $post)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);
        $record = $this->visiblePost($churchId, $post, $user);

        $comments = PostComment::forChurch($churchId)
            ->where('post_id', $record->id)
            ->where('status', 'published')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $authorIds = $comments->pluck('user_id')->push($record->user_id)->unique()->all();
        $authors = $this->authors($churchId, $authorIds);
        $counts = $this->reactionCounts($churchId, [(int) $record->id]);
        $viewerReaction = PostReaction::forChurch($churchId)
            ->where('post_id', $record->id)
            ->where('user_id', $user->id)
            ->value('reaction');
        $bookmarked = PostBookmark::forChurch($churchId)
            ->where('post_id', $record->id)
            ->where('user_id', $user->id)
            ->exists();

        return response()->json([
            'post' => $this->postPayload(
                $record,
                $authors[(int) $record->user_id] ?? null,
                $comments->count(),
                $counts[(int) $record->id] ?? [],
                $viewerReaction,
                $bookmarked
            ),
            'comments' => $this->threadComments($comments, $authors, (int) $user->id),
            'can_moderate' => $this->canModerate($user),
        ]);
    }

    public function store(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        $data = $request->validate([
            'kind' => ['required_without:type', 'string', 'max:40', Rule::in(self::KINDS)],
            'type' => ['sometimes', 'string', 'max:40', Rule::in(self::KINDS)],
            'title' => ['nullable', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:20000'],
            'scripture_reference' => ['nullable', 'string', 'max:255'],
        ]);

        $post = Post::create([
            'church_id' => $churchId,
            'user_id' => $user->id,
            'type' => $data['kind'] ?? $data['type'],
            'title' => $data['title'] ?? null,
            'body' => $data['body'],
            'scripture_reference' => $data['scripture_reference'] ?? null,
            'visibility' => 'church',
            'status' => 'published',
            'published_at' => now(),
        ]);

        return response()->json([
            'message' => 'Post published.',
            'post' => $this->postPayload($post, $this->authorSummary($user), 0, [], null, false),
        ], 201);
    }

    public function storeComment(Request $request, TenantContext $context, int $post)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);
        $record = $this->visiblePost($churchId, $post, $user);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:10000'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('post_comments', 'id')->where(function ($query) use ($churchId, $record): void {
                    $query->where('church_id', $churchId)
                        ->where('post_id', $record->id)
                        ->whereNull('deleted_at');
                }),
            ],
        ]);

        $comment = PostComment::create([
            'church_id' => $churchId,
            'post_id' => $record->id,
            'user_id' => $user->id,
            'parent_id' => $data['parent_id'] ?? null,
            'body' => $data['body'],
            'status' => 'published',
        ]);

        return response()->json([
            'message' => 'Comment added.',
            'comment' => $this->commentPayload($comment, $this->authorSummary($user), (int) $user->id),
        ], 201);
    }

    public function updateComment(Request $request, TenantContext $context, int $post, ?int $comment = null)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);
        [$record, $target] = $this->commentContext($churchId, $post, $comment, $user);

        $data = $request->validate(['body' => ['required', 'string', 'max:10000']]);

        $target->update([
            'body' => $data['body'],
            'edited_at' => now(),
        ]);

        return response()->json([
            'message' => 'Comment updated.',
            'comment' => $this->commentPayload($target, $this->authorSummary($user), (int) $user->id),
        ]);
    }

    public function destroyComment(Request $request, TenantContext $context, int $post, ?int $comment = null)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);
        [$record, $target] = $this->commentContext($churchId, $post, $comment, $user);

        $target->delete();

        return response()->json(['message' => 'Comment removed.', 'id' => (int) $target->id]);
    }

    public function toggleReaction(Request $request, TenantContext $context, int $post)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);
        $record = $this->visiblePost($churchId, $post, $user);

        $data = $request->validate([
            'reaction' => ['required', 'string', Rule::in(self::REACTIONS)],
        ]);

        $value = $data['reaction'];

        $result = DB::transaction(function () use ($churchId, $record, $user, $value): array {
            $existing = PostReaction::forChurch($churchId)
                ->where('post_id', $record->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $existing) {
                PostReaction::create([
                    'church_id' => $churchId,
                    'post_id' => $record->id,
                    'user_id' => $user->id,
                    'reaction' => $value,
                ]);

                return ['reaction' => $value, 'created' => true];
            }

            if ($existing->reaction === $value) {
                $existing->delete();

                return ['reaction' => null, 'created' => false];
            }

            $existing->update(['reaction' => $value]);

            return ['reaction' => $value, 'created' => false];
        });

        $counts = $this->reactionCounts($churchId, [(int) $record->id]);

        return response()->json([
            'post_id' => (int) $record->id,
            'viewer_reaction' => $result['reaction'],
            'reactions' => $this->reactionSummary($counts[(int) $record->id] ?? []),
        ], $result['created'] ? 201 : 200);
    }

    public function toggleBookmark(Request $request, TenantContext $context, int $post)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);
        $record = $this->visiblePost($churchId, $post, $user);

        $result = DB::transaction(function () use ($churchId, $record, $user): array {
            $existing = PostBookmark::forChurch($churchId)
                ->where('post_id', $record->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                $existing->delete();

                return ['bookmarked' => false];
            }

            PostBookmark::create([
                'church_id' => $churchId,
                'post_id' => $record->id,
                'user_id' => $user->id,
            ]);

            return ['bookmarked' => true];
        });

        return response()->json([
            'post_id' => (int) $record->id,
            'bookmarked' => $result['bookmarked'],
        ], $result['bookmarked'] ? 201 : 200);
    }

    public function report(Request $request, TenantContext $context, ?int $post = null)
    {
        $churchId = $this->churchId($context);
        $user = $this->user($request);

        $postRules = $post !== null
            ? ['sometimes', 'integer']
            : ['required_without:comment_id', 'integer'];
        $commentRules = $post !== null
            ? ['sometimes', 'integer']
            : ['required_without:post_id', 'integer'];

        $data = $request->validate([
            'post_id' => $postRules,
            'comment_id' => $commentRules,
            'reason' => ['required', 'string', 'max:100', Rule::in(self::REPORT_REASONS)],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $postId = $post ?? ($data['post_id'] ?? null);
        $commentId = $data['comment_id'] ?? null;

        abort_if($postId === null && $commentId === null, 422, 'A post or comment is required.');

        if ($commentId !== null) {
            $comment = PostComment::forChurch($churchId)
                ->whereKey($commentId)
                ->firstOrFail();

            if ($postId !== null && (int) $comment->post_id !== (int) $postId) {
                abort(404);
            }

            $postId = (int) $comment->post_id;
        }

        $this->visiblePost($churchId, (int) $postId, $user);

        $attributes = [
            'church_id' => $churchId,
            'post_id' => (int) $postId,
            'comment_id' => $commentId === null ? null : (int) $commentId,
            'reporter_id' => $user->id,
        ];

        $report = PostReport::where($attributes)->where('status', 'open')->first();
        $created = $report === null;

        if ($report) {
            $report->update([
                'reason' => $data['reason'],
                'details' => $data['details'] ?? null,
            ]);
        } else {
            $report = PostReport::create($attributes + [
                'reason' => $data['reason'],
                'details' => $data['details'] ?? null,
                'status' => 'open',
            ]);
        }

        return response()->json([
            'message' => 'Report submitted for review.',
            'report' => $this->reportPayload($report),
        ], $created ? 201 : 200);
    }

    private function churchId(TenantContext $context): int
    {
        $churchId = $context->trustedId();
        abort_unless($churchId, 403, 'Church context required.');

        return (int) $churchId;
    }

    private function user(Request $request): User
    {
        $user = $request->user();
        abort_unless($user, 401);

        return $user;
    }

    private function canModerate(User $user): bool
    {
        return $user->hasPermission('fellowship.manage');
    }

    private function visiblePost(int $churchId, int $postId, User $user): Post
    {
        $post = Post::forChurch($churchId)->whereKey($postId)->first();
        abort_unless($post, 404);

        $isOwner = (int) $post->user_id === (int) $user->id;
        abort_unless($post->status === 'published' || $isOwner || $this->canModerate($user), 404);

        return $post;
    }

    private function commentContext(int $churchId, int $postId, ?int $commentId, User $user): array
    {
        if ($commentId === null) {
            $target = PostComment::forChurch($churchId)->whereKey($postId)->firstOrFail();
            $record = $this->visiblePost($churchId, (int) $target->post_id, $user);
            $target = $this->ownedComment($churchId, (int) $record->id, (int) $target->id, $user);

            return [$record, $target];
        }

        $record = $this->visiblePost($churchId, $postId, $user);

        return [$record, $this->ownedComment($churchId, (int) $record->id, $commentId, $user)];
    }

    private function ownedComment(int $churchId, int $postId, int $commentId, User $user): PostComment
    {
        $comment = PostComment::forChurch($churchId)
            ->whereKey($commentId)
            ->where('post_id', $postId)
            ->first();

        abort_unless($comment, 404);
        abort_unless((int) $comment->user_id === (int) $user->id, 403);

        return $comment;
    }

    private function authors(int $churchId, array $ids): array
    {
        $authors = [];

        foreach (User::where('church_id', $churchId)->whereIn('id', $ids)->get(['id', 'name', 'avatar_path']) as $user) {
            $authors[(int) $user->id] = $this->authorSummary($user);
        }

        return $authors;
    }

    private function authorSummary(User $user): array
    {
        return [
            'id' => (int) $user->id,
            'name' => $user->name,
            'avatar_path' => $user->avatar_path,
        ];
    }

    private function commentCounts(int $churchId, array $postIds): array
    {
        return PostComment::forChurch($churchId)
            ->where('status', 'published')
            ->whereIn('post_id', $postIds)
            ->selectRaw('post_id, COUNT(*) as total')
            ->groupBy('post_id')
            ->pluck('total', 'post_id')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    private function reactionCounts(int $churchId, array $postIds): array
    {
        $counts = [];

        $rows = PostReaction::forChurch($churchId)
            ->whereIn('post_id', $postIds)
            ->selectRaw('post_id, reaction, COUNT(*) as total')
            ->groupBy('post_id', 'reaction')
            ->get(['post_id', 'reaction', 'total']);

        foreach ($rows as $row) {
            $counts[(int) $row->post_id][$row->reaction] = (int) $row->total;
        }

        return $counts;
    }

    private function reactionSummary(array $counts): array
    {
        $summary = [];

        foreach (self::REACTIONS as $reaction) {
            $summary[$reaction] = (int) ($counts[$reaction] ?? 0);
        }

        return $summary;
    }

    private function postPayload(
        Post $post,
        ?array $author,
        int $commentCount,
        array $counts,
        ?string $viewerReaction,
        bool $bookmarked
    ): array {
        return [
            'id' => (int) $post->id,
            'kind' => $post->type,
            'type' => $post->type,
            'title' => $post->title,
            'body' => $post->body,
            'scripture_reference' => $post->scripture_reference,
            'author' => $author,
            'comment_count' => $commentCount,
            'reactions' => $this->reactionSummary($counts),
            'viewer_reaction' => $viewerReaction,
            'bookmarked' => $bookmarked,
            'created_at' => optional($post->created_at)->toISOString(),
            'published_at' => optional($post->published_at)->toISOString(),
        ];
    }

    private function threadComments($comments, array $authors, int $viewerId): array
    {
        $validIds = [];
        foreach ($comments as $comment) {
            $validIds[(int) $comment->id] = true;
        }

        $byParent = [];
        foreach ($comments as $comment) {
            $parentId = 0;
            if ($comment->parent_id !== null && isset($validIds[(int) $comment->parent_id])) {
                $parentId = (int) $comment->parent_id;
            }

            $byParent[$parentId][] = $comment;
        }

        $build = function (int $parentId) use (&$build, $byParent, $authors, $viewerId): array {
            $branch = [];

            foreach ($byParent[$parentId] ?? [] as $comment) {
                $branch[] = $this->commentPayload($comment, $authors, $viewerId)
                    + ['replies' => $build((int) $comment->id)];
            }

            return $branch;
        };

        return $build(0);
    }

    private function commentPayload(PostComment $comment, ?array $author, int $viewerId): array
    {
        return [
            'id' => (int) $comment->id,
            'post_id' => (int) $comment->post_id,
            'parent_id' => $comment->parent_id === null ? null : (int) $comment->parent_id,
            'body' => $comment->body,
            'author' => $author,
            'is_owner' => (int) $comment->user_id === $viewerId,
            'status' => $comment->status,
            'edited_at' => optional($comment->edited_at)->toISOString(),
            'created_at' => optional($comment->created_at)->toISOString(),
        ];
    }

    private function reportPayload(PostReport $report): array
    {
        return [
            'id' => (int) $report->id,
            'post_id' => $report->post_id === null ? null : (int) $report->post_id,
            'comment_id' => $report->comment_id === null ? null : (int) $report->comment_id,
            'reason' => $report->reason,
            'status' => $report->status,
            'created_at' => optional($report->created_at)->toISOString(),
        ];
    }
}
