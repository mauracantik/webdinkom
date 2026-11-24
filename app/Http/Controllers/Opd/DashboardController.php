<?php

namespace App\Http\Controllers\Opd;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Opd;
use App\Models\OpdPost;
use App\Models\Period;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $opd = $user->opd;

        if (!$opd) {
            abort(403, 'User tidak terasosiasi dengan data OPD.');
        }

        // Ambil periode evaluasi yang sedang aktif
        $activePeriod = Period::active();
        $activePeriodId = $activePeriod?->id;

        // 1. Ambil seluruh kategori aktif PADA PERIODE AKTIF beserta indikator dan submission milik OPD ini
        $categories = Category::where('is_active', true)
            ->where('period_id', $activePeriodId)
            ->with([
                'indicators.submissions' => function ($query) use ($opd) {
                    $query->where('opd_id', $opd->id);
                }
            ])
            ->get();

        // 2 & 3. Hitung skor langsung dari bobot indikator & progres pengumpulan berkas
        $myScore = 0;
        $totalIndicatorsCount = 0;
        $submittedIndicatorsCount = 0;

        foreach ($categories as $category) {
            foreach ($category->indicators as $indicator) {
                $totalIndicatorsCount++;

                $sub = $indicator->submissions->first();
                if ($sub) {
                    $submittedIndicatorsCount++;
                    if ($sub->status === 'approved') {
                        $myScore += (float) $indicator->weight;
                    }
                }
            }
        }

        $myScore = round($myScore, 2);

        // Progres berkas: jumlah indikator yang diunggah / total seluruh indikator
        $progressPercent = $totalIndicatorsCount > 0 
            ? round(min(100, ($submittedIndicatorsCount / $totalIndicatorsCount) * 100)) 
            : 0;

        // 4. Hitung Leaderboard 10 Besar (Top 10) KHUSUS PERIODE AKTIF
        $top10Opds = Opd::with([
            'submissions' => function ($q) use ($activePeriodId) {
                $q->where('status', 'approved')
                  ->whereNotNull('indicator_id')
                  ->whereHas('indicator.category', fn($cq) => $cq->where('period_id', $activePeriodId))
                  ->with('indicator');
            }
        ])->get()
            ->map(function ($item) {
                $score = $item->submissions->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0));

                return (object) [
                    'id'          => $item->id,
                    'nama_opd'    => $item->nama_opd,
                    'total_score' => round($score, 2),
                ];
            })
            ->sortByDesc('total_score')
            ->take(10)
            ->values();

        // 5. Pengumuman aktif dan notifikasi belum dibaca milik user OPD ini
        $announcements = Announcement::where('status', 'published')
            ->latest()
            ->take(5)
            ->get();

        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take(15)
            ->get();

        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        // 6. Data Publikasi Berita / Instagram OPD (5 Poin per Postingan)
        $posts = OpdPost::where('opd_id', $opd->id)->latest()->get();
        $publicationPoints = $posts->count() * 5;

        return view('opd.dashboard', compact(
            'opd',
            'activePeriod',
            'categories',
            'myScore',
            'progressPercent',
            'top10Opds',
            'announcements',
            'notifications',
            'unreadCount',
            'posts',
            'publicationPoints'
        ));
    }

    /**
     * Tandai notifikasi sudah dibaca
     */
    public function markNotificationRead(Notification $notification)
    {
        if ($notification->user_id === Auth::id()) {
            $notification->update(['is_read' => true]);
        }

        return redirect()->back();
    }
}