<?php

namespace App\Models;

class Visitor extends TenantModel
{
    protected $fillable = [
        'church_id', 'name', 'phone', 'email', 'address', 'visited_at', 'follow_up_status', 'assigned_to', 'notes',
    ];

    protected function casts(): array
    {
        return ['visited_at' => 'datetime'];
    }
}
