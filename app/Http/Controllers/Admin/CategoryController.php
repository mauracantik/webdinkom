<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Indicator;
use App\Models\Period;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $periods = Period::orderByDesc('year')->get();
        $activePeriod = Period::active();

        // Admin bisa memilih melihat kategori tahun tertentu lewat dropdown, default ke periode aktif
        $selectedPeriodId = $request->get('period_id', $activePeriod?->id ?? $periods->first()?->id);
        $selectedPeriod = Period::find($selectedPeriodId);

        $categories = Category::where('period_id', $selectedPeriodId)
            ->with('indicators')
            ->get();

        // Hitung total bobot KHUSUS untuk periode yang sedang dibuka
        $totalBobotSemua = (float) Indicator::whereHas('category', function ($q) use ($selectedPeriodId) {
            $q->where('period_id', $selectedPeriodId);
        })->sum('weight');

        return view('admin.categories.index', compact(
            'periods',
            'activePeriod',
            'selectedPeriod',
            'categories',
            'totalBobotSemua'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'period_id'   => 'required|exists:periods,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = Category::create([
            'period_id'   => $validated['period_id'],
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'weight'      => 0.00,
            'is_scored'   => true,
            'deadline'    => now()->addMonths(2),
            'is_active'   => true,
        ]);

        return redirect()->route('admin.categories.index', ['period_id' => $validated['period_id']])
            ->with('success', "Kategori '{$category->name}' berhasil ditambahkan.");
    }

    public function destroy(Category $category)
    {
        $periodId = $category->period_id;
        $nama = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index', ['period_id' => $periodId])
            ->with('success', "Kategori '{$nama}' berhasil dihapus.");
    }
}