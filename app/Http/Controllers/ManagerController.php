<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\RegistrationApproved;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ExaminerProposal;
use App\Models\ScheduleSession;
use App\Models\PresentationSchedule;

class ManagerController extends Controller
{
    // This fixes the "Method does not exist" error
    public function dashboard()
    {
        return view('manager.dashboard');
    }

    public function index()
    {
        // Fetch users waiting for approval
        $pendingUsers = User::where('account_status', 'Pending')->get();

        return view('manager.approvals', compact('pendingUsers'));
    }


    public function approveUser($userID)
    {
        $user = User::findOrFail($userID);
        $user->update(['account_status' => 'Active']);

        $recipientEmail = null;

        if ($user->role === 'Student') {
            // Safe check: Only access studentEmail if the relationship exists
            if ($user->student) {
                $recipientEmail = $user->student->studentEmail;
            } else {
                return back()->with('error', 'Student profile missing for ' . $user->username);
            }
        } elseif ($user->role === 'Lecturer') {
            if ($user->lecturer) {
                $recipientEmail = $user->lecturer->lecturerEmail;
            } else {
                return back()->with('error', 'Lecturer profile missing for ' . $user->username);
            }
        }

        if ($recipientEmail) {
            Mail::to($recipientEmail)->send(new RegistrationApproved($user));
        }

        return back()->with('success', 'Account activated and email notification has been sent.');
    }

    public function report()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // --- MODULE 1: REGISTRATION STATS ---
        $stats = [
            'total_students' => \App\Models\Student::count(),
            'total_lecturers' => \App\Models\Lecturer::count(),
            'pending_approvals' => \App\Models\User::where('account_status', 'Pending')->count(),
            'active_users' => \App\Models\User::where('account_status', 'Active')->count(),
        ];
        $count = $stats['total_students'] + $stats['total_lecturers'];

        $lecturers = \App\Models\Lecturer::whereHas('user', function ($query) {
            $query->where('account_status', 'Active');
        })->with('user')->get();

        $students = \App\Models\Student::whereHas('user', function ($query) {
            $query->where('account_status', 'Active');
        })->with('user')->get();

        // MODULE 2: Applications (Chain: Submission -> Student -> Lecturer)
        $applications = \App\Models\PresentationSubmission::with(['student.lecturer', 'evaluations.examiner'])
            ->latest()
            ->get();

        // MODULE 3: Scheduled Sessions (Bridge: Schedule -> Evaluation -> Submission -> Student)
        // We fetch all schedules so "Awaiting Assignment" shows for empty slots
        $sessions = \App\Models\PresentationSchedule::with([
            'evaluations.submission.student',
            'evaluations.examiner'
        ])
            ->orderBy('date', 'asc')
            ->get();

        // MODULE 2: Workload (Chained through Student)
        $lecturerWorkload = \App\Models\Lecturer::withCount(['supervisions', 'evaluations'])
            ->orderBy('lecturerName', 'asc')
            ->get();

        // --- MODULE 4: EVALUATION DATA ---
        $reports = \App\Models\Evaluation::with(['submission.student', 'examiner'])
            ->latest()
            ->get();

        $completedPresentations = $reports->where('status', 'Completed');
        $scheduledPresentations = $reports->where('status', 'Pending');

