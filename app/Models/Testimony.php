<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Testimony extends TenantModel
{
    use HasFactory;

    protected $fillable = [
        'church_id', 'member_id', 'user_id', 'title', 'body', 'scripture_reference',
        'is_public', 'status', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'bool',
            'approved_at' => 'datetime',
        ];
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
