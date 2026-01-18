<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\PresentationSubmission;
use App\Models\PresentationSchedule;
use App\Models\PresentationFile;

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

        // Find the student's most recent completed evaluation
        $evaluation = \App\Models\Evaluation::with(['submission'])
            ->whereHas('submission', function ($query) use ($user) {
                $query->where('submitter_id', $user->userID);
            })
            ->where('status', 'Completed')
            ->latest()
            ->first();

        return view('student.results', compact('evaluation'));
    }

    public function storeSubmission(Request $request)
    {
        // 1. Validate all required fields
        $request->validate([
            'title'             => 'required|string|max:255',
            'abstract'          => 'required|string',
            'submission_type'   => 'required|string',
            'topic_area'        => 'required|string', // Validating the new field
            'presentation_file' => 'required|file|mimes:pdf,pptx|max:5120',
        ]);

        // 2. Handle File Storage
        $filePath = $request->file('presentation_file')->store('presentations', 'public');

        // 3. Create Record using stable Auth facade
        \App\Models\PresentationSubmission::create([
            'submitter_id'    => \Illuminate\Support\Facades\Auth::id(),
            'title'           => $request->title,
            'abstract'        => $request->abstract,
            'submission_type' => $request->submission_type,
            'topic_area'      => $request->topic_area, // Saving the new field
            'file_path'       => $filePath,
            'status'          => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Presentation submitted successfully!');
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
        // 1. Validate the incoming file
        $request->validate([
            'revised_file' => 'required|mimes:pdf|max:10240', // Max 10MB PDF
        ]);

        $submission = PresentationSubmission::findOrFail($id);

        // 2. Process File Details
        $file = $request->file('revised_file');
        $fileName = $file->getClientOriginalName();
        $fileSize = round($file->getSize() / 1024, 2); // Size in KB

        // Store in storage/app/public/submissions/revisions
        $filePath = $file->store('submissions/revisions', 'public');

        // 3. Create a new record in the files table
        PresentationFile::create([
            'submission_id' => $submission->submission_id,
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_type' => 'Revised Thesis',
            'file_size_kb' => $fileSize,
        ]);

        // 4. Reset statuses so the examiner can re-evaluate
        $submission->update(['status' => 'Pending']);

        if ($submission->evaluation) {
            $submission->evaluation->update(['status' => 'Pending']);
        }

        return redirect()->route('student.results')->with('success', 'Revision submitted! Your examiner has been notified.');
    }

    /**
     * Show the list of available presentation slots for the student to pick.
     */
    public function showAvailableSchedules()
    {
        // Fetch only slots where no student has been assigned yet
        $availableSlots = PresentationSchedule::whereNull('userID')->get();

        return view('student.select_schedule', compact('availableSlots'));
    }

    /**
     * Handle the selection of a presentation slot.
     */
    public function selectSchedule(Request $request)
    {
        $request->validate([
            'scheduleID' => 'required|exists:presentation_schedules,scheduleID'
        ]);

        $schedule = PresentationSchedule::findOrFail($request->scheduleID);

        // Double-check availability to prevent double-booking
        if ($schedule->userID !== null) {
            return back()->with('error', 'This slot has already been taken by another student.');
        }

        // Assign the logged-in student's ID to the slot
        $schedule->update([
            'userID' => Auth::id()
        ]);

        return redirect()->route('student.schedule')->with('success', 'You have successfully selected your presentation date.');
    }
}
