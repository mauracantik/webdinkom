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
     * Menampilkan daftar seluruh OPD beserta akun login (USN & Password)
     */
    public function index()
    {
        $opds = Opd::with('user')->orderBy('nama_opd', 'asc')->get();
        return view('admin.opds.index', compact('opds'));
    }

    /**
     * Tambah OPD baru beserta akun loginnya
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_opd' => 'required|string|max:30|unique:opds,kode_opd',
            'nama_opd' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6',
        ], [
            'kode_opd.unique' => 'Kode OPD sudah terdaftar.',
            'username.unique' => 'Username ini sudah digunakan.',
        ]);

        $opd = Opd::create([
            'kode_opd' => Str::upper($validated['kode_opd']),
            'nama_opd' => $validated['nama_opd'],
        ]);

        User::create([
            'name'           => 'Admin ' . $opd->nama_opd,
            'username'       => $validated['username'],
            'password'       => Hash::make($validated['password']),
            'plain_password' => $validated['password'], // Disimpan terenkripsi, bisa dibaca master admin
            'role'           => 'opd',
            'opd_id'         => $opd->id,
        ]);

        return redirect()->back()->with('success', "Data OPD {$opd->nama_opd} dan akun login berhasil dibuat.");
    }

    /**
     * Update data OPD atau reset password akun OPD
     */
    public function update(Request $request, Opd $opd)
    {
        $user = $opd->user;

        $validated = $request->validate([
            'nama_opd' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . ($user ? $user->id : 'NULL'),
            'password' => 'nullable|string|min:6', // Kosongkan jika password tidak diubah
        ]);

        $opd->update([
            'nama_opd' => $validated['nama_opd'],
        ]);

        if ($user) {
            $updateData = [
                'name'     => 'Admin ' . $opd->nama_opd,
                'username' => $validated['username'],
            ];

            if (!empty($validated['password'])) {
                $updateData['password'] = Hash::make($validated['password']);
                $updateData['plain_password'] = $validated['password'];
            }

            $user->update($updateData);
        }

        return redirect()->back()->with('success', "Data OPD dan kredensial berhasil diperbarui.");
    }

    /**
     * Hapus OPD beserta relasi akun & submission-nya
     */
    public function destroy(Opd $opd)
    {
        // User dan Submission akan otomatis terhapus sesuai cascadeOnDelete
        $opd->delete();

        return redirect()->back()->with('success', 'Data OPD berhasil dihapus.');
    }
}