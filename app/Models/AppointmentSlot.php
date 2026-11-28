<?php

namespace App\Models;

class AppointmentSlot extends TenantModel
{
    protected $fillable = ['church_id', 'pastor_id', 'day_of_week', 'start_time', 'end_time', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'bool'];
    }
}
