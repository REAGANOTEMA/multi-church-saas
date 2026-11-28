<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'church_id', 'user_id', 'type', 'title', 'body', 'channels', 'data', 'read_at', 'sent_at', 'created_at',
    ];

    protected function casts(): array
    {
        return [
            'channels' => 'array',
            'data' => 'array',
            'read_at' => 'datetime',
            'sent_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
