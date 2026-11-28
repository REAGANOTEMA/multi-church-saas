<?php

namespace App\Models;

class Conversation extends TenantModel
{
    protected $fillable = ['church_id', 'type', 'subject', 'created_by', 'is_confidential'];

    protected function casts(): array
    {
        return ['is_confidential' => 'bool'];
    }

    public function participants()
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
