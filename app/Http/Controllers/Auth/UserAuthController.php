<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login'); // you'll create this view
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Fetch the user by email (ensure it's a single model, not a collection)
        $user = User::where('email', $request->email)->first();

        if ($user) {

            if (!$user->is_active) {
            return back()->withErrors(['email' => 'Your account is inactive. Please contact admin.']);
        }

            // Check if user is not verified
            if (!$user->is_verified) {
                // Save phone in session and redirect to verify phone
                session(['phone' => $user->phone]);
                return redirect()->route('verify.phone');
            }

            // Check if the password matches
            if (Hash::check($request->password, $user->password)) {
                Auth::guard('web')->login($user);

                return $user->role === 'manager'
                    ? redirect('/manager/dashboard')
                    : redirect('/employee/dashboard');
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials or not verified']);

    }

    public function logout(Request $request)
    {
        auth()->guard('web')->logout(); // This logs out the user

        $request->session()->invalidate(); // Invalidate the session
        $request->session()->regenerateToken();
        return redirect()->route('user.login');
    }

    // ============ OTP FLOW ============

    public function showPhoneForm(Request $request)
    {
        if (!session()->has('phone')) {
            return redirect()->route('user.login')->withErrors(['phone' => 'Phone number session expired. Please login again.']);
        }
        return view('users.verify_phone')->with('phone', session('phone'));
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['phone' => 'required']);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return back()->withErrors(['phone' => 'Phone number not found']);
        }

        $otp = rand(100000, 999999);
        $user->otp = $otp;
        $user->save();

        // Simulate SMS
        logger("OTP for {$user->phone}: $otp");

        return redirect()->route('otp.form', ['id' => $user->id]);
    }

    public function showOtpForm($id)
    {
        $user = User::findOrFail($id);
        return view('users.verify_otp', compact('user'));
    }


    // ============ Rgistration FLOW ============

    public function showRegisterForm()
    {
        return view('users.sign_up');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:6',
            'role' => 'required|in:manager,employee'
        ]);

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_verified' => 0
        ]);

        session(['phone' => $user->phone]);

        return redirect()->route('verify.phone')->with('success', 'Account created. Please verify your phone number.');
    }

    // ============ FORGOT PASSWORD FLOW ============

    public function showForgotForm()
    {
        return view('users.forgot_password');
    }

    // Handle OTP sending
    public function sendResetLink(Request $request)
    {
        $request->validate(['phone' => 'required']);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return back()->withErrors(['phone' => 'Phone number not found']);
        }

        $otp = rand(100000, 999999);
        $user->otp = $otp;
        $user->save();

        logger("RESET OTP for {$user->phone}: $otp"); // simulate SMS

        session(['reset' => true]);
        return redirect()->route('otp.form', ['id' => $user->id]);

    }

    // OTP form (already exists) → `verifyOtp` method already supports password reset
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'otp' => 'required|numeric'
        ]);

        $user = User::find($request->user_id);

        if ($user->otp == $request->otp) {
            $user->otp = null;
            $user->is_verified = 1;
            $user->save();

            if (session('reset')) {
                session()->forget('reset'); // Clear flag after use
                return redirect()->route('user.password.reset', ['id' => $user->id]);
            }

            return redirect()->route('user.login')->with('success', 'OTP verified. Please login.');
        }

        return back()->withErrors(['otp' => 'Incorrect OTP']);
    }

    // Show reset password form
    public function showResetForm($id)
    {
        $user = User::findOrFail($id);
        return view('users.reset_password', compact('user'));
    }

    // Save new password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'password' => 'required|confirmed|min:6'
        ]);

        $user = User::find($request->user_id);
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('user.login')->with('success', 'Password has been reset. Please login.');
    }
}
