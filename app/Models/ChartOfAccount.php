<?php

namespace App\Models;

class ChartOfAccount extends TenantModel
{
    protected $fillable = ['church_id', 'code', 'name', 'account_type', 'parent_id', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'bool'];
    }
}
