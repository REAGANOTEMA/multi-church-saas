<?php

namespace App\Http\Controllers\Fellowship;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostReaction;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReactionController extends Controller
{
    private const REACTIONS = ['amen', 'pray', 'love', 'hope'];

    public function toggle(Request $request, Post $post)
    {
        $churchId = $this->churchId();

        $post = Post::where('church_id', $churchId)
            ->where('id', $post->getKey())
            ->where('status', 'published')
            ->first();

        abort_unless($post, 404);

        $data = $request->validate([
            'reaction' => ['required', 'string', 'max:30', Rule::in(self::REACTIONS)],
        ]);

        $reaction = $data['reaction'];

        $existing = PostReaction::where('church_id', $churchId)
            ->where('post_id', $post->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing && $existing->reaction === $reaction) {
            $existing->delete();
            $active = false;
        } else {
            PostReaction::updateOrCreate(
                [
                    'church_id' => $churchId,
                    'post_id' => $post->id,
                    'user_id' => auth()->id(),
                ],
                ['reaction' => $reaction]
            );
            $active = true;
        }

        $count = PostReaction::where('church_id', $churchId)
            ->where('post_id', $post->id)
            ->where('reaction', $reaction)
            ->count();

        $total = PostReaction::where('church_id', $churchId)
            ->where('post_id', $post->id)
            ->count();

        if ($request->expectsJson()) {
            return response()->json([
                'active' => $active,
                'count' => $count,
                'total' => $total,
                'reaction' => $reaction,
            ]);
        }

        return redirect()->back()->with('status', $active ? 'Reaction added.' : 'Reaction removed.');
    }

    private function churchId(): int
    {
        $church = app(TenantContext::class)->current();
        abort_unless($church, 403);

        return (int) $church->id;
    }
}
