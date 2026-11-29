<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\SubscriptionService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index(TenantContext $context)
    {
        $church = $context->current();

        return view('tenant.subscription.index', [
            'plans' => Plan::where('is_active', true)->orderBy('sort_order')->get(),
            'current' => $church?->activeSubscription()?->load('plan'),
            'pending' => $church?->subscriptions()->where('status', 'pending')->latest('id')->first()?->load('plan'),
            'pendingInvoice' => $church?->subscriptions()->where('status', 'pending')->latest('id')->first()
                ?->invoices()->latest('id')->first(),
        ]);
    }

    public function store(Request $request, TenantContext $context, SubscriptionService $subscriptions)
    {
        $user = auth()->user();
        abort_unless($user !== null && ($user->hasPermission('subscriptions.manage') || $user->isSuperAdmin()), 403);

        $data = $request->validate([
            'plan_id' => ['required', Rule::exists('plans', 'id')->where('is_active', true)],
            'billing_cycle' => ['required', 'in:monthly,quarterly,annual'],
        ]);

        $church = $context->current() ?: $user->church;
        abort_unless($church, 403);

        $plan = Plan::where('is_active', true)->findOrFail($data['plan_id']);
        $subscription = $subscriptions->subscribe($church, $plan, $data['billing_cycle'], $user->id);
        $invoice = $subscription->invoices()->latest('id')->first();

        return redirect()->route('subscribe')->with(
            'status',
            'Plan selected. Invoice '.($invoice?->invoice_no ?? 'pending').' is awaiting payment; your plan activates once payment is confirmed.'
        );
    }
}
