<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('Authorization');
        $token = $header && str_starts_with($header, 'Bearer ') ? substr($header, 7) : null;

        if (! $token) {
            return response()->json(['message' => 'Bearer token required.'], 401);
        }

        $record = ApiToken::where('token_hash', hash('sha256', $token))->first();

        if (! $record || ($record->expires_at && $record->expires_at->isPast()) || $record->revoked_at) {
            return response()->json(['message' => 'Invalid or expired token.'], 401);
        }

        $user = $record->user;
        if (! $user || $user->status !== 'active') {
            return response()->json(['message' => 'Invalid or expired token.'], 401);
        }

        Auth::setUser($user);

        $abilities = $record->abilities;
        if (! is_array($abilities)) {
            $abilities = [];
        }

        $givingWrite = $request->routeIs('api.v1.giving.store')
            || ($request->isMethod('POST') && $request->is('api/v1/giving'));

        if (! in_array('*', $abilities, true)) {
            $required = in_array(strtoupper($request->method()), ['GET', 'HEAD', 'OPTIONS'], true)
                ? 'read'
                : 'write';

            if ($givingWrite) {
                $required = 'giving.write';
            }

            if (! in_array($required, $abilities, true)) {
                return response()->json(['message' => 'Token lacks the required ability.'], 403);
            }
        }

        $context = app(TenantContext::class);
        $resolvedChurch = $context->id() ? $context->current() : $context->resolveFromRequest();

        if (! $user->isSuperAdmin()) {
            if (! $user->church_id || ! $resolvedChurch || (int) $resolvedChurch->id !== (int) $user->church_id) {
                return response()->json(['message' => 'Token has no valid church context.'], 403);
            }
        }

        $record->forceFill(['last_used_at' => now()])->save();

        return $next($request);
    }
}
