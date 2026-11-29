<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use App\Services\ImportService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();

        return view('tenant.members.index', [
            'members' => Member::with('user')
                ->when($search, fn ($query) => $query->where(function ($query) use ($search): void {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                }))
                ->latest()
                ->paginate(20),
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('tenant.members.create');
    }

    public function store(Request $request, TenantContext $context)
    {
        $data = $this->memberData($request);
        $church = $context->current();
        abort_unless($church, 403);

        $email = $data['email'] ?? 'member-'.Str::lower(Str::random(12)).'@church.local';
        if ($request->filled('email') && User::where('email', $email)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages(['email' => 'This email is already registered.']);
        }

        $user = User::create([
            'church_id' => $church->id,
            'name' => trim($data['first_name'].' '.$data['last_name']),
            'email' => $email,
            'phone' => $data['phone'] ?? null,
            'password' => Str::password(24),
            'status' => 'active',
        ]);
        $user->assignRole('member');

        Member::create(array_merge($data, [
            'church_id' => $church->id,
            'user_id' => $user->id,
            'email' => $email,
            'joined_at' => $data['joined_at'] ?? now()->toDateString(),
        ]));

        return redirect()->route('members.index')->with('status', 'Member added.');
    }

    public function show(Member $member)
    {
        return view('tenant.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('tenant.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->update($this->memberData($request));

        if ($member->user) {
            $member->user->update([
                'name' => $member->fullName(),
                'phone' => $member->phone,
            ]);
        }

        return redirect()->route('members.index')->with('status', 'Member updated.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')->with('status', 'Member archived.');
    }

    public function importForm()
    {
        return view('tenant.members.import');
    }

    public function import(Request $request, ImportService $importer)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:2048']]);
        $result = $importer->importMembers($request->file('file')->getRealPath(), $request->boolean('dry_run'));

        return redirect()->route('members.index')
            ->with('status', "Imported {$result['imported']} rows. ".count($result['errors']).' errors.');
    }

    protected function memberData(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:191'],
            'last_name' => ['required', 'string', 'max:191'],
            'email' => ['nullable', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:120'],
            'occupation' => ['nullable', 'string', 'max:191'],
            'employer' => ['nullable', 'string', 'max:191'],
            'marital_status' => ['nullable', 'string', 'max:30'],
            'baptism_date' => ['nullable', 'date'],
            'joined_at' => ['nullable', 'date'],
            'membership_status' => ['nullable', 'string', 'max:30'],
            'directory_visible' => ['nullable', 'boolean'],
            'is_minor' => ['nullable', 'boolean'],
            'consent_profile' => ['nullable', 'boolean'],
        ]);
    }
}
