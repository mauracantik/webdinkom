<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Laporan Kepatuhan & Evaluasi - SIMONEVKOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-slate-800 text-white flex flex-col shrink-0 h-screen sticky top-0 overflow-y-auto">
        <div class="px-6 py-5 border-b border-slate-700">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-slate-800" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                    </svg>
                </div>
                <span class="text-lg font-bold tracking-wide">SIMONEVKOM</span>
            </div>
        </div>

        <nav class="flex-1 py-4">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            {{-- Verifikasi Berkas --}}
            <a href="{{ route('admin.verifikasi.index') }}"
            class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.verifikasi.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Verifikasi Berkas
            </a>

            {{-- Laporan & Rekap --}}
            <a href="{{ route('admin.reports.index') }}"
            class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.reports.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Laporan & Rekap
            </a>

            {{-- Kelola OPD --}}
            <a href="{{ route('admin.opds.index') }}"
            class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.opds.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Kelola OPD
            </a>

            {{-- Kategori & Bobot --}}
            <a href="{{ route('admin.categories.index') }}"
            class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                Kategori & Bobot
            </a>

            {{-- Pengumuman --}}
            <a href="{{ route('admin.announcements.index') }}"
            class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.announcements.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                Pengumuman
            </a>

            {{-- Kelola Berita --}}
            <a href="{{ route('admin.news.index') }}"
            class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.news.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    LogOut
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 flex flex-col overflow-y-auto">

        {{-- TOP BAR --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between shrink-0">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Laporan Rekap Kepatuhan OPD</h1>
                <p class="text-sm text-gray-500">Monitoring dan cetak rekap kepatuhan serta evaluasi publikasi dinas.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="font-semibold text-gray-700">Admin</span>
                <div class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
        </header>

        <div class="p-8 space-y-6">

            {{-- Form Filter --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4">Filter Laporan</h3>
                <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    {{-- Filter Tahun --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun Penilaian</label>
                        <select name="tahun" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            @foreach([2024, 2025, 2026, 2027] as $thn)
                                <option value="{{ $thn }}" {{ $selectedYear == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter OPD --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pilih OPD</label>
                        <select name="opd_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            <option value="">-- Semua OPD --</option>
                            @foreach($listOpd as $o)
                                <option value="{{ $o->id }}" {{ $selectedOpd == $o->id ? 'selected' : '' }}>{{ $o->nama_opd }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Kategori --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pilih Kategori</label>
                        <select name="category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($listCategory as $c)
                                <option value="{{ $c->id }}" {{ $selectedCategory == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Terapkan --}}
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                            Terapkan
                        </button>
                        <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- Tabel Hasil Filter & Aksi Ekspor --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="text-xs bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full font-semibold">Tahun: {{ $selectedYear }}</span>
                        <span class="text-xs bg-gray-100 text-gray-700 px-2.5 py-1 rounded-full font-semibold">Ditemukan: {{ count($opds) }} OPD</span>
                    </div>

                    {{-- Tombol Ekspor (Membawa Query String Filter yang Sama) --}}
                    <div class="flex gap-2">
                        <a href="{{ route('admin.reports.print-pdf', request()->query()) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            Cetak PDF
                        </a>
                        <a href="{{ route('admin.reports.export-excel', request()->query()) }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Ekspor Excel
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wide">
                                <th class="px-6 py-3 text-left font-semibold">No</th>
                                <th class="px-6 py-3 text-left font-semibold">Kode</th>
                                <th class="px-6 py-3 text-left font-semibold">Nama OPD</th>
                                <th class="px-6 py-3 text-left font-semibold">Skor Kepatuhan</th>
                                <th class="px-6 py-3 text-left font-semibold">Total Post</th>
                                <th class="px-6 py-3 text-left font-semibold">Skor Akhir</th>
                                <th class="px-6 py-3 text-left font-semibold">Predikat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($opds as $idx => $row)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-3 text-gray-500">{{ $idx + 1 }}</td>
                                    <td class="px-6 py-3 font-mono text-gray-500">{{ $row->kode_opd }}</td>
                                    <td class="px-6 py-3 font-medium text-gray-800">{{ $row->nama_opd }}</td>
                                    <td class="px-6 py-3 font-semibold text-blue-600">{{ $row->compliance_score }}%</td>
                                    <td class="px-6 py-3 text-gray-700">{{ $row->total_posts }}</td>
                                    <td class="px-6 py-3 font-semibold text-gray-700">{{ $row->total_score }}</td>
                                    <td class="px-6 py-3">
                                        <span class="px-2.5 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-medium">{{ $row->predicate }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-400">Tidak ada data OPD sesuai filter yang dipilih.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>
</body>
</html>