<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Instruktur\InstructorController;
use App\Http\Controllers\EnrollmentController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Instruktur\GradeController;
use App\Http\Controllers\Peserta\DashboardController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================
// Public Routes
// ============================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/programs/{program}', [ProgramController::class, 'show'])->name('programs.show');
Route::get('/about', [HomeController::class, 'about'])->name('home.about');

// Sharing routes
Route::get('/{program}/share-data', [ProgramController::class, 'getShareData'])->name('share-data');
Route::match(['get', 'post'], '/{program}/share', [ProgramController::class, 'shareProgram'])->name('share');
Route::get('/{program}/share-stats', [ProgramController::class, 'getShareStats'])->name('share-stats');
Route::get('/programs/about', [ProgramController::class, 'about'])->name('programs.about');

Route::get('/galeri', [HomeController::class, 'galeri'])->name('galeri');
Route::post('/galeri', [HomeController::class, 'galeriDetail'])->name('galeri.detail');

Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// ============================
// Authentication Routes
// ============================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// ============================
// Email Verification Routes
// ============================
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail'])
        ->middleware('throttle:6,1')->name('verification.send');
    Route::post('/email/verify-check', fn() => response()->json([
        'verified' => auth()->user()->hasVerifiedEmail()
    ]))->name('verification.check');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ============================
// Authenticated User Routes
// ============================
Route::get('/dashboard', function () {
    $user = auth()->user();
    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'instruktur' => redirect()->route('instruktur.dashboard'),
        'peserta' => redirect()->route('peserta.dashboard'),
        default => abort(403, 'Unauthorized')
    };
})->name('dashboard');

Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

// ============================
// Peserta Routes
// ============================
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/peserta/dashboard', [DashboardController::class, 'index'])->name('peserta.dashboard');
    Route::get('/programs/{program}/confirm', [EnrollmentController::class, 'confirm'])->name('enrollments.confirm');
    Route::post('/programs/{program}/enroll', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::get('/enrollments/{enrollment}/status', [EnrollmentController::class, 'status'])->name('enrollments.status');
    Route::get('/enrollments/{enrollment}/payment', [EnrollmentController::class, 'payment'])->name('enrollments.payment');
    Route::get('/enrollments/{enrollment}/payment/finish', [EnrollmentController::class, 'paymentFinish'])->name('enrollments.payment.finish');
    Route::post('/enrollments/{enrollment}/check-status', [EnrollmentController::class, 'manualCheckStatus'])->name('enrollments.check-status');
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
});

// ============================
// Admin Routes
// ============================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('users')->group(function () {
        Route::post('/', [AdminDashboardController::class, 'createUser'])->name('users.store');
        Route::get('/{id}', [AdminDashboardController::class, 'getUser'])->name('users.show');
        Route::put('/{id}', [AdminDashboardController::class, 'updateUser'])->name('users.update');
        Route::delete('/{id}', [AdminDashboardController::class, 'deleteUser'])->name('users.destroy');
    });

    Route::prefix('programs')->group(function () {
        Route::post('/', [AdminDashboardController::class, 'createProgram'])->name('programs.store');
        Route::get('/{id}', [AdminDashboardController::class, 'getProgram'])->name('programs.show');
        Route::put('/{id}', [AdminDashboardController::class, 'updateProgram'])->name('programs.update');
        Route::delete('/{id}', [AdminDashboardController::class, 'deleteProgram'])->name('programs.destroy');
    });

    Route::prefix('schedules')->group(function () {
        Route::post('/', [AdminDashboardController::class, 'createSchedule'])->name('schedules.store');
        Route::get('/{id}', [AdminDashboardController::class, 'getSchedule'])->name('schedules.show');
        Route::put('/{id}', [AdminDashboardController::class, 'updateSchedule'])->name('schedules.update');
        Route::delete('/{id}', [AdminDashboardController::class, 'deleteSchedule'])->name('schedules.destroy');
    });

    Route::prefix('enrollments')->group(function () {
        Route::put('/{id}', [AdminDashboardController::class, 'updateEnrollment'])->name('enrollments.update');
        Route::delete('/{id}', [AdminDashboardController::class, 'deleteEnrollment'])->name('enrollments.destroy');
    });

    Route::get('/schedule/form-data', [AdminDashboardController::class, 'getScheduleFormData'])->name('schedule.form-data');
    Route::get('/instructors', [AdminDashboardController::class, 'getInstructors'])->name('instructors');
    Route::get('/programs', [AdminDashboardController::class, 'getPrograms'])->name('programs');
});

