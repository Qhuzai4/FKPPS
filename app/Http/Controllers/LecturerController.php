<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Lecturer;
use App\Models\Student;

class LecturerController extends Controller
{
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $lecturer = Lecturer::where('userID', $user->userID)->first();

        // Fetch students supervised by this lecturer
        $myStudents = Student::where('lecturerID', $lecturer->lecturerID)->get();

        return view('lecturer.dashboard', compact('lecturer', 'myStudents'));
    }
}
