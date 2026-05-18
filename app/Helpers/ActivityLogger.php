<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public static function log($action, $description = null, $user = null)
    {
        // If user is not provided, try to get currently authenticated user
        if (!$user) {
            $user = Auth::user();
        }

        $role = 'guest';
        if ($user) {
            // Check if using Spatie Permissions
            if (method_exists($user, 'getRoleNames')) {
                $roles = $user->getRoleNames();
                $role = $roles->first() ?? 'user';
            } else {
                $role = $user->role ?? 'user';
            }
        }

        ActivityLog::create([
            'user_id' => $user ? $user->id : null,
            'role' => $role,
            'action' => $action,
            'description' => is_array($description) ? json_encode($description) : $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::header('User-Agent'),
        ]);
    }
}
