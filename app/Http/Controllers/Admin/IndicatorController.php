<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Indicator;
use Illuminate\Http\Request;

class IndicatorController extends Controller
{
    public function store(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight' => 'required|numeric|min:1|max:100',
        ]);

        // Cek total bobot indikator yang sudah ada di kategori ini
        $currentWeight = $category->indicators()->sum('weight');
        $newTotal = $currentWeight + $request->weight;

        if ($newTotal > 100) {
            $sisa = 100 - $currentWeight;
            return back()->withErrors([
                'weight' => "Total bobot melebihi 100%! Sisa bobot untuk kategori ini tinggal {$sisa}%.",
            ])->withInput();
        }

        $category->indicators()->create([
            'name' => $request->name,
            'description' => $request->description,
            'weight' => $request->weight,
        ]);

        return back()->with('success', 'Indikator berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category, Indicator $indicator)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight' => 'required|numeric|min:1|max:100',
        ]);

        // Hitung total bobot selain indikator yang sedang diedit
        $otherWeight = $category->indicators()->where('id', '!=', $indicator->id)->sum('weight');
        $newTotal = $otherWeight + $request->weight;

        if ($newTotal > 100) {
            $sisa = 100 - $otherWeight;
            return back()->withErrors([
                'weight' => "Total bobot melebihi 100%! Maksimal bobot untuk indikator ini adalah {$sisa}%.",
            ])->withInput();
        }

        $indicator->update([
            'name' => $request->name,
            'description' => $request->description,
            'weight' => $request->weight,
        ]);

        return back()->with('success', 'Indikator berhasil diperbarui.');
    }

    public function destroy(Category $category, Indicator $indicator)
    {
        $indicator->delete();
        return back()->with('success', 'Indikator berhasil dihapus.');
    }
}