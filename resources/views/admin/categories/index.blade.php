<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kategori & Indikator - SIMONEVKOM</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #sidebar { transition: transform 0.25s cubic-bezier(.4,0,.2,1); }
        @media (min-width: 1024px) {
            #sidebar { position: relative !important; transform: none !important; }
            #sidebar-overlay { display: none !important; }
            #hamburger-btn { display: none !important; }
        }
        @media (max-width: 1023px) {
            #sidebar { position: fixed; top: 0; left: 0; z-index: 40; transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">

<div id="sidebar-overlay" class="hidden fixed inset-0 bg-black/50 z-30 lg:hidden" onclick="closeSidebar()"></div>

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="w-64 bg-slate-800 text-white flex flex-col shrink-0 h-screen overflow-y-auto">
        <div class="px-6 py-5 border-b border-slate-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-pemda.png') }}" alt="Logo" class="w-9 h-9 rounded-full bg-white object-contain shrink-0">
                    <span class="text-lg font-bold tracking-wide">SIMONEVKOM</span>
                </div>
                <button onclick="closeSidebar()" class="lg:hidden p-1 rounded hover:bg-slate-700 transition-colors">
                    <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <nav class="flex-1 py-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.verifikasi.index') }}" class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.verifikasi.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Verifikasi Berkas
            </a>
            <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.reports.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Laporan & Rekap
            </a>
            <a href="{{ route('admin.opds.index') }}" class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.opds.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Kelola OPD
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                Kategori & Bobot
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.announcements.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                Pengumuman
            </a>
            <a href="{{ route('admin.news.index') }}" class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.news.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                Kelola Berita
            </a>
        </nav>

        <div class="px-6 py-4 border-t border-slate-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full text-slate-300 hover:text-white transition-colors">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    LogOut
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 flex flex-col overflow-y-auto min-w-0">

        <header class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex items-center justify-between shrink-0 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button id="hamburger-btn" onclick="openSidebar()" class="lg:hidden p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg md:text-xl font-bold text-gray-800">Kategori & Indikator Penilaian</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:block font-semibold text-gray-700">Master Admin</span>
                <div class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
        </header>

        <div class="p-4 md:p-8 space-y-6">

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 font-bold">×</button>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm shadow-sm space-y-1">
                    <div class="font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Peringatan Validasi:
                    </div>
                    <ul class="list-disc list-inside text-xs pl-7 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- PANEL MANAJEMEN PERIODE TAHUN --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <form method="GET" action="{{ route('admin.categories.index') }}" class="flex items-center gap-2">
                        <label for="period_select" class="text-xs font-bold uppercase tracking-wider text-gray-500">Periode:</label>
                        <select id="period_select" name="period_id" onchange="this.form.submit()"
                                class="px-3.5 py-2 bg-slate-50 border border-gray-300 rounded-lg text-sm font-bold text-gray-800 focus:ring-2 focus:ring-blue-500 outline-none">
                            @forelse($periods as $p)
                                <option value="{{ $p->id }}" {{ $selectedPeriod?->id == $p->id ? 'selected' : '' }}>
                                    Tahun {{ $p->year }} — {{ $p->name }} {{ $p->is_active ? '(AKTIF)' : '' }}
                                </option>
                            @empty
                                <option value="">Belum ada periode</option>
                            @endforelse
                        </select>
                    </form>

                    @if($selectedPeriod)
                        @if($selectedPeriod->is_active)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 self-start sm:self-center">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Periode Aktif Berjalan
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-gray-200 text-gray-700 self-start sm:self-center">
                                Non-Aktif (Arsip / Draft)
                            </span>
                        @endif
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if($selectedPeriod)
                        @if(!$selectedPeriod->is_active)
                            <form method="POST" action="{{ route('admin.periods.activate', $selectedPeriod->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
                                    Aktifkan Tahun {{ $selectedPeriod->year }}
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.periods.deactivate', $selectedPeriod->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" onclick="return confirm('Nonaktifkan periode ini? OPD tidak akan melihat instrumen penilaian sampai ada periode yang diaktifkan kembali.');"
                                        class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
                                    Nonaktifkan Periode
                                </button>
                            </form>
                        @endif
                    @endif

                    <button type="button" onclick="openPeriodModal()"
                            class="inline-flex items-center gap-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah Periode Tahun
                    </button>
                </div>
            </div>

            {{-- HEADER & TAMBAH KATEGORI --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl bg-slate-800 text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-base md:text-lg font-bold text-gray-800">
                            Instrumen Penilaian {{ $selectedPeriod ? 'Tahun ' . $selectedPeriod->year : '' }}
                        </h2>
                        <p class="text-sm text-gray-500">Kelola indikator dan bobot poin. Nilai total akumulasi seluruh indikator maksimal 100 poin per periode.</p>
                    </div>
                </div>
                <button type="button" onclick="openCategoryModal()" {{ !$selectedPeriod ? 'disabled' : '' }}
                        class="shrink-0 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kategori
                </button>
            </div>

            {{-- WIDGET TOTAL AKUMULASI (100 POIN PER PERIODE) --}}
            <div class="p-4 md:p-5 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm {{ $totalBobotSemua == 100.0 ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' }}">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-base {{ $totalBobotSemua == 100.0 ? 'bg-emerald-200 text-emerald-900' : 'bg-amber-200 text-amber-900' }}">
                        Σ
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Akumulasi Seluruh Indikator {{ $selectedPeriod ? '(Tahun ' . $selectedPeriod->year . ')' : '' }}</h4>
                        <p class="text-xs {{ $totalBobotSemua == 100.0 ? 'text-emerald-700' : 'text-amber-800' }}">
                            Total saat ini: <strong class="text-sm font-mono">{{ number_format($totalBobotSemua, 1) }} / 100.0 Poin</strong>
                            @if($totalBobotSemua < 100.0)
                                <span class="font-medium text-amber-700">(Sisa kuota: {{ number_format(100.0 - $totalBobotSemua, 1) }} poin)</span>
                            @elseif($totalBobotSemua > 100.0)
                                <span class="font-medium text-red-600">(Kelebihan: {{ number_format($totalBobotSemua - 100.0, 1) }} poin)</span>
                            @endif
                        </p>
                    </div>
                </div>
                <span class="text-xs px-3 py-1.5 rounded-full font-bold tracking-wide {{ $totalBobotSemua == 100.0 ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white' }}">
                    {{ $totalBobotSemua == 100.0 ? 'PAS 100 POIN' : 'BELUM GENAP 100' }}
                </span>
            </div>

            {{-- LIST KATEGORI & INDIKATOR --}}
            <div class="space-y-4">
                @forelse($categories as $category)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

                        {{-- Header Kategori (klik untuk toggle) --}}
                        <div class="p-4 md:p-5 bg-slate-50 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-3 cursor-pointer select-none"
                             onclick="toggleCategory(this)">
                            <div class="flex items-start md:items-center gap-3">
                                <span class="px-2.5 py-1 text-xs font-bold rounded bg-slate-800 text-white font-mono shrink-0">
                                    {{ $category->indicators->count() }} Indikator
                                </span>
                                <div>
                                    <h3 class="text-base font-bold text-gray-800">{{ $category->name }}</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $category->description ?? 'Tidak ada deskripsi' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 self-end md:self-center">
                                <span class="text-xs bg-slate-200 text-slate-700 px-2.5 py-1 rounded font-semibold font-mono">
                                    Subtotal: {{ number_format($category->indicators->sum('weight'), 1) }} Poin
                                </span>
                                <button type="button"
                                        onclick="event.stopPropagation(); openIndicatorModal({{ $category->id }}, '{{ addslashes($category->name) }}')"
                                        class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    Tambah Indikator
                                </button>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori ini beserta seluruh indikatornya?');"
                                      onclick="event.stopPropagation()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 rounded transition-colors" title="Hapus Kategori">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                                {{-- Chevron toggle --}}
                                <svg class="cat-chevron w-5 h-5 text-gray-400 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Tabel Indikator (tersembunyi by default) --}}
                        <div class="cat-body hidden overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-gray-400 uppercase text-[11px] tracking-wider border-b border-gray-50">
                                        <th class="px-5 py-3 text-left font-semibold w-12">No</th>
                                        <th class="px-5 py-3 text-left font-semibold">Nama Indikator Instrumen</th>
                                        <th class="px-5 py-3 text-left font-semibold hidden md:table-cell">Keterangan / Berkas Wajib</th>
                                        <th class="px-5 py-3 text-center font-semibold w-32">Bobot Poin</th>
                                        <th class="px-5 py-3 text-center font-semibold w-28">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse($category->indicators as $idx => $indicator)
                                        <tr class="hover:bg-gray-50/70 transition-colors">
                                            <td class="px-5 py-3 text-gray-400 font-mono text-xs">{{ $idx + 1 }}</td>
                                            <td class="px-5 py-3 font-medium text-gray-800">
                                                {{ $indicator->name }}
                                                <div class="md:hidden text-xs text-gray-400 mt-0.5">{{ $indicator->description ?? '-' }}</div>
                                            </td>
                                            <td class="px-5 py-3 text-xs text-gray-500 hidden md:table-cell">
                                                {{ $indicator->description ?? '-' }}
                                            </td>
                                            <td class="px-5 py-3 text-center">
                                                <span class="inline-block px-2.5 py-1 text-xs font-bold font-mono rounded bg-blue-50 text-blue-700 border border-blue-200">
                                                    {{ number_format($indicator->weight, 1) }} Poin
                                                </span>
                                            </td>
                                            <td class="px-5 py-3 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <button type="button"
                                                            onclick="openEditIndicatorModal({{ $category->id }}, {{ $indicator->id }}, '{{ addslashes($indicator->name) }}', '{{ addslashes($indicator->description ?? '') }}', {{ $indicator->weight }})"
                                                            class="p-1.5 text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit Indikator & Bobot">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                    </button>
                                                    <form action="{{ route('admin.categories.indicators.destroy', [$category->id, $indicator->id]) }}" method="POST" onsubmit="return confirm('Hapus indikator ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 rounded transition-colors" title="Hapus Indikator">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-5 py-6 text-center text-xs text-gray-400 italic">
                                                Belum ada indikator pada kategori ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                @empty
                    <div class="bg-white rounded-xl p-12 text-center text-gray-400 text-sm border border-gray-100 shadow-sm">
                        Belum ada kategori penilaian pada periode ini. Klik tombol "Tambah Kategori" di atas untuk memulai.
                    </div>
                @endforelse
            </div>

        </div>
    </main>
</div>

{{-- MODAL TAMBAH PERIODE TAHUN --}}
<div id="modalPeriod" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-800">Buat Periode Evaluasi Baru</h3>
            <button onclick="closePeriodModal()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">×</button>
        </div>

        <form method="POST" action="{{ route('admin.periods.store') }}" class="space-y-4 pt-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Tahun Evaluasi</label>
                <input type="number" name="year" required min="2020" max="2099" placeholder="Misal: 2027"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama / Keterangan Periode</label>
                <input type="text" name="name" required placeholder="Misal: Monev KIP Tahun 2027"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <label class="flex items-center gap-2 text-xs text-gray-700 cursor-pointer pt-1">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <span>Langsung aktifkan periode ini (menonaktifkan tahun sebelumnya)</span>
            </label>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closePeriodModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">Simpan Periode</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH KATEGORI --}}
<div id="modalCategory" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tambah Kategori Baru</h3>
                @if($selectedPeriod)
                    <p class="text-xs text-blue-600 font-medium">Periode: Tahun {{ $selectedPeriod->year }}</p>
                @endif
            </div>
            <button onclick="closeCategoryModal()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">×</button>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4 pt-4">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriod?->id }}">

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" required placeholder="Misal: Informasi Berkala"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="3" placeholder="Penjelasan cakupan kategori..."
                          class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH INDIKATOR --}}
<div id="modalIndicator" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tambah Indikator</h3>
                <p id="subCategoryName" class="text-xs text-blue-600 font-medium"></p>
            </div>
            <button onclick="closeIndicatorModal()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">×</button>
        </div>

        <form id="formAddIndicator" method="POST" action="" class="space-y-4 pt-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Indikator</label>
                <input type="text" name="name" required placeholder="Misal: Laporan Realisasi Anggaran (LRA)"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Bobot Poin (Total Seluruh Indikator = 100)</label>
                <input type="number" step="0.5" min="0.5" max="100" name="weight" required placeholder="Contoh: 10"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan / Berkas Wajib</label>
                <textarea name="description" rows="3" placeholder="Sebutkan format berkas atau tautan yang harus diunggah..."
                          class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeIndicatorModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">Simpan Indikator</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT INDIKATOR & BOBOT --}}
<div id="modalEditIndicator" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Edit Indikator & Poin</h3>
                <p class="text-xs text-gray-400">Perbarui nama, bobot poin, atau deskripsi berkas</p>
            </div>
            <button onclick="closeEditIndicatorModal()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">×</button>
        </div>

        <form id="formEditIndicator" method="POST" action="" class="space-y-4 pt-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Indikator</label>
                <input type="text" id="edit_indicator_name" name="name" required
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Bobot Poin (Skala 100)</label>
                <input type="number" step="0.5" min="0.5" max="100" id="edit_indicator_weight" name="weight" required
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan / Berkas Wajib</label>
                <textarea id="edit_indicator_desc" name="description" rows="3"
                          class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeEditIndicatorModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">Perbarui Indikator</button>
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

    // Modal Periode Tahun
    function openPeriodModal() {
        document.getElementById('modalPeriod').classList.remove('hidden');
    }
    function closePeriodModal() {
        document.getElementById('modalPeriod').classList.add('hidden');
    }

    // Modal Kategori
    function openCategoryModal() {
        document.getElementById('modalCategory').classList.remove('hidden');
    }
    function closeCategoryModal() {
        document.getElementById('modalCategory').classList.add('hidden');
    }

    // Modal Tambah Indikator
    function openIndicatorModal(categoryId, categoryName) {
        const form = document.getElementById('formAddIndicator');
        form.action = `/admin/categories/${categoryId}/indicators`;
        document.getElementById('subCategoryName').innerText = 'Kategori: ' + categoryName;
        document.getElementById('modalIndicator').classList.remove('hidden');
    }
    function closeIndicatorModal() {
        document.getElementById('modalIndicator').classList.add('hidden');
    }

    function toggleCategory(header) {
        const body = header.nextElementSibling;
        const chevron = header.querySelector('.cat-chevron');
        const isOpen = !body.classList.contains('hidden');
        body.classList.toggle('hidden', isOpen);
        chevron.style.transform = isOpen ? '' : 'rotate(180deg)';
    }

    // Modal Edit Indikator
    function openEditIndicatorModal(categoryId, indicatorId, name, description, weight) {
        const form = document.getElementById('formEditIndicator');
        form.action = `/admin/categories/${categoryId}/indicators/${indicatorId}`;
        document.getElementById('edit_indicator_name').value = name;
        document.getElementById('edit_indicator_desc').value = description || '';
        document.getElementById('edit_indicator_weight').value = weight;
        document.getElementById('modalEditIndicator').classList.remove('hidden');
    }
    function closeEditIndicatorModal() {
        document.getElementById('modalEditIndicator').classList.add('hidden');
    }
</script>
</body>
</html>