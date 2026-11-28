<?php

namespace App\Http\Controllers\Fellowship;

use App\Http\Controllers\Controller;
use App\Models\Sermon;
use App\Models\SermonComment;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SermonDiscussionController extends Controller
{
    public function index(Sermon $sermon)
    {
        $churchId = $this->churchId();
        $sermon = $this->tenantSermon($sermon->getKey(), $churchId);

        $comments = SermonComment::where('church_id', $churchId)
            ->where('sermon_id', $sermon->id)
            ->where('status', 'published')
            ->orderBy('created_at')
            ->get();

        $authors = User::where('church_id', $churchId)
            ->whereIn('id', $comments->pluck('user_id')->unique()->all())
            ->pluck('name', 'id')
            ->all();

        return view('fellowship.discussion', compact('sermon', 'comments', 'authors'));
    }

    public function store(Request $request, Sermon $sermon)
    {
        $churchId = $this->churchId();
        $sermon = $this->tenantSermon($sermon->getKey(), $churchId);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:10000'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('sermon_comments', 'id')->where(fn ($query) => $query
                    ->where('church_id', $churchId)
                    ->where('sermon_id', $sermon->id)
                    ->where('status', 'published')),
            ],
        ]);

        SermonComment::create([
            'church_id' => $churchId,
            'sermon_id' => $sermon->id,
            'user_id' => auth()->id(),
            'parent_id' => $data['parent_id'] ?? null,
            'body' => $data['body'],
            'status' => 'published',
        ]);

        return redirect()->back()->with('status', 'Comment added to the discussion.');
    }

    private function churchId(): int
    {
        $church = app(TenantContext::class)->current();
        abort_unless($church, 403);

        return (int) $church->id;
    }

    private function tenantSermon(int|string $id, int $churchId): Sermon
    {
        $sermon = Sermon::where('church_id', $churchId)->where('id', $id)->first();
        abort_unless($sermon, 404);

        return $sermon;
    }
}
