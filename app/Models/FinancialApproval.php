<?php

namespace App\Models;

class FinancialApproval extends TenantModel
{
    protected $fillable = [
        'church_id', 'subject_type', 'subject_id', 'requested_by', 'approved_by', 'status', 'notes', 'decided_at',
    ];

    protected function casts(): array
    {
        return ['decided_at' => 'datetime'];
    }
}
