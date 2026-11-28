<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'church_id', 'category_id', 'title', 'slug', 'description', 'product_type', 'price', 'currency',
        'cover_path', 'file_path', 'isbn', 'pages', 'stock', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'bool',
            'deleted_at' => 'datetime',
        ];
    }

    public function category()
    {
        return $this->belongsTo(BookstoreCategory::class);
    }

    public function isDigital(): bool
    {
        return in_array($this->product_type, ['ebook', 'audio', 'video', 'course', 'material'], true);
    }
}
