<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class LeaderboardController extends Controller
{
   public function employees(Request $request)
    {
        $query = Task::where('status', 'completed');

        // Filter by date range
        if ($request->filled('from')) {
            $query->whereDate('updated_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('updated_at', '<=', $request->to);
        }
        // Filter by employee name
        if ($request->filled('employee_name')) {
            // Get user IDs matching this name
            $userIds = User::where('role', 'employee')
                ->where('name', 'like', '%' . $request->employee_name . '%')
                ->pluck('id');
            $query->whereIn('assigned_to', $userIds);
        }

        // Group/Count by employee
        $employees = $query->selectRaw('assigned_to, COUNT(*) as total_completed')
            ->groupBy('assigned_to')
            ->orderByDesc('total_completed')
            ->with('assignedTo:id,name')
            ->paginate(20);

        return view('admin.leaderboard.employees', compact('employees', 'request'));
    }

    public function managers(Request $request)
    {
        $query = Task::where('status', 'completed');

        // Filter by date range
        if ($request->filled('from')) {
            $query->whereDate('updated_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('updated_at', '<=', $request->to);
        }
        // Filter by manager name
        if ($request->filled('manager_name')) {
            $userIds = User::where('role', 'manager')
                ->where('name', 'like', '%' . $request->manager_name . '%')
                ->pluck('id');
            $query->whereIn('task_created_by', $userIds);
        }

        // Group/Count by manager
        $managers = $query->selectRaw('task_created_by, COUNT(*) as total_completed')
            ->groupBy('task_created_by')
            ->orderByDesc('total_completed')
            ->with('creator:id,name')
            ->paginate(20);

        return view('admin.leaderboard.managers', compact('managers', 'request'));
    }
}
