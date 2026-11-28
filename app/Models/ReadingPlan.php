<?php

namespace App\Models;

class ReadingPlan extends TenantModel
{
    protected $fillable = ['church_id', 'title', 'description', 'duration_days', 'start_date'];

    protected function casts(): array
    {
        return ['start_date' => 'date'];
    }

    public function days()
    {
        return $this->hasMany(ReadingPlanDay::class);
    }
}
