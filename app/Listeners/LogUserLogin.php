<?php

// app/Listeners/LogUserLogin.php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

class LogUserLogin
{
    public function handle(Login $event)
    {
        // Capture device information
        $userAgent = request()->header('User-Agent');
        $ipAddress = request()->ip();

        // Log the activity, including the device information
        ActivityLog::create([
            'user_id' => $event->user->id,
            'activity_type' => 'login',
            'description' => 'User logged in successfully.',
            'device' => $userAgent,  // Save the user agent (device/browser)
            'ip_address' => $ipAddress, // Save the IP address
        ]);
    }
}
