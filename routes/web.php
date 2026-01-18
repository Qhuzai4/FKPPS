<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ExaminerController;
use App\Http\Controllers\VenueController;

// --- 1. Public Routes ---
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthenticationController::class, 'login'])->name('login.post');

// --- 2. Public Registration Routes (Module 1) ---
Route::prefix('register')->group(function () {
    Route::get('/student', [RegistrationController::class, 'showStudentForm'])->name('register.student');
    Route::post('/student', [RegistrationController::class, 'registerStudent'])->name('register.student.post');

    Route::get('/lecturer', [RegistrationController::class, 'showLecturerForm'])->name('register.lecturer');
    Route::post('/lecturer', [RegistrationController::class, 'registerLecturer'])->name('register.lecturer.post');
});

// --- 3. Authenticated Routes ---
Route::middleware(['auth'])->group(function () {

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // --- 4. Role-Based Dashboards & Module Actions ---

    // Manager Dashboard, Approvals, & Schedules
    Route::middleware(['can:access-manager'])->prefix('manager')->group(function () {
        Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
        Route::get('/approvals', [ManagerController::class, 'index'])->name('manager.approvals');
        Route::post('/approve/{userID}', [ManagerController::class, 'approveUser'])->name('manager.approve');

        // Schedule Management
        Route::get('/manageSchedule', [ManagerController::class, 'manageSchedules'])->name('manager.manageSchedule');
        Route::get('/createSchedule', [ManagerController::class, 'createSchedule'])->name('manager.createSchedule');
        Route::post('/schedules', [ManagerController::class, 'storeSchedule'])->name('manager.schedules.store');
        Route::get('/editSchedule/{schedule}', [ManagerController::class, 'editSchedule'])->name('manager.editSchedule');
        Route::put('/schedules/{schedule}', [ManagerController::class, 'updateSchedule'])->name('manager.schedules.update');

        // Inline Updates (Venue & Assigned Staff)
        Route::patch('/schedules/{schedule}/venue', [VenueController::class, 'updateScheduleVenue'])->name('manager.updateVenue');
        Route::patch('/schedules/{schedule}/lecturers', [ManagerController::class, 'updateAssignedLecturers'])->name('manager.updateLecturer');

        // Reporting
        Route::get('/report', [ManagerController::class, 'report'])->name('manager.report');
        Route::get('/report/module-1/download', [ManagerController::class, 'downloadModule1Report'])->name('manager.report.download_m1');
        Route::get('/report/download-m2', [ManagerController::class, 'downloadModule2Report'])->name('manager.report.download_m2');
        Route::get('/report/download-m3', [ManagerController::class, 'downloadModule3SetReport'])->name('manager.report.download_m3');
        Route::get('/report/module-4/download', [ManagerController::class, 'downloadModule4Report'])->name('manager.report.download_m4');

        // Confirmed Schedule Reports
        Route::get('/confirmed-schedules', [ManagerController::class, 'confirmedSchedulesReport'])->name('manager.confirmedSchedulesReport');
        Route::get('/confirmed-schedules/download', [ManagerController::class, 'downloadConfirmedSchedulesReport'])->name('manager.downloadConfirmedSchedulesReport');

        // Examiner Nomination Approvals
        Route::get('/examiner-approvals', [ManagerController::class, 'examinerApprovals'])->name('manager.examiner_approvals');
        Route::get('/examiner-requests', [ManagerController::class, 'viewExaminerProposals'])->name('manager.proposals.view');
        Route::post('/approve-examiner/{id}', [ManagerController::class, 'approveExaminer'])->name('manager.proposals.approve');
        Route::post('/finalize-examiner/{id}', [ManagerController::class, 'finalizeExaminer'])->name('manager.finalize_examiner');
        Route::post('/manager/finalize-bulk/{submissionId}', [ManagerController::class, 'finalizeBulkAppointment'])->name('manager.finalize_bulk');
    });

    // Lecturer Functions
    Route::middleware(['auth', 'can:access-lecturer'])->prefix('lecturer')->group(function () {
        Route::get('/dashboard', [LecturerController::class, 'dashboard'])->name('lecturer.dashboard');
        Route::get('/my-schedules', [LecturerController::class, 'indexSchedules'])->name('lecturer.schedules.index');
        Route::get('/detailSession/{schedule}', [LecturerController::class, 'showSchedule'])->name('lecturer.detailSession');
        Route::get('/supervisees', [LecturerController::class, 'supervisees'])->name('lecturer.supervisees');
        Route::get('/submissions', [LecturerController::class, 'submissions'])->name('lecturer.submissions');
        Route::get('/assessments', [LecturerController::class, 'assessments'])->name('lecturer.assessments');

        // Nomination Logic
        Route::post('/propose-examiner/{scheduleID}', [LecturerController::class, 'proposeToExamine'])->name('lecturer.propose');
        Route::post('/approve-nomination', [LecturerController::class, 'approveNomination'])->name('lecturer.approve_nomination');

        // This route is for the Supervisor role
        Route::get('/evaluate/{id}', [LecturerController::class, 'showEvaluationForm'])->name('lecturer.evaluate');
        Route::get('/view-progress/{submissionID}', [LecturerController::class, 'viewProgress'])->name('lecturer.view_progress');
    });

    // Examiner Functions
    Route::middleware(['auth', 'role:Lecturer'])->prefix('examiner')->group(function () {
        // Dashboard: Shows all assigned students
        Route::get('/dashboard', [ExaminerController::class, 'index'])->name('examiner.index');

        // Load Form: Differentiates between PD-01 and PV-01
        Route::get('/evaluate/{id}', [ExaminerController::class, 'evaluate'])->name('examiner.evaluate');

        // FIX: Process Submission
        // This route name MUST match line 42 in your evaluate.blade.php
        Route::post('/store-marking/{id}', [ExaminerController::class, 'storeMarking'])
            ->name('lecturer.submit_evaluation');

        // Examiner Portal for Sidebar link
        Route::get('/portal', [ExaminerController::class, 'index'])->name('lecturer.examiner_portal');
    });

    // Student Functions
    Route::middleware(['auth', 'can:access-student'])->prefix('student')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');

        // FIX: Define both names so all links in your project work correctly
        Route::get('/my-schedules', [StudentController::class, 'indexSchedules'])->name('student.index');
        Route::get('/schedule', [StudentController::class, 'indexSchedules'])->name('student.schedule');

        Route::get('/research-progress', [StudentController::class, 'progress'])->name('student.progress');
        Route::post('/submit-presentation', [StudentController::class, 'storeSubmission'])->name('student.submit_presentation');
        Route::get('/results', [StudentController::class, 'results'])->name('student.results');
        Route::get('/available-slots', [StudentController::class, 'showAvailableSchedules'])->name('student.available_schedules');

        // Booking routes
        Route::get('/schedule/available', [StudentController::class, 'showAvailableSchedules'])->name('student.available_schedules');
        Route::post('/schedule/select', [StudentController::class, 'selectSchedule'])->name('student.select_schedule');
        Route::post('/submit-revision/{id}', [App\Http\Controllers\StudentController::class, 'storeRevision'])->name('student.submit_revision');
        Route::get('/view-report/{id}', [App\Http\Controllers\StudentController::class, 'viewReport'])->name('student.view_report');
    });

    // Password Management
    Route::get('/change-password', function () {
        return view('auth.change-password');
    })->name('password.change');
    Route::post('/change-password', [AuthenticationController::class, 'updateFirstPassword'])->name('password.update.first');
});

// Password Reset Routes
Route::get('password/reset', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
