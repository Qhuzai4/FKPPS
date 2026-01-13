<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Basic validation for the User account
        $request->validate([
            'username' => 'required|unique:users,username,' . $user->userID . ',userID',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // 1. Update User Table
        $user->username = $request->username;
        if ($request->filled('password')) {
            $user->new_password = Hash::make($request->password);
        }
        $user->save();

        // 2. Update Role-Specific Tables
        if ($user->role === 'Student') {
            $user->student->update([
                'studentName' => $request->name,
                'studentEmail' => $request->email,
            ]);
        } elseif ($user->role === 'Lecturer') {
            $user->lecturer->update([
                'lecturerName' => $request->name,
                'lecturerEmail' => $request->email,
                'expertise' => $request->expertise, // Important for the new module logic
            ]);
        }

        return back()->with('success', 'Profile updated successfully!');
    }
}
