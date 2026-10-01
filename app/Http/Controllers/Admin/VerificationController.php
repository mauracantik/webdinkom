<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\Submission;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    // 1. Halaman Ranking Kepatuhan OPD + Tombol Aksi
    public function index()
    {
        $opds = Opd::with([
            'submissions' => function ($q) {
                $q->where('status', 'approved')
                  ->whereNotNull('indicator_id')
                  ->with('indicator');
            }
        ])->get()
            ->map(function ($opd) {
                $score = $opd->submissions->sum(fn($sub) => (float) ($sub->indicator?->weight ?? 0));
                $score = round($score, 2);

                $statusLabel = match (true) {
                    $score >= 90 => ['text' => 'Sangat Baik', 'class' => 'bg-green-100 text-green-700'],
                    $score >= 75 => ['text' => 'Baik', 'class' => 'bg-blue-100 text-blue-700'],
                    $score >= 60 => ['text' => 'Cukup', 'class' => 'bg-yellow-100 text-yellow-700'],
                    default      => ['text' => 'Kurang', 'class' => 'bg-red-100 text-red-700'],
                };

                // Hitung berkas yang butuh review khusus OPD ini
                $pendingCount = Submission::where('opd_id', $opd->id)->where('status', 'pending')->count();

                return (object) [
                    'id'           => $opd->id,
                    'nama_opd'     => $opd->nama_opd,
                    'kode_opd'     => $opd->kode_opd ?? '-',
                    'score'        => $score,
                    'status'       => $statusLabel,
                    'pending_count'=> $pendingCount,
                ];
            })
            ->sortByDesc('score')
            ->values();

        return view('admin.verifikasi.index', compact('opds'));
    }

    // 2. Halaman Khusus Berkas Milik 1 OPD Saja
    public function showOpd(Opd $opd)
    {
        $submissions = Submission::with(['category', 'indicator'])
            ->where('opd_id', $opd->id)
            ->get();

        return view('admin.verifikasi.show', compact('opd', 'submissions'));
    }

    // 3. Aksi Approve / Reject
    public function updateStatus(Request $request, Submission $submission)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $submission->update([
            'status'           => $request->status,
            'rejection_reason' => $request->status === 'rejected' ? $request->rejection_reason : null,
            'verified_by'      => auth()->id(),
        ]);

        return back()->with('success', 'Status berkas berhasil diperbarui!');
    }
}