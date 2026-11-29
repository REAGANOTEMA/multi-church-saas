<?php

namespace App\Http\Controllers;

use App\Services\PaymentManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handle(Request $request, string $provider, PaymentManager $payments): JsonResponse
    {
        $raw = $request->getContent();
        $decoded = $this->decode($raw);

        if ($raw === '' || $decoded === null) {
            return $this->rejected('Invalid webhook payload.');
        }

        $data = is_array($decoded['data'] ?? null) ? $decoded['data'] : [];
        $eventId = $this->first([
            $decoded['event_id'] ?? null,
            $decoded['event'] ?? null,
            $decoded['id'] ?? null,
            $data['event_id'] ?? null,
            $data['event'] ?? null,
            $data['id'] ?? null,
        ]);
        $reference = $this->first([
            $decoded['reference'] ?? null,
            $decoded['transaction_id'] ?? null,
            $data['reference'] ?? null,
            $data['transaction_id'] ?? null,
            $data['tx_ref'] ?? null,
            $data['id'] ?? null,
        ]);

        if ($eventId === '' || $reference === '') {
            return $this->rejected('Invalid webhook payload.');
        }

        $signature = $request->header('X-Signature')
            ?: $request->header('X-Payment-Signature')
            ?: $request->header('signature');

        $payload = array_merge($decoded, [
            'provider' => $provider,
            'event_id' => $eventId,
            'reference' => $reference,
            'raw_payload' => $raw,
            'signature' => $signature,
            'headers' => [
                'X-Signature' => $request->header('X-Signature'),
                'X-Payment-Signature' => $request->header('X-Payment-Signature'),
                'signature' => $request->header('signature'),
            ],
        ]);

        if (! $payments->confirmWebhook($payload)) {
            return $this->rejected('Webhook signature or payload was rejected.');
        }

        return response()->json(['status' => 'accepted', 'received' => true], 200);
    }

    protected function decode(string $raw): ?array
    {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $parsed = [];
        parse_str($raw, $parsed);

        return $parsed !== [] ? $parsed : null;
    }

    protected function first(array $values): string
    {
        foreach ($values as $value) {
            if (is_scalar($value) && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        return '';
    }

    protected function rejected(string $message): JsonResponse
    {
        return response()->json(['status' => 'rejected', 'received' => false, 'message' => $message], 400);
    }
}
