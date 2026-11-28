<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentWebhookEvent extends TenantModel
{
    use HasFactory;

    protected $fillable = [
        'church_id', 'provider', 'event_id', 'payload_hash', 'signature_valid', 'status',
        'error', 'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'signature_valid' => 'bool',
            'processed_at' => 'datetime',
        ];
    }
}
