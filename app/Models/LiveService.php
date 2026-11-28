<?php

namespace App\Models;

class LiveService extends TenantModel
{
    protected $fillable = [
        'church_id', 'title', 'description', 'provider', 'embed_url', 'stream_url', 'starts_at', 'ends_at',
        'status', 'is_replay', 'replay_url', 'notes_path', 'chat_enabled', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_replay' => 'bool',
            'chat_enabled' => 'bool',
        ];
    }

    public function messages()
    {
        return $this->hasMany(LiveChatMessage::class);
    }
}
