<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

// Controller Master Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OpdController;
use App\Http\Controllers\Admin\PeriodController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\IndicatorController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ReportController;


// Controller OPD
use App\Http\Controllers\Opd\DashboardController as OpdDashboardController;
use App\Http\Controllers\Opd\SubmissionController as OpdSubmissionController;
use App\Http\Controllers\Opd\PostController as OpdPostController;

// --- 1. Landing Page Publik ---
Route::get('/', [HomeController::class, 'index'])->name('landing');

// --- 2. Autentikasi (Guest & Logout) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- 3. Panel Kendali Master Admin ---
Route::middleware(['auth', 'role:master_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Periode Tahun Evaluasi
    Route::post('/periods', [PeriodController::class, 'store'])->name('periods.store');
    Route::patch('/periods/{period}/activate', [PeriodController::class, 'activate'])->name('periods.activate');
    Route::patch('/periods/{period}/deactivate', [PeriodController::class, 'deactivate'])->name('periods.deactivate');
    Route::delete('/periods/{period}', [PeriodController::class, 'destroy'])->name('periods.destroy');
    Route::get('/periods', [PeriodController::class, 'index'])->name('periods.index');

    // Kelola Akun OPD
    Route::resource('opds', OpdController::class);
    Route::post('/opds/{opd}/reset-password', [OpdController::class, 'resetPassword'])->name('opds.reset-password');

    // Kategori Penilaian (CRUD)
    Route::resource('categories', CategoryController::class);

    // Indikator Penilaian di bawah Kategori
    Route::prefix('categories/{category}')->name('categories.indicators.')->group(function () {
        Route::post('/indicators', [IndicatorController::class, 'store'])->name('store');
        Route::put('/indicators/{indicator}', [IndicatorController::class, 'update'])->name('update');
        Route::delete('/indicators/{indicator}', [IndicatorController::class, 'destroy'])->name('destroy');
    });

    // Verifikasi Berkas Bukti OPD (Alur Master-Detail)
    Route::get('/verifikasi', [VerificationController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/opd/{opd}', [VerificationController::class, 'showOpd'])->name('verifikasi.opd');
    Route::patch('/verifikasi/submission/{submission}', [VerificationController::class, 'updateStatus'])->name('verifikasi.update');
    Route::post('/verifikasi/{submission}/approve', [VerificationController::class, 'approve'])->name('verifikasi.approve');
    Route::post('/verifikasi/{submission}/reject', [VerificationController::class, 'reject'])->name('verifikasi.reject');

    // Laporan Kepatuhan (Filter, Cetak PDF, Ekspor Excel)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/print-pdf', [ReportController::class, 'printPdf'])->name('reports.print-pdf');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');

    // Pengumuman Khusus OPD
    Route::patch('/announcements/{announcement}/toggle-cancel', [AnnouncementController::class, 'toggleCancel'])->name('announcements.toggle-cancel');
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    // Berita OPD
    Route::resource('news', NewsController::class);
});

// --- 4. Panel Kendali OPD ---
Route::middleware(['auth', 'role:opd'])->prefix('opd')->name('opd.')->group(function () {
    Route::get('/dashboard', [OpdDashboardController::class, 'index'])->name('dashboard');

    // Publikasi Berita (+5 Poin)
    Route::post('/posts', [OpdPostController::class, 'store'])->name('posts.store');
    Route::delete('/posts/{post}', [OpdPostController::class, 'destroy'])->name('posts.destroy');

    Route::post('/submission/{indicator}', [OpdSubmissionController::class, 'storeOrUpdate'])->name('submission.store');

    // Notifikasi
    Route::patch('/notifications/{notification}/read', [OpdDashboardController::class, 'markNotificationRead'])->name('notifications.read');
});

