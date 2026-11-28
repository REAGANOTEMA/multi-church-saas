<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeviceToken extends TenantModel
{
    use HasFactory;

    protected $fillable = ['church_id', 'user_id', 'token', 'platform', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'bool'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
