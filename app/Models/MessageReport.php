<?php

namespace App\Models;

class MessageReport extends TenantModel
{
    protected $fillable = ['church_id', 'message_id', 'reported_by', 'reason', 'status', 'reviewed_by'];
}
