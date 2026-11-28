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
            'provider' => $payload['provider'] ?? 'test',
            'amount' => $payload['amount'],
            'currency' => $payload['currency'] ?? 'UGX',
            'metadata' => [
                'mode' => 'test',
                'idempotency_key' => $payload['idempotency_key'] ?? null,
            ],
        ];
    }
}
