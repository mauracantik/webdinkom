<?php

namespace App\Http\Controllers\Opd;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    /**
     * Simpan baru atau update link berkas yang dikirim OPD
     */
    public function storeOrUpdate(Request $request, Category $category)
    {
        $opd = Auth::user()->opd;

        if (!$opd) {
            return redirect()->back()->with('error', 'Akun ini tidak terikat dengan data OPD.');
        }

        // Cek apakah kategori masih aktif
        if (!$category->is_active) {
            return redirect()->back()->with('error', 'Kategori penilaian ini sudah ditutup atau tidak aktif.');
        }

        // Validasi input link URL
        $validated = $request->validate([
            'link_url' => [
                'required',
                'url',
                'starts_with:https://',
            ],
            'notes_opd' => 'nullable|string|max:500',
        ], [
            'link_url.required'    => 'Link berkas wajib diisi.',
            'link_url.url'         => 'Format tautan tidak valid. Pastikan menyertakan https://',
            'link_url.starts_with' => 'Tautan harus menggunakan protokol aman (https://)',
            'notes_opd.max'        => 'Catatan maksimal 500 karakter.',
        ]);

        // Simpan atau update berkas jika sebelumnya pernah submit / minta revisi
        Submission::updateOrCreate(
            [
                'opd_id'      => $opd->id,
                'category_id' => $category->id,
            ],
            [
                'link_url'         => $validated['link_url'],
                'notes_opd'        => $validated['notes_opd'],
                'status'           => 'pending', // Reset ke status review setiap kali OPD kirim/update link
                'rejection_reason' => null,     // Hapus catatan reject sebelumnya
                'verified_by'      => null,
                'verified_at'      => null,
            ]
        );

        return redirect()->back()->with('success', "Berkas untuk '{$category->name}' berhasil dikirimkan dan menunggu verifikasi.");
    }
}