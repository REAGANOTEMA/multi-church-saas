<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'church_id', 'conversation_id', 'sender_id', 'body', 'attachment_path', 'read_at', 'edited_at',
    ];

    protected function casts(): array
    {
        return ['read_at' => 'datetime', 'edited_at' => 'datetime', 'deleted_at' => 'datetime'];
    }

    public function sender()
    {
        return $this->belongsTo(User::class);
    }
}
