<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use App\Mail\SendOTP;

class AuthController extends Controller
{
    // ------------------ Show registration form ------------------
    public function showRegister()
    {
        return view('auth.register');
    }

    // ------------------ Handle registration WITH OTP ------------------
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $otp = rand(100000, 999999);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
            'is_verified' => false,
            'is_active' => true, // active by default
        ]);

        Mail::to($user->email)->send(new SendOTP($otp));

        session(['email' => $user->email]);

        return redirect()->route('verify.otp.page')
                        ->with('success', 'Your OTP has been sent to your email.');
    }

    // ------------------ Show OTP Verification Page ------------------
    public function showVerifyOtpPage()
    {
        if (!session('email')) {
            return redirect()->route('register')->withErrors('No registration session found.');
        }

        return view('auth.verify-otp');
    }

    // ------------------ Verify OTP ------------------
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $user = User::where('email', session('email'))->first();

        if (!$user) return back()->withErrors('User not found.');
        if ($user->otp != $request->otp) return back()->withErrors('Invalid OTP.');
        if (now()->greaterThan($user->otp_expires_at)) return back()->withErrors('OTP expired. Please request a new one.');

        $user->update([
            'is_verified' => true,
            'otp' => null,
            'otp_expires_at' => null,
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Your email has been verified!');
    }

    // ------------------ Resend OTP ------------------
    public function resendOtp()
    {
        $user = User::where('email', session('email'))->first();
        if (!$user) return redirect()->route('register')->withErrors('User not found.');

        $otp = rand(100000, 999999);
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($user->email)->send(new SendOTP($otp));

        return back()->with('success', 'A new OTP has been sent to your email.');
    }

    // ------------------ Show login form ------------------
    public function showLogin()
    {
        return view('auth.login');
    }

    // ------------------ Handle login ------------------
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = auth()->user();

            // Check if account is active
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been deactivated.']);
            }

            // Check if email is verified
            if (!$user->is_verified) {
                Auth::logout();
                return back()->withErrors(['email' => 'Please verify your email first.']);
            }

            $request->session()->regenerate();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
            }

            return redirect()->intended('/')->with('success', 'Welcome!');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    // ------------------ Show ADMIN login form ------------------
    public function showAdminLogin()
    {
        return view('admin.login');
    }

    // ------------------ Handle ADMIN login ------------------
    public function adminLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt(array_merge($credentials, ['role' => 'admin']), $request->filled('remember'))) {
            $admin = auth()->user();

            if (!$admin->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your admin account has been deactivated.']);
            }

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
        }

        return back()->withErrors(['email' => 'Invalid admin credentials']);
    }

    // ------------------ Logout ------------------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out');
    }

    // ------------------ Profile page ------------------
    public function profile()
    {
        return view('auth.profile', ['user' => auth()->user()]);
    }

    // ------------------ Update profile info ------------------
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update($request->only('name', 'email'));

        return back()->with('success', 'Profile updated successfully!');
    }

    // ------------------ Change password ------------------
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        auth()->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password updated successfully!');
    }

    // ------------------ Delivery Address (SHOW) ------------------
    public function address()
    {
        return view('profile.address', ['user' => auth()->user()]);
    }

    // ------------------ Delivery Address (UPDATE) ------------------
    public function updateAddress(Request $request)
    {
        $request->validate(['address' => 'required|string|max:255']);

        auth()->user()->update(['address' => $request->address]);

        return redirect()->route('profile.address')
            ->with('success', 'Delivery address updated successfully.');
    }

    // ------------------ Forgot password ------------------
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $token = Str::random(64);

        \DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        Mail::to($request->email)->send(new ResetPasswordMail($token));

        return back()->with('status', 'Reset email sent.');
    }

    public function showResetForm($token)
    {
        return view('auth.reset', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ]);

        $record = \DB::table('password_resets')->where('email', $request->email)->first();
        if (!$record) return back()->withErrors(['email' => 'No reset requested']);

        User::where('email', $request->email)->update(['password' => Hash::make($request->password)]);

        \DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect('/login')->with('success', 'Password updated.');
    }
}
