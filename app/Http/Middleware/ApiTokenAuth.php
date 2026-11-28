<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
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

        $record->forceFill(['last_used_at' => now()])->save();
        Auth::setUser($record->user);

        return $next($request);
    }
}
