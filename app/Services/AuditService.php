<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    public function record(string $action, ?string $subjectType = null, ?int $subjectId = null, mixed $before = null, mixed $after = null): AuditLog
    {
        return AuditLog::create([
            'church_id' => app(\App\Support\TenantContext::class)->trustedId(),
            'user_id' => Auth::id(),
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'before_state' => $before === null ? null : json_encode($before),
            'after_state' => $after === null ? null : json_encode($after),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'created_at' => now(),
        ]);
    }
}
