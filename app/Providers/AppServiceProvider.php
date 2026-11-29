<?php

namespace App\Providers;

use App\Services\PaymentGateway;
use App\Services\TestPaymentGateway;
use App\Services\WebhookPaymentGateway;
use App\Support\TenantContext;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantContext::class);
        $this->app->bind(PaymentGateway::class, function (): PaymentGateway {
            return config('services.payments.allow_test')
                ? new TestPaymentGateway()
                : new WebhookPaymentGateway();
        });
    }

    public function boot(): void
    {
        if (config('app.force_https')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('login', fn (Request $request): Limit => Limit::perMinute(8)
            ->by('login:'.strtolower((string) $request->input('email')).':'.$request->ip()));

        RateLimiter::for('mfa', fn (Request $request): Limit => Limit::perMinute(8)->by('mfa:'.$request->ip()));

        RateLimiter::for('contact', fn (Request $request): Limit => Limit::perMinutes(10, 3)->by('contact:'.$request->ip()));

        RateLimiter::for('api', fn (Request $request): Limit => Limit::perMinute(config('kingdom.api_rate_limit', 120))
            ->by('api:'.($request->user()?->id ?? $request->ip())));
    }
}
