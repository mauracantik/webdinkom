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
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight'      => 'required|numeric|min:0|max:100',
            'is_scored'   => 'required|boolean',
            'deadline'    => 'required|date',
        ]);

        $category = Category::create($validated);

        // Kirim notifikasi ke seluruh akun OPD
        $opdUsers = User::where('role', 'opd')->get();
        foreach ($opdUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title'   => 'Kategori Penilaian Baru: ' . $category->name,
                'message' => 'Kategori baru telah ditambahkan dengan bobot ' . $category->weight . '%. Silakan periksa indikator dan kelengkapan bukti.',
                'url'     => route('opd.dashboard'),
                'is_read' => false,
            ]);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori penilaian berhasil ditambahkan dan dinotifikasikan ke seluruh OPD.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight'      => 'required|numeric|min:0|max:100',
            'is_scored'   => 'required|boolean',
            'deadline'    => 'required|date',
            'is_active'   => 'required|boolean',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori penilaian berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}