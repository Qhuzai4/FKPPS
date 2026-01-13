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
    /**
     * Show the form to enter email for reset.
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email'); //
    }

    /**
     * Handle the request to send a new temporary password.
     */
    public function sendResetLink(Request $request)
    {
        // 1. Validate the input
        $request->validate(['email' => 'required|email']);

        // 2. Search for the email in Student and Lecturer tables
        $student = Student::where('studentEmail', $request->email)->first();
        $lecturer = Lecturer::where('lecturerEmail', $request->email)->first();

        $profile = $student ?? $lecturer;

        // 3. If user doesn't exist, redirect back with error
        if (!$profile || !$profile->user) {
            return back()->with('error', 'We could not find an account with that email address.');
        }

        /** @var \App\Models\User $user */
        $user = $profile->user;

        // 4. Create a new temporary password
        $newTempPassword = Str::random(8); // Generates a random 8-character string

        // 5. Update the user in the database
        $user->update([
            'temp_password' => Hash::make($newTempPassword),
            'is_first_login' => true // This forces them to change it again
        ]);

        // 6. Send the email using your Gmail configuration
        try {
            Mail::to($request->email)->send(new PasswordResetMail($user, $newTempPassword));
            return redirect()->route('login')->with('success', 'A new temporary password has been sent to your email.');
        } catch (\Exception $e) {
            return back()->with('error', 'Mail error: ' . $e->getMessage());
        }
    }
}
