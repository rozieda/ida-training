<?php

namespace App\Http\Controllers\admin\reports;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index()
    {
        // Summary Stats
        $stats = [
            'total_users' => User::count(),
            'total_departments' => Department::count(),
            'pending_leaves' => Leave::where('is_approved', false)->count(),
        ];

        // Role Distribution
        $roleCounts = [
            'Admin' => User::where('user_type', 1)->count(),
            'HR' => User::where('user_type', 2)->count(),
            'Employee' => User::where('user_type', 3)->count(),
        ];

        // Gender Breakdown
        $genderCounts = User::select('gender', DB::raw('count(*) as total'))
            ->groupBy('gender')
            ->pluck('total', 'gender')
            ->toArray();

        // Leave Types (for Bar Chart)
        $leaveTypeStats = Leave::select('leave_type', DB::raw('count(*) as total'))
            ->groupBy('leave_type')
            ->pluck('total', 'leave_type')
            ->toArray();

        return view('dashboard.admin.admin-reports.admin-reports-main', compact('stats', 'roleCounts', 'genderCounts', 'leaveTypeStats'));
    }

    public function download()
    {
        $users = User::all();
        $csvFileName = 'organizational_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'First Name', 'Last Name', 'Email', 'Role', 'Gender', 'Phone']);

            foreach ($users as $user) {
                $role = match ($user->user_type) {
                        1 => 'Admin',
                        2 => 'HR',
                        3 => 'Employee',
                        default => 'Unknown',
                    };

                fputcsv($file, [
                    $user->id,
                    $user->first_name,
                    $user->last_name,
                    $user->email,
                    $role,
                    $user->gender,
                    $user->phone,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
