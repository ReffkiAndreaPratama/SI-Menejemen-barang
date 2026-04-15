<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->orderBy('created_at', 'desc');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                  ->orWhere('activity', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->module) {
            $query->where('module', $request->module);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $logs = $query->paginate(20);
        $users = \App\Models\User::all();
        $modules = ActivityLog::select('module')->distinct()->pluck('module');

        return view('audit_log.index', compact('logs', 'users', 'modules'));
    }
}