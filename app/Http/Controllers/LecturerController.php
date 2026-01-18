<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\PresentationSchedule;
use Illuminate\Support\Facades\Mail;
use App\Mail\ExaminerAppointedMail;

class LecturerController extends Controller
{
    public function dashboard()
    {
        $lecturer = Lecturer::where('userID', Auth::id())->first();
        return view('lecturer.dashboard', compact('lecturer'));
    }

    public function supervisees()
    {
        $lecturer = \App\Models\Lecturer::where('userID', Auth::id())->first();

        // This will now execute correctly using 'submission_id'
        $myStudents = \App\Models\Student::where('lecturerID', $lecturer->lecturerID)
            ->with(['latestSubmission', 'program'])
            ->get();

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
        // 1. Validate: Require exactly 2 examiners as per Module 2
        $request->validate([
            'submission_id' => 'required|exists:presentation_submissions,submission_id',
            'examiner_ids'   => 'required|array|min:2|max:2',
            'examiner_ids.*' => 'exists:lecturers,lecturerID',
        ]);

        $submission = \App\Models\PresentationSubmission::findOrFail($request->submission_id);

        // 2. Placeholder Logic: Create schedule if it doesn't exist yet
        $schedule = \App\Models\PresentationSchedule::firstOrCreate(
            ['userID' => $submission->submitter_id],
            [
                'type'  => $submission->submission_type,
                'date'  => null, // Manager will fill this in Module 3
                'time'  => null,
                'venue' => null
            ]
        );

        // 3. Create proposals for each selected examiner
        foreach ($request->examiner_ids as $lecturerID) {
            \App\Models\ExaminerProposal::updateOrCreate(
                [
                    'submission_id' => $request->submission_id,
                    'lecturerID'    => $lecturerID
                ],
                [
                    'scheduleID'    => $schedule->scheduleID,
                    'status'        => 'Pending'
                ]
            );
        }

        // 4. Update status: Alert Manager to finalize the appointment
        $submission->update(['status' => 'Approved']);

        return back()->with('success', 'Approved! Examiners nominated. The Manager has been notified to set the schedule.');
    }

    public function finalizeExaminer($id)
    {
        // 1. Find the proposal and its related submission/schedule [cite: 2026-01-19]
        $proposal = \App\Models\ExaminerProposal::with('submission')->findOrFail($id);

        // 2. Mark proposal as approved [cite: 2026-01-19]
        $proposal->update(['status' => 'Approved']);

        // 3. Create the official Evaluation record [cite: 2026-01-19]
        \App\Models\Evaluation::create([
            'submission_id' => $proposal->submission_id,
            'examiner_id'   => $proposal->lecturerID,
            'status'        => 'Pending'
        ]);

        // FIX: Define the $schedule variable
        // We fetch the schedule linked to the student's submission [cite: 2026-01-19]
        $schedule = \App\Models\PresentationSchedule::with(['evaluations.examiner.user'])
            ->where('submission_id', $proposal->submission_id)
            ->first();

        // 4. Send emails if the schedule exists [cite: 2026-01-19]
        if ($schedule) {
            foreach ($schedule->evaluations as $evaluation) {
                $examinerEmail = $evaluation->examiner->user->email ?? null; // Safely get email

                if ($examinerEmail) {
                    // The mailable now has a valid $schedule object to pull data from
                    \Illuminate\Support\Facades\Mail::to($examinerEmail)
                        ->send(new \App\Mail\ExaminerAppointedMail($schedule));
                }
            }
        }

        return redirect()->back()->with('success', 'Examiner officially appointed and notified.');
    }

    public function examinerPortal()
    {
        $lecturerID = Auth::user()->lecturer->lecturerID;

        $evaluations = \App\Models\Evaluation::with(['submission.student', 'schedule'])
            ->where('examiner_id', $lecturerID)
            ->get();

        // Use the folder name 'examiner' as seen in your file explorer
        return view('examiner.index', compact('evaluations'));
    }

    public function showEvaluationForm($id)
    {
        // Fetch specifically one evaluation record by ID
        $evaluation = \App\Models\Evaluation::with(['submission.student'])->findOrFail($id);

        // Pass the singular 'evaluation' variable to the view
        return view('lecturer.evaluate', compact('evaluation'));
    }

    public function viewProgress($submissionID)
    {
        // Fetch the submission and its examiner evaluations
        $submission = \App\Models\PresentationSubmission::with([
            'student',
            'evaluations.examiner'
        ])->findOrFail($submissionID);

        return view('lecturer.view_progress', compact('submission'));
    }
}
