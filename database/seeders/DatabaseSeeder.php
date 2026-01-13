<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use App\Models\Program;
use App\Models\Lecturer;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Departments (Required for Lecturers)
        $dept = Department::create([
            'departmentCode' => 'SE',
            'departmentName' => 'Software Engineering'
        ]);

        // 2. Create Programs (Required for Students)
        $prog = Program::create([
            'programCode' => 'BCS',
            'programName' => 'Bachelor of Computer Science'
        ]);

        // 3. Create a Postgraduate Manager (User + Profile)
        $managerUser = User::create([
            'username' => 'manager01',
            'temp_password' => Hash::make('password123'),
            'role' => 'Manager',
            'account_status' => 'Active',
            'is_first_login' => false
        ]);

        \App\Models\PostgraduateManager::create([
            'userID' => $managerUser->userID,
            'managerName' => 'Dr. Al Fahim',
            'managerEmail' => 'alfahim@umpsa.edu.my'
        ]);

        // 4. Create a Lecturer (Supervisor)
        $lecturerUser = User::create([
            'username' => 'lecturer01',
            'temp_password' => Hash::make('password123'),
            'role' => 'Lecturer',
            'account_status' => 'Active',
            'is_first_login' => false
        ]);

        Lecturer::create([
            'lecturerID' => 'L001',
            'userID' => $lecturerUser->userID,
            'departmentID' => $dept->departmentID,
            'lecturerName' => 'Dr. Mubarak Ali',
            'lecturerEmail' => 'mubarak@umpsa.edu.my',
            'lecturerType' => 'both',
            'expertise' => 'Software Requirements'
        ]);

        $this->call([
            PresentationScheduleSeeder::class, // Run first to provide schedule slots
            Module2DummySeeder::class,        // Run second to link data to those slots
        ]);
    }
}
