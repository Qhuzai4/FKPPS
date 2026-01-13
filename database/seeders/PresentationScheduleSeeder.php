<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PresentationSchedule;
use App\Models\User;

class PresentationScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Target the specific student from your screenshots
        $student = User::where('userID', 4)->first();

        if ($student) {
            // Create a Proposal Defense slot
            PresentationSchedule::create([
                'userID' => $student->userID,
                'type'   => 'Proposal Defense',
                'date'   => '2026-02-15',
                'time'   => '10:00:00',
                'venue'  => 'Online (Google Meet)'
            ]);

            // Create a Pre-Viva slot
            PresentationSchedule::create([
                'userID' => $student->userID,
                'type'   => 'Pre-Viva',
                'date'   => '2026-03-10',
                'time'   => '14:30:00',
                'venue'  => 'Meeting Room 1, FKSG'
            ]);
        }
    }
}
