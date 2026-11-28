<?php

namespace App\Models;

class OrderItem extends TenantModel
{
    protected $fillable = ['church_id', 'order_id', 'product_id', 'title_snapshot', 'price', 'quantity'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }
}
