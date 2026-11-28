<?php

namespace App\Http\Controllers\Ministry;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Message;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MessageController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMessages($churchId);
        $userId = (int) auth()->id();

        $conversationIds = ConversationParticipant::query()
            ->where('church_id', $churchId)
            ->where('user_id', $userId)
            ->pluck('conversation_id');

        $conversations = Conversation::query()
            ->where('church_id', $churchId)
            ->whereIn('id', $conversationIds)
            ->with(['participants.user:id,name', 'messages' => fn ($q) => $q->latest('id')->limit(1)->with('sender:id,name')])
            ->latest('updated_at')
            ->paginate(15);

        return view('messages.index', [
            'conversations' => $conversations,
        ]);
    }

    public function create(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMessages($churchId);

        return view('messages.create', [
            'users' => User::query()
                ->where('church_id', $churchId)
                ->where('id', '!=', auth()->id())
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name', 'email']),
        ]);
    }

    public function store(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMessages($churchId);
        $senderId = (int) auth()->id();

        $data = $request->validate([
            'recipient_id' => ['required', 'integer', Rule::exists('users', 'id')->where('church_id', $churchId)],
            'subject' => ['nullable', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        abort_if((int) $data['recipient_id'] === $senderId, 422, 'Cannot message yourself.');

        DB::transaction(function () use ($churchId, $senderId, $data): void {
            $conversation = Conversation::query()->create([
                'church_id' => $churchId,
                'type' => 'direct',
                'subject' => $data['subject'] ?: null,
                'created_by' => $senderId,
                'is_confidential' => false,
            ]);

            foreach ([$senderId, (int) $data['recipient_id']] as $uid) {
                ConversationParticipant::query()->create([
                    'church_id' => $churchId,
                    'conversation_id' => $conversation->id,
                    'user_id' => $uid,
                    'role' => $uid === $senderId ? 'owner' : 'member',
                    'joined_at' => now(),
                ]);
            }

            Message::query()->create([
                'church_id' => $churchId,
                'conversation_id' => $conversation->id,
                'sender_id' => $senderId,
                'body' => $data['body'],
            ]);
        });

        return redirect()->route('messages.index')->with('status', 'Message sent.');
    }

    public function reply(Request $request, TenantContext $context, int $conversation)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMessages($churchId);
        $userId = (int) auth()->id();

        $conversationModel = Conversation::query()->where('church_id', $churchId)->findOrFail($conversation);
        $isParticipant = ConversationParticipant::query()
            ->where('church_id', $churchId)
            ->where('conversation_id', $conversationModel->id)
            ->where('user_id', $userId)
            ->exists();
        abort_unless($isParticipant, 403);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        Message::query()->create([
            'church_id' => $churchId,
            'conversation_id' => $conversationModel->id,
            'sender_id' => $userId,
            'body' => $data['body'],
        ]);
        $conversationModel->touch();

        return back()->with('status', 'Reply sent.');
    }

    private function churchId(TenantContext $context): int
    {
        $churchId = $context->id() ?: auth()->user()?->church_id;
        abort_unless($churchId, 403, 'Church context required.');
        return (int) $churchId;
    }

    private function authorizeMessages(int $churchId): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        abort_unless($user->church_id === $churchId || $user->isSuperAdmin(), 403);
        abort_unless($user->hasPermission('messages.view') || $user->hasAnyRole(['member', 'volunteer', 'ministry_leader', 'pastor', 'church_admin', 'senior_pastor']), 403);
    }
}
