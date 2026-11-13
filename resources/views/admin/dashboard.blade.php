<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Admin Dashboard - SIMONEVKOM</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        #sidebar {
            transition: transform 0.28s cubic-bezier(.4, 0, .2, 1);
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
                z-index: 50;
                transform: translateX(-100%);
            }
            #sidebar.open {
                transform: translateX(0);
            }
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.4);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(100, 116, 139, 0.6);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 font-sans antialiased selection:bg-blue-500 selection:text-white">

<!-- OVERLAY (Mobile) -->
<div id="sidebar-overlay"
     class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden transition-opacity duration-300"
     onclick="closeSidebar()"></div>

<div class="flex h-screen overflow-hidden">

    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col overflow-y-auto min-w-0 bg-[#f8fafc]">

        <!-- TOP BAR -->
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-6 lg:px-8 py-4 flex items-center justify-between shrink-0 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="hamburger-btn"
                        onclick="openSidebar()"
                        class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition-colors"
                        aria-label="Buka menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Dashboard</h1>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-sm font-semibold text-slate-700">Admin</span>
                <div class="w-9 h-9 rounded-full border-2 border-slate-800 flex items-center justify-center text-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
        </header>

        <!-- DASHBOARD BODY -->
        <div class="p-4 md:p-6 lg:p-8 space-y-6 max-w-[1600px] mx-auto w-full">

            <!-- WELCOME BANNER (VERSI RAMPING & COMPACT) -->
            <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-blue-50/90 via-sky-50/70 to-indigo-50/40 border border-blue-100/70 px-5 py-3.5 shadow-sm">
                <div class="flex items-center justify-between relative z-10 gap-4">
                    <div class="space-y-0.5">
                        <div class="flex items-center gap-2">
                            <span class="text-blue-600 font-semibold text-xs tracking-wide">Selamat Datang,</span>
                            <span class="text-base md:text-lg font-extrabold text-slate-900">Admin IKP</span>
                        </div>
                        <p class="text-slate-500 text-xs leading-normal">
                            Sistem Informasi Monitoring & Evaluasi Keterbukaan Informasi Publik · Dinkominfo Kab. Banyumas
                        </p>
                    </div>

                    <!-- Gedung Skyline Versi Mini & Elegan -->
                    <div class="hidden sm:flex shrink-0 items-center justify-center">
                        <svg class="w-14 h-14 md:w-16 md:h-16 drop-shadow-sm opacity-90" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M78 28C78 24.6863 80.6863 22 84 22C84.8 22 85.5 22.15 86.2 22.45C87.3 19.8 89.9 18 93 18C97.4183 18 101 21.5817 101 26C101 26.5 100.95 27 100.85 27.5C102.7 28.3 104 30.2 104 32.5C104 35.5376 101.538 38 98.5 38H84C80.6863 38 78 35.3137 78 32V28Z" fill="#dbeafe"/>
                            <path d="M12 40C12 36.6863 14.6863 34 18 34C19.2 34 20.3 34.35 21.2 35C22.4 32.5 25 31 28 31C32.4183 31 36 34.5817 36 39C36 39.5 35.95 40 35.85 40.5C37.7 41.3 39 43.2 39 45.5C39 48.5376 36.5376 51 33.5 51H18C14.6863 51 12 48.3137 12 45V40Z" fill="#e0f2fe"/>
                            <path d="M16 42C16 39.7909 17.7909 38 20 38H44C46.2091 38 48 39.7909 48 42V104H16V42Z" fill="#1e3a5f"/>
                            <rect x="22" y="46" width="6" height="6" rx="1.5" fill="#93c5fd"/>
                            <rect x="34" y="46" width="6" height="6" rx="1.5" fill="#93c5fd"/>
                            <rect x="22" y="58" width="6" height="6" rx="1.5" fill="#93c5fd"/>
                            <rect x="34" y="58" width="6" height="6" rx="1.5" fill="#93c5fd"/>
                            <rect x="22" y="70" width="6" height="6" rx="1.5" fill="#93c5fd"/>
                            <rect x="34" y="70" width="6" height="6" rx="1.5" fill="#93c5fd"/>
                            <rect x="22" y="82" width="6" height="6" rx="1.5" fill="#93c5fd"/>
                            <rect x="34" y="82" width="6" height="6" rx="1.5" fill="#93c5fd"/>
                            <path d="M42 30C42 27.7909 43.7909 26 46 26H72C74.2091 26 76 27.7909 76 30V104H42V30Z" fill="#2563eb"/>
                            <rect x="48" y="34" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <rect x="60" y="34" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <rect x="48" y="46" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <rect x="60" y="46" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <rect x="48" y="58" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <rect x="60" y="58" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <rect x="48" y="70" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <rect x="60" y="70" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <rect x="48" y="82" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <rect x="60" y="82" width="6" height="6" rx="1.5" fill="#bfdbfe"/>
                            <path d="M72 20C72 17.7909 73.7909 16 76 16H98C100.209 16 102 17.7909 102 20V104H72V20Z" fill="#3b82f6"/>
                            <line x1="87" y1="6" x2="87" y2="16" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="87" cy="5" r="2" fill="#ef4444"/>
                            <rect x="78" y="24" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="89" y="24" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="78" y="36" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="89" y="36" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="78" y="48" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="89" y="48" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="78" y="60" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="89" y="60" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="78" y="72" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="89" y="72" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="78" y="84" width="5" height="5" rx="1" fill="#dbeafe"/>
                            <rect x="89" y="84" width="5" height="5" rx="1" fill="#dbeafe"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- 4 STAT CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
                <div class="bg-white rounded-2xl p-5 shadow-[0_2px_10px_rgb(0,0,0,0.03)] border border-slate-100/90 hover:shadow-md transition-all duration-200">
                    <div class="flex items-center gap-3.5 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total OPD</span>
                    </div>
                    <p class="text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight pl-1">{{ $totalOpd }}</p>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-[0_2px_10px_rgb(0,0,0,0.03)] border border-slate-100/90 hover:shadow-md transition-all duration-200">
                    <div class="flex items-center gap-3.5 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sudah Dinilai</span>
                    </div>
                    <div class="flex items-baseline gap-2 pl-1">
                        <p class="text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $approvedSubmissionsCount }}</p>
                        @if(isset($totalOpd) && $totalOpd > 0)
                            <span class="text-xs font-bold text-emerald-600">({{ round(($approvedSubmissionsCount / $totalOpd) * 100) }}%)</span>
                        @else
                            <span class="text-xs font-bold text-emerald-600">(0%)</span>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-[0_2px_10px_rgb(0,0,0,0.03)] border border-slate-100/90 hover:shadow-md transition-all duration-200">
                    <div class="flex items-center gap-3.5 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Belum Dinilai</span>
                    </div>
                    <div class="flex items-baseline gap-2 pl-1">
                        <p class="text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $pendingSubmissionsCount }}</p>
                        @if(isset($totalOpd) && $totalOpd > 0)
                            <span class="text-xs font-bold text-amber-500">({{ round(($pendingSubmissionsCount / $totalOpd) * 100) }}%)</span>
                        @else
                            <span class="text-xs font-bold text-amber-500">(0%)</span>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-[0_2px_10px_rgb(0,0,0,0.03)] border border-slate-100/90 hover:shadow-md transition-all duration-200">
                    <div class="flex items-center gap-3.5 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kepatuhan</span>
                    </div>
                    <div class="flex items-baseline gap-2.5 pl-1">
                        @php
                            $rate = ($totalOpd > 0) ? round(($approvedSubmissionsCount / $totalOpd) * 100) : 0;
                        @endphp
                        <p class="text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $rate }}%</p>
                        <span class="inline-flex items-center gap-0.5 text-xs font-bold text-emerald-600">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                            </svg>
                            5%
                        </span>
                    </div>
                </div>
            </div>

           <!-- GRAFIK KEPATUHAN OPD PER KATEGORI -->
            <div class="bg-white rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.03)] border border-slate-100/90 p-5 md:p-7">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 tracking-tight">Persentase Kepatuhan OPD per Kategori</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Rata-rata capaian seluruh OPD pada setiap kategori instrumen penilaian.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 self-start sm:self-center">
                        Skala 0% – 100%
                    </span>
                </div>

                <div class="relative w-full h-72 md:h-80">
                    <canvas id="kepatuhanChart"></canvas>
                </div>
            </div>

            <!-- ROW: RANKING OPD & AKTIVITAS -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 md:gap-6">
                <!-- Ranking Table -->
                <div class="lg:col-span-7 bg-white rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.03)] border border-slate-100/90 overflow-hidden flex flex-col">
                    <div class="px-6 py-4.5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="font-bold text-slate-900 text-sm md:text-base tracking-tight">Ranking Kepatuhan OPD</h3>
                        <a href="{{ route('admin.opds.index') }}" class="text-xs text-blue-600 hover:text-blue-700 font-semibold transition-colors">Lihat Semua</a>
                    </div>
                    
                    <div class="overflow-x-auto flex-1">
                        <table class="w-full text-xs md:text-sm text-left">
                            <thead>
                                <tr class="bg-slate-50/75 text-slate-500 font-semibold border-b border-slate-100">
                                    <th class="px-5 py-3 w-12 text-center">No</th>
                                    <th class="px-4 py-3">Nama OPD</th>
                                    <th class="px-4 py-3 text-center">Presentase</th>
                                    <th class="px-5 py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100/80">
                                @forelse($topOpds as $index => $item)
                                    @php $score = $item->total_score ?? 0; @endphp
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="px-5 py-3 text-center text-slate-500 font-medium">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $item->nama_opd }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if($score >= 90)
                                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">{{ $score }}%</span>
                                            @elseif($score >= 80)
                                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-100 text-teal-700">{{ $score }}%</span>
                                            @elseif($score >= 70)
                                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700">{{ $score }}%</span>
                                            @else
                                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-700">{{ $score }}%</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3 text-center">
                                            @if($score >= 90)
                                                <span class="inline-block px-3 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">Sangat Baik</span>
                                            @elseif($score >= 80)
                                                <span class="inline-block px-3 py-0.5 rounded-full text-[11px] font-semibold bg-teal-100 text-teal-800">Baik</span>
                                            @elseif($score >= 70)
                                                <span class="inline-block px-3 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Cukup</span>
                                            @else
                                                <span class="inline-block px-3 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-800">Kurang</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-slate-400">Belum ada data nilai.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Aktivitas Terbaru -->
                <div class="lg:col-span-5 bg-white rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.03)] border border-slate-100/90 overflow-hidden flex flex-col">
                    <div class="px-5 py-4.5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="font-bold text-slate-900 text-sm md:text-base tracking-tight">Aktivitas Terbaru</h3>
                        <a href="#" class="text-xs text-blue-600 hover:text-blue-700 font-semibold transition-colors">Lihat Semua</a>
                    </div>

                    <div class="divide-y divide-slate-100/80 p-2 flex-1">
                        <div class="p-3 flex items-center justify-between hover:bg-slate-50/80 rounded-xl transition-colors">
                            <div class="flex items-center gap-3 min-w-0 pr-3">
                                <div class="w-8 h-8 rounded-lg bg-[#1e3a5f] text-white flex items-center justify-center shrink-0 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate">Penilaian OPD Dinas Kominfo diperbarui</p>
                                    <p class="text-[11px] text-blue-500 font-medium">Oleh Admin PPID</p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-blue-600 shrink-0">08.30</span>
                        </div>

                        <div class="p-3 flex items-center justify-between hover:bg-slate-50/80 rounded-xl transition-colors">
                            <div class="flex items-center gap-3 min-w-0 pr-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate">OPD Dinas Pendidikan ditambahkan</p>
                                    <p class="text-[11px] text-blue-500 font-medium">Oleh Admin PPID</p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-blue-600 shrink-0">09.00</span>
                        </div>

                        <div class="p-3 flex items-center justify-between hover:bg-slate-50/80 rounded-xl transition-colors">
                            <div class="flex items-center gap-3 min-w-0 pr-3">
                                <div class="w-8 h-8 rounded-lg bg-[#1e3a5f] text-white flex items-center justify-center shrink-0 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate">Penilaian OPD Dinas Kesehatan diperbarui</p>
                                    <p class="text-[11px] text-blue-500 font-medium">Oleh Admin PPID</p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-blue-600 shrink-0">10.15</span>
                        </div>

                        <div class="p-3 flex items-center justify-between hover:bg-slate-50/80 rounded-xl transition-colors">
                            <div class="flex items-center gap-3 min-w-0 pr-3">
                                <div class="w-8 h-8 rounded-lg bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate">OPD Dinas Perhubungan dihapus</p>
                                    <p class="text-[11px] text-blue-500 font-medium">Oleh Admin PPID</p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-blue-600 shrink-0">10.40</span>
                        </div>

                        <div class="p-3 flex items-center justify-between hover:bg-slate-50/80 rounded-xl transition-colors">
                            <div class="flex items-center gap-3 min-w-0 pr-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate">OPD Badan Kesbangpol ditambahkan</p>
                                    <p class="text-[11px] text-blue-500 font-medium">Oleh Admin PPID</p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-blue-600 shrink-0">11.37</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>
