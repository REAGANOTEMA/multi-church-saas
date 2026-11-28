<?php

namespace App\Models;

class AttendanceRecord extends TenantModel
{
    protected $fillable = [
        'church_id', 'event_id', 'member_id', 'visitor_id', 'service_type', 'checked_in_at', 'method',
        'checked_in_by', 'qr_code',
    ];

    protected function casts(): array
    {
        return ['checked_in_at' => 'datetime'];
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
