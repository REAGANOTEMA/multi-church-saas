<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'church_id', 'title', 'slug', 'description', 'category', 'starts_at', 'ends_at', 'location',
        'latitude', 'longitude', 'is_online', 'meeting_url', 'cover_path', 'is_paid', 'price', 'currency',
        'capacity', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_online' => 'bool',
            'is_paid' => 'bool',
            'price' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
}
