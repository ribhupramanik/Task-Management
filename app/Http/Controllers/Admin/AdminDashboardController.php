<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Models\Admin;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // User role counts
        $totalManagers = User::where('role', 'manager')->count();
        $totalEmployees = User::where('role', 'employee')->count();
        $totalSubadmins = Admin::where('role', 'subadmin')->count();
        $totalAdmins = Admin::where('role', 'admin')->count();

        // Task stats
        $totalTasks = Task::count();
        $totalPending = Task::where('status', 'pending')->count();
        $totalInProgress = Task::where('status', 'in_progress')->count();
        $totalCompleted = Task::where('status', 'completed')->count();

        // Top Employee (by completed tasks)
        $topEmployeeObj = Task::select('assigned_to')
            ->where('status', 'completed')
            ->groupBy('assigned_to')
            ->orderByRaw('COUNT(*) DESC')
            ->with('assignedTo')
            ->first();
        $topEmployee = $topEmployeeObj && $topEmployeeObj->assignedTo
            ? $topEmployeeObj->assignedTo->name
            : 'N/A';

        // Top Manager (whose tasks completed most)
        $topManagerObj = Task::select('task_created_by')
            ->where('status', 'completed')
            ->groupBy('task_created_by')
            ->orderByRaw('COUNT(*) DESC')
            ->with('creator')
            ->first();
        $topManager = $topManagerObj && $topManagerObj->creator
            ? $topManagerObj->creator->name
            : 'N/A';

        return view('admin.dashboard', compact(
            'totalManagers',
            'totalEmployees',
            'totalSubadmins',
            'totalAdmins',
            'totalTasks',
            'totalPending',
            'totalInProgress',
            'totalCompleted',
            'topEmployee',
            'topManager'
        ));
    }
}
