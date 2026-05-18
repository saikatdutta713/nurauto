<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        // Check permission if needed, e.g. abort_unless(auth()->user()->can('view logs'), 403);
        // But assumed route middleware handles it or I'll add check here.

        $query = ActivityLog::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(20)->withQueryString();
        $users = User::orderBy('name')->get();
        $roles = Role::all();
        $actions = ActivityLog::distinct()->pluck('action');
        
        if ($request->ajax()) {
            return view('activity-logs.partials.table', compact('logs'));
        }

        return view('activity-logs.index', compact('logs', 'users', 'roles', 'actions'));
    }
}
