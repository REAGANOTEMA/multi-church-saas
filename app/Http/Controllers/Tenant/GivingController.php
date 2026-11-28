<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\GivingRecord;
use App\Models\Project;
use App\Services\PaymentManager;
use App\Services\ReportService;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class GivingController extends Controller
{
    public function index(Request $request, ReportService $reports, TenantContext $context)
    {
        $church = $context->current();
        $search = $request->string('search')->toString();

        return view('tenant.giving.index', [
            'records' => GivingRecord::with('member')
                ->when($search, fn ($query) => $query->where('donor_name', 'like', "%{$search}%")
                    ->orWhere('receipt_no', 'like', "%{$search}%"))
                ->latest('given_at')
                ->paginate(20),
            'summary' => $church ? $reports->dashboard($church) : [],
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('tenant.giving.create', [
            'projects' => Project::where('status', 'active')->get(),
        ]);
    }

    public function store(Request $request, PaymentManager $payments)
    {
        $data = $request->validate([
            'member_id' => ['nullable', 'exists:members,id'],
            'donor_name' => ['nullable', 'string', 'max:191'],
            'donor_email' => ['nullable', 'email', 'max:191'],
            'donor_phone' => ['nullable', 'string', 'max:50'],
            'category' => ['required', 'string', 'max:50'],
            'subcategory' => ['nullable', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:1'],
            'currency' => ['nullable', 'string', 'max:10'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'provider' => ['nullable', 'string', 'max:100'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'is_anonymous' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'idempotency_key' => ['nullable', 'string', 'max:191'],
        ]);

        $result = $payments->chargeGiving($data);

        if (! $result['successful']) {
            return back()->with('status', 'Payment failed. Please try again.')->withInput();
        }

        return redirect()->route('giving.receipt', $result['giving'])
            ->with('status', 'Thank you. Your giving has been recorded.');
    }

    public function show(GivingRecord $giving)
    {
        return view('tenant.giving.receipt', ['record' => $giving]);
    }

    public function estimate(Request $request, \App\Services\TitheCalculator $calculator)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'frequency' => ['required', 'string', 'in:weekly,biweekly,monthly,quarterly,annual'],
        ]);

        return response()->json($calculator->calculate((float) $data['amount'], $data['frequency']));
    }
}
