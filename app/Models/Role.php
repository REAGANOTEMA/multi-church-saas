<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['church_id', 'slug', 'name', 'description', 'is_system'];

    protected function casts(): array
    {
        return ['is_system' => 'bool'];
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }
}
