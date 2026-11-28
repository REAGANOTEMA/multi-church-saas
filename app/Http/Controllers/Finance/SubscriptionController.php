<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Models\PaymentTransaction;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionInvoice;
use App\Services\PaymentManager;
use App\Services\SubscriptionService;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index(TenantContext $context)
    {
        $churchId = $this->churchId($context);
        abort_unless($churchId, 403);

        return view('subscriptions.index', [
            'church' => Church::find($churchId),
            'plans' => Plan::where('is_active', true)->orderBy('sort_order')->get(),
            'current' => Subscription::where('church_id', $churchId)
                ->whereIn('status', ['trial', 'active', 'grace'])
                ->latest('id')
                ->first()?->load('plan'),
            'invoices' => SubscriptionInvoice::where('church_id', $churchId)
                ->with('subscription.plan')
                ->latest()
                ->get(),
            'transactions' => PaymentTransaction::where('church_id', $churchId)
                ->where('type', 'subscription')
                ->latest()
                ->get(),
        ]);
    }

    public function selectPlan(Request $request, TenantContext $context, SubscriptionService $subscriptions)
    {
        $churchId = $this->churchId($context);
        abort_unless($churchId, 403);

        $data = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
            'billing_cycle' => ['required', 'in:monthly,quarterly,annual'],
        ]);

        $church = Church::findOrFail($churchId);
        $plan = Plan::where('is_active', true)->findOrFail($data['plan_id']);

        $subscription = $subscriptions->subscribe($church, $plan, $data['billing_cycle'], Auth::id());

        return back()->with('status', 'Plan selected. Invoice '.$subscription->invoices()->latest('id')->first()?->invoice_no.' is pending payment.');
    }

    public function payInvoice(Request $request, SubscriptionInvoice $invoice, TenantContext $context, PaymentManager $payments)
    {
        $churchId = $this->churchId($context);
        abort_unless($churchId, 403);
        abort_unless((int) $invoice->church_id === $churchId, 404);

        $data = $request->validate([
            'provider' => ['required', 'string', 'max:100'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'idempotency_key' => ['nullable', 'string', 'max:191'],
        ]);

        if ($invoice->status === 'paid') {
            return back()->with('status', 'This invoice is already paid.');
        }

        $result = $payments->pay([
            'church_id' => $churchId,
            'type' => 'subscription',
            'amount' => $invoice->amount,
            'currency' => $invoice->currency,
            'provider' => $data['provider'],
            'payment_method' => $data['payment_method'] ?? 'card',
            'invoice_id' => $invoice->id,
            'subscription_id' => $invoice->subscription_id,
            'idempotency_key' => $data['idempotency_key'] ?? null,
        ]);

        if ($result['successful']) {
            return back()->with('status', 'Payment confirmed. Invoice '.$invoice->invoice_no.' is paid.');
        }

        return back()->with('status', 'Payment was not confirmed. Invoice '.$invoice->invoice_no.' remains '.$result['status'].'.');
    }

    protected function churchId(TenantContext $context): ?int
    {
        $churchId = $context->id() ?: Auth::user()?->church_id;

        return $churchId ? (int) $churchId : null;
    }
}
