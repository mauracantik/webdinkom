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

        // 2. Top 5 Kepatuhan OPD
        $topOpds = Opd::with([
            'submissions' => function ($q) {
                $q->where('status', 'approved')
                  ->whereNotNull('indicator_id')
                  ->with('indicator');
            }
        ])->get()
            ->map(function ($opd) {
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

        // 3. DATA GRAFIK: PERSENTASE KEPATUHAN SELURUH OPD PER KATEGORI
        $categories = Category::with('indicators')->get();
        $chartCategoryLabels = [];
        $chartCategoryPercentages = [];

        foreach ($categories as $category) {
            $chartCategoryLabels[] = $category->name;

            // Total bobot maksimal kategori ini untuk 1 OPD (misal: 30 poin)
            $categoryWeight = (float) $category->indicators->sum('weight');
            
            // Plafon maksimal jika SELURUH OPD lolos 100% di kategori ini
            $maxPossibleScoreAllOpd = $categoryWeight * $totalOpd;

            if ($maxPossibleScoreAllOpd > 0) {
                // Ambil seluruh ID indikator yang berada di bawah kategori ini
                $indicatorIds = $category->indicators->pluck('id');

                // Hitung total poin yang sudah didapat seluruh OPD (status approved) di kategori ini
                $actualScoreAllOpd = (float) Submission::where('status', 'approved')
                    ->whereIn('indicator_id', $indicatorIds)
                    ->with('indicator')
                    ->get()
                    ->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0));

                // Konversi ke Persentase (0 - 100%)
                $percentage = round(($actualScoreAllOpd / $maxPossibleScoreAllOpd) * 100, 1);
            } else {
                $percentage = 0;
            }

            $chartCategoryPercentages[] = $percentage;
        }

        return view('admin.dashboard', compact(
            'totalOpd',
            'totalCategories',
            'pendingSubmissionsCount',
            'approvedSubmissionsCount',
            'topOpds',
            'chartCategoryLabels',
            'chartCategoryPercentages'
        ));
    }
}