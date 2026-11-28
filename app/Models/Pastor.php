<?php

namespace App\Models;

class Pastor extends TenantModel
{
    protected $fillable = [
        'church_id', 'user_id', 'title', 'pastor_role', 'bio', 'photo_path', 'ordination_date', 'is_active',
    ];

    protected function casts(): array
    {
        return ['ordination_date' => 'date', 'is_active' => 'bool'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sermons()
    {
        return $this->hasMany(Sermon::class);
    }
}
