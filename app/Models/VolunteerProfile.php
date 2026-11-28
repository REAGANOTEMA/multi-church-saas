<?php

namespace App\Models;

class VolunteerProfile extends TenantModel
{
    protected $fillable = ['church_id', 'member_id', 'skills', 'availability', 'interests', 'status'];

    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'availability' => 'array',
            'interests' => 'array',
        ];
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
