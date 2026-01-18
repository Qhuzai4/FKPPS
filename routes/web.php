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
use App\Http\Controllers\ScheduleSessionController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\AssignLecturerController;
use App\Http\Controllers\StudentScheduleController;
use App\Http\Controllers\LecturerScheduleController;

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
    // Note: Controller uses showStudentForm & showLecturerForm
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

    // --- 4. Role-Based Dashboards (Fixed Gates) ---

    // Manager Dashboard & Approvals
    Route::middleware(['can:access-manager'])->prefix('manager')->group(function () {
        Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
        Route::get('/approvals', [ManagerController::class, 'index'])->name('manager.approvals');
        Route::post('/approve/{userID}', [ManagerController::class, 'approveUser'])->name('manager.approve');

        // Reporting
        Route::get('/report', [ManagerController::class, 'report'])->name('manager.report');

        // Module 1 specific download (Registration)
        Route::get('/report/module-1/download', [ManagerController::class, 'downloadModule1Report'])
            ->name('manager.report.download_m1');

        // Module 4 specific download (Evaluation)
        Route::get('/report/module-4/download', [ManagerController::class, 'downloadModule4Report'])
            ->name('manager.report.download_m4');

        Route::get('/manager/examiner-proposals', [ManagerController::class, 'viewExaminerProposals'])->name('manager.proposals.view');
        Route::get('/examiner-approvals', [ManagerController::class, 'examinerApprovals'])->name('manager.examiner_approvals');
        Route::get('/examiner-requests', [ManagerController::class, 'viewExaminerProposals'])->name('manager.proposals.view');
        Route::post('/approve-examiner/{id}', [ManagerController::class, 'approveExaminer'])->name('manager.proposals.approve');
        Route::get('/manager/examiner-approvals', [ManagerController::class, 'examinerApprovals'])->name('manager.examiner_approvals');
        Route::post('/manager/finalize-examiner/{id}', [ManagerController::class, 'finalizeExaminer'])->name('manager.finalize_examiner');
    });

    // Lecturer Menu Functions
    Route::middleware(['auth', 'can:access-lecturer'])->prefix('lecturer')->group(function () {
        Route::get('/dashboard', [LecturerController::class, 'dashboard'])->name('lecturer.dashboard');
        Route::get('/supervisees', [LecturerController::class, 'supervisees'])->name('lecturer.supervisees');
        Route::get('/submissions', [LecturerController::class, 'submissions'])->name('lecturer.submissions');
        Route::get('/assessments', [LecturerController::class, 'assessments'])->name('lecturer.assessments');
        Route::post('/propose-examiner/{scheduleID}', [LecturerController::class, 'proposeToExamine'])->name('lecturer.propose');
        Route::post('/supervisor/approve-nominate/{id}', [LecturerController::class, 'approveAndNominate'])->name('supervisor.approve');
        Route::post('/lecturer/approve-nomination', [LecturerController::class, 'approveNomination'])->name('lecturer.approve_nomination');
    });

    // Examiner Menu Functions
    Route::middleware(['auth', 'lecturer:Lecturer'])->prefix('examiner')->group(function () {

        // 1. Dashboard (Main Page)
        Route::get('/dashboard', [ExaminerController::class, 'index'])->name('examiner.index');

        // 2. Evaluation Form (GET)
        // Accessible via: /examiner/evaluate/{id}
        Route::get('/evaluate/{id}', [ExaminerController::class, 'evaluate'])->name('examiner.evaluate');

        // 3. Store Marking Logic (POST)
        // Accessible via: /examiner/store-marking
        Route::post('/store-marking', [ExaminerController::class, 'storeMarking'])->name('examiner.store_marking');
    });

    // Student Menu Functions
    Route::middleware(['auth', 'can:access-student'])->prefix('student')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
        Route::get('/research-progress', [StudentController::class, 'progress'])->name('student.progress');
        Route::get('/schedule', [StudentController::class, 'schedule'])->name('student.schedule');
        Route::get('/results', [StudentController::class, 'results'])->name('student.results');
        // Page to view progress and upload files
        Route::get('/student/progress', [StudentController::class, 'progress'])->name('student.progress');

        // Logic to save the uploaded presentation
        Route::post('/student/submit-presentation', [StudentController::class, 'storeSubmission'])->name('student.submit_presentation');
        Route::post('/submission/revision/{id}', [StudentController::class, 'storeRevision'])->name('student.submit_revision');
        Route::get('/schedule/available', [StudentController::class, 'showAvailableSchedules'])->name('student.available_schedules');
        Route::post('/schedule/select', [StudentController::class, 'selectSchedule'])->name('student.select_schedule');
    });


    // Manager Schedule Sessions
    Route::middleware(['auth', 'can:access-manager'])
        ->prefix('manager')
        ->group(function () {

            // Dashboard / Manage Schedules
            Route::get('/manageSchedule', [ScheduleSessionController::class, 'index'])
                ->name('manager.manageSchedule');

            // Create Schedule
            Route::get('/createSchedule', [ScheduleSessionController::class, 'create'])
                ->name('manager.createSchedule');
            Route::post('/schedules', [ScheduleSessionController::class, 'store'])
                ->name('manager.schedules.store');

            // Edit / Update Schedule
            Route::get('/editSchedule/{schedule}', [ScheduleSessionController::class, 'edit'])
                ->name('manager.editSchedule');
            Route::put('/schedules/{schedule}', [ScheduleSessionController::class, 'update'])
                ->name('manager.schedules.update');

            // Update Venue inline
            Route::patch('/schedules/{schedule}/venue', [VenueController::class, 'updateScheduleVenue'])
                ->name('manager.updateVenue');

            // Assign / Update Lecturer inline
            Route::patch('/schedules/{schedule}/lecturer', [AssignLecturerController::class, 'update'])
                ->name('manager.updateLecturer');
        });

    //Schedule Report
    Route::prefix('manager')->middleware(['auth', 'role:manager'])->group(function () {
        // View the report
        Route::get('/confirmed-schedules', [ManagerController::class, 'confirmedSchedulesReport'])
            ->name('manager.confirmedSchedulesReport');

        // Download as PDF
        Route::get('/confirmed-schedules/download', [ManagerController::class, 'downloadConfirmedSchedulesReport'])
            ->name('manager.downloadConfirmedSchedulesReport');
    });

    // Student Schedule Sessions
    Route::middleware(['auth', 'can:access-student'])
        ->prefix('student')
        ->group(function () {

            Route::get('/ViewSchedule', [ScheduleSessionController::class, 'studentIndex'])
                ->name('student.ViewSchedule');
            Route::get('/my-schedules', [StudentController::class, 'index'])->name('student.schedules');
        });

    // Lecturer Schedule Sessions
    Route::middleware(['auth', 'can:access-lecturer'])
        ->prefix('lecturer')
        ->group(function () {

            Route::get('/ViewSchedule', [ScheduleSessionController::class, 'lecturerIndex'])
                ->name('lecturer.ViewSchedule');

            Route::get('/detailSession/{schedule}', [ScheduleSessionController::class, 'lecturerShow'])
                ->name('lecturer.detailSession');

            Route::patch('/schedules/{schedule}/lecturer', [AssignLecturerController::class, 'update'])
                ->name('manager.updateLecturer');

            Route::get('/my-schedules', [LecturerController::class, 'index'])->name('lecturer.schedules');
        });


    Route::get('/change-password', function () {
        return view('auth.change-password');
    })->name('password.change');

    Route::post('/change-password', [AuthenticationController::class, 'updateFirstPassword'])
        ->name('password.update.first');
});

// Password Reset Routes
Route::get('password/reset', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
