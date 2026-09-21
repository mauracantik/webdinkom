<?php

namespace App\Http\Controllers\Opd;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\ComplianceNotification;
use App\Models\Opd;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $opd = $user->opd;

        if (!$opd) {
            abort(403, 'User tidak terasosiasi dengan OPD.');
        }

        // 1. Ambil seluruh kategori berkas aktif beserta submission milik OPD ini
        $categories = Category::where('is_active', true)
            ->with(['submissions' => function ($query) use ($opd) {
                $query->where('opd_id', $opd->id);
            }])
            ->get();

        // 2. Hitung total skor kepatuhan OPD yang sedang login saat ini
        $myScore = (float) $opd->submissions()
            ->where('status', 'approved')
            ->whereHas('category', function ($query) {
                $query->where('is_scored', true)->where('is_active', true);
            })
            ->join('categories', 'submissions.category_id', '=', 'categories.id')
            ->sum('categories.weight');

        // 3. Hitung persentase kelengkapan berkas yang sudah di-submit
        $totalCategoriesCount = $categories->count();
        $submittedCount = $opd->submissions()->count();
        $progressPercent = $totalCategoriesCount > 0 
            ? round(($submittedCount / $totalCategoriesCount) * 100) 
            : 0;

        // 4. Hitung Leaderboard Peringkat Kepatuhan 10 Besar (Top 10)
        $top10Opds = Opd::with(['submissions.category'])->get()
            ->map(function ($item) {
                $score = $item->submissions
                    ->filter(fn($sub) => $sub->status === 'approved' && $sub->category?->is_scored && $sub->category?->is_active)
                    ->sum(fn($sub) => (float) $sub->category->weight);

                return (object) [
                    'id'          => $item->id,
                    'nama_opd'    => $item->nama_opd,
                    'total_score' => round($score, 2),
                ];
            })
            ->sortByDesc('total_score')
            ->take(10)
            ->values();

        // 5. Ambil Pengumuman aktif dari Dinkominfo
        $announcements = Announcement::where('status', 'published')
            ->latest()
            ->take(5)
            ->get();
            
        $notifications = ComplianceNotification::where('opd_id', $opd->id)
            ->where('is_read', false)
            ->latest()
            ->get();

        return view('opd.dashboard', compact(
            'opd',
            'categories',
            'myScore',
            'progressPercent',
            'top10Opds',
            'announcements',
            'notifications'
        ));
    }

    /**
     * Tandai notifikasi pengingat sudah dibaca
     */
    public function markNotificationRead(ComplianceNotification $notification)
    {
        $notification->update(['is_read' => true]);
        return redirect()->back();
    }
}