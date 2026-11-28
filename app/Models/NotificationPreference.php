<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    protected $fillable = ['church_id', 'user_id', 'event', 'channel', 'enabled'];

    protected function casts(): array
    {
        return ['enabled' => 'bool'];
    }
}