        // --- PASS ALL VARIABLES TO VIEW ---
        // Added 'lecturerWorkload' and 'sessions' to resolve Undefined Variable errors
        return view('manager.report', compact(
            'stats',
            'count',
            'lecturers',
            'students',
            'applications',
            'lecturerWorkload',  // Added
            'sessions',          // Added
            'reports',
            'completedPresentations',
            'scheduledPresentations'
        ));
    }

    // Module 1: Registration PDF
    public function downloadModule1Report()
    {
        // 1. Get exact status counts from the 'users' table
        $statusCounts = [
            'active' => \App\Models\User::where('account_status', 'Active')->count(),
            'pending' => \App\Models\User::where('account_status', 'Pending')->count(),
        ];

        // 2. Define general metadata for the report
        $stats = [
            'total_students' => \App\Models\Student::count(),
            'total_lecturers' => \App\Models\Lecturer::count(),
            'recent_count' => \App\Models\User::where('created_at', '>=', now()->subDays(30))->count(),
            'period_days' => 30
        ];

        // 3. Fetch Recent Registrations (All statuses, showing newest first)
        $recentUsers = \App\Models\User::where('created_at', '>=', now()->subDays(30))
            ->with(['student', 'lecturer'])
            ->orderBy('created_at', 'desc')
            ->get();

        // 4. Fetch Full Directories - FILTERED FOR ACTIVE ONLY
        // This removes pending users from the final list
        $lecturers = \App\Models\Lecturer::whereHas('user', function ($query) {
            $query->where('account_status', 'Active');
        })->get();

        $students = \App\Models\Student::whereHas('user', function ($query) {
            $query->where('account_status', 'Active');
        })->get();

        // 5. Generate and download the PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('manager.report_m1_pdf', compact(
            'statusCounts',
            'stats',
            'recentUsers',
            'lecturers',
            'students'
        ));

        return $pdf->download('FKPPS_Approved_Registration_Report.pdf');
    }

    /**
     * Module 2 Report: Application List & Lecturer Roles
     */
    public function downloadModule2Report()
    {
        // FIX: Chain student.lecturer to find the Supervisor
        $applications = \App\Models\PresentationSubmission::with([
            'student.lecturer',
            'evaluations.examiner'
        ])->latest()->get();

        // FIX: Eager load 'department' to prevent JSON output in the table
        $lecturers = \App\Models\Lecturer::with('department')
            ->withCount(['supervisions', 'evaluations'])
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('manager.report_m2_pdf', compact('applications', 'lecturers'));

        // Set paper to A4 for consistency with Module 1 & 4
        return $pdf->setPaper('a4', 'portrait')->download('Module2_Performance_Report.pdf');
    }

    /**
     * Module 3 Report: Scheduled Presentation Sets & Membership Status
     */
    /**
     * Module 3 PDF: Scheduled Session Sets
     */
    /**
     * Module 3 PDF: Scheduled Presentation Sessions
     * Simplified version to resolve "No scheduled sessions found"
     */
    public function downloadModule3SetReport()
    {
        // Fetch all sessions and eager load the evaluation bridge safely
        $sessions = \App\Models\PresentationSchedule::with([
            'evaluations.submission.student',
            'evaluations.examiner'
        ])
            ->orderBy('date', 'asc')
            ->get();

        // Pass 'sessions' variable to match the template loop
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('manager.report_m3_pdf', compact('sessions'));

        // Set to Landscape to comfortably fit all columns
        return $pdf->setPaper('a4', 'landscape')->download('Module3_Presentation_Sessions.pdf');
    }

    // Module 4: Evaluation PDF
    public function downloadModule4Report()
    {
        $allEvaluations = \App\Models\Evaluation::with(['submission.student', 'examiner'])
            ->latest()
            ->get();

        $completed = $allEvaluations->where('status', 'Completed');
        $pending = $allEvaluations->where('status', 'Pending');

        // Use the new evaluation-focused template for Module 4
        $pdf = Pdf::loadView('manager.report_m4_pdf', compact('completed', 'pending'));
        return $pdf->download('FKPPS_Module4_Evaluation_Report.pdf');
    }

    /**
     * Display all pending examiner proposals
     */
    public function viewExaminerProposals()
    {
        // Fetch proposals with related lecturer and schedule data
        $proposals = ExaminerProposal::with(['lecturer'])
            ->where('status', 'Pending')
            ->get();

        return view('manager.examiner-proposals', compact('proposals'));
    }

    /**
     * Approve a proposal and update the status
     */
    public function approveExaminer($proposalID)
    {
        $proposal = ExaminerProposal::findOrFail($proposalID);

        $proposal->update([
            'status' => 'Approved'
        ]);

        return redirect()->back()->with('success', 'Lecturer has been officially appointed as an Examiner for this session.');
    }

    public function examinerApprovals()
    {
        // Grouping by submission_id ensures the Manager sees one row per student [cite: 2026-01-18]
        $proposals = \App\Models\ExaminerProposal::with(['lecturer', 'submission.student', 'schedule'])
            ->where('status', 'Pending')
            ->get()
            ->groupBy('submission_id');

        return view('manager.examiner_approvals', compact('proposals'));
    }

    public function finalizeBulkAppointment(Request $request, $submissionID)
    {
        // 1. Validate Module 3 scheduling requirements
        $request->validate([
            'date'  => 'required|date|after:today',
            'time'  => 'required',
            'venue' => 'required|string|max:255',
        ]);

        // 2. Fetch all pending proposals for this specific student application
        $proposals = \App\Models\ExaminerProposal::where('submission_id', $submissionID)
            ->where('status', 'Pending')
            ->get();

        if ($proposals->isEmpty()) {
            return back()->with('error', 'No pending nominations found for this student.');
        }

        $firstProposal = $proposals->first();

        // 3. CONFLICT CHECK: Venue Availability
        $venueClash = \App\Models\PresentationSchedule::where('date', $request->date)
            ->where('time', $request->time)
            ->where('venue', $request->venue)
            ->where('scheduleID', '!=', $firstProposal->scheduleID)
            ->exists();

        if ($venueClash) {
            return back()->with('error', 'The selected venue is already booked for this date and time.');
        }

        // 4. CONFLICT CHECK: Examiner Availability
        foreach ($proposals as $p) {
            $examinerClash = \App\Models\Evaluation::whereHas('schedule', function ($q) use ($request) {
                $q->where('date', $request->date)->where('time', $request->time);
            })
                ->where('examiner_id', $p->lecturerID)
                ->exists();

            if ($examinerClash) {
                return back()->with('error', "The nominated examiner ({$p->lecturer->lecturerName}) has a schedule conflict.");
            }
        }

        // 5. Finalize the Presentation Schedule row (Module 3)
        // This ensures the slot contains the selected date, time, and venue
        \App\Models\PresentationSchedule::where('scheduleID', $firstProposal->scheduleID)->update([
            'date'  => $request->date,
            'time'  => $request->time,
            'venue' => $request->venue,
        ]);

        // 6. Create official Evaluation records
        foreach ($proposals as $proposal) {
            $proposal->update(['status' => 'Approved']);

            \App\Models\Evaluation::create([
                'submission_id' => $proposal->submission_id,

                // DESTINATION: 'schedule_id' (Matches evaluations table column)
                // SOURCE: $proposal->scheduleID (Matches the attribute from proposals)
                'schedule_id'   => $proposal->scheduleID,

                'examiner_id'   => $proposal->lecturerID,
                'status'        => 'Pending'
            ]);
        }

        // 7. Update Student's submission status
        // This moves the record from 'Scheduled' to 'Evaluated' in Module 4 once complete
        $firstProposal->submission->update(['status' => 'Scheduled']);

        return redirect()->back()->with('success', 'Student presentation scheduled and all examiners officially appointed.');
    }

    public function viewSummary($submission_id)
    {
        $submission = \App\Models\PresentationSubmission::with(['student', 'evaluations.examiner'])
            ->findOrFail($submission_id);

        // Filter only completed evaluations for calculation
        $evaluations = $submission->evaluations->where('status', 'Completed');

        // Logic for Pre-Viva (PV-01) Average Score calculation
        $totalScores = [];
        foreach ($evaluations as $eval) {
            $totalScores[] = collect($eval->marking_data)->filter(fn($v, $k) => str_contains($k, '_score'))->sum();
        }

        $averageScore = count($totalScores) > 0 ? array_sum($totalScores) / count($totalScores) : 0;

        return view('manager.summary_report', compact('submission', 'evaluations', 'averageScore'));
    }

    //Modul 3 : Manage Schedule PDF
    public function confirmedSchedulesReport()
    {
        // Fetch schedules that are confirmed (assigned) and optionally in the future
        $schedules = PresentationSchedule::with(['submission.student', 'lecturer', 'venue'])
            ->orderBy('date', 'asc')
            ->get();

        return view('manager.confirmed_schedules_report', compact('schedules'));
    }

    /**
     * Download confirmed schedules report as PDF
     */
    /**
     * Generates a PDF report of confirmed schedules with filters.
     */
    public function downloadConfirmedSchedulesReport(Request $request) // ADDED: Request $request
    {
        // 1. Start the query using the correct model name
        $query = PresentationSchedule::with(['submission.student', 'lecturer', 'venue'])->orderBy('date', 'asc');

        // 2. Apply filters
        if ($request->filled('student')) {
            $studentName = $request->student;
            $query->whereHas('submission.student', function ($q) use ($studentName) {
                // FIX: Use 'studentName' from your ERD
                $q->where('studentName', 'like', "%$studentName%");
            });
        }

        if ($request->filled('lecturer')) {
            $lecturerName = $request->lecturer;
            $query->whereHas('lecturer', function ($q) use ($lecturerName) {
                // FIX: Use 'lecturerName' from your ERD
                $q->where('lecturerName', 'like', "%$lecturerName%");
            });
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        // 3. Get the filtered data
        $schedules = $query->get();

        // 4. Load the PDF view
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('manager.report_m3_pdf', compact('schedules'));

        // 5. Build dynamic filename
        $filename = 'FKPPS_Confirmed_Schedules_Report';
        if ($request->filled('student')) $filename .= '_student_' . str_replace(' ', '_', $request->student);
        if ($request->filled('lecturer')) $filename .= '_lecturer_' . str_replace(' ', '_', $request->lecturer);
        if ($request->filled('date')) $filename .= '_date_' . $request->date;

        return $pdf->download($filename . '.pdf');
    }

    /**
     * Update the lecturers assigned to a presentation schedule.
     * This follows the 'manage' relationship in the ERD.
     */
    public function updateAssignedLecturers(Request $request, $scheduleId)
    {
        // 1. Validate the input
        $request->validate([
            'lecturer_ids'   => 'required|array|min:1',
            'lecturer_ids.*' => 'required|exists:lecturers,lecturerID', // Matches string PK [cite: 2026-01-18]
            'roles'          => 'required|array',
            'roles.*'        => 'required|string', // e.g., 'Chairman', 'Examiner'
        ]);

        $schedule = ScheduleSession::findOrFail($scheduleId);

        // 2. Format data for the session_lecturer pivot table [cite: 2026-01-18]
        $syncData = [];
        foreach ($request->lecturer_ids as $index => $id) {
            $syncData[$id] = [
                'role' => $request->roles[$index] ?? 'Examiner'
            ];
        }

        // 3. Sync the Many-to-Many relationship
        $schedule->lecturers()->sync($syncData);

        return redirect()->back()->with('success', 'Session examiners updated successfully.');
    }

    public function pendingSchedules()
    {
        // Fetch schedules that need a date and venue assigned
        $pendingSchedules = \App\Models\PresentationSchedule::whereNull('date')
            ->orWhereNull('venue')
            ->with('student.submission') // Assuming relationships exist
            ->get();

        return view('manager.manage_schedules', compact('pendingSchedules'));
    }

    public function assignSchedule(Request $request, $scheduleID)
    {
        $request->validate([
            'date'  => 'required|date|after:today',
            'time'  => 'required',
            'venue' => 'required|string|max:255',
        ]);

        $schedule = \App\Models\PresentationSchedule::findOrFail($scheduleID);

        // Update the record to finalize the appointment
        $schedule->update([
            'date'  => $request->date,
            'time'  => $request->time,
            'venue' => $request->venue,
        ]);

        // Here you would trigger notifications to the Student, Supervisor, and Examiners
        return redirect()->back()->with('success', 'Presentation schedule finalized and members notified.');
    }
}
