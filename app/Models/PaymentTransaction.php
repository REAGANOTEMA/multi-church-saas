<?php

namespace App\Models;

class PaymentTransaction extends TenantModel
{
    protected $fillable = [
        'church_id', 'giving_record_id', 'type', 'amount', 'currency', 'provider', 'reference',
        'idempotency_key', 'status', 'metadata', 'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'processed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function givingRecord()
    {
        return $this->belongsTo(GivingRecord::class);
    }
}
