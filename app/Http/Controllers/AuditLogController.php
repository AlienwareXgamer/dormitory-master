<?php

namespace App\Http\Controllers;

use App\Models\OperationalActivityLog;
use App\Models\SecurityAuditLog;

class AuditLogController extends Controller
{
    public function index()
    {
        $securityLogs = SecurityAuditLog::latest()->limit(50)->get();
        $operationalLogs = OperationalActivityLog::latest()->limit(50)->get();

        return view('audit-logs.index', compact('securityLogs', 'operationalLogs'));
    }
}
