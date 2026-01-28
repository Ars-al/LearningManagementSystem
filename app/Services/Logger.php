<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class Logger
{
    /**
     * Log an activity.
     *
     * @param string $actionType e.g., 'login', 'create_course', 'submit_assignment'
     * @param string|array $details Description or data array
     * @param int|null $userId Optional, defaults to auth user
     */
    public static function log($actionType, $details, $userId = null)
    {
        ActivityLog::create([
            'user_id' => $userId ?? Auth::id(),
            'action_type' => $actionType,
            'action_details' => is_array($details) ? $details : ['message' => $details],
            'ip_address' => Request::ip(),
        ]);
    }
}
