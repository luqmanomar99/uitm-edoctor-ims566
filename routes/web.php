<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DoctorPanelController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\EnsureStaff;
use App\Http\Middleware\EnsureStudent;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::redirect('/consult', '/services');

Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Guest-only authentication pages
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Authenticated user routes (Students + Specialists)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Consultation Records & Virtual Waiting Room
    Route::get('/records', [ConsultationController::class, 'index'])->name('records.index');
    Route::get('/records/{consultation}', [ConsultationController::class, 'show'])->name('records.show');
    Route::get('/records/{consultation}/waiting-room', [ConsultationController::class, 'waitingRoom'])->name('records.waiting-room');
    Route::post('/records/{consultation}/messages', [ConsultationController::class, 'sendMessage'])->name('records.messages.store');
    Route::get('/records/{consultation}/slip', [ConsultationController::class, 'slip'])->name('records.slip');
    Route::get('/records/{consultation}/slip/pdf', [ConsultationController::class, 'downloadSlipPdf'])->name('records.slip.pdf');

    // Student-only routes
    Route::middleware(EnsureStudent::class)->group(function () {
        Route::get('/consult/doctor', [ConsultationController::class, 'createDoctor'])->name('consult.doctor');
        Route::post('/consult/doctor', [ConsultationController::class, 'storeDoctor'])->name('consult.doctor.store');

        Route::get('/consult/stress', [ConsultationController::class, 'createStress'])->name('consult.stress');
        Route::post('/consult/stress', [ConsultationController::class, 'storeStress'])->name('consult.stress.store');

        Route::get('/consult/quit', [ConsultationController::class, 'createQuit'])->name('consult.quit');
        Route::post('/consult/quit', [ConsultationController::class, 'storeQuit'])->name('consult.quit.store');

        Route::get('/records/{consultation}/edit', [ConsultationController::class, 'edit'])->name('records.edit');
        Route::put('/records/{consultation}', [ConsultationController::class, 'update'])->name('records.update');
        Route::delete('/records/{consultation}', [ConsultationController::class, 'destroy'])->name('records.destroy');
    });

    // Staff-only Consultant Duty Panel routes
    Route::middleware(EnsureStaff::class)->group(function () {
        Route::get('/doctor-panel', [DoctorPanelController::class, 'index'])->name('doctor.panel');
        Route::get('/doctor-panel/{consultation}/assess', [DoctorPanelController::class, 'assess'])->name('doctor.assess');
        Route::put('/doctor-panel/{consultation}/assess', [DoctorPanelController::class, 'saveAssessment'])->name('doctor.assess.save');
        Route::post('/doctor-panel/{consultation}/prescriptions', [DoctorPanelController::class, 'addPrescription'])->name('doctor.prescriptions.store');
        Route::delete('/doctor-panel/{consultation}/prescriptions/{prescription}', [DoctorPanelController::class, 'removePrescription'])->name('doctor.prescriptions.destroy');
    });
});
