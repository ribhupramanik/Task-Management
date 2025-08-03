<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Exports\ManagersExport;
use Maatwebsite\Excel\Facades\Excel;

class ManagerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'manager');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%");
            });
        }

        $managers = $query->get();
        return view('admin.managers.index', compact('managers'));
    }

    public function create()
    {
        return view('admin.managers.create');
    }

    // Store the new manager
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:15',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'role' => 'manager',
        ]);

        return redirect()->route('admin.managers.index')->with('success', 'Manager created successfully.');
    }

    // Show the edit form
    public function edit($id)
    {
        $manager = User::where('role', 'manager')->findOrFail($id);
        return view('admin.managers.edit', compact('manager'));
    }

    // Update manager details
    public function update(Request $request, $id)
    {
        $manager = User::where('role', 'manager')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $manager->id,
            'phone' => 'nullable|string|max:15',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $manager->name = $request->name;
        $manager->email = $request->email;
        $manager->phone = $request->phone;

        if ($request->password) {
            $manager->password = bcrypt($request->password);
        }

        $manager->save();

        return redirect()->route('admin.managers.index')->with('success', 'Manager updated successfully.');
    }
    public function destroy($id)
    {
        $manager = User::where('role', 'manager')->findOrFail($id);
        $manager->delete();

        return response()->json(['message' => 'Manager deleted successfully']);
    }

    public function export(Request $request)
    {
        // Only superadmin can export
        if (auth()->guard('admin')->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $query = User::where('role', 'manager');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('phone', 'like', "%$search%");
            });
        }

        $managers = $query->get();

        // Pass $managers to the export class
        return Excel::download(new ManagersExport($managers), 'managers.xlsx');
    }

    public function toggleStatus($id)
    {
        $manager = User::where('role', 'manager')->findOrFail($id);

        if (auth()->guard('admin')->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $manager->is_active = !$manager->is_active;
        $manager->save();

        return back()->with('success', 'Manager status updated.');
    }


    public function show($id)
    {
        $manager = User::where('role', 'manager')->findOrFail($id);
        return view('admin.managers.show', compact('manager'));
    }
}
