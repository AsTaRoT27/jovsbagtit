<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;

class AuthController extends Controller
{
    // ------------------ Show registration form ------------------
    public function showRegister()
    {
        return view('auth.register'); // resources/views/auth/register.blade.php
    }

    // ------------------ Handle registration ------------------
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer', // default role
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Welcome! Your account has been created.');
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
            $request->session()->regenerate();

            // Redirect based on role
            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
            }

            return redirect()->intended('/')->with('success', 'Welcome!');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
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

        $user = auth()->user();
        $user->update($request->only('name', 'email'));

        return back()->with('success', 'Profile updated successfully!');
    }

    // ------------------ Change password ------------------
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }

    // ------------------ Show forgot password form ------------------
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // ------------------ Send password reset email ------------------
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

    // ------------------ Show reset password form ------------------
    public function showResetForm($token)
    {
        return view('auth.reset', ['token' => $token]);
    }

    // ------------------ Reset password ------------------
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ]);

        $record = \DB::table('password_resets')->where('email', $request->email)->first();
        if (!$record) return back()->withErrors(['email' => 'No reset requested']);

        \DB::table('users')->where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        \DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect('/login')->with('success', 'Password updated.');
    }
}
