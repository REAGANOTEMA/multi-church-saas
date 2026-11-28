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

        if ($church && ! $church->activeSubscription()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Subscription is not active.'], 403);
            }

            return redirect()->route('subscribe')->with('error', 'Your subscription is not active. Please subscribe or renew to continue.');
        }

        return $next($request);
    }
}
