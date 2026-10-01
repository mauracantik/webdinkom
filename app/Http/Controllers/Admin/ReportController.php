<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Opd;
use App\Models\Submission;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Halaman Utama Laporan dengan Filter
    public function index(Request $request)
    {
        $data = $this->getReportData($request);
        return view('admin.reports.index', $data);
    }

    // Cetak PDF (mengikuti filter yang sedang aktif)
    public function printPdf(Request $request)
    {
        $data = $this->getReportData($request);
        return view('admin.reports.print_pdf', $data);
    }

    // Ekspor Excel (mengikuti filter yang sedang aktif)
    public function exportExcel(Request $request)
    {
        $data = $this->getReportData($request);
        $opds = $data['opds'];

        $fileName = 'Laporan_Kepatuhan_' . date('Y-m-d_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($opds) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, ['No', 'Kode OPD', 'Nama OPD', 'Skor Kepatuhan (%)', 'Total Postingan', 'Poin Publikasi', 'Total Skor', 'Predikat']);

            foreach ($opds as $idx => $item) {
                fputcsv($file, [
                    $idx + 1,
                    $item->kode_opd,
                    $item->nama_opd,
                    $item->compliance_score . '%',
                    $item->total_posts,
                    $item->publication_points,
                    $item->total_score,
                    $item->predicate,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getReportData(Request $request): array
    {
        $yearFilter = $request->get('tahun', date('Y'));
        $opdFilter = $request->get('opd_id');
        $categoryFilter = $request->get('category_id');

        // Master dropdown untuk form filter
        $listOpd = Opd::orderBy('nama_opd')->get();
        $listCategory = Category::where('is_active', true)->get();

        // Query Category aktif + Indikator
        $categoryQuery = Category::where('is_active', true)->with('indicators');
        if ($categoryFilter) {
            $categoryQuery->where('id', $categoryFilter);
        }
        $categories = $categoryQuery->get();
        $totalActiveIndicators = $categories->sum(fn($c) => $c->indicators->count());

        // Query OPD + filter submissions
        $opdQuery = Opd::query();
        if ($opdFilter) {
            $opdQuery->where('id', $opdFilter);
        }

        $opds = $opdQuery->with([
            'submissions' => function ($q) use ($yearFilter, $categoryFilter) {
                $q->where('status', 'approved')
                  ->whereNotNull('indicator_id')
                  ->when($yearFilter, fn($sq) => $sq->whereYear('created_at', $yearFilter))
                  ->when($categoryFilter, fn($sq) => $sq->where('category_id', $categoryFilter))
                  ->with('indicator');
            },
            'posts' => function ($q) use ($yearFilter) {
                $q->when($yearFilter, fn($sq) => $sq->whereYear('created_at', $yearFilter));
            }
        ])->get()
            ->map(function ($opd) {
                $complianceScore = $opd->submissions->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0));
                $complianceScore = round($complianceScore, 2);

                $totalPosts = $opd->posts ? $opd->posts->count() : 0;
                $publicationPoints = $totalPosts * 5;

                $predicate = match (true) {
                    $complianceScore >= 90 => 'Sangat Baik (A)',
                    $complianceScore >= 75 => 'Baik (B)',
                    $complianceScore >= 60 => 'Cukup (C)',
                    default                => 'Kurang (D)',
                };

                return (object) [
                    'id'                 => $opd->id,
                    'kode_opd'           => $opd->kode_opd ?? '-',
                    'nama_opd'           => $opd->nama_opd,
                    'compliance_score'   => $complianceScore,
                    'total_posts'        => $totalPosts,
                    'publication_points' => $publicationPoints,
                    'total_score'        => $complianceScore + $publicationPoints,
                    'predicate'          => $predicate,
                ];
            })
            ->sortByDesc('compliance_score')
            ->values();

        return [
            'opds'                  => $opds,
            'listOpd'               => $listOpd,
            'listCategory'          => $listCategory,
            'categories'            => $categories,
            'totalActiveIndicators' => $totalActiveIndicators,
            'selectedYear'          => $yearFilter,
            'selectedOpd'           => $opdFilter,
            'selectedCategory'      => $categoryFilter,
            'printedAt'             => now()->translatedFormat('d F Y H:i'),
        ];
    }
}