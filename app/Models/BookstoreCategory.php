<?php

namespace App\Models;

class BookstoreCategory extends TenantModel
{
    protected $fillable = ['church_id', 'name', 'slug'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
