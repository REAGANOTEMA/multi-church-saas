<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    protected $fillable = [
        'church_id', 'provider', 'category', 'credentials', 'config', 'is_active', 'test_mode', 'last_tested_at',
    ];

    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'config' => 'array',
            'is_active' => 'bool',
            'test_mode' => 'bool',
            'last_tested_at' => 'datetime',
        ];
    }
}
