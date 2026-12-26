<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DoctorPanelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MedicineController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureStaff;
use App\Http\Middleware\EnsureStaffOrAdmin;
use App\Http\Middleware\EnsureStudent;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::redirect('/consult', '/services');

Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Guest pages
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // First-time login activation
    Route::get('/first-time-login', [AuthController::class, 'showFirstTimeLogin'])->name('first-login.show');
    Route::post('/first-time-login', [AuthController::class, 'verifyFirstTimeLogin'])->name('first-login.verify');
    Route::get('/first-time-login/setup', [AuthController::class, 'showFirstTimeSetup'])->name('first-login.setup');
    Route::post('/first-time-login/setup', [AuthController::class, 'completeFirstTimeLogin'])->name('first-login.complete');

    // Forgot password reset
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'verifyForgotPassword'])->name('password.verify');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logged-in user pages
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password');

    // Consultation records & waiting room
    Route::get('/records', [ConsultationController::class, 'index'])->name('records.index');
    Route::get('/records/{consultation}', [ConsultationController::class, 'show'])->name('records.show');
    Route::get('/records/{consultation}/waiting-room', [ConsultationController::class, 'waitingRoom'])->name('records.waiting-room');
    Route::post('/records/{consultation}/messages', [ConsultationController::class, 'sendMessage'])->name('records.messages.store');
    Route::get('/records/{consultation}/slip', [ConsultationController::class, 'slip'])->name('records.slip');
    Route::get('/records/{consultation}/slip/pdf', [ConsultationController::class, 'downloadSlipPdf'])->name('records.slip.pdf');

    // Student only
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

    // Doctor, Counselor, Quit Officer duty panel
    Route::middleware(EnsureStaff::class)->group(function () {
        Route::get('/doctor-panel', [DoctorPanelController::class, 'index'])->name('doctor.panel');
        Route::get('/doctor-panel/report/pdf', [DoctorPanelController::class, 'exportReportPdf'])->name('doctor.report.pdf');
        Route::get('/doctor-panel/{consultation}/assess', [DoctorPanelController::class, 'assess'])->name('doctor.assess');
        Route::put('/doctor-panel/{consultation}/assess', [DoctorPanelController::class, 'saveAssessment'])->name('doctor.assess.save');
        Route::post('/doctor-panel/{consultation}/prescriptions', [DoctorPanelController::class, 'addPrescription'])->name('doctor.prescriptions.store');
        Route::delete('/doctor-panel/{consultation}/prescriptions/{prescription}', [DoctorPanelController::class, 'removePrescription'])->name('doctor.prescriptions.destroy');
    });

    // Admin categories routes (put before /cms/{announcement})
    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('/cms/categories', [CmsController::class, 'categoriesIndex'])->name('cms.categories.index');
        Route::post('/cms/categories', [CmsController::class, 'categoriesStore'])->name('cms.categories.store');
        Route::put('/cms/categories/{category}', [CmsController::class, 'categoriesUpdate'])->name('cms.categories.update');
        Route::delete('/cms/categories/{category}', [CmsController::class, 'categoriesDestroy'])->name('cms.categories.destroy');
    });

    // Staff & Admin routes (Medicines + Content Management)
    Route::middleware(EnsureStaffOrAdmin::class)->group(function () {
        Route::get('/medicines', [MedicineController::class, 'index'])->name('medicines.index');
        Route::get('/medicines/create', [MedicineController::class, 'create'])->name('medicines.create');
        Route::post('/medicines', [MedicineController::class, 'store'])->name('medicines.store');
        Route::get('/medicines/{medicine}/edit', [MedicineController::class, 'edit'])->name('medicines.edit');
        Route::put('/medicines/{medicine}', [MedicineController::class, 'update'])->name('medicines.update');
        Route::delete('/medicines/{medicine}', [MedicineController::class, 'destroy'])->name('medicines.destroy');
        Route::patch('/medicines/{medicine}/toggle', [MedicineController::class, 'toggleActive'])->name('medicines.toggle');

        Route::get('/cms', [CmsController::class, 'index'])->name('cms.index');
        Route::get('/cms/create', [CmsController::class, 'create'])->name('cms.create');
        Route::post('/cms', [CmsController::class, 'store'])->name('cms.store');
        Route::get('/cms/{announcement}/edit', [CmsController::class, 'edit'])->name('cms.edit');
        Route::put('/cms/{announcement}', [CmsController::class, 'update'])->name('cms.update');
        Route::delete('/cms/{announcement}', [CmsController::class, 'destroy'])->name('cms.destroy');
        Route::patch('/cms/{announcement}/urgent', [CmsController::class, 'toggleUrgent'])->name('cms.toggle-urgent');
    });

    // Admin panel & user accounts
    Route::middleware(EnsureAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'overview'])->name('overview');
        Route::get('/report/pdf', [AdminController::class, 'exportReportPdf'])->name('report.pdf');

        Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
        Route::get('/users/create', [AdminController::class, 'usersCreate'])->name('users.create');
        Route::post('/users', [AdminController::class, 'usersStore'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'usersEdit'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'usersUpdate'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'usersDestroy'])->name('users.destroy');
    });
});
