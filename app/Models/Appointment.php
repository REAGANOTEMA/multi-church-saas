<?php

namespace App\Models;

class Appointment extends TenantModel
{
    protected $fillable = [
        'church_id', 'member_id', 'pastor_id', 'type', 'title', 'description', 'requested_at', 'scheduled_at',
        'duration_minutes', 'status', 'meeting_url', 'phone', 'notes', 'cancelled_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function pastor()
    {
        return $this->belongsTo(Pastor::class);
    }
}
