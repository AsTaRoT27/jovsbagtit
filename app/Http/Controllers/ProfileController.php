<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // =========================
    // SHOW PROFILE PAGE
    // =========================
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    // =========================
    // UPDATE BASIC PROFILE INFO (NOW SAVES BIRTHDAY)
    // =========================
    public function update(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'birthday' => 'nullable|date',
        ]);

        $user = Auth::user();

        $user->update([
            'name'     => $request->name,
            'email'    => $request->email,
            'birthday' => $request->birthday,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }

    // =========================
    // UPDATE PROFILE PHOTO
    // =========================
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|max:2048', // max 2MB
        ]);

        $user = Auth::user();

        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->profile_photo && Storage::exists($user->profile_photo)) {
                Storage::delete($user->profile_photo);
            }

            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo = $path;
            $user->save();
        }

        return back()->with('success', 'Profile photo updated!');
    }

    // =========================
    // ADDRESS PAGE 
    // =========================
    public function address()
    {
        $user = Auth::user();
        return view('profile.address', compact('user'));
    }

    // =========================
    // UPDATE ADDRESS
    // =========================
    public function updateAddress(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city'    => 'required|string|max:255',
            'zipcode' => 'required|string|max:255',
        ]);

        $user->update([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
            'city'    => $request->city,
            'zipcode' => $request->zipcode,
        ]);

        return back()->with('success', 'Address updated successfully!');
    }

    // =========================
    // CHANGE PASSWORD
    // =========================
    public function password()
    {
        return view('profile.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|confirmed|min:8',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated!');
    }

    // =========================
    // DELETE ACCOUNT
    // =========================
    public function delete()
    {
        return view('profile.delete');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password incorrect']);
        }

        $user->delete();

        return redirect('/')->with('success', 'Account deleted.');
    }

    // =========================
    // PROFILE INFO PAGE
    // =========================
    public function info()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    // =========================
    // EDIT PROFILE FORM
    // =========================
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }
}
