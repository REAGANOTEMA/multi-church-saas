<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class RecurringGivingRun extends TenantModel
{
    use HasFactory;

    protected $fillable = [
        'church_id', 'recurring_giving_id', 'due_at', 'status', 'provider_reference', 'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'date',
            'processed_at' => 'datetime',
        ];
    }

    public function recurringGiving()
    {
        return $this->belongsTo(RecurringGiving::class);
    }
}
