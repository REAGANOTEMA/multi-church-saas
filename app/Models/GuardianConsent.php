<?php

namespace App\Models;

class GuardianConsent extends TenantModel
{
    protected $fillable = [
        'church_id', 'child_member_id', 'guardian_member_id', 'scope', 'status', 'approved_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return ['approved_at' => 'datetime', 'expires_at' => 'datetime'];
    }
}
