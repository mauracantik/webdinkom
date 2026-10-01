<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kelola OPD - SIMONEVKOM</title>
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
            <h1 class="text-xl font-bold text-gray-800">Kelola OPD</h1>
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

            {{-- BANNER --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-5">
                    <div class="w-14 h-14 rounded-xl bg-slate-800 text-white flex items-center justify-center shrink-0">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Kelola Data OPD</h2>
                        <p class="text-sm text-gray-500">Tambah, ubah, atau hapus data OPD di Kabupaten Banyumas.</p>
                    </div>
                </div>
                <button type="button" onclick="openModal('Tambah OPD')"
                        class="shrink-0 inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah OPD
                </button>
            </div>

            {{-- SEARCH & FILTER --}}
            <div class="flex flex-col sm:flex-row gap-3 justify-between">
                <div class="relative sm:w-96">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input id="searchOpd" type="text" placeholder="Cari nama OPD..." class="w-full pl-10 pr-3 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <select class="sm:w-52 px-3 py-2.5 bg-white border border-gray-200 rounded-lg text-sm text-gray-600 focus:ring-2 focus:ring-blue-500 outline-none">
                    <option>Semua OPD</option>
                    <option>Dinas</option>
                    <option>Badan</option>
                    <option>Kecamatan</option>
                </select>
            </div>

            {{-- TABEL --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wide">
                                <th class="px-6 py-3 text-left font-semibold">No</th>
                                <th class="px-6 py-3 text-left font-semibold">Nama OPD</th>
                                <th class="px-6 py-3 text-left font-semibold">Website</th>
                                <th class="px-6 py-3 text-left font-semibold">Kontak</th>
                                <th class="px-6 py-3 text-left font-semibold">Email</th>
                                <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="opdBody" class="divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-3 text-gray-500">1</td>
                                <td class="px-6 py-3 font-medium text-gray-800 opd-name">Dinas Kominfo</td>
                                <td class="px-6 py-3"><a href="https://dinkominfo.banyumaskab.go.id/" target="_blank" class="text-blue-600 hover:underline">https://dinkominfo.banyumaskab.go.id/</a></td>
                                <td class="px-6 py-3 text-gray-700">0812131535987</td>
                                <td class="px-6 py-3 text-gray-500">dinkominfo@banyumaskab.go.id</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" onclick="openModal('Ubah OPD')" title="Ubah" class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.83a4 4 0 01-1.414.943L6 18l1.227-4.414A4 4 0 018 13z"/></svg></button>
                                        <button type="button" title="Hapus" class="p-2 rounded-lg text-red-500 hover:bg-red-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-3 text-gray-500">2</td>
                                <td class="px-6 py-3 font-medium text-gray-800 opd-name">Dinas Pendidikan</td>
                                <td class="px-6 py-3"><a href="https://dindik.banyumaskab.go.id/" target="_blank" class="text-blue-600 hover:underline">https://dindik.banyumaskab.go.id/</a></td>
                                <td class="px-6 py-3 text-gray-700">0812131535987</td>
                                <td class="px-6 py-3 text-gray-500">dindik@banyumaskab.go.id</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" onclick="openModal('Ubah OPD')" title="Ubah" class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.83a4 4 0 01-1.414.943L6 18l1.227-4.414A4 4 0 018 13z"/></svg></button>
                                        <button type="button" title="Hapus" class="p-2 rounded-lg text-red-500 hover:bg-red-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-3 text-gray-500">3</td>
                                <td class="px-6 py-3 font-medium text-gray-800 opd-name">Dinas Kesehatan</td>
                                <td class="px-6 py-3"><a href="https://dinkes.banyumaskab.go.id/" target="_blank" class="text-blue-600 hover:underline">https://dinkes.banyumaskab.go.id/</a></td>
                                <td class="px-6 py-3 text-gray-700">0812131535987</td>
                                <td class="px-6 py-3 text-gray-500">dinkes@banyumaskab.go.id</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" onclick="openModal('Ubah OPD')" title="Ubah" class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.83a4 4 0 01-1.414.943L6 18l1.227-4.414A4 4 0 018 13z"/></svg></button>
                                        <button type="button" title="Hapus" class="p-2 rounded-lg text-red-500 hover:bg-red-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-3 text-gray-500">4</td>
                                <td class="px-6 py-3 font-medium text-gray-800 opd-name">Dinas PUPR</td>
                                <td class="px-6 py-3"><a href="https://dpu.banyumaskab.go.id/" target="_blank" class="text-blue-600 hover:underline">https://dpu.banyumaskab.go.id/</a></td>
                                <td class="px-6 py-3 text-gray-700">0812131535987</td>
                                <td class="px-6 py-3 text-gray-500">dpu@banyumaskab.go.id</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" onclick="openModal('Ubah OPD')" title="Ubah" class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.83a4 4 0 01-1.414.943L6 18l1.227-4.414A4 4 0 018 13z"/></svg></button>
                                        <button type="button" title="Hapus" class="p-2 rounded-lg text-red-500 hover:bg-red-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-3 text-gray-500">5</td>
                                <td class="px-6 py-3 font-medium text-gray-800 opd-name">Dinas Perhubungan</td>
                                <td class="px-6 py-3"><a href="https://dinhub.banyumaskab.go.id/" target="_blank" class="text-blue-600 hover:underline">https://dinhub.banyumaskab.go.id/</a></td>
                                <td class="px-6 py-3 text-gray-700">0812131535987</td>
                                <td class="px-6 py-3 text-gray-500">dinhub@banyumaskab.go.id</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" onclick="openModal('Ubah OPD')" title="Ubah" class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.83a4 4 0 01-1.414.943L6 18l1.227-4.414A4 4 0 018 13z"/></svg></button>
                                        <button type="button" title="Hapus" class="p-2 rounded-lg text-red-500 hover:bg-red-50 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-sm text-gray-500">Menampilkan 1-5 dari 30 data</p>
                    <div class="flex items-center gap-1.5">
                        <button class="w-8 h-8 rounded-lg bg-white border border-gray-200 text-gray-500 hover:bg-gray-50">‹</button>
                        <button class="w-8 h-8 rounded-lg text-sm font-medium bg-blue-600 text-white">1</button><button class="w-8 h-8 rounded-lg text-sm font-medium bg-white border border-gray-200 text-gray-600 hover:bg-gray-50">2</button><button class="w-8 h-8 rounded-lg text-sm font-medium bg-white border border-gray-200 text-gray-600 hover:bg-gray-50">3</button><button class="w-8 h-8 rounded-lg text-sm font-medium bg-white border border-gray-200 text-gray-600 hover:bg-gray-50">4</button><button class="w-8 h-8 rounded-lg text-sm font-medium bg-white border border-gray-200 text-gray-600 hover:bg-gray-50">5</button><button class="w-8 h-8 rounded-lg text-sm font-medium bg-white border border-gray-200 text-gray-600 hover:bg-gray-50">6</button>
                        <button class="w-8 h-8 rounded-lg bg-white border border-gray-200 text-gray-500 hover:bg-gray-50">›</button>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

{{-- MODAL TAMBAH / UBAH (belum terhubung ke backend) --}}
<div id="modalOpd" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
        <h3 id="modalTitle" class="font-bold text-gray-800 mb-4">Tambah OPD</h3>
        <form class="space-y-4" onsubmit="return false">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama OPD</label><input type="text" placeholder="Misal: Dinas Kominfo" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Website</label><input type="text" placeholder="https://..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Kontak</label><input type="text" placeholder="08xxxxxxxxxx" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" placeholder="opd@banyumaskab.go.id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(title) {
        document.getElementById('modalTitle').innerText = title;
        document.getElementById('modalOpd').classList.remove('hidden');
    }
    function closeModal() { document.getElementById('modalOpd').classList.add('hidden'); }

    // Pencarian sederhana di sisi klien (tampilan saja)
    document.getElementById('searchOpd').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#opdBody tr').forEach(tr => {
            tr.style.display = tr.querySelector('.opd-name').innerText.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
</body>
</html>