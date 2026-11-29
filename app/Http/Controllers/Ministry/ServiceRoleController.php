<?php

namespace App\Http\Controllers\Ministry;

use App\Http\Controllers\Controller;
use App\Models\Ministry;
use App\Models\ServiceRole;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ServiceRoleController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMinistry($churchId);

        $hasTable = Schema::hasTable('service_roles');
        $roles = $hasTable
            ? ServiceRole::query()->where('church_id', $churchId)->with('ministry:id,name')->orderBy('name')->paginate(20)
            : collect();

        return view('ministry.service-roles.index', [
            'roles' => $roles,
            'hasTable' => $hasTable,
            'ministries' => Ministry::query()->where('church_id', $churchId)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request, TenantContext $context)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMinistry($churchId);
        abort_unless(Schema::hasTable('service_roles'), 503, 'Service roles table is not available.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'description' => ['nullable', 'string', 'max:2000'],
            'ministry_id' => ['nullable', 'integer', Rule::exists('ministries', 'id')->where('church_id', $churchId)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        ServiceRole::query()->create([
            'church_id' => $churchId,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'ministry_id' => $data['ministry_id'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        return back()->with('status', 'Service role created.');
    }

    public function update(Request $request, TenantContext $context, int $role)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMinistry($churchId);
        abort_unless(Schema::hasTable('service_roles'), 503, 'Service roles table is not available.');

        $record = ServiceRole::query()->where('church_id', $churchId)->findOrFail($role);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'description' => ['nullable', 'string', 'max:2000'],
            'ministry_id' => ['nullable', 'integer', Rule::exists('ministries', 'id')->where('church_id', $churchId)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $record->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'ministry_id' => $data['ministry_id'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        return back()->with('status', 'Service role updated.');
    }

    public function destroy(TenantContext $context, int $role)
    {
        $churchId = $this->churchId($context);
        $this->authorizeMinistry($churchId);
        abort_unless(Schema::hasTable('service_roles'), 503, 'Service roles table is not available.');

        ServiceRole::query()->where('church_id', $churchId)->findOrFail($role)->delete();

        return back()->with('status', 'Service role removed.');
    }

    private function churchId(TenantContext $context): int
    {
        $churchId = $context->id() ?: auth()->user()?->church_id;
        abort_unless($churchId, 403, 'Church context required.');
        return (int) $churchId;
    }

    private function authorizeMinistry(int $churchId): void
    {
        $user = auth()->user();
        abort_unless($user, 403);
        abort_unless($user->church_id === $churchId || $user->isSuperAdmin(), 403);
        abort_unless($user->hasPermission('ministries.manage') || $user->hasAnyRole(['senior_pastor', 'church_admin', 'ministry_leader']), 403);
    }
}
