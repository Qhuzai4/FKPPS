<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\PresentationSchedule;
use App\Models\PresentationSubmission;

class LecturerController extends Controller
{
    public function dashboard()
    {
        $lecturer = Lecturer::where('userID', Auth::id())->first();
        return view('lecturer.dashboard', compact('lecturer'));
    }

    public function supervisees()
    {
        // 1. Get the lecturer profile
        $lecturer = Lecturer::where('userID', Auth::id())->first();

        // 2. Fetch only students assigned to this lecturer
        $myStudents = Student::where('lecturerID', $lecturer->lecturerID)->get();

        // 3. Return the specific supervisees view
        return view('lecturer.supervisees', compact('lecturer', 'myStudents'));
    }

    public function submissions()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Fetch pending submissions for students supervised by this lecturer
        $submissions = \App\Models\PresentationSubmission::with('student')
            ->whereHas('student', function ($q) use ($user) {
                $q->where('lecturerID', $user->lecturer->lecturerID);
            })
            ->where('status', 'Pending')
            ->get();

        // 2. Fetch all lecturers to populate the nomination dropdown
        // We exclude the current user so they don't nominate themselves
        $lecturers = \App\Models\Lecturer::where('lecturerID', '!=', $user->lecturer->lecturerID)->get();

        // FIX: Ensure 'lecturers' is included in compact()
        return view('lecturer.submissions', compact('submissions', 'lecturers'));
    }

    public function assessments()
    {
        // Use the correct model name and import it at the top
        $availableSchedules = PresentationSchedule::with('student')->get();

        // Ensure the variable name inside compact() matches exactly
        return view('lecturer.assessments', compact('availableSchedules'));
    }

    public function proposeToExamine($scheduleID)
    {
        // 1. Get current lecturer's ID
        $lecturerID = Auth::user()->lecturer->lecturerID;

        // 2. Create the proposal record
        \App\Models\ExaminerProposal::create([
            'lecturerID' => $lecturerID,
            'scheduleID' => $scheduleID,
            'status' => 'Pending'
        ]);

        return redirect()->back()->with('success', 'Your proposal to be an examiner has been sent for Manager approval.');
    }

    public function approveNomination(Request $request)
    {
        // 1. Validate that 'examiner_ids' is an array and contains at least one ID
        $request->validate([
            'submission_id' => 'required|exists:presentation_submissions,submission_id',
            'examiner_ids'   => 'required|array|min:1', // Change to array
            'examiner_ids.*' => 'exists:lecturers,lecturerID',
        ]);

        $submission = \App\Models\PresentationSubmission::findOrFail($request->submission_id);

        // 2. Find the student's presentation schedule [cite: 2026-01-18]
        $schedule = \App\Models\PresentationSchedule::where('userID', $submission->submitter_id)
            ->latest()
            ->first();

        if (!$schedule) {
            return back()->with('error', 'No presentation schedule found. The student must book a slot first.');
        }

        // 3. Loop through each selected examiner and create a proposal
        foreach ($request->examiner_ids as $lecturerID) {
            \App\Models\ExaminerProposal::create([
                'submission_id' => $request->submission_id,
                'lecturerID'    => $lecturerID,
                'scheduleID'    => $schedule->scheduleID,
                'status'        => 'Pending',
            ]);
        }

        // 4. Update submission status so it moves to the Manager's list
        $submission->update(['status' => 'Nominated']);

        return back()->with('success', count($request->examiner_ids) . ' examiners nominated and sent to Manager.');
    }

    public function finalizeExaminer($id)
    {
        $proposal = \App\Models\ExaminerProposal::findOrFail($id);

        // 1. Mark proposal as approved
        $proposal->update(['status' => 'Approved']);

        // 2. Create the official Evaluation record
        \App\Models\Evaluation::create([
            'submission_id' => $proposal->submission_id,
            'examiner_id'   => $proposal->lecturerID, // Ensure this is the string(20) ID
            'status'        => 'Pending'
        ]);

        return redirect()->back()->with('success', 'Examiner officially appointed.');
    }

    
}
