<?php

namespace App\Models;

class Ministry extends TenantModel
{
    protected $fillable = [
        'church_id', 'name', 'slug', 'description', 'leader_id', 'assistant_leader_id', 'cover_path', 'status',
    ];

    public function members()
    {
        return $this->belongsToMany(Member::class, 'ministry_members')->withPivot('role', 'status');
    }
}
