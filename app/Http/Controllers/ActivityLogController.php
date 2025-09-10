<?php
// app/Http/Controllers/ActivityLogController.php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
   public function index(Request $request)
{
    // Debugging: Log the request data
    \Log::info('ActivityLogController index request data:', $request->all());

    // Retrieve the latest 10 activity logs of the authenticated user
    $logs = ActivityLog::where('user_id', auth()->id())
        ->when($request->activity_type, function($query) use ($request) {
            \Log::info('Activity Type Filter:', ['activity_type' => $request->activity_type]);  // Debugging activity filter
            return $query->where('activity_type', $request->activity_type);
        })
        ->when($request->start_date && $request->end_date, function($query) use ($request) {
            \Log::info('Date Range Filter:', ['start_date' => $request->start_date, 'end_date' => $request->end_date]);  // Debugging date filter
            return $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        })
        ->latest()
        ->take(10)  // Get the latest 10 logs
        ->get();  // Use get() instead of paginate()

    // Debugging: Log the retrieved logs
    \Log::info('Retrieved Activity Logs:', ['logs' => $logs->toArray()]);  // Logging the logs as an array

    return view('activity', compact('logs'));
}

}
