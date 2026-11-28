<?php

namespace App\Models;

class Cart extends TenantModel
{
    protected $fillable = ['church_id', 'user_id', 'session_id', 'status'];

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
}
