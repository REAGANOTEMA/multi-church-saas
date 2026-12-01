<?php

use App\Http\Middleware\ApiTokenAuth;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureTenantAccess;
use App\Http\Middleware\EnsureSubscriptionActive;
use App\Http\Middleware\ResolveChurch;
use App\Http\Middleware\SecureHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [SecureHeaders::class, ResolveChurch::class]);
        $middleware->api(append: [SecureHeaders::class, ApiTokenAuth::class, ResolveChurch::class]);
        $middleware->throttleApi();

        $proxies = env('TRUSTED_PROXIES');
        if (is_string($proxies) && trim($proxies) !== '') {
            $middleware->trustProxies(at: array_values(array_filter(array_map('trim', explode(',', $proxies)))));
        }
        $middleware->alias([
            'tenant' => EnsureTenantAccess::class,
            'church' => ResolveChurch::class,
            'subscription' => EnsureSubscriptionActive::class,
            'role' => EnsureRole::class,
            'permission' => EnsurePermission::class,
        ]);
        $middleware->validateCsrfTokens(except: ['api/*', 'webhooks/*', 'embed/*/submit/*']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
