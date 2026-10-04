<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kategori & Bobot - SIMONEVKOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #sidebar {
            transition: transform 0.25s cubic-bezier(.4,0,.2,1);
        }
        @media (min-width: 1024px) {
            #sidebar {
                position: relative !important;
                transform: none !important;
            }
            #sidebar-overlay { display: none !important; }
            #hamburger-btn { display: none !important; }
        }
        @media (max-width: 1023px) {
            #sidebar {
                position: fixed;
                top: 0; left: 0;
                z-index: 40;
                transform: translateX(-100%);
            }
            #sidebar.open {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

{{-- OVERLAY (mobile only) --}}
<div id="sidebar-overlay"
     class="hidden fixed inset-0 bg-black/50 z-30 lg:hidden"
     onclick="closeSidebar()"></div>

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="w-64 bg-slate-800 text-white flex flex-col shrink-0 h-screen overflow-y-auto">
        <div class="px-6 py-5 border-b border-slate-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-pemda.png') }}" alt="Logo" class="w-9 h-9 rounded-full bg-white object-contain shrink-0">
                    <span class="text-lg font-bold tracking-wide">SIMONEVKOM</span>
                </div>
                <button onclick="closeSidebar()"
                        class="lg:hidden p-1 rounded hover:bg-slate-700 transition-colors"
                        aria-label="Tutup menu">
                </button>
            </div>
        </div>

        <nav class="flex-1 py-4">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.verifikasi.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.verifikasi.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Verifikasi Berkas
            </a>

            <a href="{{ route('admin.reports.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.reports.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Laporan & Rekap
            </a>

            <a href="{{ route('admin.opds.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.opds.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Kelola OPD
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                Kategori & Bobot
            </a>

            <a href="{{ route('admin.announcements.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.announcements.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                Pengumuman
            </a>

            <a href="{{ route('admin.news.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.news.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
                Kelola Berita
            </a>
        </nav>

        <div class="px-6 py-4 border-t border-slate-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="flex items-center gap-3 w-full text-slate-300 hover:text-white transition-colors">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    LogOut
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 flex flex-col overflow-y-auto min-w-0">

        {{-- TOP BAR --}}
        <header class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex items-center justify-between shrink-0 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button id="hamburger-btn"
                        onclick="openSidebar()"
                        class="lg:hidden p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                        aria-label="Buka menu">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg md:text-xl font-bold text-gray-800">Kategori & Bobot</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:block font-semibold text-gray-700">Admin</span>
                <div class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
        </header>

        <div class="p-4 md:p-8 space-y-6">

            <div class="flex items-center justify-between gap-4">
                <p class="text-sm text-gray-500 hidden sm:block">Atur kategori, tenggat, dan pembagian bobot indikator (maksimal 100%).</p>
                <button onclick="document.getElementById('modalTambahKategori').classList.remove('hidden')"
                        class="shrink-0 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    + Tambah Kategori
                </button>
            </div>

            @if(session('success'))
                <div class="p-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="p-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg">{{ $errors->first() }}</div>
            @endif

            @forelse($categories as $category)
                @php $totalWeight = $category->indicators->sum('weight'); @endphp
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="px-4 md:px-6 py-4 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-gray-800">{{ $category->name }}</h3>
                                <span class="text-xs font-medium px-2 py-0.5 rounded {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 mt-0.5">{{ $category->description ?? 'Tidak ada deskripsi.' }}</p>
                            <p class="text-xs text-gray-400 mt-1">Tenggat: <span class="font-medium text-gray-600">{{ \Carbon\Carbon::parse($category->deadline)->format('d M Y, H:i') }}</span></p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0 flex-wrap">
                            <span class="text-xs font-semibold px-3 py-1 rounded-full {{ $totalWeight == 100 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                Total Bobot: {{ $totalWeight }}% / 100%
                            </span>
                            <button onclick="openModalTambahIndikator('{{ $category->id }}', '{{ $category->name }}', '{{ 100 - $totalWeight }}')"
                                    class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                + Indikator
                            </button>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini beserta seluruh indikatornya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Hapus</button>
                            </form>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wide">
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold">No</th>
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Nama Indikator</th>
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold hidden md:table-cell">Deskripsi / Ketentuan</th>
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Bobot</th>
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($category->indicators as $idx => $indicator)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 md:px-6 py-3 text-gray-500">{{ $idx + 1 }}</td>
                                        <td class="px-4 md:px-6 py-3 font-medium text-gray-800">{{ $indicator->name }}</td>
                                        <td class="px-4 md:px-6 py-3 text-gray-500 hidden md:table-cell">{{ $indicator->description ?? '-' }}</td>
                                        <td class="px-4 md:px-6 py-3 font-semibold text-blue-600">{{ $indicator->weight }}%</td>
                                        <td class="px-4 md:px-6 py-3">
                                            <form action="{{ route('admin.categories.indicators.destroy', [$category->id, $indicator->id]) }}" method="POST" onsubmit="return confirm('Hapus indikator ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-6 text-center text-gray-400">Belum ada indikator. Klik <strong>+ Indikator</strong> untuk menambahkan poin penilaian.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-10 text-center text-gray-400 text-sm">
                    Belum ada kategori penilaian. Klik <strong>+ Tambah Kategori</strong> untuk membuat penilaian baru.
                </div>
            @endforelse

        </div>
    </main>
</div>

{{-- MODAL TAMBAH KATEGORI --}}
<div id="modalTambahKategori" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
        <h3 class="font-bold text-gray-800 mb-4">Tambah Kategori Penilaian</h3>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" placeholder="Misal: Kepatuhan Standar Website" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Ringkas</label>
                <textarea name="description" rows="2" placeholder="Penjelasan umum kategori..."
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bobot Keseluruhan (%)</label>
                    <input type="number" name="weight" value="100" min="0" max="100" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penilaian Aktif?</label>
                    <select name="is_scored"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="1">Ya (Dinilai)</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tenggat Waktu (Deadline)</label>
                <input type="datetime-local" name="deadline" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalTambahKategori').classList.add('hidden')"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Batal</button>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH INDIKATOR --}}
<div id="modalTambahIndikator" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
        <h3 class="font-bold text-gray-800 mb-1">Tambah Indikator Penilaian</h3>
        <p id="labelCategoryModal" class="text-sm text-gray-500 mb-4"></p>
        <form id="formIndikator" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Indikator</label>
                <input type="text" name="name" placeholder="Misal: Ketersediaan Daftar Informasi Publik (DIP)" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi / Format Bukti</label>
                <textarea name="description" rows="2" placeholder="Misal: Lampirkan link SK atau PDF dokumen DIP..."
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="text-sm font-medium text-gray-700">Bobot Poin (%)</label>
                    <span id="sisaBobotText" class="text-xs text-blue-600 font-semibold"></span>
                </div>
                <input type="number" name="weight" id="inputBobot" placeholder="Misal: 30" min="1" max="100" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalTambahIndikator').classList.add('hidden')"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Batal</button>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Simpan Indikator</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebar-overlay').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebar-overlay').classList.add('hidden');
        document.body.style.overflow = '';
    }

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