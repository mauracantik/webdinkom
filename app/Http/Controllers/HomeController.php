<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Indicator;
use App\Models\Opd;
use App\Models\Submission;

class HomeController extends Controller
{
    public function index()
    {
        $totalOpd = Opd::count();

        // 1. Hitung skor riil seluruh OPD (akumulasi bobot indikator yang statusnya 'approved')
        $opdsWithScore = Opd::with([
            'submissions' => function ($q) {
                $q->where('status', 'approved')
                  ->whereNotNull('indicator_id')
                  ->with(['indicator.category']);
            }
        ])->get()->map(function ($opd) {
            $score = (float) $opd->submissions->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0));

            return (object) [
                'id'          => $opd->id,
                'nama_opd'    => $opd->nama_opd,
                'kode_opd'    => $opd->kode_opd ?? 'PPID OPD Kab. Banyumas',
                'website'     => $opd->website,
                'score'       => round($score, 2),
                'submissions' => $opd->submissions,
            ];
        })->sortByDesc('score')->values();

        // 2. Data Kartu Statistik Utama (4 Kotak)
        $avgCompliance = $totalOpd > 0 ? round($opdsWithScore->avg('score'), 0) : 0;
        $websiteAktif  = Opd::whereNotNull('website')->where('website', '!=', '')->count();
        $approvedDocs  = Submission::where('status', 'approved')->count();

        $stats = [
            [(string) $totalOpd, 'OPD dimonitor'],
            [$avgCompliance . '%', 'Rata-rata Kepatuhan'],
            [(string) $websiteAktif, 'Website Terdaftar'],
            [(string) $approvedDocs, 'Berkas Terverifikasi'],
        ];

        // 3. Data Hero Card & Mini Progress Bar (Persentase capaian seluruh OPD per Kategori)
        $categories = Category::with('indicators')->get();
        $mini = [];
        foreach ($categories->take(3) as $cat) {
            $catWeight = (float) $cat->indicators->sum('weight');
            $maxAllOpd = $catWeight * $totalOpd;
            $indicatorIds = $cat->indicators->pluck('id');

            $actualAllOpd = $maxAllOpd > 0
                ? (float) Submission::where('status', 'approved')
                    ->whereIn('indicator_id', $indicatorIds)
                    ->with('indicator')
                    ->get()
                    ->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0))
                : 0;

            $pct = $maxAllOpd > 0 ? round(($actualAllOpd / $maxAllOpd) * 100) : 0;
            // Singkat nama kategori biar muat rapi di kartu Hero
            $shortName = mb_strimwidth($cat->name, 0, 22, '...');
            $mini[] = [$shortName, $pct];
        }

        // 4. Top 5 Leaderboard Peringkat Kinerja OPD
        $palette = ['#FFCD29', '#14AE5C', '#554CD0', '#FE3232', '#F5C400'];
        $ranks = $opdsWithScore->take(5)->map(function ($opd, $idx) use ($palette) {
            return [
                $opd->nama_opd,
                $opd->kode_opd,
                number_format($opd->score, 2),
                min(100, $opd->score), // Lebar bar (%)
                $palette[$idx % count($palette)],
            ];
        })->toArray();

        $top1 = $opdsWithScore->first();

        // 5. Daftar Indeks Keaktifan Digital OPD (Top 3 OPD beserta proporsi kategori utamanya)
        $indeks = $opdsWithScore->take(3)->map(function ($opd, $idx) use ($categories) {
            // Ambil 2 kategori pertama sebagai perbandingan komposisi skor OPD tersebut
            $cat1 = $categories->get(0);
            $cat2 = $categories->get(1);

            $scoreCat1 = $cat1 ? $opd->submissions->filter(fn($s) => $s->indicator?->category_id == $cat1->id)->sum(fn($s) => (float) ($s->indicator?->weight ?? 0)) : 0;
            $scoreCat2 = $cat2 ? $opd->submissions->filter(fn($s) => $s->indicator?->category_id == $cat2->id)->sum(fn($s) => (float) ($s->indicator?->weight ?? 0)) : 0;

            $maxCat1 = $cat1 ? (float) $cat1->indicators->sum('weight') : 0;
            $maxCat2 = $cat2 ? (float) $cat2->indicators->sum('weight') : 0;

            $pct1 = $maxCat1 > 0 ? round(($scoreCat1 / $maxCat1) * 100) : 0;
            $pct2 = $maxCat2 > 0 ? round(($scoreCat2 / $maxCat2) * 100) : 0;

            return [
                'nama'      => $opd->nama_opd,
                'sub'       => $opd->kode_opd,
                'rank'      => $idx + 1,
                'cat1_name' => $cat1->name ?? 'Kategori 1',
                'cat1_pct'  => $pct1,
                'cat2_name' => $cat2->name ?? 'Kategori 2',
                'cat2_pct'  => $pct2,
            ];
        })->toArray();

        return view('welcome', compact(
            'avgCompliance',
            'mini',
            'stats',
            'ranks',
            'top1',
            'websiteAktif',
            'indeks'
        ));
    }
}