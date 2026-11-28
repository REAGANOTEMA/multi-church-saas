<?php

namespace App\Models;

class ServiceRole extends TenantModel
{
    protected $table = 'service_roles';

    protected $fillable = [
        'church_id', 'name', 'description', 'ministry_id', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'bool',
        ];
    }

    public function ministry()
    {
        return $this->belongsTo(Ministry::class);
    }

    public function shifts()
    {
        return $this->hasMany(VolunteerShift::class, 'service_role_id');
    }
}
