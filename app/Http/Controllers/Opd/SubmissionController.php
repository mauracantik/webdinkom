<?php

namespace App\Http\Controllers\Opd;

use App\Http\Controllers\Controller;
use App\Models\Indicator;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function storeOrUpdate(Request $request, Indicator $indicator)
    {
        $opd = Auth::user()->opd;

        if (!$opd) {
            return redirect()->back()->with('error', 'Akun ini tidak terikat dengan data OPD.');
        }

        $validated = $request->validate([
            'link_url' => [
                'required',
                'url',
                'starts_with:https://',
            ],
            'notes_opd' => 'nullable|string|max:500',
        ], [
            'link_url.required'    => 'Link berkas bukti wajib diisi.',
            'link_url.url'         => 'Format tautan tidak valid. Pastikan menyertakan https://',
            'link_url.starts_with' => 'Tautan harus menggunakan protokol aman (https://)',
            'notes_opd.max'        => 'Catatan maksimal 500 karakter.',
        ]);

        Submission::updateOrCreate(
            [
                'opd_id'       => $opd->id,
                'indicator_id' => $indicator->id,
            ],
            [
                'category_id'      => $indicator->category_id,
                'link_url'         => $validated['link_url'],
                'notes_opd'        => $validated['notes_opd'],
                'status'           => 'pending',
                'rejection_reason' => null,
                'verified_by'      => null,
                'verified_at'      => null,
            ]
        );

        return redirect()->back()->with('success', "Bukti untuk indikator '{$indicator->name}' berhasil dikirim.");
    }
}