<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GivingRecord;
use App\Models\Member;
use App\Models\Sermon;
use App\Services\PaymentManager;
use App\Services\ReportService;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'church_id' => $user->church_id,
            'roles' => $user->roles()->pluck('slug')->all(),
        ]);
    }

    public function dashboard(ReportService $reports, TenantContext $context)
    {
        $church = $context->current();

        return response()->json([
            'church' => $church,
            'report' => $church ? $reports->dashboard($church) : null,
        ]);
    }

    public function members(Request $request)
    {
        return response()->json(
            Member::with('user')
                ->when($request->query('search'), fn ($query, $search) => $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%"))
                ->paginate((int) $request->query('per_page', 25))
        );
    }

    public function sermons()
    {
        return response()->json(Sermon::query()->latest('published_at')->paginate(25));
    }

    public function events()
    {
        return response()->json(Event::query()->latest('starts_at')->paginate(25));
    }

    public function giving(Request $request)
    {
        return response()->json(GivingRecord::with('member')->latest('given_at')->paginate(25));
    }

    public function storeGiving(Request $request, PaymentManager $payments)
    {
        $data = $request->validate([
            'member_id' => ['nullable', 'exists:members,id'],
            'donor_name' => ['nullable', 'string', 'max:191'],
            'donor_email' => ['nullable', 'email', 'max:191'],
            'category' => ['required', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:1'],
            'currency' => ['nullable', 'string', 'max:10'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'idempotency_key' => ['nullable', 'string', 'max:191'],
        ]);

        $result = $payments->chargeGiving($data);

        return response()->json([
            'success' => $result['successful'],
            'receipt_no' => $result['giving']?->receipt_no,
            'status' => $result['status'],
        ], $result['successful'] ? 201 : 402);
    }
}
