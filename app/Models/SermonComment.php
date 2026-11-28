<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class SermonComment extends TenantModel
{
    use HasFactory;

    protected $fillable = ['church_id', 'sermon_id', 'user_id', 'parent_id', 'body', 'status'];

    public function sermon()
    {
        return $this->belongsTo(Sermon::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'parent_id');
    }
}
