<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OpdController as AdminOpdController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\VerificationController as AdminVerificationController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Opd\DashboardController as OpdDashboardController;
use App\Http\Controllers\Opd\SubmissionController as OpdSubmissionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Models\News;

Route::get('/', function () {
    $newsList = News::where('is_published', true)->latest('published_at')->take(3)->get();
    return view('welcome', compact('newsList'));
})->name('landing');

// --- Guest / Login Routes ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- Route Master Admin Dinkominfo ---
Route::middleware(['auth', 'role:master_admin'])->prefix('admin')->name('admin.')->group(function () {
    // 1. Dashboard (Statistik, Ranking Top 5, Status Pengiriman OPD)
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // 2. Kelola Akun & Data 33 OPD (Lihat USN & PS, Reset Password, CRUD)
    Route::resource('opds', AdminOpdController::class);

    // 3. Kategori Penilaian & Bobot Persentase (CRUD)
    Route::resource('categories', AdminCategoryController::class);

    // 4. Verifikasi Berkas (Approve / Reject + Alasan Feedback)
    Route::get('/verifikasi', [AdminVerificationController::class, 'index'])->name('verifikasi.index');
    Route::post('/verifikasi/{submission}/approve', [AdminVerificationController::class, 'approve'])->name('verifikasi.approve');
    Route::post('/verifikasi/{submission}/reject', [AdminVerificationController::class, 'reject'])->name('verifikasi.reject');

    // 5. Pengumuman / Informasi Khusus OPD (Bisa dibatalkan sewaktu-waktu)
    Route::patch('/announcements/{announcement}/toggle-cancel', [AdminAnnouncementController::class, 'toggleCancel'])->name('announcements.toggle-cancel');
    Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
    
    //6. berita
    Route::resource('news', AdminNewsController::class);
});


// --- Route Admin OPD ---
Route::middleware(['auth', 'role:opd'])->prefix('opd')->name('opd.')->group(function () {
    // 1. Dashboard (Sambutan OPD, Skor Kepatuhan, Top 10 Ranking, Daftar Pengumuman)
    Route::get('/dashboard', [OpdDashboardController::class, 'index'])->name('dashboard');

    // 2. Submission Berkas (Pengumpulan & Update Link Bukti)
    Route::post('/submission/{category}', [OpdSubmissionController::class, 'storeOrUpdate'])->name('submission.store');
    
    // 3. Notifikasi Tenggat (Tandai sudah dibaca)
    Route::patch('/notifications/{notification}/read', [OpdDashboardController::class, 'markNotificationRead'])->name('notifications.read');
});