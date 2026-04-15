<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log($activity, $description, $module = null, $subject = null)
    {
        $user = Auth::user();
        
        return ActivityLog::create([
            'user_id' => $user?->id,
            'activity' => $activity,
            'description' => $description,
            'module' => $module,
            'subject_id' => $subject?->id ?? null,
            'subject_type' => $subject ? get_class($subject) : null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public static function logAuth($activity, $description)
    {
        return self::log($activity, $description, 'Authentication');
    }

    public static function logAsset($activity, $description, $asset = null)
    {
        return self::log($activity, $description, 'Asset', $asset);
    }

    public static function logMutasi($activity, $description, $asset = null)
    {
        return self::log($activity, $description, 'Mutasi', $asset);
    }

    public static function logUser($activity, $description, $user = null)
    {
        return self::log($activity, $description, 'User', $user);
    }
}