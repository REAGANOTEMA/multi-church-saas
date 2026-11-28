<?php

namespace App\Services;

use App\Models\Church;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionInvoice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionService
{
    public function trial(Church $church, ?Plan $plan = null, int $days = 14): Subscription
    {
        $plan ??= Plan::where('is_active', true)->orderBy('sort_order')->firstOrFail();

        return Subscription::create([
            'church_id' => $church->id,
            'plan_id' => $plan->id,
            'billing_cycle' => 'monthly',
            'status' => 'trial',
            'starts_at' => now(),
            'ends_at' => now()->addDays($days),
            'grace_until' => now()->addDays($days + 3),
        ]);
    }

    public function subscribe(Church $church, Plan $plan, string $cycle, ?int $userId = null): Subscription
    {
        return DB::transaction(function () use ($church, $plan, $cycle, $userId): Subscription {
            $current = $church->activeSubscription();
            if ($current) {
                $current->update(['status' => 'cancelled', 'cancelled_at' => now()]);
            }

            $subscription = Subscription::create([
                'church_id' => $church->id,
                'plan_id' => $plan->id,
                'billing_cycle' => $cycle,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => $this->endsAt($cycle),
                'created_by' => $userId,
            ]);

            $this->invoice($subscription);

            return $subscription;
        });
    }

    public function invoice(Subscription $subscription): SubscriptionInvoice
    {
        $amount = $this->amountFor($subscription->plan, $subscription->billing_cycle);

        return SubscriptionInvoice::create([
            'church_id' => $subscription->church_id,
            'subscription_id' => $subscription->id,
            'invoice_no' => 'SUB-'.strtoupper(Str::random(10)),
            'amount' => $amount,
            'currency' => $subscription->plan->currency,
            'status' => 'pending',
            'due_at' => now()->addDays(7),
            'metadata' => ['plan' => $subscription->plan->slug, 'cycle' => $subscription->billing_cycle],
        ]);
    }

    public function markPaid(SubscriptionInvoice $invoice, ?string $reference = null): void
    {
        $invoice->update(['status' => 'paid', 'paid_at' => now()]);

        $subscription = $invoice->subscription;
        if ($subscription && $subscription->status === 'pending') {
            $subscription->update(['status' => 'active']);
        }
    }

    public function amountFor(Plan $plan, string $cycle): float
    {
        return match ($cycle) {
            'quarterly' => (float) $plan->quarterly_price,
            'annual' => (float) $plan->annual_price,
            default => (float) $plan->monthly_price,
        };
    }

    protected function endsAt(string $cycle): \Illuminate\Support\Carbon
    {
        return match ($cycle) {
            'quarterly' => now()->addMonths(3),
            'annual' => now()->addYear(),
            default => now()->addMonth(),
        };
    }
}
