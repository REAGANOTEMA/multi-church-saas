<?php

namespace App\Http\Middleware;

use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->route('login');
        }

        $context = app(TenantContext::class);

        if ($user->isSuperAdmin()) {
            abort_unless($context->bypassing() || $context->id(), 403, 'You do not have access to this church workspace.');

            return $next($request);
        }

        $churchId = $context->id();

        if (! $user->church_id || ($churchId && (int) $churchId !== (int) $user->church_id)) {
            abort(403, 'You do not have access to this church workspace.');
        }

        return $next($request);
    }
}
