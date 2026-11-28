<?php

namespace App\Models;

class IncomeProfile extends TenantModel
{
    protected $fillable = [
        'church_id', 'member_id', 'occupation', 'employment_type', 'income_frequency', 'monthly_income',
        'currency', 'consent_at', 'consent_version', 'encrypted_payload',
    ];

    protected function casts(): array
    {
        return [
            'monthly_income' => 'decimal:2',
            'consent_at' => 'datetime',
            'encrypted_payload' => 'encrypted:array',
        ];
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
