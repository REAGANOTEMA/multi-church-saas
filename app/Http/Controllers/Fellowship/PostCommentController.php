<?php

namespace App\Http\Controllers\Fellowship;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostComment;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostCommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $churchId = $this->churchId();

        $post = Post::where('church_id', $churchId)
            ->where('id', $post->getKey())
            ->where('status', 'published')
            ->first();

        abort_unless($post, 404);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:10000'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('post_comments', 'id')->where(fn ($query) => $query
                    ->where('church_id', $churchId)
                    ->where('post_id', $post->id)
                    ->where('status', 'published')),
            ],
        ]);

        PostComment::create([
            'church_id' => $churchId,
            'post_id' => $post->id,
            'user_id' => auth()->id(),
            'parent_id' => $data['parent_id'] ?? null,
            'body' => $data['body'],
            'status' => 'published',
        ]);

        return redirect()->back()->with('status', 'Comment added.');
    }

    public function destroy(PostComment $comment)
    {
        $churchId = $this->churchId();

        $comment = PostComment::where('church_id', $churchId)
            ->where('id', $comment->getKey())
            ->first();

        abort_unless($comment, 404);

        $user = auth()->user();
        $allowed = (int) $comment->user_id === (int) auth()->id()
            || $user->hasRole('senior_pastor')
            || $user->hasRole('pastor')
            || $user->hasRole('church_admin')
            || $user->hasRole('super_admin');

        abort_unless($allowed, 403);

        $comment->delete();

        return redirect()->back()->with('status', 'Comment removed.');
    }

    private function churchId(): int
    {
        $church = app(TenantContext::class)->current();
        abort_unless($church, 403);

        return (int) $church->id;
    }
}
