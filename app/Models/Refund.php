<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Refund extends TenantModel
{
    use HasFactory;

    protected $fillable = [
        'church_id', 'payment_transaction_id', 'amount', 'currency', 'reason',
        'provider_reference', 'status', 'processed_by', 'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'processed_at' => 'datetime',
        ];
    }

    public function paymentTransaction()
    {
        return $this->belongsTo(PaymentTransaction::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
