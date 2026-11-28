<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'church_id', 'plan_id', 'billing_cycle', 'status', 'starts_at', 'ends_at', 'grace_until',
        'cancelled_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'grace_until' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function church()
    {
        return $this->belongsTo(Church::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function invoices()
    {
        return $this->hasMany(SubscriptionInvoice::class);
    }

    public function isUsable(): bool
    {
        if (! in_array($this->status, ['trial', 'active', 'grace'], true)) {
            return false;
        }

        if ($this->ends_at && $this->ends_at->isPast() && (! $this->grace_until || $this->grace_until->isPast())) {
            return false;
        }

        return true;
    }
}
