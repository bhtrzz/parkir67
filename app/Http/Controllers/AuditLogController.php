<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::query();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.audit_logs.index', compact('logs'));
    }

    public function show($id)
    {
        $log = AuditLog::findOrFail($id);

        return view('admin.audit_logs.show', compact('log'));
    }
}
