<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends TenantModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'church_id', 'user_id', 'type', 'title', 'body', 'scripture_reference', 'media_path',
        'media_caption', 'visibility', 'status', 'published_at', 'pinned_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'pinned_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(PostComment::class);
    }

    public function reactions()
    {
        return $this->hasMany(PostReaction::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(PostBookmark::class);
    }

    public function reports()
    {
        return $this->hasMany(PostReport::class);
    }
}
