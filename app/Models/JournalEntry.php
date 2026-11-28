<?php

namespace App\Models;

class JournalEntry extends TenantModel
{
    protected $fillable = [
        'church_id', 'entry_no', 'entry_date', 'description', 'reference', 'status', 'created_by',
        'approved_by', 'posted_at',
    ];

    protected function casts(): array
    {
        return ['entry_date' => 'date', 'posted_at' => 'datetime'];
    }

    public function lines()
    {
        return $this->hasMany(JournalLine::class);
    }
}
