<?php

namespace App\Models;

class SermonSeries extends TenantModel
{
    protected $table = 'sermon_series';

    protected $fillable = ['church_id', 'title', 'description', 'cover_path', 'start_date', 'end_date'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function sermons()
    {
        return $this->hasMany(Sermon::class);
    }
}
