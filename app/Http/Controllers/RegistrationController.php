<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Program;
use App\Models\Lecturer;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    /**
     * Show Student Registration Form
     * This fixes the "Method does not exist" error
     */
    public function showStudentForm()
    {
        $programs = Program::all();
        $lecturers = Lecturer::all();
        return view('auth.register-student', compact('programs', 'lecturers'));
    }

    /**
     * Show Lecturer Registration Form
     */
    public function showLecturerForm()
    {
        $departments = Department::all();
        return view('auth.register-lecturer', compact('departments'));
    }

    /**
     * Handle Student Registration
     */
    public function registerStudent(Request $request)
    {
        $request->validate([
            'studentID' => 'required|unique:students',
            'username' => 'required|unique:users',
            'studentName' => 'required',
            'studentEmail' => 'required|email|unique:students',
            'programID' => 'required',
            'lecturerID' => 'required',
        ]);

        $user = User::create([
            'username' => $request->username,
            'temp_password' => Hash::make('12345678'),
            'role' => 'Student',
            'account_status' => 'Pending',
            'is_first_login' => true,
        ]);

        Student::create([
            'studentID' => $request->studentID,
            'userID' => $user->userID,
            'lecturerID' => $request->lecturerID,
            'programID' => $request->programID,
            'studentName' => $request->studentName,
            'studentEmail' => $request->studentEmail,
        ]);

        return redirect('/login')->with('success', 'Registration submitted for Manager approval.');
    }

    /**
     * Handle Lecturer Registration
     */
    public function registerLecturer(Request $request)
    {
        $request->validate([
            'lecturerID' => 'required|unique:lecturers',
            'username' => 'required|unique:users',
            'lecturerName' => 'required',
            'lecturerEmail' => 'required|email|unique:lecturers',
            'departmentID' => 'required',
            'lecturerType' => 'required',
        ]);

        $user = User::create([
            'username' => $request->username,
            'temp_password' => Hash::make('12345678'),
            'role' => 'Lecturer',
            'account_status' => 'Pending',
            'is_first_login' => true,
        ]);

        Lecturer::create([
            'lecturerID' => $request->lecturerID,
            'userID' => $user->userID,
            'departmentID' => $request->departmentID,
            'lecturerName' => $request->lecturerName,
            'lecturerEmail' => $request->lecturerEmail,
            'lecturerType' => $request->lecturerType,
            'expertise' => $request->expertise,
        ]);

        return redirect('/login')->with('success', 'Staff registration submitted for Manager approval.');
    }
}
