<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\PresentationSubmission;
use App\Models\PresentationSchedule;
use App\Models\PresentationFile;
use App\Models\ScheduleSession;

class StudentController extends Controller
{
    public function dashboard()
    {
        // 1. Fetch the student profile linked to the user
        $student = Student::where('userID', Auth::user()->userID)->first();

        if (!$student) {
            return redirect()->route('login')->with('error', 'Student profile not found.');
        }

        return view('student.dashboard', compact('student'));
    }

    public function progress()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user(); // Cast to User model for IDE recognition

        // Fetch existing submissions for this student
        $submissions = PresentationSubmission::where('submitter_id', $user->userID)->get();

        return view('student.research_progress', compact('submissions'));
    }

    public function schedule()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Fetch confirmed schedules for the student to display in Module 4
        $schedules = PresentationSchedule::where('userID', $user->userID)->get();

        return view('student.schedule', compact('schedules'));
    }

    public function results()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Fetch the student's most recent submission and load all completed evaluations [cite: 2026-01-19]
        // We eager-load 'evaluations.examiner.user' to identify each examiner
        $submission = \App\Models\PresentationSubmission::with(['evaluations' => function ($query) {
            $query->where('status', 'Completed');
        }, 'evaluations.examiner.user'])
            ->where('submitter_id', $user->userID)
            ->latest()
            ->first();

        // This 'submission' variable will now be available in results.blade.php
        return view('student.results', compact('submission'));
    }

    public function storeSubmission(Request $request)
    {
        // 1. Validate both required files [cite: 2026-01-19]
        $request->validate([
            'title'           => 'required|string|max:255',
            'abstract'        => 'required|string',
            'submission_type' => 'required|string',
            'topic_area'      => 'required|string',
            'thesis_file'     => 'required|file|mimes:pdf|max:10240',
            'slides_file'     => 'required|file|mimes:pdf,pptx|max:10240',
        ]);

        // 2. Store files in separate subfolders [cite: 2026-01-19]
        $thesisPath = $request->file('thesis_file')->store('submissions/thesis', 'public');
        $slidesPath = $request->file('slides_file')->store('submissions/slides', 'public');

        // 3. Create record using the new column names [cite: 2026-01-19]
        \App\Models\PresentationSubmission::create([
            'submitter_id'    => Auth::id(),
            'title'           => $request->title,
            'abstract'        => $request->abstract,
            'submission_type' => $request->submission_type,
            'topic_area'      => $request->topic_area,
            'thesis_file'     => $thesisPath, // Now matches dashboard logic
            'slides_file'     => $slidesPath,
            'status'          => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Thesis and slides uploaded successfully!');
    }

    public function submitRevision(Request $request, $id)
    {
        $request->validate(['revised_file' => 'required|mimes:pdf|max:10000']);
        $submission = \App\Models\PresentationSubmission::findOrFail($id);

        // Store new file path
        $path = $request->file('revised_file')->store('submissions/revisions');

        // Update status to Pending so it reappears on the Examiner's dashboard
        $submission->update([
            'file_path' => $path,
            'status' => 'Pending'
        ]);

        // Reset the evaluation status as well
        $submission->evaluation->update(['status' => 'Pending']);

        return back()->with('success', 'Revised thesis submitted successfully. Examiner will be notified.');
    }

    public function storeRevision(Request $request, $id)
    {
        // 1. Validate both revised files [cite: 2026-01-19]
        $request->validate([
            'revised_thesis' => 'required|file|mimes:pdf|max:10240',
            'revised_slides' => 'required|file|mimes:pdf,pptx|max:10240',
        ]);

        $submission = \App\Models\PresentationSubmission::findOrFail($id);

        // 2. Store files in the respective subfolders [cite: 2026-01-19]
        $thesisPath = $request->file('revised_thesis')->store('submissions/thesis/revisions', 'public');
        $slidesPath = $request->file('revised_slides')->store('submissions/slides/revisions', 'public');

        // 3. Update the submission record with new paths and reset status [cite: 2026-01-19]
        $submission->update([
            'thesis_file' => $thesisPath,
            'slides_file' => $slidesPath,
            'status'      => 'Pending' // Reset for re-evaluation
        ]);

        // 4. Reset linked evaluations back to 'Pending' so examiners can mark again [cite: 2026-01-19]
        foreach ($submission->evaluations as $evaluation) {
            $evaluation->update(['status' => 'Pending']);
        }

        return redirect()->route('student.results')
            ->with('success', 'Your revised materials have been submitted. Examiners will be notified.');
    }

    /**
     * Show the list of available presentation slots for the student to pick.
     */
    public function showAvailableSchedules()
    {
        // Fetch slots where userID is NULL (not yet booked)
        $availableSlots = PresentationSchedule::whereNull('userID')->get();

        return view('student.select_schedule', compact('availableSlots'));
    }

    /**
     * Handle the selection of a presentation slot.
     */
    public function selectSchedule(Request $request)
    {
        // Validate against presentation_schedules table
        $request->validate([
            'scheduleID' => 'required|exists:presentation_schedules,scheduleID',
        ]);

        // Use Auth::id() to fix the IDE error
        $schedule = PresentationSchedule::where('scheduleID', $request->scheduleID)->firstOrFail();

        $schedule->update([
            'userID' => Auth::id() // Links slot to student
        ]);

        return redirect()->route('student.schedule')->with('success', 'Slot booked successfully!');
    }

    public function indexSchedules()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Fetch data into a plural variable
        $schedules = \App\Models\PresentationSchedule::with(['evaluations.examiner'])
            ->where('userID', $user->userID)
            ->get();

        // 2. FIX: compact must match the variable name exactly
        // 3. Ensure the view name matches your file (schedule vs schedules)
        return view('student.schedule', compact('schedules'));
    }

    public function viewReport($id)
    {
        // Fetch the specific evaluation and its linked submission
        $evaluation = \App\Models\Evaluation::with('submission.student')->findOrFail($id);

        // Verify the student owns this submission for security
        if ($evaluation->submission->submitter_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this report.');
        }

        return view('student.view_report', compact('evaluation'));
    }
}
