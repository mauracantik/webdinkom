<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    /**
     * Menampilkan daftar seluruh submission dari OPD.
     * Mendukung pencarian dan filter berdasarkan status / kategori.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $categoryId = $request->query('category_id');

        $submissions = Submission::with(['opd', 'category', 'verifier'])
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::where('is_active', true)->get();

        return view('admin.verifikasi', compact('submissions', 'categories', 'status', 'categoryId'));
    }

    /**
     * Menyetujui (Approve) berkas submission OPD.
     */
    public function approve(Submission $submission)
    {
        $submission->update([
            'status'           => 'approved',
            'verified_by'      => Auth::id(),
            'rejection_reason' => null, // Bersihkan alasan penolakan jika sebelumnya pernah ditolak
            'verified_at'      => now(),
        ]);

        return redirect()->back()->with('success', "Berkas milik {$submission->opd->nama_opd} pada kategori '{$submission->category->name}' berhasil disetujui.");
    }

    /**
     * Menolak (Reject) berkas submission OPD dan mengirimkan alasan penolakan.
     */
    public function reject(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:5|max:1000',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi agar OPD dapat memperbaikinya.',
            'rejection_reason.min'      => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $submission->update([
            'status'           => 'rejected',
            'verified_by'      => Auth::id(),
            'rejection_reason' => $validated['rejection_reason'],
            'verified_at'      => now(),
        ]);

        return redirect()->back()->with('warning', "Berkas milik {$submission->opd->nama_opd} ditolak. Alasan penolakan berhasil dikirimkan sebagai feedback.");
    }
}