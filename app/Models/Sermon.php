<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Sermon extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'church_id', 'series_id', 'pastor_id', 'title', 'slug', 'summary', 'body', 'format',
        'scripture_reference', 'media_url', 'attachment_path', 'thumbnail_path', 'category', 'status',
        'published_at', 'duration_minutes', 'views', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function series()
    {
        return $this->belongsTo(SermonSeries::class);
    }

    public function pastor()
    {
        return $this->belongsTo(Pastor::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
