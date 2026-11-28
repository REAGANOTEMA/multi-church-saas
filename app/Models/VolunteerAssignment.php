<?php

namespace App\Models;

class VolunteerAssignment extends TenantModel
{
    protected $fillable = [
        'church_id', 'volunteer_id', 'project_id', 'event_id', 'ministry_id', 'role', 'hours', 'assigned_at', 'status',
    ];

    protected function casts(): array
    {
        return ['hours' => 'decimal:2', 'assigned_at' => 'datetime'];
    }
}
