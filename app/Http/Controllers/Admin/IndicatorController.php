<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Indicator;
use Illuminate\Http\Request;

class IndicatorController extends Controller
{
    /**
     * Menyimpan indikator baru ke dalam kategori tertentu.
     */
    public function store(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight'      => 'required|numeric|min:0.5|max:100',
        ]);

        // Hitung total akumulasi bobot seluruh indikator secara global di database
        $globalWeight = (float) Indicator::sum('weight');
        $newTotal = $globalWeight + (float) $request->weight;

        if ($newTotal > 100) {
            $sisa = max(0, 100 - $globalWeight);
            return back()->withErrors([
                'weight' => "Total bobot seluruh indikator melebihi 100%! Kuota sisa poin yang tersedia tinggal {$sisa} poin.",
            ])->withInput();
        }

        $category->indicators()->create([
            'name'        => $request->name,
            'description' => $request->description,
            'weight'      => $request->weight,
        ]);

        return back()->with('success', "Indikator '{$request->name}' ({$request->weight} poin) berhasil ditambahkan.");
    }

    /**
     * Memperbarui indikator (nama, deskripsi, dan bobot poin).
     */
    public function update(Request $request, Category $category, Indicator $indicator)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight'      => 'required|numeric|min:0.5|max:100',
        ]);

        $newWeight = (float) $request->weight;
        $oldWeight = (float) $indicator->weight;

        // Hitung total bobot seluruh indikator KECUALI indikator yang sedang diedit ini
        $otherGlobalWeight = (float) Indicator::where('id', '!=', $indicator->id)->sum('weight');
        $newTotal = $otherGlobalWeight + $newWeight;

        // Validasi batas 100 hanya dicek jika user MENAIKKAN bobot.
        // Jika menurunkan bobot atau mengubah nama saja, proses langsung diizinkan agar tidak terkunci (deadlock).
        if ($newWeight > $oldWeight && $newTotal > 100) {
            $maksimalBoleh = max(0, 100 - $otherGlobalWeight);
            return back()->withErrors([
                'weight' => "Total bobot melebihi 100%! Kuota penambahan tidak mencukupi (maksimal poin yang dapat diberikan adalah {$maksimalBoleh} poin).",
            ])->withInput();
        }

        $indicator->update([
            'name'        => $request->name,
            'description' => $request->description,
            'weight'      => $newWeight,
        ]);

        return back()->with('success', "Indikator '{$indicator->name}' berhasil diperbarui menjadi {$newWeight} poin.");
    }

    /**
     * Menghapus indikator penilaian.
     */
    public function destroy(Category $category, Indicator $indicator)
    {
        $nama = $indicator->name;
        $indicator->delete();

        return back()->with('success', "Indikator '{$nama}' berhasil dihapus.");
    }
}