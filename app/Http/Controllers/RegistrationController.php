<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Program;
use App\Models\Lecturer;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /**
     * Show Student Registration Form
     */
    public function showStudentForm()
    {
        return view('auth.register-student', [
            'programs' => Program::all(),
            'lecturers' => Lecturer::all()
        ]);
    }

    /**
     * Handle Student Registration
     * Sets default password to 12345678 and status to Pending
     */
    public function registerStudent(Request $request)
    {
        // 1. Validation matching your register-student.php input names
        $request->validate([
            'username'     => 'required|unique:users,username',
            'studentName'   => 'required',
            'studentEmail'  => 'required|email|unique:students,studentEmail',
            'studentID'     => 'required|unique:students,studentID',
            'programID'     => 'required',
            'lecturerID'    => 'required',
        ]);

        try {
            DB::beginTransaction();

            // 2. Create User record with temp_password
            $user = User::create([
                'username'       => $request->username,
                'temp_password'  => Hash::make('12345678'), // Fixed default password
                'role'           => 'student',
                'account_status' => 'Pending', // Locked until manager approves
                'is_first_login' => true,      // Flag for future password change
            ]);

            // 3. Create Student profile linked to User
            Student::create([
                'userID'        => $user->userID, // Match your DB primary key
                'studentID'     => $request->studentID,
                'studentName'   => $request->studentName,
                'studentEmail'  => $request->studentEmail,
                'programID'     => $request->programID,
                'lecturerID'    => $request->lecturerID,
            ]);

            DB::commit();
            return redirect()->route('login')->with('success', 'Registration submitted! Please wait for Manager approval.');
        } catch (\Exception $e) {
            DB::rollBack();
            dd("Student Registration Failed: " . $e->getMessage());
        }
    }

    /**
     * Show Staff Registration Form
     */
    public function showLecturerForm()
    {
        return view('auth.register-lecturer', [
            'departments' => Department::all()
        ]);
    }

    /**
     * Handle Staff/Lecturer Registration
     * Sets default password to 12345678 and status to Pending
     */
    public function registerLecturer(Request $request)
    {
        // 1. Validation matching your register-lecturer.php input names
        $request->validate([
            'username'      => 'required|unique:users,username',
            'lecturerID'    => 'required|unique:lecturers,lecturerID',
            'lecturerName'  => 'required',
            'lecturerEmail' => 'required|email|unique:lecturers,lecturerEmail',
            'departmentID'  => 'required',
            'expertise'     => 'required'
        ]);

        try {
            DB::beginTransaction();

            // 2. Create User record with temp_password
            $user = User::create([
                'username'       => $request->username,
                'temp_password'  => Hash::make('12345678'), // Fixed default password
                'role'           => 'lecturer',
                'account_status' => 'Pending', // Triggers manager notification bell
                'is_first_login' => true,
            ]);

            // 3. Create Lecturer profile linked to User
            Lecturer::create([
                'userID'        => $user->userID,
                'lecturerID'    => $request->lecturerID,
                'lecturerName'  => $request->lecturerName,
                'lecturerEmail' => $request->lecturerEmail,
                'departmentID'  => $request->departmentID,
                'expertise'     => $request->expertise,
                'lecturerType'  => 'Supervisor' // Default type
            ]);

            DB::commit();
            return redirect()->route('login')->with('success', 'Staff registration submitted! Please wait for Manager approval.');
        } catch (\Exception $e) {
            DB::rollBack();
            dd("Lecturer Registration Failed: " . $e->getMessage());
        }
    }
}
