<?php

namespace App\Http\Controllers;
use App\Models\Task;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {

        if (auth('admin')->check()) {
            $admin = auth('admin')->user();

            if ($admin->role === 'admin') {
                $tasks = Task::latest()->paginate(10); // all tasks
            } elseif ($admin->role === 'subadmin') {
                // Maybe limit subadmin view here if needed
                $tasks = Task::latest()->paginate(10); // or filter
            }

        } elseif (auth()->check() && auth()->user()->role === 'manager') {
            $manager = auth()->user();
            $tasks = Task::where('task_created_by', $manager->id)->paginate(10);
        } elseif (auth()->check() && auth()->user()->role === 'employee') {
            $employee = auth()->user();
            $tasks = Task::where('assigned_to', $employee->id)->paginate(10);
        } else {
            abort(403, 'Unauthorized');
        }

        return view('view_tasks', compact('tasks'));
    }

    // Show create form
    public function create()
    {
        $employees = User::where('role', 'employee')->where('is_verified', 1)->get();
        return view('create_tasks', compact('employees'));
    }

    // Store task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'required|date',
            'assigned_to' => 'required|exists:users,id',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'due_date' => $request->due_date,
            'status' => 'pending',
            'assigned_to' => $request->assigned_to,
            'task_created_by' => Auth::id(),
            'user_id' => $request->assigned_to,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function edit(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->due_date = \Carbon\Carbon::parse($task->due_date)->format('Y-m-d');
        $employees = User::where('role', 'employee')->get();

        return view('edit_tasks', compact('task', 'employees'));
    }

    // Update Task
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'required|date',
            'assigned_to' => 'required|exists:users,id',
        ]);

        $task = Task::where('task_created_by', auth()->id())->findOrFail($id);

        // If task is rejected, set status back to pending
        if ($task->status === 'rejected') {
            $task->status = 'pending';
        }

        // Update task fields
        $task->title = $request->title;
        $task->description = $request->description;
        $task->priority = $request->priority;
        $task->due_date = $request->due_date;
        $task->assigned_to = $request->assigned_to;
        $task->updated_by = Auth::id();

        $task->save();

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    // Delete Task
    public function destroy($id)
    {
        $task = Task::where('task_created_by', auth()->id())->findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }

    // Employee view: their assigned tasks
    public function myTasks(Request $request)
    {
        $query = Task::with(['assignedTo', 'comments.user', 'creator'])
            ->where('assigned_to', Auth::id());

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search !== '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->latest()->paginate(10);

        // If it's an AJAX request, return just the task list partial
        if ($request->ajax()) {
            return view('partials.my_task_list', compact('tasks'))->render();
        }

        return view('employee.my_tasks', compact('tasks'));
    }

    // Employee: update task status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:done,rejected'
        ]);

        $task = Task::findOrFail($id);

        if ($task->assigned_to != Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->status = $request->status === 'done' ? 'done' : 'rejected';
        $task->save();

        return response()->json(['success' => true, 'message' => 'Status updated']);
    }

    // Manager: verify done task
    public function verifyTask(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:completed,not_completed'
        ]);

        $task = Task::findOrFail($id);

        if ($task->task_created_by != Auth::id()) {
            abort(403);
        }

        $task->status = $request->status === 'completed' ? 'completed' : 'pending';
        $task->save();

        return redirect()->back()->with('success', 'Task status updated.');
    }
}
