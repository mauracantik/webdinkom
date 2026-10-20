<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Opd;
use App\Models\Submission;
use Carbon\Carbon; // <-- Ditambahkan untuk membaca nama bulan (Januari - Juli)

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Kartu Atas (KODE ASLI LU, TIDAK DIUBAH SAMA SEKALI)
        $totalOpd = Opd::count();
        $totalCategories = Category::count();
        $pendingSubmissionsCount = Submission::where('status', 'pending')->count();
        $approvedSubmissionsCount = Submission::where('status', 'approved')->count();

        // 2. Top 5 Kepatuhan OPD (KODE ASLI LU, TIDAK DIUBAH SAMA SEKALI)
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

        // 3. (BARU) DATA REAL GRAFIK KEPATUHAN 7 BULAN TERAKHIR
        $chartMonths = [];
        $chartBerkala = [];
        $chartSertaMerta = [];
        $chartSetiapSaat = [];

        // Loop 7 bulan terakhir (misal: Januari s/d Juli)
        for ($i = 6; $i >= 0; $i--) {
            $targetDate = Carbon::now()->subMonths($i);
            $chartMonths[] = $targetDate->translatedFormat('F'); // Contoh: "Januari", "Februari"

            $year = $targetDate->year;
            $month = $targetDate->month;

            // Ambil submission approved pada bulan & tahun tersebut
            $monthlySubmissions = Submission::where('status', 'approved')
                ->whereNotNull('indicator_id')
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->with(['indicator.category'])
                ->get();

            // Hitung total bobot indikator per kategori di bulan ini
            // Kategori 1: Berkala
            $berkalaSum = $monthlySubmissions->filter(function ($sub) {
                $catName = $sub->indicator?->category?->nama_kategori ?? $sub->indicator?->category?->name ?? '';
                return str_contains(strtolower($catName), 'berkala');
            })->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0));

            // Kategori 2: Serta Merta
            $sertaMertaSum = $monthlySubmissions->filter(function ($sub) {
                $catName = $sub->indicator?->category?->nama_kategori ?? $sub->indicator?->category?->name ?? '';
                return str_contains(strtolower($catName), 'serta merta');
            })->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0));

            // Kategori 3: Setiap Saat
            $setiapSaatSum = $monthlySubmissions->filter(function ($sub) {
                $catName = $sub->indicator?->category?->nama_kategori ?? $sub->indicator?->category?->name ?? '';
                return str_contains(strtolower($catName), 'setiap saat');
            })->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0));

            $chartBerkala[] = round($berkalaSum, 1);
            $chartSertaMerta[] = round($sertaMertaSum, 1);
            $chartSetiapSaat[] = round($setiapSaatSum, 1);
        }

        // Return view dengan menyertakan variabel grafik
        return view('admin.dashboard', compact(
            'totalOpd',
            'totalCategories',
            'pendingSubmissionsCount',
            'approvedSubmissionsCount',
            'topOpds',
            'chartMonths',
            'chartBerkala',
            'chartSertaMerta',
            'chartSetiapSaat'
        ));
    }
}