<?php

namespace App\Models;

class Devotional extends TenantModel
{
    protected $fillable = [
        'church_id', 'title', 'devotional_date', 'verse_reference', 'body', 'prayer', 'reflection',
        'status', 'published_at', 'created_by',
    ];

    protected function casts(): array
    {
        return ['devotional_date' => 'date', 'published_at' => 'datetime'];
    }
}
