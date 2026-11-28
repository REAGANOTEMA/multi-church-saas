<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class GivingRecord extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'church_id', 'member_id', 'donor_name', 'donor_email', 'donor_phone', 'category', 'subcategory',
        'amount', 'currency', 'payment_method', 'provider', 'reference', 'status', 'given_at', 'receipt_no',
        'is_anonymous', 'project_id', 'event_id', 'notes', 'metadata', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'given_at' => 'datetime',
            'is_anonymous' => 'bool',
            'metadata' => 'array',
            'deleted_at' => 'datetime',
        ];
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
