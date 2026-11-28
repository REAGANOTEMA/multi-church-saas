<?php

namespace App\Providers;

use App\Services\PaymentGateway;
use App\Services\TestPaymentGateway;
use App\Support\TenantContext;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantContext::class);
        $this->app->bind(PaymentGateway::class, TestPaymentGateway::class);
    }

    public function boot(): void
    {
        //
    }
}
