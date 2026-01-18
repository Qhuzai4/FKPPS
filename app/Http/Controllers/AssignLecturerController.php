<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScheduleSession;
use App\Models\User; // assuming lecturers are users

class AssignLecturerController extends Controller
{
    /**
     * Update the lecturer assigned to a schedule
     */
    public function update(Request $request, $scheduleId)
    {
        // Validate input
        $request->validate([
            'lecturers' => 'required|array|min:1', // array of lecturer IDs
            'lecturers.*.id'   => 'required|exists:lecturers,id',
            'lecturers.*.role' => 'required|in:supervisor,examiner',
        ]);

        $schedule = ScheduleSession::findOrFail($scheduleId);

        // Prepare array for sync() in pivot table
        $syncData = [];
        foreach ($request->lecturers as $lecturer) {
            $syncData[$lecturer['id']] = ['role' => $lecturer['role']];
        }

        // Sync lecturers with roles
        $schedule->lecturers()->sync($syncData);

        // Notify all lecturers
        foreach ($schedule->lecturers as $lecturer) {
            $lecturer->notify(new \App\Notifications\ScheduleAssigned($schedule));
        }

        return redirect()->back()->with('success', 'Lecturers assigned successfully!');
    }
}
