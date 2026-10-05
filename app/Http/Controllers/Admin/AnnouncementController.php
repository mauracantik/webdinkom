<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    /**
     * Menampilkan seluruh riwayat informasi / pengumuman.
     */
    public function index()
    {
        $announcements = Announcement::with('creator')
            ->latest()
            ->paginate(10);

        return view('admin.announcements', compact('announcements'));
    }

    /**
     * Form tambah informasi baru.
     */
    public function create()
    {
        return view('admin.announcements.create');
    }

    /**
     * Simpan pengumuman baru untuk seluruh OPD dan sebar notifikasi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'content'  => 'required|string',
            'deadline' => 'nullable|date',
        ], [
            'title.required'   => 'Judul informasi/pengumuman wajib diisi.',
            'content.required' => 'Isi pemberitahuan wajib diisi.',
        ]);

        $announcement = Announcement::create([
            'created_by' => Auth::id(),
            'title'      => $validated['title'],
            'content'    => $validated['content'],
            'deadline'   => $validated['deadline'] ?? null,
            'status'     => 'published',
        ]);

        // Kirim notifikasi ke semua akun dengan role 'opd'
        $opdUsers = User::where('role', 'opd')->get();
        foreach ($opdUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title'   => 'Pengumuman Baru: ' . $announcement->title,
                'message' => \Illuminate\Support\Str::limit(strip_tags($announcement->content), 120),
                'url'     => route('opd.dashboard'),
                'is_read' => false,
            ]);
        }

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Informasi baru berhasil diterbitkan dan dinotifikasikan ke seluruh OPD.');
    }

    /**
     * Form edit pengumuman.
     */
    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    /**
     * Update isi pengumuman atau tenggat.
     */
    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'content'  => 'required|string',
            'deadline' => 'nullable|date',
            'status'   => 'required|in:published,cancelled',
        ]);

        $announcement->update($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Informasi pengumuman berhasil diperbarui.');
    }

    /**
     * Fitur Khusus: Batalkan pengumuman secara mendadak (atau aktifkan kembali).
     * Saat status 'cancelled', pengumuman otomatis hilang dari dashboard OPD.
     */
    public function toggleCancel(Announcement $announcement)
    {
        $newStatus = ($announcement->status === 'published') ? 'cancelled' : 'published';
        
        $announcement->update([
            'status' => $newStatus,
        ]);

        $pesan = ($newStatus === 'cancelled') 
            ? "Pengumuman '{$announcement->title}' berhasil dibatalkan dan ditarik dari dashboard OPD." 
            : "Pengumuman '{$announcement->title}' berhasil diaktifkan kembali.";

        return redirect()->back()->with('success', $pesan);
    }

    /**
     * Hapus permanen pengumuman.
     */
    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus permanen.');
    }
}