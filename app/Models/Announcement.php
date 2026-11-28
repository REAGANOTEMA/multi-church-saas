<?php

namespace App\Models;

class Announcement extends TenantModel
{
    protected $fillable = [
        'church_id', 'title', 'body', 'audience', 'department', 'is_emergency', 'published_at', 'expires_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_emergency' => 'bool',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now())
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });
    }
}
