<?php

namespace App\Services;

use App\Models\Church;
use App\Models\Integration;
use Illuminate\Support\Str;
use RuntimeException;

class WebhookPaymentGateway implements PaymentGateway
{
    public function charge(array $payload): array
    {
        $church = Church::findOrFail($payload['church_id']);
        $provider = $payload['provider'] ?? 'manual';

        $integration = Integration::where('church_id', $church->id)
            ->where('provider', $provider)
            ->where('category', 'payment')
            ->where('is_active', true)
            ->first();

        if (! $integration) {
            throw new RuntimeException('No active payment integration is configured for '.$provider.'. Configure it in church settings or choose manual giving.');
        }

        if (app()->environment('production') && $integration->test_mode && ! config('services.payments.allow_test')) {
            throw new RuntimeException('Test-mode payment integrations are disabled in production.');
        }

        return [
            'status' => 'pending',
            'reference' => strtoupper($provider).'-'.now()->format('Ymd').'-'.Str::upper(Str::random(10)),
            'provider' => $provider,
            'amount' => $payload['amount'],
            'currency' => $payload['currency'] ?? $church->currency ?? 'UGX',
            'metadata' => [
                'mode' => $integration->test_mode ? 'test' : 'live',
                'awaiting_provider_confirmation' => true,
                'idempotency_key' => $payload['idempotency_key'] ?? null,
            ],
        ];
    }

    public function verifySignature(string $provider, string $payload, ?string $signature, int $churchId): bool
    {
        if (! $signature) {
            return false;
        }

        $integration = Integration::where('church_id', $churchId)
            ->where('provider', $provider)
            ->where('category', 'payment')
            ->where('is_active', true)
            ->first();

        $secret = $integration?->credentials['webhook_secret'] ?? null;
        if (! $secret) {
            return false;
        }

        $signature = preg_replace('/^sha256=/i', '', $signature) ?? '';

        return hash_equals(hash_hmac('sha256', $payload, (string) $secret), $signature);
    }
}
