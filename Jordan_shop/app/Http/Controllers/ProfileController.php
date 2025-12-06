<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile'); // resources/views/profile.blade.php
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Update basic fields
        $user->name = $request->name;
        $user->email = $request->email;

        // If a new image is uploaded
        if ($request->hasFile('profile_image')) {

            // Remove old image if it exists
            if ($user->profile_image && Storage::exists('public/' . $user->profile_image)) {
                Storage::delete('public/' . $user->profile_image);
            }

            // Save new image
            $file = $request->file('profile_image');
            $filename = uniqid() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/profile', $filename);

            // Save path to database
            $user->profile_image = 'profile/' . $filename;
        }

        // Save profile
        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}
