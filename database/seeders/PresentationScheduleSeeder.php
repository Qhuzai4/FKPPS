<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PresentationSchedule;
use App\Models\User;

class PresentationScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a confirmed slot for a specific student for testing (e.g., HASIF)
        $student = User::where('userID', 4)->first();
        if ($student) {
            PresentationSchedule::create([
                'userID' => $student->userID,
                'type'   => 'Proposal Defense',
                'date'   => '2026-02-15',
                'time'   => '10:00:00',
                'venue'  => 'Online (Google Meet)'
            ]);
        }

        // 2. Create several AVAILABLE (Master) slots for students to book
        // These will have userID as NULL
        $availableSlots = [
            ['type' => 'Proposal Defense', 'date' => '2026-02-20', 'time' => '09:00:00', 'venue' => 'BK1, Faculty of Computing'],
            ['type' => 'Proposal Defense', 'date' => '2026-02-20', 'time' => '11:00:00', 'venue' => 'BK1, Faculty of Computing'],
            ['type' => 'Pre-Viva', 'date' => '2026-03-05', 'time' => '14:00:00', 'venue' => 'Meeting Room 2, FKSG'],
            ['type' => 'Pre-Viva', 'date' => '2026-03-07', 'time' => '10:30:00', 'venue' => 'Online (Google Meet)'],
        ];

        foreach ($availableSlots as $slot) {
            PresentationSchedule::create([
                'userID' => null, // This allows students to "claim" the slot
                'type'   => $slot['type'],
                'date'   => $slot['date'],
                'time'   => $slot['time'],
                'venue'  => $slot['venue']
            ]);
        }
    }
}