<!-- SCRIPTS (DATA REAL + SUPPORT SPA LIVEWIRE & SIDEBAR) -->
<script>
    // 1. Fungsi Buka/Tutup Sidebar Mobile
    function openSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar) sidebar.classList.add('open');
        if (overlay) overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar) sidebar.classList.remove('open');
        if (overlay) overlay.classList.add('hidden');
        document.body.style.overflow = '';
    }

    // 2. Inisialisasi Grafik Chart.js (Anti-Bentrokan SPA)
    let kepatuhanChartInstance = null;

    function renderKepatuhanChart() {
        const canvas = document.getElementById('kepatuhanChart');
        if (!canvas) return;

        if (kepatuhanChartInstance) {
            kepatuhanChartInstance.destroy();
        }

        const ctx = canvas.getContext('2d');

        // Data dari controller
        const chartLabels       = {!! json_encode($chartCategoryLabels ?? []) !!};
        const chartPercentages  = {!! json_encode($chartCategoryPercentages ?? []) !!};

        // Palet warna per bar (loop kalau lebih dari 6)
        const palette = ['#2563eb','#0d9488','#f59e0b','#ea580c','#7c3aed','#db2777'];
        const barColors = chartLabels.map((_, i) => palette[i % palette.length]);
        const barColorsAlpha = barColors.map(c => c + '26'); // ~15% opacity fill

        kepatuhanChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Kepatuhan (%)',
                    data: chartPercentages,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.08)',
                    borderWidth: 2.5,
                    pointBackgroundColor: barColors,  // tiap titik warna beda
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    tension: 0.3,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: { size: 12, weight: 'bold', family: 'Plus Jakarta Sans' },
                        bodyFont: { size: 12, family: 'Plus Jakarta Sans' },
                        callbacks: {
                            label: ctx => ` Kepatuhan: ${ctx.parsed.y}%`,
                            afterLabel: ctx => {
                                const val = ctx.parsed.y;
                                if (val >= 80) return ' ✓ Baik';
                                if (val >= 60) return ' ~ Cukup';
                                return ' ✗ Perlu Perhatian';
                            }
                        }
                    }
                },
                scales: {
                    
                    x: {
                         title: {
                            display: true,
                            text: 'Nama Kategori',
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
                            color: '#64748b',
                            padding: { top: 8 }
                        },
                        grid: { display: false },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 11 },
                            color: '#64748b',
                            // Potong label panjang di sumbu X
                            callback: function(value, index) {
                                const label = this.getLabelForValue(index);
                                return label.length > 18 ? label.substring(0, 16) + '…' : label;
                            }
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Total Point',
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
                            color: '#64748b',
                            padding: { bottom: 8 }
                        },
                        min: 0,
                        max: 100,
                        ticks: {
                            stepSize: 20,
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: 'bold' },
                            color: '#334155',
                            callback: val => val + '%'
                        },
                        grid: { color: '#f1f5f9' },
                        border: { dash: [4, 4] }
                    }
                }
            }
        });
    }

    // 3. Jalankan event saat pindah halaman SPA Livewire
    document.addEventListener("livewire:navigated", renderKepatuhanChart);
    // Jalankan juga saat pertama kali refresh biasa (F5)
    document.addEventListener("DOMContentLoaded", renderKepatuhanChart);
</script>
</body>
</html>