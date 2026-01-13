<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PresentationSubmission;
use App\Models\PresentationSchedule;
use App\Models\ExaminerProposal;

class Module2DummySeeder extends Seeder
{
    public function run()
    {
        // 1. Find the student's submission (SQA project)
        $submission = PresentationSubmission::where('submitter_id', 4)->latest()->first();

        // 2. Find the student's booked schedule slot
        $schedule = PresentationSchedule::where('userID', 4)->latest()->first();

        if ($submission && $schedule) {
            // 3. Create dummy proposals for the Manager to approve
            $examiners = ['L001', 'L23005']; // e.g., Dr. Mubarak Ali

            foreach ($examiners as $lecturerID) {
                ExaminerProposal::create([
                    'submission_id' => $submission->submission_id, // Link to the file
                    'scheduleID'    => $schedule->scheduleID,      // Link to the time
                    'lecturerID'    => $lecturerID,
                    'status'        => 'Pending'                   // Appears on Manager's dashboard
                ]);
            }

            // 4. Mark the submission as nominated so it's ready for Manager approval
            $submission->update(['status' => 'Nominated']);
        }
    }
}
