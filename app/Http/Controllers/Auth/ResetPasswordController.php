<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Lecturer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\PasswordResetMail;

class PasswordResetController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Check in Student or Lecturer tables for the email
        $student = Student::where('studentEmail', $request->email)->first();
        $lecturer = Lecturer::where('lecturerEmail', $request->email)->first();

        $profile = $student ?? $lecturer;

        if (!$profile) {
            return back()->with('error', 'We could not find a user with that email address.');
        }

        /** @var \App\Models\User $user */
        $user = $profile->user;

        // For this project, we'll send a temporary reset password to keep it simple
        $newTempPassword = Str::random(8);
        $user->update([
            'temp_password' => Hash::make($newTempPassword),
            'is_first_login' => true // Force them to change it again on login
        ]);

        Mail::to($request->email)->send(new PasswordResetMail($user, $newTempPassword));

        return back()->with('success', 'A new temporary password has been sent to your email.');
    }
}
