<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('indicators')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = Category::create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'weight'      => 0.00,
            'is_scored'   => true,
            'deadline'    => now()->addMonths(2),
            'is_active'   => true,
        ]);

        // Notifikasi ke seluruh OPD bahwa ada kategori instrumen baru
        $opdUsers = User::where('role', 'opd')->get();
        foreach ($opdUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title'   => 'Kategori Instrumen Baru: ' . $category->name,
                'message' => 'Kategori penilaian baru telah ditambahkan. Silakan tinjau berkas indikator yang dibutuhkan.',
                'url'     => route('opd.dashboard'),
                'is_read' => false,
            ]);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$category->name}' berhasil dibuat.");
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$category->name}' berhasil diperbarui.");
    }

    public function destroy(Category $category)
    {
        $nama = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$nama}' beserta indikatornya berhasil dihapus.");
    }
}