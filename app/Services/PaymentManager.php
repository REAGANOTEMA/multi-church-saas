<?php

namespace App\Services;

use App\Models\GivingRecord;
use App\Models\PaymentTransaction;
use App\Support\TenantContext;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentManager
{
    public function __construct(protected PaymentGateway $gateway)
    {
    }

    public function chargeGiving(array $data): array
    {
        $churchId = $data['church_id'] ?? app(TenantContext::class)->id() ?? Auth::user()?->church_id;
        if (! $churchId) {
            throw ValidationException::withMessages(['church' => 'No church context resolved for this payment.']);
        }

        $idempotencyKey = $data['idempotency_key'] ?? Str::uuid()->toString();
        $existing = PaymentTransaction::where('church_id', $churchId)
            ->where('idempotency_key', $idempotencyKey)
            ->first();

        if ($existing) {
            return $this->result($existing);
        }

        return DB::transaction(function () use ($data, $churchId, $idempotencyKey): array {
            $transaction = PaymentTransaction::create([
                'church_id' => $churchId,
                'type' => $data['type'] ?? 'giving',
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'UGX',
                'provider' => $data['provider'] ?? 'test',
                'reference' => null,
                'idempotency_key' => $idempotencyKey,
                'status' => 'pending',
                'metadata' => ['payment_method' => $data['payment_method'] ?? 'card'],
            ]);

            $response = $this->gateway->charge([
                'amount' => $data['amount'],
                'currency' => $data['currency'] ?? 'UGX',
                'provider' => $data['provider'] ?? 'test',
                'idempotency_key' => $idempotencyKey,
                'member_id' => $data['member_id'] ?? null,
                'donor_email' => $data['donor_email'] ?? null,
            ]);

            $successful = ($response['status'] ?? 'failed') === 'success';
            $transaction->update([
                'reference' => $response['reference'] ?? null,
                'status' => $successful ? 'completed' : 'failed',
                'metadata' => $response['metadata'] ?? [],
                'processed_at' => now(),
            ]);

            $giving = null;
            if ($successful) {
                $giving = GivingRecord::create([
                    'church_id' => $churchId,
                    'member_id' => $data['member_id'] ?? null,
                    'donor_name' => $data['donor_name'] ?? null,
                    'donor_email' => $data['donor_email'] ?? null,
                    'donor_phone' => $data['donor_phone'] ?? null,
                    'category' => $data['category'] ?? 'offering',
                    'subcategory' => $data['subcategory'] ?? null,
                    'amount' => $data['amount'],
                    'currency' => $data['currency'] ?? 'UGX',
                    'payment_method' => $data['payment_method'] ?? 'card',
                    'provider' => $response['provider'] ?? $data['provider'] ?? 'test',
                    'reference' => $response['reference'] ?? null,
                    'status' => 'completed',
                    'given_at' => now(),
                    'receipt_no' => $this->receiptNumber($churchId),
                    'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
                    'project_id' => $data['project_id'] ?? null,
                    'event_id' => $data['event_id'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'metadata' => $response['metadata'] ?? [],
                    'created_by' => Auth::id(),
                ]);

                $transaction->update(['giving_record_id' => $giving->id]);

                $projectId = $data['project_id'] ?? null;
                if ($projectId) {
                    \App\Models\Project::whereKey($projectId)->increment('raised_amount', $data['amount']);
                }
            }

            return [
                'transaction' => $transaction,
                'giving' => $giving,
                'successful' => $successful,
                'status' => $transaction->status,
            ];
        });
    }

    protected function result(PaymentTransaction $transaction): array
    {
        return [
            'transaction' => $transaction,
            'giving' => $transaction->givingRecord,
            'successful' => $transaction->status === 'completed',
            'status' => $transaction->status,
        ];
    }

    protected function receiptNumber(int $churchId): string
    {
        return 'GR-'.$churchId.'-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
    }
}
