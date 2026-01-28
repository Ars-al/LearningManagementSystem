<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // Activity Logs
        $activities = ActivityLog::with('user')->latest()->paginate(20);

        // Stats for Charts
        $enrollmentsPerMonth = Enrollment::selectRaw('COUNT(*) as count, MONTHNAME(created_at) as month')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderByRaw('MIN(created_at)')
            ->pluck('count', 'month');

        $courseStatusStats = Course::selectRaw('COUNT(*) as count, status')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('admin.reports.index', compact('activities', 'enrollmentsPerMonth', 'courseStatusStats'));
    }

    public function exportHelper(Request $request)
    {
        // Simple CSV Export Logic
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=activity_log.csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['ID', 'User', 'Action', 'Details', 'IP Address', 'Date'];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Action', 'Details', 'IP Address', 'Date']);

            $logs = ActivityLog::with('user')->latest()->cursor();

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->user ? $log->user->name : 'System',
                    $log->action_type,
                    json_encode($log->action_details),
                    $log->ip_address,
                    $log->created_at
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