// ============================
// Instructor Routes (merged)
// ============================
Route::middleware(['auth', 'role:instruktur'])->prefix('instruktur')->name('instruktur.')->group(function () {
    Route::get('/dashboard', [InstructorController::class, 'index'])->name('dashboard');

    // Schedule Management
    Route::get('/schedule/{id}', [InstructorController::class, 'getSchedule'])->name('schedule.show');
    Route::put('/schedule/{id}', [InstructorController::class, 'updateSchedule'])->name('schedule.update');

    // Enrollment Management
    Route::get('/enrollment/{id}', [InstructorController::class, 'getEnrollment'])->name('enrollment.show');
    Route::match(['put', 'patch', 'post'], '/enrollment/{id}/update', [InstructorController::class, 'updateEnrollment']);
    Route::put('/enrollment/{id}/status', [InstructorController::class, 'updateEnrollmentStatus']);

    // Students & Progress
    Route::get('/students/{scheduleId}', [InstructorController::class, 'getStudentProgress'])->name('students.progress');
    Route::get('/students/{scheduleId}/export', [InstructorController::class, 'exportStudents'])->name('students.export');
    Route::get('/student-progress/{enrollment_id}', [InstructorController::class, 'getStudentProgress']);
    Route::get('/export-students/{schedule_id}', [InstructorController::class, 'exportStudents']);

    // ======================
    // Grade Management Routes
    // ======================
    Route::get('/enrollments/{enrollment}/grades', [GradeController::class, 'getGradesByEnrollment'])->name('grades.by_enrollment');
Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
    Route::put('/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');
    Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');

    // Student Progress via GradeController
    Route::get('/enrollments/{enrollment}/progress', [GradeController::class, 'getStudentProgress'])->name('student.progress');

    // Final Grade Evaluation
    Route::post('/grades/calculate-final', [GradeController::class, 'calculateFinalGrades'])->name('grades.calculate_final');
    Route::get('/students/ready-for-evaluation', [GradeController::class, 'getStudentsReadyForEvaluation'])->name('students.ready_evaluation');
});

// ============================
// Payment & Webhook Routes
// ============================
Route::post('/midtrans/notification', [EnrollmentController::class, 'handleNotification'])->name('midtrans.notification');
Route::post('/payment/webhook', [EnrollmentController::class, 'handleWebhook'])->name('payment.webhook');
Route::post('/enrollments/{enrollment}/payment/callback', [EnrollmentController::class, 'paymentCallback'])->name('enrollments.payment.callback');
Route::post('/enrollments/{enrollment}/payment/update', [EnrollmentController::class, 'updatePaymentStatus'])->name('enrollments.payment.update');
Route::post('/enrollments/{enrollment}/verify-payment', [EnrollmentController::class, 'verifyPaymentStatus'])->name('enrollments.payment.verify');

// ============================
// Error / Fallback
// ============================
Route::fallback(function () {
    logger('404 Page Not Found: ' . request()->url());
    return response()->view('errors.404', [
        'url' => request()->url(),
        'message' => 'Halaman yang Anda cari tidak ditemukan.'
    ], 404);
});
Route::get('/404', fn() => response()->view('errors.404', [], 404))->name('404');

// ============================
// Gallery Management (Admin)
// ============================

Route::middleware(['auth'])->prefix('admin')->group(function () {
    // ... rute admin lainnya

    // Rute untuk menampilkan data galeri (diperlukan untuk tombol edit)
    Route::get('/gallery/{id}', [GalleryController::class, 'show'])->name('admin.gallery.show');

    // Rute untuk menyimpan gambar baru
    Route::post('/gallery', [GalleryController::class, 'store'])->name('admin.gallery.store');

    // Rute untuk memperbarui gambar
    Route::put('/gallery/{id}', [GalleryController::class, 'update'])->name('admin.gallery.update');

    // Rute untuk menghapus gambar
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->name('admin.gallery.destroy');
});
