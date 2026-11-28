<?php

namespace App\Models;

class Order extends TenantModel
{
    protected $fillable = [
        'church_id', 'user_id', 'order_no', 'customer_name', 'customer_email', 'customer_phone', 'subtotal',
        'tax', 'total', 'currency', 'status', 'payment_status', 'provider', 'reference', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
