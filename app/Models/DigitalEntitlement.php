<?php

namespace App\Models;

class DigitalEntitlement extends TenantModel
{
    protected $fillable = [
        'church_id', 'user_id', 'product_id', 'order_id', 'access_token', 'expires_at', 'revoked_at',
    ];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'revoked_at' => 'datetime'];
    }
}
