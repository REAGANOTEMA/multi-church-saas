<?php

namespace App\Models;

class VolunteerShift extends TenantModel
{
    protected $table = 'volunteer_shifts';

    protected $fillable = [
        'church_id', 'volunteer_id', 'service_role_id', 'event_id', 'ministry_id', 'shift_date',
        'start_time', 'end_time', 'status', 'notes', 'assigned_by',
    ];

    protected function casts(): array
    {
        return [
            'shift_date' => 'date',
            'assigned_by' => 'integer',
        ];
    }

    public function volunteer()
    {
        return $this->belongsTo(VolunteerProfile::class, 'volunteer_id');
    }

    public function serviceRole()
    {
        return $this->belongsTo(ServiceRole::class, 'service_role_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function ministry()
    {
        return $this->belongsTo(Ministry::class);
    }
}
