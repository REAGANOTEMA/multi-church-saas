<?php

namespace App\Models;

class ProjectUpdate extends TenantModel
{
    protected $fillable = [
        'church_id', 'project_id', 'title', 'body', 'amount_spent', 'photo_path', 'published_at', 'created_by',
    ];

    protected function casts(): array
    {
        return ['amount_spent' => 'decimal:2', 'published_at' => 'datetime'];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
