<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthenticationController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validate Input
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // 2. Attempt Authentication [cite: 333]
        if (Auth::attempt(['username' => $credentials['username'], 'password' => $request->password])) {
            $user = Auth::user();

            // 3. Rule: Check Account Status [cite: 203, 353]
            if ($user->account_status !== 'Active') {
                Auth::logout();
                return back()->with('error', 'Your account is still Pending or has been Rejected.');
            }

            // 4. Rule: Enforce First Time Login Password Change [cite: 203, 269, 333]
            if ($user->is_first_login) {
                return redirect()->route('password.change');
            }

            // 5. Rule: Role-Based Redirection [cite: 203, 333]
            return match ($user->role) {
                'Manager' => redirect()->route('manager.dashboard'),
                'Lecturer' => redirect()->route('lecturer.dashboard'),
                'Student' => redirect()->route('student.dashboard'),
            };
        }

        return back()->with('error', 'Invalid login credentials.');
    }


    // Process the first-time password change
    public function updateFirstPassword(Request $request)
    {
        // Validate that both password fields match and are at least 8 chars
        $request->validate([
            'new_password' => ['required', 'confirmed', 'min:8'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Update the user record
        // This part was failing because 'temp_password' wasn't allowed to be null
        $user->update([
            'new_password' => Hash::make($request->new_password),
            'temp_password' => null,
            'is_first_login' => false,
        ]);

        // Redirect based on the user's role defined in Module 1
        return match ($user->role) {
            'Manager' => redirect()->route('manager.dashboard'),
            'Lecturer' => redirect()->route('lecturer.dashboard'),
            'Student' => redirect()->route('student.dashboard'),
            default => redirect('/'),
        };
    }
}
