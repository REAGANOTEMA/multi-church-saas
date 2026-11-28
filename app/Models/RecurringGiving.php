<?php

namespace App\Models;

class RecurringGiving extends TenantModel
{
    protected $fillable = [
        'church_id', 'member_id', 'category', 'amount', 'currency', 'frequency', 'provider',
        'authorization_ref', 'status', 'next_charge_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'next_charge_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }
}
