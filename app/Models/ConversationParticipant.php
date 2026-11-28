<?php

namespace App\Models;

class ConversationParticipant extends TenantModel
{
    protected $fillable = ['church_id', 'conversation_id', 'user_id', 'role', 'joined_at', 'last_read_at'];

    protected function casts(): array
    {
        return ['joined_at' => 'datetime', 'last_read_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
