<?php

namespace App\Services;

use Illuminate\Support\Str;
use RuntimeException;

class TestPaymentGateway implements PaymentGateway
{
    public function charge(array $payload): array
    {
        if (app()->environment('production') && ! config('services.payments.allow_test')) {
            throw new RuntimeException('A live payment provider must be configured before production use.');
        }

        return [
            'status' => 'success',
            'reference' => 'TEST-'.strtoupper(Str::random(12)),
            'provider' => app()->environment('production') ? 'test' : ($payload['provider'] ?? 'test'),
            'amount' => $payload['amount'],
            'currency' => $payload['currency'] ?? 'UGX',
            'metadata' => [
                'mode' => 'test',
                'test_mode' => true,
                'test_mode_allowed' => true,
                'idempotency_key' => $payload['idempotency_key'] ?? null,
            ],
        ];
    }
}
