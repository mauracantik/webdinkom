<?php

use Illuminate\Support\Facades\Route;
use App\Models\News;
use App\Http\Controllers\AuthController;

// Controller Master Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OpdController as AdminOpdController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\IndicatorController as AdminIndicatorController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;

// Controller OPD
use App\Http\Controllers\Opd\DashboardController as OpdDashboardController;
use App\Http\Controllers\Opd\SubmissionController as OpdSubmissionController;
use App\Http\Controllers\Opd\PostController as OpdPostController;

// --- 1. Landing Page Publik ---
Route::get('/', function () {
    $newsList = News::where('is_published', true)->latest('published_at')->take(3)->get();
    return view('welcome', compact('newsList'));
})->name('landing');

// --- 2. Autentikasi (Guest & Logout) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- 3. Panel Kendali Master Admin ---
Route::middleware(['auth', 'role:master_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Kelola Akun OPD
    Route::resource('opds', AdminOpdController::class);

    // Kategori Penilaian (CRUD)
    Route::resource('categories', AdminCategoryController::class);

    // Indikator Penilaian di bawah Kategori
    Route::prefix('categories/{category}')->name('categories.indicators.')->group(function () {
        Route::post('/indicators', [AdminIndicatorController::class, 'store'])->name('store');
        Route::put('/indicators/{indicator}', [AdminIndicatorController::class, 'update'])->name('update');
        Route::delete('/indicators/{indicator}', [AdminIndicatorController::class, 'destroy'])->name('destroy');
    });

    // Verifikasi Berkas Bukti OPD
    Route::get('/verifikasi', [AdminVerificationController::class, 'index'])->name('verifikasi.index');
    Route::post('/verifikasi/{submission}/approve', [AdminVerificationController::class, 'approve'])->name('verifikasi.approve');
    Route::post('/verifikasi/{submission}/reject', [AdminVerificationController::class, 'reject'])->name('verifikasi.reject');

    // Pengumuman Khusus OPD
    Route::patch('/announcements/{announcement}/toggle-cancel', [AdminAnnouncementController::class, 'toggleCancel'])->name('announcements.toggle-cancel');
    Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);

    // Berita OPD
    Route::resource('news', AdminNewsController::class);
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