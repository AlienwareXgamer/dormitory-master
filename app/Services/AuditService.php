<?php

namespace App\Services;

use App\Models\OperationalActivityLog;
use App\Models\SecurityAuditLog;
use Illuminate\Http\Request;

class AuditService
{
    public static function logSecurity(string $event, ?string $actorType = null, ?int $actorId = null, array $metadata = [], ?Request $request = null): void
    {
        $req = $request ?? request();

        SecurityAuditLog::create([
            'actor_type' => $actorType,
            'actor_id' => $actorId,
            'event' => $event,
            'ip_address' => $req ? $req->ip() : null,
            'user_agent' => $req ? substr((string) $req->userAgent(), 0, 255) : null,
            'metadata' => !empty($metadata) ? json_encode($metadata) : null,
            'retain_until' => now()->addMonths(12),
        ]);
    }

    public static function logOperational(string $action, ?string $actorType = null, ?int $actorId = null, ?string $subjectType = null, ?int $subjectId = null, ?string $details = null): void
    {
        OperationalActivityLog::create([
            'actor_type' => $actorType,
            'actor_id' => $actorId,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'details' => $details,
            'retain_until' => now()->addDays(90),
        ]);
    }
}
