<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class BankTransaction extends TenantModel
{
    use HasFactory;

    protected $fillable = [
        'church_id', 'account_id', 'transaction_date', 'description', 'amount', 'direction',
        'reference', 'reconciled_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'amount' => 'decimal:2',
            'reconciled_at' => 'datetime',
        ];
    }

    public function account()
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
