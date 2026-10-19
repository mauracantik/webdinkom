<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OpdController extends Controller
{
    /**
     * Menampilkan daftar seluruh OPD (bisa difilter kategori)
     */
    public function index(Request $request)
    {
        $query = Opd::with('user');

        if ($request->filled('kategori') && $request->kategori !== 'Semua OPD') {
            $query->where('kategori', $request->kategori);
        }

        $opds = $query->orderBy('nama_opd', 'asc')->get();

        return view('admin.opds.index', compact('opds'));
    }

    /**
     * Simpan OPD Baru + Buat Akun Login Otomatis
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_opd' => 'required|string|max:30|unique:opds,kode_opd',
            'nama_opd' => 'required|string|max:255',
            'kategori' => 'required|string|max:50',
            'website'  => 'nullable|url|max:255',
            'medsos'   => 'nullable|url|max:255',
            'kontak'   => 'nullable|string|max:50',
            'email'    => 'nullable|email|max:100',
        ], [
            'kode_opd.unique' => 'Kode OPD sudah terdaftar.',
            'website.url'     => 'Format URL Website tidak valid (harus diawali https://).',
            'medsos.url'      => 'Format URL Medsos tidak valid.',
        ]);

        $kode = Str::upper($validated['kode_opd']);

        // 1. Simpan Data Profil OPD
        $opd = Opd::create([
            'kode_opd' => $kode,
            'nama_opd' => $validated['nama_opd'],
            'kategori' => $validated['kategori'],
            'website'  => $validated['website'] ?? null,
            'medsos'   => $validated['medsos'] ?? null,
            'kontak'   => $validated['kontak'] ?? null,
            'email'    => $validated['email'] ?? null,
        ]);

        // 2. Generate Username & Password Otomatis
        $cleanKode = Str::lower(str_replace([' ', '-'], '_', $kode));
        $username = 'opd_' . $cleanKode;
        $plainPassword = $cleanKode . '123#';

        User::create([
            'name'           => 'Admin ' . $opd->nama_opd,
            'username'       => $username,
            'password'       => Hash::make($plainPassword),
            'plain_password' => $plainPassword,
            'role'           => 'opd',
            'opd_id'         => $opd->id,
        ]);

        return redirect()->route('admin.opds.index')->with('success', "OPD {$opd->nama_opd} berhasil ditambahkan! Username: {$username}");
    }

    /**
     * Update Data OPD
     */
    public function update(Request $request, Opd $opd)
    {
        $validated = $request->validate([
            'nama_opd' => 'required|string|max:255',
            'kategori' => 'required|string|max:50',
            'website'  => 'nullable|url|max:255',
            'medsos'   => 'nullable|url|max:255',
            'kontak'   => 'nullable|string|max:50',
            'email'    => 'nullable|email|max:100',
        ]);

        $opd->update($validated);

        // Update nama user jika nama OPD diubah
        if ($opd->user) {
            $opd->user->update([
                'name' => 'Admin ' . $opd->nama_opd
            ]);
        }

        return redirect()->route('admin.opds.index')->with('success', "Data OPD {$opd->nama_opd} berhasil diperbarui.");
    }

    /**
     * Hapus OPD dan data terkait
     */
    public function destroy(Opd $opd)
    {
        $nama = $opd->nama_opd;
        $opd->delete();

        return redirect()->route('admin.opds.index')->with('success', "Data OPD {$nama} berhasil dihapus.");
    }
}