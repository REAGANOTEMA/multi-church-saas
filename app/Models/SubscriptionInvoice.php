<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionInvoice extends Model
{
    protected $fillable = [
        'church_id', 'subscription_id', 'invoice_no', 'amount', 'currency', 'status', 'due_at', 'paid_at', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_at' => 'datetime',
            'paid_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function church()
    {
        return $this->belongsTo(Church::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
