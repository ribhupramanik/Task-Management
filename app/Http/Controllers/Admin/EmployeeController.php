<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Exports\EmployeesExport;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeController extends Controller
{
    // List all employees
    public function index(Request $request)
    {
        $query = User::where('role', 'employee');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%");
            });
        }

        $employees = $query->orderByDesc('created_at')->get();
        return view('admin.employees.index', compact('employees'));
    }

    public function export(Request $request)
    {
        if (auth()->guard('admin')->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $query = User::where('role', 'employee');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%");
            });
        }

        $employees = $query->orderByDesc('created_at')->get();
        return Excel::download(new EmployeesExport($employees), 'employees.xlsx');
    }

    // Toggle Active/Inactive (Only admin, AJAX)
    public function toggleStatus($id)
    {
        if (auth()->guard('admin')->user()->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        $employee = User::where('role', 'employee')->findOrFail($id);
        $employee->is_active = !$employee->is_active;
        $employee->save();

        return response()->json([
            'success' => true,
            'status' => $employee->is_active ? 'Active' : 'Inactive'
        ]);
    }


    // Show form to create new employee
    public function create()
    {
        return view('admin.employees.create');
    }

    // Store new employee
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|digits:10|unique:users,phone',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'employee',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.employees.index')->with('success', 'Employee created successfully.');
    }

    // Edit form
    public function edit($id)
    {
        $employee = User::where('role', 'employee')->findOrFail($id);
        return view('admin.employees.edit', compact('employee'));
    }

    // Update employee
    public function update(Request $request, $id)
    {
        $employee = User::where('role', 'employee')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->id,
            'phone' => 'required|digits:10|unique:users,phone,' . $employee->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $employee->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password ? Hash::make($request->password) : $employee->password,
        ]);

        return redirect()->route('admin.employees.index')->with('success', 'Employee updated successfully.');
    }

    // Delete employee
    public function destroy($id)
    {
        $employee = User::where('role', 'employee')->findOrFail($id);
        $employee->delete();

        return redirect()->route('admin.employees.index')->with('success', 'Employee deleted successfully.');
    }

    public function show($id)
{
    $employee = User::where('role', 'employee')->findOrFail($id);
    return view('admin.employees.show', compact('employee'));
}
}
