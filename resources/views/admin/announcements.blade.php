<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kelola Pengumuman - SIMONEVKOM</title>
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
                {{-- Tombol X tutup sidebar, muncul hanya di mobile --}}
                <button onclick="closeSidebar()"
                        class="lg:hidden p-1 rounded hover:bg-slate-700 transition-colors"
                        aria-label="Tutup menu">
                </button>
            </div>
        </div>

        <nav class="flex-1 py-4">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            {{-- Verifikasi Berkas --}}
            <a href="{{ route('admin.verifikasi.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.verifikasi.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Verifikasi Berkas
            </a>

            {{-- Laporan & Rekap --}}
            <a href="{{ route('admin.reports.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.reports.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Laporan & Rekap
            </a>

            {{-- Kelola OPD --}}
            <a href="{{ route('admin.opds.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.opds.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Kelola OPD
            </a>

            {{-- Kategori & Bobot --}}
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                Kategori & Bobot
            </a>

            {{-- Pengumuman --}}
            <a href="{{ route('admin.announcements.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.announcements.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                Pengumuman
            </a>

            {{-- Kelola Berita --}}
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
                {{-- Hamburger: muncul hanya di mobile --}}
                <button id="hamburger-btn"
                        onclick="openSidebar()"
                        class="lg:hidden p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                        aria-label="Buka menu">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg md:text-xl font-bold text-gray-800">Pengumuman</h1>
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

        <div class="p-4 md:p-8 space-y-4 md:space-y-6">

            {{-- PAGE TITLE --}}
            <div>
                <h2 class="text-lg font-bold text-gray-800">Pengumuman & Arahan OPD</h2>
                <p class="text-sm text-gray-500 mt-0.5">Buat informasi baru atau tarik pengumuman yang dibatalkan.</p>
            </div>

            {{-- ALERT SUCCESS --}}
            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- ALERT ERROR --}}
            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM TAMBAH PENGUMUMAN --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

                {{-- Form Header --}}
                <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-4 md:px-6 py-4 flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-white">Buat Pengumuman Baru</h2>
                        <p class="text-blue-100 text-xs mt-0.5">Pengumuman akan langsung muncul di dashboard semua OPD</p>
                    </div>
                </div>

                {{-- Form Body --}}
                <form action="{{ route('admin.announcements.store') }}" method="POST" class="p-4 md:p-6 space-y-5">
                    @csrf

                    {{-- Judul --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-gray-700">
                            Judul Pengumuman
                            <span class="text-red-500 ml-0.5">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               placeholder="Contoh: Perpanjangan Tenggat Waktu Pengumpulan Berkas Domain"
                               required
                               class="w-full text-sm px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-blue-400 focus:ring-4 focus:ring-blue-50 outline-none transition-all placeholder-gray-400">
                    </div>

                    {{-- Tenggat --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-gray-700">
                            Tenggat Waktu
                            <span class="text-gray-400 font-normal ml-1">(Opsional)</span>
                        </label>
                        <div class="relative w-full sm:w-64">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <input type="date" name="deadline" value="{{ old('deadline') }}"
                                   class="w-full text-sm pl-10 pr-4 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-blue-400 focus:ring-4 focus:ring-blue-50 outline-none transition-all text-gray-700">
                        </div>
                        <p class="text-xs text-gray-400">Kosongkan jika tidak ada batas waktu</p>
                    </div>

                    {{-- Isi Pesan --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-gray-700">
                            Isi Pesan / Instruksi
                            <span class="text-red-500 ml-0.5">*</span>
                        </label>
                        <textarea name="content" rows="4"
                                  placeholder="Tuliskan arahan resmi untuk seluruh admin OPD..."
                                  required
                                  class="w-full text-sm px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-blue-400 focus:ring-4 focus:ring-blue-50 outline-none transition-all resize-none placeholder-gray-400">{{ old('content') }}</textarea>
                    </div>

                    {{-- Actions --}}
                    <div class="pt-1 flex flex-wrap items-center gap-3 border-t border-gray-100">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition-colors shadow-sm shadow-blue-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                            Terbitkan ke Semua OPD
                        </button>
                        <button type="reset"
                                class="text-sm text-gray-400 hover:text-gray-600 transition-colors">
                            Reset Form
                        </button>
                    </div>
                </form>
            </div>

            {{-- TABEL DAFTAR PENGUMUMAN --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-4 md:px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800">Daftar Pengumuman Terbit</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wide">
                                <th class="px-4 md:px-6 py-3 text-left font-semibold">Judul & Isi</th>
                                <th class="px-4 md:px-6 py-3 text-left font-semibold w-32 hidden sm:table-cell">Tenggat</th>
                                <th class="px-4 md:px-6 py-3 text-left font-semibold w-44 hidden md:table-cell">Status</th>
                                <th class="px-4 md:px-6 py-3 text-center font-semibold w-52">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($announcements as $item)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 md:px-6 py-4 max-w-xs md:max-w-md">
                                        <p class="font-semibold text-gray-800">{{ $item->title }}</p>
                                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $item->content }}</p>
                                        <span class="text-[11px] text-gray-400 block mt-1">
                                            Dibuat: {{ $item->created_at->format('d M Y, H:i') }}
                                        </span>
                                        {{-- Status badge tampil di mobile (kolom status hidden) --}}
                                        <span class="md:hidden mt-1.5 inline-flex items-center gap-1.5 px-2 py-0.5 text-xs font-semibold rounded-full
                                            {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $item->status === 'published' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                            {{ $item->status === 'published' ? 'Aktif' : 'Dibatalkan' }}
                                        </span>
                                    </td>
                                    <td class="px-4 md:px-6 py-4 text-xs text-gray-600 hidden sm:table-cell">
                                        {{ $item->deadline ? \Carbon\Carbon::parse($item->deadline)->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-4 md:px-6 py-4 hidden md:table-cell">
                                        @if($item->status === 'published')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif (Muncul di OPD)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-rose-100 text-rose-700 text-xs font-semibold rounded-full">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Dibatalkan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 md:px-6 py-4">
                                        <div class="flex items-center justify-center gap-2 flex-wrap">

                                            {{-- Toggle Cancel / Publish --}}
                                            <form action="{{ route('admin.announcements.toggle-cancel', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                @if($item->status === 'published')
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1 text-xs bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg transition-colors">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                        Batalkan
                                                    </button>
                                                @else
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1 text-xs bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg transition-colors">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                        Terbitkan Kembali
                                                    </button>
                                                @endif
                                            </form>

                                            {{-- Hapus Permanen --}}
                                            <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus permanen pengumuman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 text-xs bg-gray-100 hover:bg-red-600 hover:text-white text-gray-600 px-3 py-1.5 rounded-lg transition-colors">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                                        <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                        </svg>
                                        Belum ada pengumuman yang diterbitkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="px-4 md:px-6 py-4 border-t border-gray-100">
                    {{ $announcements->links() }}
                </div>
            </div>

        </div>
    </main>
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
</script>

</body>
</html>