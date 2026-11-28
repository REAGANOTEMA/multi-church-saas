<?php

namespace App\Models;

class CartItem extends TenantModel
{
    protected $fillable = ['church_id', 'cart_id', 'product_id', 'quantity'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
