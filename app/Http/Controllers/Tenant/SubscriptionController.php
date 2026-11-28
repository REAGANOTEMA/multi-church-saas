<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\SubscriptionService;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(TenantContext $context)
    {
        return view('tenant.subscription.index', [
            'plans' => Plan::where('is_active', true)->orderBy('sort_order')->get(),
            'current' => $context->current()?->activeSubscription()?->load('plan'),
        ]);
    }

    public function store(Request $request, TenantContext $context, SubscriptionService $subscriptions)
    {
        $data = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
            'billing_cycle' => ['required', 'in:monthly,quarterly,annual'],
        ]);

        $church = $context->current() ?: auth()->user()->church;
        abort_unless($church, 403);

        $subscriptions->subscribe($church, Plan::findOrFail($data['plan_id']), $data['billing_cycle'], auth()->id());

        return redirect()->route('dashboard')->with('status', 'Subscription activated. An invoice has been generated.');
    }
}
