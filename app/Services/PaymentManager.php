<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\DigitalEntitlement;
use App\Models\GivingRecord;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\Project;
use App\Models\Subscription;
use App\Models\SubscriptionInvoice;
use App\Support\TenantContext;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentManager
{
    public function __construct(protected PaymentGateway $gateway)
    {
    }

    public function chargeGiving(array $data): array
    {
        return $this->charge(array_merge($data, ['type' => $data['type'] ?? 'giving']));
    }

    public function charge(array $data): array
    {
        return $this->process($data, 'charge');
    }

    public function capture(array $data): array
    {
        return $this->process($data, 'capture');
    }

    public function pay(array $data): array
    {
        return $this->process($data, 'pay');
    }

    public function confirmWebhook(array $payload): bool
    {
        $rawPayload = $this->webhookRawPayload($payload);
        $provider = (string) ($payload['provider'] ?? Arr::get($payload, 'data.provider') ?? '');
        $eventId = (string) ($payload['event_id'] ?? $payload['id'] ?? Arr::get($payload, 'data.event_id') ?? '');

        if ($rawPayload === null || $provider === '' || $eventId === '') {
            return false;
        }

        $churchId = $this->webhookChurchId($payload, $provider);
        if (! $churchId) {
            return false;
        }

        $gateway = new WebhookPaymentGateway();
        $signature = $this->webhookSignature($payload);

        if (! $gateway->verifySignature($provider, $rawPayload, $signature, $churchId)) {
            Log::warning('Payment webhook signature verification failed.', [
                'church_id' => $churchId,
                'provider' => $provider,
                'event_id' => $eventId,
            ]);

            return false;
        }

        $inserted = DB::table('payment_webhook_events')->insertOrIgnore([
            'church_id' => $churchId,
            'provider' => $provider,
            'event_id' => $eventId,
            'payload_hash' => hash('sha256', $rawPayload),
            'signature_valid' => true,
            'status' => 'received',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $event = DB::table('payment_webhook_events')
            ->where('church_id', $churchId)
            ->where('provider', $provider)
            ->where('event_id', $eventId)
            ->first();

        if (! $event) {
            return false;
        }

        if (! $inserted) {
            return $event->status === 'processed';
        }

        if (! $this->webhookIndicatesSuccess($payload)) {
            $this->markWebhookEvent((int) $event->id, 'failed', 'Webhook did not report a successful payment.');

            return false;
        }

        $testMode = $this->webhookIsTest($payload);
        $allowTest = $this->testPaymentsAllowed();
        $transaction = $this->matchWebhookTransaction($payload, $churchId, $provider);

        if ($testMode && ! $allowTest) {
            $this->markWebhookEvent((int) $event->id, 'failed', 'Test payments are disabled.');
            if ($transaction && $transaction->status === 'pending') {
                $this->failTransaction($transaction, 'Test payments are disabled.', [
                    'webhook_event_id' => $eventId,
                    'webhook_provider' => $provider,
                    'mode' => 'test',
                    'test_mode' => true,
                    'test_mode_allowed' => false,
                ]);
            }

            return false;
        }

        if (! $transaction) {
            $this->markWebhookEvent((int) $event->id, 'unmatched', 'No matching pending transaction was found.');

            return false;
        }

        if ($transaction->status === 'completed') {
            $this->markWebhookEvent((int) $event->id, 'processed');

            return true;
        }

        if ($transaction->status === 'failed') {
            $this->markWebhookEvent((int) $event->id, 'failed', 'The matching transaction is already failed.');

            return false;
        }

        $metadata = $transaction->metadata ?? [];
        $metadata = array_merge($metadata, [
            'webhook_event_id' => $eventId,
            'webhook_provider' => $provider,
            'gateway_status' => 'success',
            'confirmed_by_webhook' => true,
        ]);

        if ($testMode) {
            $metadata['mode'] = 'test';
            $metadata['test_mode'] = true;
            $metadata['test_mode_allowed'] = $allowTest;
            Log::warning('Test-mode payment confirmed by verified webhook.', [
                'transaction_id' => $transaction->id,
                'church_id' => $churchId,
                'provider' => $provider,
                'event_id' => $eventId,
            ]);
        }

        $reference = (string) ($payload['reference'] ?? Arr::get($payload, 'data.reference') ?? $transaction->reference ?? '');

        DB::transaction(function () use ($transaction, $reference, $metadata, $event): void {
            $transaction->update([
                'reference' => $reference !== '' ? $reference : $transaction->reference,
                'status' => 'completed',
                'metadata' => $metadata,
                'processed_at' => now(),
            ]);

            $this->settle($transaction, $metadata, $metadata);

            $this->markWebhookEvent((int) $event->id, 'processed');
        });

        return true;
    }

    protected function process(array $data, string $operation): array
    {
        $churchId = $this->resolveChurchId($data);
        if (! $churchId) {
            throw ValidationException::withMessages(['church' => 'No church context resolved for this payment.']);
        }

        $idempotencyKey = (string) ($data['idempotency_key'] ?? Str::uuid()->toString());
        $existing = PaymentTransaction::withoutGlobalScope('church')
            ->where('church_id', $churchId)
            ->where('idempotency_key', $idempotencyKey)
            ->first();

        if ($existing && $existing->status !== 'pending') {
            return $this->result($existing);
        }

        $metadata = $existing?->metadata ?? [];
        $metadata['operation'] = $operation;
        $metadata['payment_method'] = $data['payment_method'] ?? ($metadata['payment_method'] ?? 'card');

        foreach (['order_id', 'invoice_id', 'subscription_id', 'cart_id'] as $key) {
            if (array_key_exists($key, $data)) {
                $metadata[$key] = $data[$key];
            }
        }

        $attributes = [
            'type' => $data['type'] ?? 'giving',
            'amount' => $data['amount'] ?? 0,
            'currency' => $data['currency'] ?? 'UGX',
            'provider' => $data['provider'] ?? 'test',
            'status' => 'pending',
            'metadata' => $metadata,
            'processed_at' => null,
        ];

        if ($existing) {
            $existing->update($attributes);
            $transaction = $existing;
        } else {
            $transaction = PaymentTransaction::create(array_merge($attributes, [
                'church_id' => $churchId,
                'idempotency_key' => $idempotencyKey,
            ]));
        }

        $payload = [
            'church_id' => $churchId,
            'type' => $attributes['type'],
            'amount' => $attributes['amount'],
            'currency' => $attributes['currency'],
            'provider' => $attributes['provider'],
            'idempotency_key' => $idempotencyKey,
            'member_id' => $data['member_id'] ?? null,
            'donor_email' => $data['donor_email'] ?? null,
        ];

        try {
            $response = $this->gateway->charge($payload);
            if (! is_array($response)) {
                throw new \RuntimeException('Payment gateway returned an invalid response.');
            }
        } catch (Throwable $exception) {
            return $this->result($this->failTransaction($transaction, $exception->getMessage(), $metadata));
        }

        [$status, $resolvedMetadata] = $this->resolveStatus($response, $metadata, $transaction);
        $giving = null;

        DB::transaction(function () use ($transaction, $response, $status, $resolvedMetadata, $data, &$giving): void {
            $transaction->update([
                'reference' => $response['reference'] ?? $transaction->reference,
                'status' => $status,
                'metadata' => $resolvedMetadata,
                'processed_at' => now(),
            ]);

            if ($status === 'completed') {
                $giving = $this->settle($transaction, $data, $resolvedMetadata);
            }
        });

        return $this->result($transaction->refresh(), $giving);
    }

    protected function resolveStatus(array $response, array $metadata, PaymentTransaction $transaction): array
    {
        $gatewayStatus = strtolower((string) ($response['status'] ?? 'failed'));
        $successful = in_array($gatewayStatus, ['success', 'completed', 'paid', 'succeeded'], true);
        $gatewayMetadata = is_array($response['metadata'] ?? null) ? $response['metadata'] : [];
        $mode = strtolower((string) ($gatewayMetadata['mode'] ?? ($response['mode'] ?? '')));
        $provider = strtolower((string) ($response['provider'] ?? ''));
        $testMode = $mode === 'test' || $provider === 'test' || ($gatewayMetadata['test_mode'] ?? false) === true;
        $allowTest = $this->testPaymentsAllowed();

        $metadata = array_merge($metadata, $gatewayMetadata, [
            'gateway_status' => $gatewayStatus,
            'mode' => $testMode ? 'test' : ($mode !== '' ? $mode : 'live'),
        ]);

        if ($testMode) {
            $metadata['test_mode'] = true;
            $metadata['test_mode_allowed'] = $allowTest;
            Log::warning('Test-mode payment response received.', [
                'transaction_id' => $transaction->id,
                'church_id' => $transaction->church_id,
                'provider' => $provider,
            ]);
        }

        if (! $successful) {
            $metadata['error'] = $response['error'] ?? 'The gateway did not confirm payment success.';

            return ['failed', $metadata];
        }

        if ($testMode && ! $allowTest) {
            $metadata['error'] = 'Test payments are disabled.';

            return ['failed', $metadata];
        }

        return ['completed', $metadata];
    }

    protected function failTransaction(PaymentTransaction $transaction, string $error, array $metadata = []): PaymentTransaction
    {
        $metadata['error'] = $error;
        $transaction->update([
            'status' => 'failed',
            'metadata' => $metadata,
            'processed_at' => now(),
        ]);

        Log::warning('Payment marked as failed.', [
            'transaction_id' => $transaction->id,
            'church_id' => $transaction->church_id,
            'error' => $error,
        ]);

        return $transaction->refresh();
    }

    protected function settle(PaymentTransaction $transaction, array $data, array $metadata): ?GivingRecord
    {
        return match ($transaction->type) {
            'giving' => $this->settleGiving($transaction, $data, $metadata),
            'order' => $this->settleOrder($transaction, $data, $metadata),
            'subscription', 'subscription_invoice' => $this->settleSubscription($transaction, $data, $metadata),
            default => null,
        };
    }

    protected function settleGiving(PaymentTransaction $transaction, array $data, array $metadata): ?GivingRecord
    {
        if ($transaction->giving_record_id) {
            return $transaction->givingRecord;
        }

        $giving = GivingRecord::create([
            'church_id' => $transaction->church_id,
            'member_id' => $data['member_id'] ?? null,
            'donor_name' => $data['donor_name'] ?? null,
            'donor_email' => $data['donor_email'] ?? null,
            'donor_phone' => $data['donor_phone'] ?? null,
            'category' => $data['category'] ?? 'offering',
            'subcategory' => $data['subcategory'] ?? null,
            'amount' => $transaction->amount,
            'currency' => $transaction->currency,
            'payment_method' => $data['payment_method'] ?? 'card',
            'provider' => $transaction->provider,
            'reference' => $transaction->reference,
            'status' => 'completed',
            'given_at' => now(),
            'receipt_no' => $this->receiptNumber((int) $transaction->church_id),
            'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
            'project_id' => $data['project_id'] ?? null,
            'event_id' => $data['event_id'] ?? null,
            'notes' => $data['notes'] ?? null,
            'metadata' => $metadata,
            'created_by' => Auth::id(),
        ]);

        $transaction->update(['giving_record_id' => $giving->id]);

        if (! empty($data['project_id'])) {
            Project::withoutGlobalScope('church')
                ->where('church_id', $transaction->church_id)
                ->whereKey($data['project_id'])
                ->increment('raised_amount', $transaction->amount);
        }

        return $giving;
    }

    protected function settleOrder(PaymentTransaction $transaction, array $data, array $metadata): ?GivingRecord
    {
        $orderId = (int) ($data['order_id'] ?? Arr::get($metadata, 'order_id', 0));
        if (! $orderId) {
            return null;
        }

        $order = Order::withoutGlobalScope('church')
            ->where('church_id', $transaction->church_id)
            ->find($orderId);

        if (! $order || $order->payment_status === 'paid') {
            return null;
        }

        $order->update([
            'provider' => $transaction->provider,
            'reference' => $transaction->reference,
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'paid_at' => now(),
        ]);

        foreach ($order->items as $item) {
            $product = $item->product;
            if (! $product || ! $product->isDigital()) {
                continue;
            }

            DigitalEntitlement::withoutGlobalScope('church')->firstOrCreate([
                'church_id' => $transaction->church_id,
                'user_id' => $order->user_id,
                'product_id' => $item->product_id,
                'order_id' => $order->id,
            ], [
                'access_token' => Str::random(40),
            ]);
        }

        $cartId = Arr::get($metadata, 'cart_id');
        if ($cartId) {
            CartItem::withoutGlobalScope('church')
                ->where('church_id', $transaction->church_id)
                ->where('cart_id', $cartId)
                ->delete();
        }

        return null;
    }

    protected function settleSubscription(PaymentTransaction $transaction, array $data, array $metadata): ?GivingRecord
    {
        $invoiceId = (int) ($data['invoice_id'] ?? Arr::get($metadata, 'invoice_id', 0));
        if (! $invoiceId) {
            return null;
        }

        $invoice = SubscriptionInvoice::where('church_id', $transaction->church_id)->find($invoiceId);
        if (! $invoice || $invoice->status === 'paid') {
            return null;
        }

        $invoice->update(['status' => 'paid', 'paid_at' => now()]);

        Payment::updateOrCreate([
            'payment_no' => 'PAY-'.$transaction->id,
        ], [
            'church_id' => $transaction->church_id,
            'invoice_id' => $invoice->id,
            'amount' => $transaction->amount,
            'currency' => $transaction->currency,
            'provider' => $transaction->provider,
            'reference' => $transaction->reference,
            'status' => 'completed',
            'paid_at' => now(),
            'metadata' => $metadata,
        ]);

        $subscription = Subscription::where('church_id', $transaction->church_id)->find($invoice->subscription_id);
        if ($subscription && $subscription->status === 'pending') {
            $subscription->update(['status' => 'active']);
        }

        return null;
    }

    protected function result(PaymentTransaction $transaction, ?GivingRecord $giving = null): array
    {
        return [
            'transaction' => $transaction,
            'giving' => $giving ?? $transaction->givingRecord,
            'successful' => $transaction->status === 'completed',
            'status' => $transaction->status,
            'data' => $transaction->metadata ?? [],
        ];
    }

    protected function resolveChurchId(array $data): ?int
    {
        $contextId = app(TenantContext::class)->id();
        $candidates = [$data['church_id'] ?? null, $contextId, Auth::user()?->church_id];

        foreach ($candidates as $candidate) {
            if (is_numeric($candidate) && (int) $candidate > 0) {
                return (int) $candidate;
            }
        }

        return null;
    }

    protected function testPaymentsAllowed(): bool
    {
        return (bool) config('payments.allow_test');
    }

    protected function receiptNumber(int $churchId): string
    {
        return 'GR-'.$churchId.'-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
    }

    protected function webhookRawPayload(array $payload): ?string
    {
        foreach (['raw_payload', 'rawPayload', 'raw_body', 'payload_raw', 'body'] as $key) {
            $value = $payload[$key] ?? null;
            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    protected function webhookSignature(array $payload): ?string
    {
        foreach (['signature', 'X-Signature', 'x-signature', 'X-Payment-Signature', 'HTTP_X_SIGNATURE'] as $key) {
            $value = $payload[$key] ?? null;
            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        $headers = $payload['headers'] ?? [];
        if (is_array($headers)) {
            foreach (['X-Signature', 'x-signature', 'X-Payment-Signature', 'signature'] as $key) {
                $value = $headers[$key] ?? null;
                if (is_string($value) && $value !== '') {
                    return $value;
                }
            }
        }

        return null;
    }

    protected function webhookChurchId(array $payload, string $provider): ?int
    {
        $candidates = [
            $payload['church_id'] ?? null,
            Arr::get($payload, 'data.church_id'),
            Arr::get($payload, 'metadata.church_id'),
        ];

        foreach ($candidates as $candidate) {
            if (is_numeric($candidate) && (int) $candidate > 0) {
                return (int) $candidate;
            }
        }

        return $this->matchWebhookTransaction($payload, null, $provider)?->church_id;
    }

    protected function matchWebhookTransaction(array $payload, ?int $churchId, string $provider): ?PaymentTransaction
    {
        $query = PaymentTransaction::withoutGlobalScope('church')->where('provider', $provider);
        if ($churchId) {
            $query->where('church_id', $churchId);
        }

        $identifiers = [
            'id' => $payload['transaction_id'] ?? Arr::get($payload, 'data.transaction_id') ?? Arr::get($payload, 'metadata.transaction_id'),
            'reference' => $payload['reference'] ?? Arr::get($payload, 'data.reference') ?? Arr::get($payload, 'metadata.reference'),
            'idempotency_key' => $payload['idempotency_key'] ?? Arr::get($payload, 'data.idempotency_key') ?? Arr::get($payload, 'metadata.idempotency_key'),
        ];

        foreach ($identifiers as $column => $value) {
            if (! is_scalar($value) || (string) $value === '') {
                continue;
            }

            $match = (clone $query)->where($column, $value)->first();
            if ($match) {
                return $match;
            }
        }

        return null;
    }

    protected function webhookIndicatesSuccess(array $payload): bool
    {
        $values = [
            $payload['status'] ?? null,
            $payload['event_type'] ?? null,
            $payload['type'] ?? null,
            Arr::get($payload, 'data.status'),
            Arr::get($payload, 'data.event_type'),
        ];

        foreach ($values as $value) {
            if (! is_string($value)) {
                continue;
            }

            $status = strtolower($value);
            if (in_array($status, ['success', 'successful', 'completed', 'complete', 'paid', 'succeeded', 'payment.succeeded', 'charge.success', 'payment_completed'], true)) {
                return true;
            }
        }

        return false;
    }

    protected function webhookIsTest(array $payload): bool
    {
        $values = [
            $payload['mode'] ?? null,
            $payload['test_mode'] ?? null,
            Arr::get($payload, 'data.mode'),
            Arr::get($payload, 'data.metadata.mode'),
            Arr::get($payload, 'metadata.mode'),
            Arr::get($payload, 'metadata.test_mode'),
        ];

        foreach ($values as $value) {
            if (is_bool($value) && $value) {
                return true;
            }

            if (is_string($value) && strtolower($value) === 'test') {
                return true;
            }
        }

        return false;
    }

    protected function markWebhookEvent(int $eventId, string $status, ?string $error = null): void
    {
        DB::table('payment_webhook_events')->where('id', $eventId)->update([
            'status' => $status,
            'error' => $error,
            'processed_at' => $status === 'processed' ? now() : null,
            'updated_at' => now(),
        ]);
    }
}
