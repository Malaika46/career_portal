<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    /*
    |------------------------------------------------------------------
    | ✅ FIX: showLoginForm() — was named showLogin() which didn't exist
    |------------------------------------------------------------------
    */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Redirect admin users to admin dashboard
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('dashboard.index'))
                             ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'These credentials do not match our records.']);
    }

    /*
    |------------------------------------------------------------------
    | ✅ NEW: sendOtp() — generates OTP, stores in session, emails user
    |------------------------------------------------------------------
    */
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->input('email');

        // Check if email already registered
        if (User::where('email', $email)->exists()) {
            return response()->json(['success' => false, 'error' => 'This email is already registered.'], 422);
        }

        // Generate 6-digit OTP
        $otp = rand(100000, 999999);

        // Store OTP + email + expiry in session (expires in 10 minutes)
        session([
            'otp_code'    => $otp,
            'otp_email'   => $email,
            'otp_expires' => now()->addMinutes(10)->timestamp,
        ]);

        // Send professional OTP HTML email
        Mail::send('email.otp', ['otp' => $otp], function ($message) use ($email) {
            $message->to($email)
                    ->subject('Verify Your Email - CareerPath Pakistan');
        });

        return response()->json(['success' => true, 'message' => 'OTP sent to ' . $email]);
    }

    /*
    |------------------------------------------------------------------
    | ✅ NEW: verifyOtp() — optional standalone verify endpoint
    |------------------------------------------------------------------
    */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        $result = $this->checkOtp($request->input('email'), $request->input('otp'));

        if ($result !== true) {
            return response()->json(['success' => false, 'error' => $result], 422);
        }

        return response()->json(['success' => true, 'message' => 'OTP verified.']);
    }

    /*
    |------------------------------------------------------------------
    | Helper: checkOtp() — validates OTP against session
    |------------------------------------------------------------------
    */
    private function checkOtp(string $email, string $otp): bool|string
    {
        if (
            session('otp_email')   !== $email ||
            (string) session('otp_code') !== (string) $otp
        ) {
            return 'Invalid OTP. Please check the code and try again.';
        }

        if (now()->timestamp > session('otp_expires', 0)) {
            return 'OTP has expired. Please request a new one.';
        }

        return true;
    }

    /*
    |------------------------------------------------------------------
    | ✅ FIX: showRegisterForm() — consistent naming
    |------------------------------------------------------------------
    */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'otp'      => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Verify OTP against session
        $otpCheck = $this->checkOtp($request->input('email'), $request->input('otp'));
        if ($otpCheck !== true) {
            return back()->withErrors(['otp' => $otpCheck])->withInput();
        }

        // Clear OTP from session after successful verification
        session()->forget(['otp_code', 'otp_email', 'otp_expires']);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'student',
        ]);

        Auth::login($user);

        return redirect()->route('dashboard.index')
                         ->with('success', 'Account created! Welcome to CareerPath, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'You have been logged out.');
    }

    public function profile()
    {
        return view('student.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email,' . $user->id,
            'city'            => 'nullable|string|max:100',
            'education_level' => 'nullable|string|in:matric,fsc,inter,graduate,postgraduate,phd',
        ]);

        $user->update($request->only('name', 'email', 'city', 'education_level'));

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Profile updated successfully.');
    }
}
