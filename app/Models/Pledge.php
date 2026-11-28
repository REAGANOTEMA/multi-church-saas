<?php

namespace App\Models;

class Pledge extends TenantModel
{
    protected $fillable = [
        'church_id', 'member_id', 'category', 'amount', 'balance', 'currency', 'pledged_at', 'due_at', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance' => 'decimal:2',
            'pledged_at' => 'datetime',
            'due_at' => 'datetime',
        ];
    }
}
