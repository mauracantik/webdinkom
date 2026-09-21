<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman Dinkominfo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-6">
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Pengumuman & Arahan OPD</h1>
                <p class="text-sm text-slate-500">Buat informasi baru atau tarik pengumuman yang dibatalkan.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke Dashboard</a>
        </div>

        <!-- Alert Notifikasi -->
        @if(session('success'))
            <div class="p-3 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3 bg-rose-100 border border-rose-300 text-rose-800 rounded-lg text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card Form Tambah Pengumuman -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-800 mb-4">Buat Pengumuman Baru</h2>
            <form action="{{ route('admin.announcements.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Judul Pengumuman</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Perpanjangan Tenggat Waktu Pengumpulan Berkas Domain" required class="w-full text-sm p-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tenggat Waktu Tambahan (Opsional)</label>
                        <input type="date" name="deadline" value="{{ old('deadline') }}" class="w-full text-sm p-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Isi Pesan / Instruksi</label>
                    <textarea name="content" rows="4" placeholder="Tuliskan arahan resmi untuk seluruh admin OPD..." required class="w-full text-sm p-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">{{ old('content') }}</textarea>
                </div>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-5 py-2.5 rounded-lg transition">
                    + Terbitkan ke Semua OPD
                </button>
            </form>
        </div>

        <!-- Tabel Riwayat Pengumuman -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-semibold text-slate-700 text-sm">Daftar Pengumuman Terbit</h3>
            </div>

            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-100 text-slate-700 uppercase text-xs font-semibold">
                    <tr>
                        <th class="p-4 border-b">Judul & Isi</th>
                        <th class="p-4 border-b">Tenggat</th>
                        <th class="p-4 border-b">Status</th>
                        <th class="p-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($announcements as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="p-4 max-w-md">
                                <p class="font-semibold text-slate-800">{{ $item->title }}</p>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $item->content }}</p>
                                <span class="text-[11px] text-slate-400 block mt-1">Dibuat: {{ $item->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="p-4 text-xs text-slate-600">
                                {{ $item->deadline ? \Carbon\Carbon::parse($item->deadline)->format('d M Y') : '-' }}
                            </td>
                            <td class="p-4">
                                @if($item->status === 'published')
                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">
                                        Aktif (Muncul di OPD)
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 bg-rose-100 text-rose-700 text-xs font-semibold rounded-full">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Form Toggle Cancel / Publish -->
                                    <form action="{{ route('admin.announcements.toggle-cancel', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        @if($item->status === 'published')
                                            <button type="submit" class="text-xs bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded transition">
                                                Batalkan Pengumuman
                                            </button>
                                        @else
                                            <button type="submit" class="text-xs bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded transition">
                                                Terbitkan Kembali
                                            </button>
                                        @endif
                                    </form>

                                    <!-- Form Hapus Permanen -->
                                    <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus permanen pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs bg-slate-200 hover:bg-rose-600 hover:text-white text-slate-700 px-3 py-1.5 rounded transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-slate-400">Belum ada pengumuman yang diterbitkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-100">
                {{ $announcements->links() }}
            </div>
        </div>
    </div>
</body>
</html>