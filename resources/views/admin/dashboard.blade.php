<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Admin Dashboard - SIMONEVKOM</title>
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
                <h1 class="text-lg md:text-xl font-bold text-gray-800">Dashboard</h1>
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

            {{-- WELCOME BANNER --}}
            <div class="bg-blue-50 rounded-xl p-4 md:p-6 flex items-center justify-between gap-4">
                <div>
                    <p class="text-blue-500 font-medium mb-1">Selamat Datang,</p>
                    <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-2">Master Admin</h2>
                    <p class="text-gray-500 text-xs md:text-sm leading-relaxed">
                        Sistem Informasi Monitoring dan Evaluasi Keterbukaan Informasi Publik<br>
                        Dinas Komunikasi dan Informatika Kabupaten Banyumas
                    </p>
                </div>
                <div class="hidden sm:block shrink-0">
                    <svg class="w-20 h-20 md:w-24 md:h-24" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="4" y="20" width="24" height="36" rx="2" fill="#93c5fd"/>
                        <rect x="10" y="8" width="36" height="48" rx="2" fill="#3b82f6"/>
                        <rect x="14" y="28" width="6" height="6" rx="1" fill="#bfdbfe"/>
                        <rect x="24" y="28" width="6" height="6" rx="1" fill="#bfdbfe"/>
                        <rect x="34" y="28" width="6" height="6" rx="1" fill="#bfdbfe"/>
                        <rect x="14" y="38" width="6" height="6" rx="1" fill="#bfdbfe"/>
                        <rect x="24" y="38" width="6" height="6" rx="1" fill="#bfdbfe"/>
                        <rect x="20" y="48" width="16" height="8" rx="1" fill="#1d4ed8"/>
                        <ellipse cx="50" cy="14" rx="8" ry="5" fill="#bfdbfe"/>
                        <ellipse cx="44" cy="16" rx="6" ry="4" fill="#dbeafe"/>
                        <ellipse cx="56" cy="16" rx="5" ry="4" fill="#dbeafe"/>
                    </svg>
                </div>
            </div>

            {{-- STAT CARDS --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
                <div class="bg-white rounded-xl p-4 md:p-5 shadow-sm border border-gray-100">
                    <div class="flex items-center gap-2 md:gap-3 mb-2 md:mb-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                            </svg>
                        </div>
                        <span class="text-xs md:text-sm text-gray-500 font-medium">Total OPD</span>
                    </div>
                    <p class="text-3xl md:text-4xl font-bold text-gray-800">{{ $totalOpd }}</p>
                </div>

                <div class="bg-white rounded-xl p-4 md:p-5 shadow-sm border border-gray-100">
                    <div class="flex items-center gap-2 md:gap-3 mb-2 md:mb-3">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs md:text-sm text-gray-500 font-medium">Berkas Approved</span>
                    </div>
                    <p class="text-3xl md:text-4xl font-bold text-gray-800">{{ $approvedSubmissionsCount }}</p>
                </div>

                <div class="bg-white rounded-xl p-4 md:p-5 shadow-sm border border-gray-100">
                    <div class="flex items-center gap-2 md:gap-3 mb-2 md:mb-3">
                        <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs md:text-sm text-gray-500 font-medium">Menunggu Review</span>
                    </div>
                    <p class="text-3xl md:text-4xl font-bold text-gray-800">{{ $pendingSubmissionsCount }}</p>
                </div>

                <div class="bg-white rounded-xl p-4 md:p-5 shadow-sm border border-gray-100">
                    <div class="flex items-center gap-2 md:gap-3 mb-2 md:mb-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <span class="text-xs md:text-sm text-gray-500 font-medium">Total Kategori</span>
                    </div>
                    <p class="text-3xl md:text-4xl font-bold text-gray-800">{{ $totalCategories }}</p>
                </div>
            </div>

            {{-- GRAFIK & RINGKASAN ROW --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">

                {{-- Grafik Kepatuhan OPD --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-4">
                        <h3 class="font-bold text-gray-800 shrink-0">Grafik Kepatuhan OPD</h3>
                        <div class="flex flex-wrap gap-x-3 gap-y-1 text-xs text-gray-500">
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-green-500 inline-block shrink-0"></span>Lengkap</span>
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-yellow-400 inline-block shrink-0"></span>Belum Lengkap</span>
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-red-500 inline-block shrink-0"></span>Tidak Ada</span>
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-gray-300 inline-block shrink-0"></span>Tidak Relevan</span>
                        </div>
                    </div>
                    <div class="flex items-end justify-around gap-4 h-48 pt-4">
                        <div class="flex flex-col items-center gap-1 flex-1">
                            <div class="flex items-end gap-1 h-36 w-full justify-center">
                                <div class="w-4 bg-green-500 rounded-t" style="height:80%"></div>
                                <div class="w-4 bg-yellow-400 rounded-t" style="height:55%"></div>
                                <div class="w-4 bg-red-500 rounded-t" style="height:38%"></div>
                                <div class="w-4 bg-gray-300 rounded-t" style="height:18%"></div>
                            </div>
                            <span class="text-xs text-gray-500 text-center leading-tight">Informasi<br>Berkala</span>
                        </div>
                        <div class="flex flex-col items-center gap-1 flex-1">
                            <div class="flex items-end gap-1 h-36 w-full justify-center">
                                <div class="w-4 bg-green-500 rounded-t" style="height:72%"></div>
                                <div class="w-4 bg-yellow-400 rounded-t" style="height:60%"></div>
                                <div class="w-4 bg-red-500 rounded-t" style="height:42%"></div>
                                <div class="w-4 bg-gray-300 rounded-t" style="height:22%"></div>
                            </div>
                            <span class="text-xs text-gray-500 text-center leading-tight">Informasi<br>Serta Merta</span>
                        </div>
                        <div class="flex flex-col items-center gap-1 flex-1">
                            <div class="flex items-end gap-1 h-36 w-full justify-center">
                                <div class="w-4 bg-green-500 rounded-t" style="height:90%"></div>
                                <div class="w-4 bg-yellow-400 rounded-t" style="height:62%"></div>
                                <div class="w-4 bg-red-500 rounded-t" style="height:40%"></div>
                                <div class="w-4 bg-gray-300 rounded-t" style="height:15%"></div>
                            </div>
                            <span class="text-xs text-gray-500 text-center leading-tight">Informasi<br>Setiap Saat</span>
                        </div>
                    </div>
                </div>

                {{-- Rekap Status & Ringkasan Per Kategori --}}
                <div class="space-y-3 md:space-y-4">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-5">
                        <h3 class="font-bold text-gray-800 mb-3">Rekap Status Penilaian</h3>
                        <div class="flex items-center gap-4 md:gap-6">
                            <div class="shrink-0">
                                <svg viewBox="0 0 100 100" class="w-20 h-20 md:w-24 md:h-24 -rotate-90">
                                    <circle cx="50" cy="50" r="38" fill="none" stroke="#22c55e" stroke-width="18"
                                        stroke-dasharray="143 96" stroke-dashoffset="0"/>
                                    <circle cx="50" cy="50" r="38" fill="none" stroke="#facc15" stroke-width="18"
                                        stroke-dasharray="60 179" stroke-dashoffset="-143"/>
                                    <circle cx="50" cy="50" r="38" fill="none" stroke="#ef4444" stroke-width="18"
                                        stroke-dasharray="24 215" stroke-dashoffset="-203"/>
                                    <circle cx="50" cy="50" r="38" fill="none" stroke="#d1d5db" stroke-width="18"
                                        stroke-dasharray="12 227" stroke-dashoffset="-227"/>
                                </svg>
                            </div>
                            <div class="space-y-1.5 text-sm">
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-green-500 shrink-0"></span><span class="text-gray-600">Lengkap</span></div>
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-yellow-400 shrink-0"></span><span class="text-gray-600">Belum Lengkap</span></div>
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500 shrink-0"></span><span class="text-gray-600">Tidak Ada</span></div>
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-gray-300 shrink-0"></span><span class="text-gray-600">Tidak Relevan</span></div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-5">
                        <h3 class="font-bold text-gray-800 mb-3">Ringkasan Per Kategori</h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-3 h-3 rounded-full bg-green-500 shrink-0"></span>
                                    <span class="text-sm text-gray-700 truncate">Informasi Berkala</span>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <span class="text-xs md:text-sm font-medium text-green-600">10 / 30 (33,33%)</span>
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                            <div class="border-t border-gray-100"></div>
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-3 h-3 rounded-full bg-yellow-400 shrink-0"></span>
                                    <span class="text-sm text-gray-700 truncate">Informasi Serta Merta</span>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <span class="text-xs md:text-sm font-medium text-yellow-600">5 / 3 (16,67%)</span>
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                            <div class="border-t border-gray-100"></div>
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-3 h-3 rounded-full bg-green-500 shrink-0"></span>
                                    <span class="text-sm text-gray-700 truncate">Informasi Setiap Saat</span>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <span class="text-xs md:text-sm font-medium text-green-600">15 / 30 (50%)</span>
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RANKING + AKTIVITAS TERBARU --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">

                {{-- Ranking Kepatuhan OPD (2/3 lebar) --}}
                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-4 md:px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="font-bold text-gray-800">Ranking Kepatuhan OPD</h3>
                        <a href="{{ route('admin.opds.index') }}"
                           class="text-sm text-blue-600 hover:text-blue-700 font-medium shrink-0">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wide">
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold">No</th>
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Nama OPD</th>
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold hidden sm:table-cell">Kode</th>
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold">Total Skor</th>
                                    <th class="px-4 md:px-6 py-3 text-left font-semibold hidden sm:table-cell">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($topOpds as $index => $item)
                                    @php $score = $item->total_score; @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 md:px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-4 md:px-6 py-4 font-medium text-gray-800">{{ $item->nama_opd }}</td>
                                        <td class="px-4 md:px-6 py-4 text-gray-500 hidden sm:table-cell">{{ $item->kode_opd }}</td>
                                        <td class="px-4 md:px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 md:w-24 bg-gray-100 rounded-full h-2 shrink-0">
                                                    <div class="h-2 rounded-full {{ $score >= 80 ? 'bg-green-500' : ($score >= 60 ? 'bg-yellow-400' : 'bg-red-500') }}"
                                                         style="width: {{ min($score, 100) }}%"></div>
                                                </div>
                                                <span class="font-semibold text-gray-700 text-xs whitespace-nowrap">{{ $score }}%</span>
                                            </div>
                                        </td>
                                        <td class="px-4 md:px-6 py-4 hidden sm:table-cell">
                                            @if($score >= 80)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Sangat Baik</span>
                                            @elseif($score >= 60)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Cukup</span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Kurang</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                            <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                            </svg>
                                            Belum ada data nilai.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Aktivitas Terbaru (1/3 lebar) --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                    <div class="px-4 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="font-bold text-gray-800 text-sm">Aktivitas Terbaru</h3>
                        <a href="#" class="text-xs text-blue-600 hover:text-blue-700 font-medium">Lihat Semua</a>
                    </div>
                    <div class="divide-y divide-gray-50 flex-1">
                        {{--
                            Ganti bagian ini dengan @foreach($recentActivities as $activity)
                            dan sesuaikan dengan model aktivitas kamu.
                            Contoh item hardcoded di bawah ini bisa dijadikan referensi tampilan.
                        --}}
                        <div class="px-4 py-2.5 flex items-start gap-3 hover:bg-gray-50 transition-colors">
                            <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-gray-800 leading-snug">Penilaian OPD Dinas Kominfo diperbarui</p>
                                <p class="text-xs text-gray-400 mt-0.5">Oleh Admin PPID · 08:30</p>
                            </div>
                        </div>
                        <div class="px-4 py-2.5 flex items-start gap-3 hover:bg-gray-50 transition-colors">
                            <div class="w-7 h-7 rounded-full bg-green-100 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-gray-800 leading-snug">OPD Dinas Pendidikan ditambahkan</p>
                                <p class="text-xs text-gray-400 mt-0.5">Oleh Admin PPID · 09:00</p>
                            </div>
                        </div>
                        <div class="px-4 py-2.5 flex items-start gap-3 hover:bg-gray-50 transition-colors">
                            <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-gray-800 leading-snug">Penilaian OPD Dinas Kesehatan diperbarui</p>
                                <p class="text-xs text-gray-400 mt-0.5">Oleh Admin PPID · 10:15</p>
                            </div>
                        </div>
                        <div class="px-4 py-2.5 flex items-start gap-3 hover:bg-gray-50 transition-colors">
                            <div class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-gray-800 leading-snug">OPD Dinas Perhubungan dihapus</p>
                                <p class="text-xs text-gray-400 mt-0.5">Oleh Admin PPID · 10:40</p>
                            </div>
                        </div>
                        <div class="px-4 py-2.5 flex items-start gap-3 hover:bg-gray-50 transition-colors">
                            <div class="w-7 h-7 rounded-full bg-green-100 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-gray-800 leading-snug">OPD Badan Kesbangpol ditambahkan</p>
                                <p class="text-xs text-gray-400 mt-0.5">Oleh Admin PPID · 11:37</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>{{-- end ranking+aktivitas --}}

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