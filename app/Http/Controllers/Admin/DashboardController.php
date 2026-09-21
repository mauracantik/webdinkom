<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Opd;
use App\Models\Submission;

class DashboardController extends Controller
{
    public function index()
    {
        $totalActiveCategories = Category::where('is_active', true)->count();
        $allOpds = Opd::with(['submissions.category'])->get();

        // 1. Hitung skor & status kepatuhan per OPD
        $opdStats = $allOpds->map(function ($opd) use ($totalActiveCategories) {
            $approvedSubmissions = $opd->submissions->filter(function ($sub) {
                return $sub->status === 'approved' && $sub->category?->is_active;
            });

            // Akumulasi bobot kategori yang bernilai skor (is_scored = true)
            $totalScore = $approvedSubmissions->sum(function ($sub) {
                return $sub->category->is_scored ? (float) $sub->category->weight : 0;
            });

            $totalSubmitted = $opd->submissions->count();
            $pendingReview = $opd->submissions->where('status', 'pending')->count();
            $isComplete = ($totalActiveCategories > 0) && ($totalSubmitted >= $totalActiveCategories);

            return (object) [
                'id'              => $opd->id,
                'kode_opd'        => $opd->kode_opd,
                'nama_opd'        => $opd->nama_opd,
                'total_score'     => round($totalScore, 2),
                'total_submitted' => $totalSubmitted,
                'pending_review'  => $pendingReview,
                'is_complete'     => $isComplete,
            ];
        });

        // 2. Leaderboard 5 Teratas
        $top5Opds = $opdStats->sortByDesc('total_score')->take(5)->values();

        // 3. OPD belum lengkap mengumpulkan
        $incompleteOpds = $opdStats->filter(fn($item) => !$item->is_complete)->values();

        // 4.  card dashboard
        $stats = [
            'total_opd'          => $allOpds->count(),
            'total_categories'   => $totalActiveCategories,
            'pending_verifikasi' => Submission::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard', compact('stats', 'top5Opds', 'incompleteOpds', 'opdStats'));
    }
}