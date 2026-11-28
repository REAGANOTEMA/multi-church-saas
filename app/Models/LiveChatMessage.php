<?php

namespace App\Models;

class LiveChatMessage extends TenantModel
{
    protected $fillable = ['church_id', 'live_service_id', 'user_id', 'body', 'status', 'moderated_by'];

    public function service()
    {
        return $this->belongsTo(LiveService::class, 'live_service_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class);
    }
}
