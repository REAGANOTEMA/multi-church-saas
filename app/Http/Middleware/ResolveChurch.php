<?php

namespace App\Http\Middleware;

use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveChurch
{
    public function handle(Request $request, Closure $next): Response
    {
        $context = app(TenantContext::class);
        $context->set($context->resolveFromRequest());

        if ($context->current() && ! $request->expectsJson()) {
            $request->session()->put('church_id', $context->id());
        }

        return $next($request);
    }
}
