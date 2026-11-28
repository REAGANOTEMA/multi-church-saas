<?php

namespace App\Models;

class PrayerRequest extends TenantModel
{
    protected $fillable = [
        'church_id', 'member_id', 'user_id', 'title', 'body', 'is_confidential', 'status',
        'assigned_pastor_id', 'response', 'responded_at',
    ];

    protected function casts(): array
    {
        return ['is_confidential' => 'bool', 'responded_at' => 'datetime'];
    }
}
