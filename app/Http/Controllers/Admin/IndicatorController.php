<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Indicator;
use Illuminate\Http\Request;

class IndicatorController extends Controller
{
    public function store(Request $request, Category$category)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight'      => 'required|numeric|min:0.5|max:100',
        ]);

        // Hitung total bobot seluruh indikator secara global di database
        $globalWeight = Indicator::sum('weight');$newTotal = $globalWeight +$request->weight;

        if ($newTotal > 100) {
            $sisa = 100 -$globalWeight;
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

    public function update(Request $request, Category $category, Indicator$indicator)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight'      => 'required|numeric|min:0.5|max:100',
        ]);

        // Hitung total bobot seluruh indikator KECUALI indikator yang sedang diedit ini
        $otherGlobalWeight = Indicator::where('id', '!=', $indicator->id)->sum('weight');$newTotal = $otherGlobalWeight +$request->weight;

        if ($newTotal > 100) {
            $maksimalBoleh = 100 -$otherGlobalWeight;
            return back()->withErrors([
                'weight' => "Total bobot seluruh indikator melebihi 100%! Poin maksimal yang bisa diberikan untuk indikator ini adalah {$maksimalBoleh} poin.",
            ])->withInput();
        }

        $indicator->update([
            'name'        => $request->name,
            'description' => $request->description,
            'weight'      => $request->weight,
        ]);

        return back()->with('success', "Indikator '{$indicator->name}' berhasil diperbarui menjadi {$request->weight} poin.");
    }

    public function destroy(Category $category, Indicator$indicator)
    {
        $nama =$indicator->name;
        $indicator->delete();
        return back()->with('success', "Indikator '{$nama}' berhasil dihapus.");
    }
}