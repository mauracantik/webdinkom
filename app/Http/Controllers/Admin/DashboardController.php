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
        // 1. Statistik Kartu Atas
        $totalOpd = Opd::count();
        $totalCategories = Category::count();
        $pendingSubmissionsCount = Submission::where('status', 'pending')->count();
        $approvedSubmissionsCount = Submission::where('status', 'approved')->count();

        // 2. Top 5 Kepatuhan OPD (Hitung langsung dari bobot indikator yang disetujui)
        $topOpds = Opd::with([
            'submissions' => function ($q) {
                $q->where('status', 'approved')
                  ->whereNotNull('indicator_id')
                  ->with('indicator');
            }
        ])->get()
            ->map(function ($opd) {
                // Jumlahkan bobot indikator yang disetujui
                $score = $opd->submissions->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0));

                return (object) [
                    'id'          => $opd->id,
                    'nama_opd'    => $opd->nama_opd,
                    'kode_opd'    => $opd->kode_opd ?? '-',
                    'total_score' => round($score, 2),
                ];
            })
            ->sortByDesc('total_score')
            ->take(5)
            ->values();

        return view('admin.dashboard', compact(
            'totalOpd',
            'totalCategories',
            'pendingSubmissionsCount',
            'approvedSubmissionsCount',
            'topOpds'
        ));
    }
}