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
        $departments = [
            ['departmentCode' => 'SE', 'departmentName' => 'Software Engineering'],
            ['departmentCode' => 'CG', 'departmentName' => 'Computer Graphic'],
            ['departmentCode' => 'CS', 'departmentName' => 'Cybersecurity'],
            ['departmentCode' => 'NT', 'departmentName' => 'Networking'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // 2. Create Programs (Required for Students)
        $programs = [
            ['programCode' => 'SDT', 'programName' => 'Science in Digital Transformation'],
            ['programCode' => 'SAI', 'programName' => 'Science in Artificial Intelligence'],
            ['programCode' => 'SCS', 'programName' => 'Science in Computer Science'], // Note: Adjusted to match academic standards
        ];

        foreach ($programs as $prog) {
            Program::create($prog);
        }

        // 3. Create a Postgraduate Manager (User + Profile)
        $managerUser = User::create([
            'username' => 'manager',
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
    }
}
