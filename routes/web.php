<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LecturerController;

/*
|--------------------------------------------------------------------------
| Web Routes for FK Postgraduate Presentation System
|--------------------------------------------------------------------------
*/

// --- 1. Public Routes (Login & Selection) ---
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthenticationController::class, 'login'])->name('login.post');

// --- 2. Registration Routes (Module 1) ---
Route::prefix('register')->group(function () {
    // Student Registration
    Route::get('/student', [RegistrationController::class, 'showStudentForm'])->name('register.student');
    Route::post('/student', [RegistrationController::class, 'registerStudent'])->name('register.student.post');

    // Lecturer Registration
    Route::get('/lecturer', [RegistrationController::class, 'showLecturerForm'])->name('register.lecturer');
    Route::post('/lecturer', [RegistrationController::class, 'registerLecturer'])->name('register.lecturer.post');
});

// --- 3. Authenticated Routes (Requires Login) ---
Route::middleware(['auth'])->group(function () {

    // First Time Login Security Flow
    Route::get('/change-password', function () {
        return view('auth.change-password');
    })->name('password.change');

    Route::post('/change-password', [AuthenticationController::class, 'updateFirstPassword'])
        ->name('password.update.first');

    // --- 4. Role-Based Dashboards ---

    // Manager Dashboard & Approvals
    Route::middleware(['can:access-manager'])->prefix('manager')->group(function () {
        Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
        Route::get('/approvals', [ManagerController::class, 'index'])->name('manager.approvals');
        Route::post('/approve/{userID}', [ManagerController::class, 'approveUser'])->name('manager.approve');
    });

    // Lecturer Dashboard
    Route::middleware(['can:access-lecturer'])->prefix('lecturer')->group(function () {
        Route::get('/dashboard', function () {
            return view('lecturer.dashboard');
        })->name('lecturer.dashboard');
    });

    // Student Dashboard
    Route::middleware(['can:access-student'])->prefix('student')->group(function () {
        Route::get('/dashboard', function () {
            return view('student.dashboard');
        })->name('student.dashboard');
    });

    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');

    // Lecturer Dashboard
    Route::middleware(['auth', 'can:access-lecturer'])->prefix('lecturer')->group(function () {
        Route::get('/dashboard', [LecturerController::class, 'dashboard'])->name('lecturer.dashboard');
    });

    // Student Dashboard
    Route::middleware(['auth', 'can:access-student'])->prefix('student')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    });

    // Show the change password page
    Route::get('/change-password', function () {
        return view('auth.change-password');
    })->middleware(['auth'])->name('password.change');

    // Handle the form submission
    Route::post('/change-password', [AuthenticationController::class, 'updateFirstPassword'])
        ->middleware(['auth'])
        ->name('password.update.first');

    // Lecturer Registration Routes
    Route::get('/register-lecturer', [RegistrationController::class, 'showLecturerForm'])->name('register.lecturer');
    Route::post('/register-lecturer', [RegistrationController::class, 'registerLecturer'])->name('register.lecturer.post');
});
