<?php

namespace App\Models;

class MinistryMember extends TenantModel
{
    protected $fillable = ['church_id', 'ministry_id', 'member_id', 'role', 'joined_at', 'status'];

    protected function casts(): array
    {
        return ['joined_at' => 'datetime'];
    }
}
