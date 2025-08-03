<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
class SubadminController extends Controller
{
    public function index()
    {
        $subadmins = Admin::where('role', 'subadmin')->get();
        return view('admin.subadmins.index', compact('subadmins'));
    }

    public function create()
    {
        $permissions = [
            'manage_tasks',
            'manage_managers',
            'manage_employees',
        ];
        return view('admin.subadmins.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'phone' => 'required|string|max:15|unique:admins,phone',
            'password' => 'required|string|min:6',
            'permissions' => 'nullable|array'
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'subadmin',
            'permissions' => json_encode((array) $request->permissions ?? [])
        ]);

        return redirect()->route('admin.subadmins.index')->with('success', 'Subadmin created successfully.');
    }

    public function edit($id)
    {
        $subadmin = Admin::findOrFail($id);
        $permissions = [
            'manage_tasks',
            'manage_managers',
            'manage_employees',
            // Add more as needed
        ];
        return view('admin.subadmins.edit', compact('subadmin', 'permissions'));
    }

    public function update(Request $request, $id)
    {
        $subadmin = Admin::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $subadmin->id,
            'phone' => 'required|string|max:15|unique:admins,phone',
            'password' => 'nullable|string|min:6|confirmed',
            'permissions' => 'nullable|array',
        ]);

        $subadmin->name = $request->name;
        $subadmin->email = $request->email;
        $subadmin->phone = $request->phone;

        if ($request->password) {
            $subadmin->password = Hash::make($request->password);
        }

        $subadmin->permissions = json_encode($request->permissions ?? []);
        $subadmin->save();

        return redirect()->route('admin.subadmins.index')->with('success', 'Subadmin updated successfully.');
    }

    public function destroy($id)
    {
        Admin::findOrFail($id)->delete();
        return redirect()->route('admin.subadmins.index')->with('success', 'Subadmin deleted.');
    }
}
