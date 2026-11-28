<?php

namespace App\Models;

class FollowUp extends TenantModel
{
    protected $table = 'follow_ups';

    protected $fillable = [
        'church_id', 'member_id', 'visitor_id', 'assigned_to', 'type', 'status', 'due_at',
        'completed_at', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
