<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
     public function edit()
    {
        $manager = Auth::user();
        return view('manager.profile.edit', compact('manager'));
    }

    public function update(Request $request)
    {
        $manager = Auth::user();
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $manager->id,
            'phone' => 'nullable|digits:10|unique:users,phone,' . $manager->id,
        ]);
        $manager->update([
            'name' => $request->name,
            'email'=> $request->email,
            'phone'=> $request->phone,
        ]);
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $manager = Auth::user();
        $request->validate([
            'current_password'      => 'required',
            'password'              => 'required|confirmed|min:6',
        ]);
        if (!Hash::check($request->current_password, $manager->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }
        $manager->password = Hash::make($request->password);
        $manager->save();
        return back()->with('success', 'Password changed successfully.');
    }
}
