<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Period;
use Illuminate\Http\Request;

class PeriodController extends Controller
{
    /**
     * Tambah periode tahun baru (misal: 2027).
     */
    public function store(Request $request)
    {
        $request->validate([
            'year'      => 'required|digits:4|integer|min:2020|max:2099|unique:periods,year',
            'name'      => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [
            'year.unique' => 'Periode untuk tahun tersebut sudah ada.',
            'year.digits' => 'Format tahun harus 4 digit angka (contoh: 2026).',
        ]);

        $setActive = $request->boolean('is_active');

        // Jika langsung diset aktif, matikan periode lainnya terlebih dahulu
        if ($setActive) {
            Period::query()->update(['is_active' => false]);
        }

        $period = Period::create([
            'year'      => $request->year,
            'name'      => $request->name,
            'is_active' => $setActive,
        ]);

        return back()->with('success', "Periode Tahun {$period->year} berhasil ditambahkan.");
    }

    /**
     * Aktifkan satu periode tertentu & otomatis nonaktifkan periode lainnya.
     */
    public function activate(Period $period)
    {
        Period::where('id', '!=', $period->id)->update(['is_active' => false]);
        $period->update(['is_active' => true]);

        return back()->with('success', "Periode Tahun {$period->year} sekarang AKTIF.");
    }

    /**
     * Nonaktifkan periode (misal saat masa penilaian tahun berjalan sudah ditutup).
     */
    public function deactivate(Period $period)
    {
        $period->update(['is_active' => false]);

        return back()->with('success', "Periode Tahun {$period->year} dinonaktifkan.");
    }

    /**
     * Hapus periode (hanya jika belum ada kategori di dalamnya agar data aman).
     */
    public function destroy(Period $period)
    {
        if ($period->is_active) {
            return back()->withErrors(['period' => 'Periode yang sedang aktif tidak dapat dihapus. Nonaktifkan terlebih dahulu.']);
        }

        if ($period->categories()->exists()) {
            return back()->withErrors(['period' => 'Periode tidak bisa dihapus karena masih memiliki data kategori & indikator.']);
        }

        $year = $period->year;
        $period->delete();

        return back()->with('success', "Periode Tahun {$year} berhasil dihapus.");
    }
    public function index()
    {
        $periods = Period::withCount('categories')
                        ->orderByDesc('year')
                        ->get();

        $activePeriod = $periods->firstWhere('is_active', true);

        return view('admin.periods.index', compact('periods', 'activePeriod'));
    }
}