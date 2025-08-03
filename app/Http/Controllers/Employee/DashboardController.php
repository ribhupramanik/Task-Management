<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $employeeId = Auth::id(); // Use guard if needed

        $totalAssigned   = Task::where('assigned_to', $employeeId)->count();
        $totalPending    = Task::where('assigned_to', $employeeId)->where('status', 'pending')->count();
        $totalInProgress = Task::where('assigned_to', $employeeId)->where('status', 'in_progress')->count();
        $totalCompleted  = Task::where('assigned_to', $employeeId)->where('status', 'completed')->count();

        return view('employee.dashboard', compact(
            'totalAssigned', 'totalPending', 'totalInProgress', 'totalCompleted'
        ));
    }
}
