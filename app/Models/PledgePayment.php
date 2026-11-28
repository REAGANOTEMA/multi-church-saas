<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PledgePayment extends TenantModel
{
    use HasFactory;

    protected $fillable = ['church_id', 'pledge_id', 'giving_record_id', 'amount', 'paid_at'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function pledge()
    {
        return $this->belongsTo(Pledge::class);
    }

    public function givingRecord()
    {
        return $this->belongsTo(GivingRecord::class);
    }
}
