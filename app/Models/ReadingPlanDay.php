<?php

namespace App\Models;

class ReadingPlanDay extends TenantModel
{
    protected $fillable = ['church_id', 'plan_id', 'day_number', 'reading', 'reflection'];

    public function plan()
    {
        return $this->belongsTo(ReadingPlan::class);
    }
}
