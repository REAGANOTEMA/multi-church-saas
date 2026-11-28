<?php

namespace App\Models;

class EventRegistration extends TenantModel
{
    protected $fillable = [
        'church_id', 'event_id', 'user_id', 'member_id', 'name', 'email', 'phone', 'status',
        'payment_status', 'attended_at', 'notes',
    ];

    protected function casts(): array
    {
        return ['attended_at' => 'datetime'];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
