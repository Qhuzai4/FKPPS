<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Lecturer;
use Illuminate\Http\Request;
use App\Mail\RegistrationApproved;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ExaminerProposal;
use Carbon\Carbon;
use App\Models\Schedule;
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

        // 1. Module 1 Stats
        $stats = [
            'total_students' => \App\Models\Student::count(),
            'total_lecturers' => \App\Models\Lecturer::count(),
            'pending_approvals' => \App\Models\User::where('account_status', 'Pending')->count(),
            'active_users' => \App\Models\User::where('account_status', 'Active')->count(),
        ];

        // 2. Fix for Undefined variable $count
        $count = $stats['total_students'] + $stats['total_lecturers'];

        // 3. Fetch Full Directories for Module 1
        $lecturers = \App\Models\Lecturer::whereHas('user', function ($query) {
            $query->where('account_status', 'Active');
        })->with('user')->get();

        $students = \App\Models\Student::whereHas('user', function ($query) {
            $query->where('account_status', 'Active');
        })->with('user')->get();

        // 4. --- MODULE 4: EVALUATION DATA ---
        // Fetch ALL evaluations to fix Undefined variable $reports
        $reports = \App\Models\Evaluation::with(['submission.student', 'examiner'])
            ->latest()
            ->get();

        // Filter for the smaller overview tables
        $completedPresentations = $reports->where('status', 'Completed');
        $scheduledPresentations = $reports->where('status', 'Pending');

        // 5. Pass all variables to the view
        return view('manager.report', compact(
            'stats',
            'count', // Fixed error 1
            'reports', // Fixed error 2
            'lecturers',
            'students',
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
        // FIX: Use 'submission.student' instead of 'session.student'
        $proposals = \App\Models\ExaminerProposal::with(['lecturer', 'submission.student'])
            ->where('status', 'Pending')
            ->get();

        return view('manager.examiner_approvals', compact('proposals'));
    }

    public function finalizeExaminer($id)
    {
        // 1. Fetch the proposal
        $proposal = \App\Models\ExaminerProposal::with('submission')->findOrFail($id);

        if ($proposal->submission) {
            // 2. Create the Evaluation record for Module 4
            \App\Models\Evaluation::create([
                'submission_id' => $proposal->submission_id,
                'examiner_id'   => $proposal->lecturerID,
                'status'        => 'Pending'
            ]);

            // 3. Update Proposal status to 'Approved'
            $proposal->update(['status' => 'Approved']);

            // 4. Update Student's submission status
            // Note: This status moves the student from 'Nominated' to 'Evaluating'
            $proposal->submission->update(['status' => 'Evaluating']);

            return redirect()->back()->with('success', 'Examiner appointed. The student is now in the Evaluation phase.');
        }

        return redirect()->back()->with('error', 'Could not find the associated student submission.');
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
}
