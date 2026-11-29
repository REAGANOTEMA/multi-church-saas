<?php

namespace App\Http\Controllers\Ministry;

use App\Http\Controllers\Controller;
use App\Models\FollowUp;
use App\Models\Member;
use App\Models\PastoralCase;
use App\Models\SpiritualProfile;
use App\Models\User;
use App\Models\Visitor;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PastoralController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizePastoral($churchId);

        $canViewSensitive = $this->canViewSensitive();
        $hasCases = Schema::hasTable('pastoral_cases');
        $hasProfiles = Schema::hasTable('spiritual_profiles');
        $hasFollowUps = Schema::hasTable('follow_ups');

        $cases = ($hasCases && $canViewSensitive)
            ? PastoralCase::query()->where('church_id', $churchId)->with(['member:id,first_name,last_name,member_no', 'pastor.user:id,name'])->latest('opened_at')->latest('id')->limit(25)->get()
            : collect();

        $profiles = ($hasProfiles && $canViewSensitive)
            ? SpiritualProfile::query()->where('church_id', $churchId)->with(['member:id,first_name,last_name,member_no', 'reviewer:id,name'])->latest('updated_at')->limit(25)->get()
            : collect();

        $followUps = $hasFollowUps
            ? FollowUp::query()->where('church_id', $churchId)->with(['member:id,first_name,last_name', 'visitor:id,name', 'assignee:id,name'])->latest('due_at')->latest('id')->limit(25)->get()
            : collect();

        return view('pastoral.index', [
            'canViewSensitive' => $canViewSensitive,
            'hasCases' => $hasCases,
            'hasProfiles' => $hasProfiles,
            'hasFollowUps' => $hasFollowUps,
            'cases' => $cases,
            'profiles' => $profiles,
            'followUps' => $followUps,
            'members' => Member::query()->where('church_id', $churchId)->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'member_no']),
            'visitors' => Visitor::query()->where('church_id', $churchId)->latest('visited_at')->limit(100)->get(['id', 'name']),
            'users' => User::query()->where('church_id', $churchId)->where('status', 'active')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function storeFollowUp(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizePastoral($churchId);
        abort_unless(Schema::hasTable('follow_ups'), 503, 'Follow ups table is not available.');

        $data = $request->validate([
            'member_id' => ['nullable', 'integer', Rule::exists('members', 'id')->where('church_id', $churchId)],
            'visitor_id' => ['nullable', 'integer', Rule::exists('visitors', 'id')->where('church_id', $churchId)],
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')->where('church_id', $churchId)],
            'type' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', Rule::in(['open', 'in_progress', 'completed', 'cancelled'])],
            'due_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        abort_if(empty($data['member_id']) && empty($data['visitor_id']), 422, 'Member or visitor is required.');

        FollowUp::query()->create($data + [
            'church_id' => $churchId,
            'created_by' => auth()->id(),
            'completed_at' => $data['status'] === 'completed' ? now() : null,
        ]);

        return back()->with('status', 'Follow up saved.');
    }

    public function updateFollowUp(Request $request, TenantContext $context, int $followUp)
    {
        $churchId = $this->churchId($context);
        $this->authorizePastoral($churchId);
        abort_unless(Schema::hasTable('follow_ups'), 503, 'Follow ups table is not available.');

        $record = FollowUp::query()->where('church_id', $churchId)->findOrFail($followUp);
        $data = $request->validate([
            'status' => ['required', 'string', Rule::in(['open', 'in_progress', 'completed', 'cancelled'])],
            'due_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')->where('church_id', $churchId)],
        ]);

        $record->update($data + [
            'completed_at' => $data['status'] === 'completed' ? ($record->completed_at ?? now()) : null,
        ]);

        return back()->with('status', 'Follow up updated.');
    }

    private function churchId(TenantContext $context): int
    {
        $churchId = $context->id() ?: auth()->user()?->church_id;
        abort_unless($churchId, 403, 'Church context required.');
        return (int) $churchId;
    }

    private function authorizePastoral(int $churchId): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        abort_unless($user->church_id === $churchId || $user->isSuperAdmin(), 403);
        abort_unless($user->hasPermission('pastoral.manage') || $user->hasAnyRole(['senior_pastor', 'pastor', 'associate_pastor', 'church_admin']), 403);
    }

    private function canViewSensitive(): bool
    {
        $user = auth()->user();
        return (bool) $user && $user->hasAnyRole(['pastor', 'senior_pastor', 'church_admin']);
    }
}
