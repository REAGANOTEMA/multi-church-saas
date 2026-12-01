<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $isEmbed = $request->routeIs('embed.*') || $request->is('embed/*');
        $frameAncestors = $isEmbed ? $this->embedFrameAncestors() : "'self'";

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        if ($isEmbed) {
            $response->headers->remove('X-Frame-Options');
        } else {
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        }
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        if (! $isEmbed) {
            $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        } else {
            $response->headers->remove('Cross-Origin-Opener-Policy');
        }
        $response->headers->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "script-src 'self' https://www.youtube.com https://www.youtube-nocookie.com",
            "style-src 'self' 'unsafe-inline' https://fonts.bunny.net",
            "img-src 'self' data: blob: https:",
            "font-src 'self' data: https://fonts.bunny.net",
            "frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com https://www.facebook.com",
            "connect-src 'self' https:",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors {$frameAncestors}",
        ]));

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    protected function embedFrameAncestors(): string
    {
        $configured = trim((string) config('kingdom.embed.frame_ancestors', '*'));
        if ($configured === '' || $configured === '*') {
            return '*';
        }

        $origins = preg_split('/[\s,]+/', $configured, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $safe = [];
        foreach ($origins as $origin) {
            if ($origin === "'self'" || $origin === 'self') {
                $safe[] = "'self'";
                continue;
            }
            if (preg_match('/^https?:\/\/[A-Za-z0-9.\-:]+$/', $origin)) {
                $safe[] = $origin;
            }
        }

        return $safe ? implode(' ', array_values(array_unique($safe))) : '*';
    }
}
