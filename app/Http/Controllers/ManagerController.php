<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Lecturer;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    // This fixes the "Method does not exist" error
    public function dashboard()
    {
        return view('manager.dashboard');
    }

    public function index()
    {
        $pendingUsers = User::where('account_status', 'Pending')->get();
        return view('manager.approvals', compact('pendingUsers'));
    }

    public function approveUser($userID)
    {
        /** @var \App\Models\User $user */
        $user = User::findOrFail($userID);
        $user->update(['account_status' => 'Active']);

        return redirect()->route('manager.approvals')->with('success', 'Account activated successfully.');
    }
}
