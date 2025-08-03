<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
class DashboardController extends Controller
{
    public function index()
    {
        $managerId = Auth::id(); // If you use multi-auth, change to Auth::guard('manager')->id();

        $totalAssigned   = Task::where('task_created_by', $managerId)->count();
        $totalPending    = Task::where('task_created_by', $managerId)->where('status', 'pending')->count();
        $totalInProgress = Task::where('task_created_by', $managerId)->where('status', 'in_progress')->count();
        $totalCompleted  = Task::where('task_created_by', $managerId)->where('status', 'completed')->count();

        return view('manager.dashboard', compact(
            'totalAssigned',
            'totalPending',
            'totalInProgress',
            'totalCompleted'
        ));
    }
}
