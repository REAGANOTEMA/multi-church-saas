<?php

namespace App\Models;

class Project extends TenantModel
{
    protected $fillable = [
        'church_id', 'title', 'slug', 'description', 'category', 'target_amount', 'raised_amount', 'currency',
        'location', 'starts_at', 'ends_at', 'cover_path', 'video_url', 'status', 'leader_id',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'raised_amount' => 'decimal:2',
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }

    public function updates()
    {
        return $this->hasMany(ProjectUpdate::class);
    }

    public function progressPercentage(): int
    {
        if ($this->target_amount <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->raised_amount / $this->target_amount) * 100));
    }
}
