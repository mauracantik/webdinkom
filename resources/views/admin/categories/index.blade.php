<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori & Indikator - SIMONEVKOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

    <header class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center shadow-sm">
        <div class="flex items-center gap-6">
            <span class="font-extrabold text-slate-900 tracking-tight text-lg">SIMONEVKOM</span>
            <nav class="hidden md:flex gap-4 text-sm font-medium text-slate-600">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <a href="{{ route('admin.verifikasi.index') }}" class="hover:text-blue-600">Verifikasi Berkas</a>
                <a href="{{ route('admin.opds.index') }}" class="hover:text-blue-600">Kelola OPD</a>
                <a href="{{ route('admin.categories.index') }}" class="text-blue-600 font-bold">Kategori & Bobot</a>
                <a href="{{ route('admin.announcements.index') }}" class="hover:text-blue-600">Pengumuman</a>
                <a href="{{ route('admin.news.index') }}" class="hover:text-blue-600">Kelola Berita</a>
            </nav>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-xs bg-red-50 text-red-600 hover:bg-red-100 font-semibold px-4 py-2 rounded-lg border border-red-200">
                Logout
            </button>
        </form>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Kategori & Indikator Penilaian</h1>
                <p class="text-xs text-slate-500 mt-1">Master Admin dapat mengatur kategori, tenggat, dan pembagian bobot indikator (maksimal 100%).</p>
            </div>
            <button onclick="document.getElementById('modalTambahKategori').classList.remove('hidden')" 
                    class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-lg shadow transition">
                + Tambah Kategori
            </button>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Card List Kategori -->
        <div class="space-y-6">
            @forelse($categories as $category)
                @php
                    $totalWeight = $category->indicators->sum('weight');
                @endphp
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-start gap-4 pb-4 border-b border-slate-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-lg font-bold text-slate-900">{{ $category->name }}</h2>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md {{ $category->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">{{ $category->description ?? 'Tidak ada deskripsi.' }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Tenggat Pengumpulan: <span class="font-medium text-slate-700">{{ \Carbon\Carbon::parse($category->deadline)->format('d M Y, H:i') }}</span></p>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="text-xs font-semibold px-3 py-1.5 rounded-full {{ $totalWeight == 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                Total Bobot: {{ $totalWeight }}% / 100%
                            </span>
                            <button onclick="openModalTambahIndikator('{{ $category->id }}', '{{ $category->name }}', '{{ 100 - $totalWeight }}')"
                                    class="bg-blue-50 text-blue-600 hover:bg-blue-100 text-xs font-semibold px-3 py-1.5 rounded-lg border border-blue-200">
                                + Indikator
                            </button>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini beserta seluruh indikatornya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-500 hover:text-rose-700 font-medium">Hapus</button>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Indikator di Bawah Kategori -->
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead class="text-slate-500 uppercase bg-slate-50/75 border-b border-slate-100 font-semibold">
                                <tr>
                                    <th class="px-4 py-2.5">No</th>
                                    <th class="px-4 py-2.5">Nama Indikator</th>
                                    <th class="px-4 py-2.5">Deskripsi / Ketentuan</th>
                                    <th class="px-4 py-2.5 text-center">Bobot Poin</th>
                                    <th class="px-4 py-2.5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($category->indicators as $idx => $indicator)
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="px-4 py-3">{{ $idx + 1 }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $indicator->name }}</td>
                                        <td class="px-4 py-3 text-slate-500">{{ $indicator->description ?? '-' }}</td>
                                        <td class="px-4 py-3 text-center font-bold text-blue-700">{{ $indicator->weight }}%</td>
                                        <td class="px-4 py-3 text-center">
                                            <form action="{{ route('admin.categories.indicators.destroy', [$category->id, $indicator->id]) }}" method="POST" onsubmit="return confirm('Hapus indikator ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-500 hover:text-rose-700 font-medium">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-5 text-center text-slate-400">Belum ada indikator. Klik tombol <strong>+ Indikator</strong> untuk menambahkan poin penilaian.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center text-slate-400 text-xs">
                    Belum ada kategori penilaian. Klik tombol <strong>+ Tambah Kategori</strong> di atas untuk membuat penilaian baru.
                </div>
            @endforelse
        </div>
    </main>

    <!-- Modal Form Tambah Kategori -->
    <div id="modalTambahKategori" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <h3 class="font-bold text-slate-900 text-sm mb-4">Tambah Kategori Penilaian</h3>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Kategori</label>
                    <input type="text" name="name" placeholder="Misal: Kepatuhan Standar Website" required class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Deskripsi Ringkas</label>
                    <textarea name="description" rows="2" placeholder="Penjelasan umum kategori..." class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Bobot Keseluruhan (%)</label>
                        <input type="number" name="weight" value="100" min="0" max="100" required class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Penilaian Aktif?</label>
                        <select name="is_scored" class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="1">Ya (Dinilai)</option>
                            <option value="0">Tidak</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tenggat Waktu (Deadline)</label>
                    <input type="datetime-local" name="deadline" required class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modalTambahKategori').classList.add('hidden')" class="px-4 py-2 border rounded-lg text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold shadow-sm">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Form Tambah Indikator -->
    <div id="modalTambahIndikator" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <h3 class="font-bold text-slate-900 text-sm mb-1">Tambah Indikator Penilaian</h3>
            <p id="labelCategoryModal" class="text-xs text-slate-500 mb-4 font-medium"></p>
            
            <form id="formIndikator" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Indikator</label>
                    <input type="text" name="name" placeholder="Misal: Ketersediaan Daftar Informasi Publik (DIP)" required class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Deskripsi / Format Bukti</label>
                    <textarea name="description" rows="2" placeholder="Misal: Lampirkan link SK atau PDF dokumen DIP..." class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                </div>
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="font-semibold text-slate-700">Bobot Poin (%)</label>
                        <span id="sisaBobotText" class="text-[11px] text-blue-600 font-bold"></span>
                    </div>
                    <input type="number" name="weight" id="inputBobot" placeholder="Misal: 30" min="1" max="100" required class="w-full p-2.5 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modalTambahIndikator').classList.add('hidden')" class="px-4 py-2 border rounded-lg text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold shadow-sm">Simpan Indikator</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModalTambahIndikator(categoryId, categoryName, sisaBobot) {
            document.getElementById('labelCategoryModal').innerText = 'Kategori: ' + categoryName;
            document.getElementById('sisaBobotText').innerText = 'Sisa kuota: ' + sisaBobot + '%';
            document.getElementById('inputBobot').max = sisaBobot;
            document.getElementById('formIndikator').action = '/admin/categories/' + categoryId + '/indicators';
            document.getElementById('modalTambahIndikator').classList.remove('hidden');
        }
    </script>
</body>
</html>