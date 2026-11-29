<?php

namespace App\Http\Middleware;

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

        $reason = match (true) {
            $church->status === 'suspended' => 'This church account is suspended. Please contact support.',
            $church->status === 'pending' => 'Your church is awaiting verification. You can review your data while approval is pending.',
            ! $church->activeSubscription() => 'Your subscription has expired. Renew to restore full access; your data remains available.',
            default => null,
        };

        if ($reason === null) {
            return $next($request);
        }

        if ($request->hasSession()) {
            $request->session()->put('workspace_restricted', $reason);
        }

        if ($request->isMethodSafe()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => $reason, 'code' => 'subscription_restricted'], 403);
        }

        return redirect()->route('subscribe')->with('error', $reason);
    }
}
