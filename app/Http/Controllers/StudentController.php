<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class StudentController extends Controller
{
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Fetch the student profile along with supervisor and program details
        $student = Student::with(['supervisor', 'program'])
            ->where('userID', $user->userID)
            ->first();

        return view('student.dashboard', compact('student'));
    }
}
