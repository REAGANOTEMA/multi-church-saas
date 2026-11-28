<?php

namespace App\Models;

class Budget extends TenantModel
{
    protected $fillable = [
        'church_id', 'name', 'account_id', 'period_start', 'period_end', 'amount', 'currency', 'status',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'amount' => 'decimal:2',
        ];
    }
}
