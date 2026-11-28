<?php

namespace App\Models;

class PastoralCase extends TenantModel
{
    protected $table = 'pastoral_cases';

    protected $fillable = [
        'church_id', 'member_id', 'pastor_id', 'title', 'case_type', 'status', 'priority',
        'opened_at', 'closed_at', 'summary', 'private_notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function pastor()
    {
        return $this->belongsTo(Pastor::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
