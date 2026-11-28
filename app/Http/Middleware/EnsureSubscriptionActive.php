<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $church = app(TenantContext::class)->current();

        if (! $church || $church->status === 'active' || $church->status === 'verified') {
            return $next($request);
        }

        $subscription = Subscription::where('church_id', $church->id)
            ->latest()
            ->first();

        $restricted = $church->status === 'suspended'
            || $church->status === 'pending'
            || ! $subscription?->isUsable();

        if (! $restricted) {
            return $next($request);
        }

        $reason = match (true) {
            $church->status === 'suspended' => 'This church account is suspended. Please contact support.',
            $church->status === 'pending' => 'Your church is awaiting verification. You can review settings while approval is pending.',
            default => 'Your subscription has expired. Renew to restore full access; your data remains available.',
        };

        $request->session()->put('workspace_restricted', $reason);

        if (! $request->isMethodSafe()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $reason], 403);
            }

            return redirect()->route('subscribe')->with('error', $reason);
        }

        return $next($request);
    }
}
