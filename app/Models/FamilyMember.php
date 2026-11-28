<?php

namespace App\Models;

class FamilyMember extends TenantModel
{
    protected $fillable = ['church_id', 'member_id', 'related_member_id', 'relationship', 'is_guardian'];

    protected function casts(): array
    {
        return ['is_guardian' => 'bool'];
    }
}
