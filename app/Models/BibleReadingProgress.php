<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class BibleReadingProgress extends TenantModel
{
    use HasFactory;

    protected $table = 'bible_reading_progress';

    protected $fillable = ['church_id', 'user_id', 'plan_id', 'day_number', 'completed_on'];

    protected function casts(): array
    {
        return [
            'day_number' => 'integer',
            'completed_on' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(ReadingPlan::class, 'plan_id');
    }
}
