<!DOCTYPE html>
<html lang="id" class="overflow-x-hidden h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Dashboard OPD - SIMONEVKOM</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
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

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }
        #sb { transition: transform 0.28s cubic-bezier(.4, 0, .2, 1); }
        @media (min-width: 1024px) {
            #sb { position: fixed !important; transform: none !important; }
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 font-sans antialiased min-h-full overflow-x-hidden w-full">

@php
    $p = fn($n, $t) => $t > 0 ? round($n / $t * 100, 2) : 0;
    $catStats = $categories->map(function ($cat) use ($p) {
        $s = $cat->indicators->map(fn($i) => $i->submissions->first());
        $t = $s->count();
        $l = $s->filter(fn($x) => $x && $x->status === 'approved')->count();
        $b = $s->filter(fn($x) => $x && $x->status !== 'approved')->count();
        return ['cat' => $cat, 't' => $t, 'l' => $l, 'b' => $b, 'n' => $t - $l - $b, 'p' => $p($l, $t)];
    });
    $tabs = $catStats->contains(fn($c) => strcasecmp(trim($c['cat']->name), 'Berita') === 0)
        ? $catStats
        : $catStats->concat([[
            'cat' => (object) ['id' => 'berita', 'name' => 'Berita', 'weight' => null, 'deadline' => null, 'description' => null, 'indicators' => collect()],
            't' => 0, 'l' => 0, 'b' => 0, 'n' => 0, 'p' => 0,
        ]]);
    $total = $catStats->sum('t'); 
    $cL = $catStats->sum('l'); 
    $cB = $catStats->sum('b'); 
    $cN = $catStats->sum('n');
    $diinput = $cL + $cB;
    $dA = $p($cL, $total); 
    $dB = $dA + $p($cB, $total);
@endphp

<!-- Toast Notifikasi Realtime -->
<div id="realtime-toast" class="fixed top-5 right-5 z-50 hidden max-w-sm w-full bg-white rounded-2xl shadow-xl border border-slate-200 p-4 transition-all">
    <div class="flex items-start gap-3">
        <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        </div>
        <div class="flex-1 min-w-0">
            <h4 id="toast-title" class="text-xs font-bold text-slate-800">Notifikasi Baru</h4>
            <p id="toast-message" class="text-xs text-slate-500 mt-0.5 line-clamp-2"></p>
        </div>
        <button onclick="hideToast()" class="text-slate-400 hover:text-slate-600 text-sm">✕</button>
    </div>
</div>

<!-- Overlay Sidebar (Mobile) -->
<div id="ov" class="fixed inset-0 z-30 hidden bg-slate-900/60 backdrop-blur-sm lg:hidden" onclick="closeSb()"></div>

<!-- SIDEBAR OPD -->
<aside id="sb" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full bg-[#1c2a38] text-white flex flex-col shrink-0 h-screen overflow-y-auto shadow-xl lg:translate-x-0">
    <div class="px-5 py-4 border-b border-slate-700/60 flex items-center justify-between shrink-0 h-16">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-pemda.png') }}" alt="Logo" class="w-8 h-8 rounded-full bg-white object-contain p-0.5 shrink-0 shadow-sm">
            <span class="text-base font-extrabold tracking-wider text-white">SIMONEVKOM</span>
        </div>
        <button id="sb-close" type="button" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-700" onclick="closeSb()">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <nav class="flex-1 py-4 px-3 space-y-1.5 overflow-y-auto">
        <button type="button" data-view="dashboard" class="nav-btn flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl text-xs md:text-sm font-semibold transition-all bg-blue-600 text-white shadow-sm shadow-blue-500/20">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </button>

        <button type="button" data-view="penilaian" class="nav-btn flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl text-xs md:text-sm font-semibold transition-all text-slate-300 hover:bg-slate-800 hover:text-white">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Form Penilaian
        </button>

        <div class="lg:hidden pt-2 mt-2 border-t border-slate-700/60">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl text-xs font-semibold text-rose-400 hover:bg-rose-500/10">
                    <svg class="w-5 h-5 shrink-0 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    LogOut
                </button>
            </form>
        </div>
    </nav>

    <div class="hidden lg:block p-3 border-t border-slate-700/60 shrink-0">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl text-xs md:text-sm font-semibold text-slate-300 hover:bg-rose-500/10 hover:text-rose-400 transition-colors">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                LogOut
            </button>
        </form>
    </div>
</aside>

<!-- MAIN CONTENT WRAPPER -->
<div class="min-w-0 lg:pl-64 flex flex-col min-h-screen overflow-x-hidden w-full">
    
    <!-- TOPBAR -->
    <header class="bg-white border-b border-slate-200/80 px-4 md:px-8 py-3.5 flex items-center justify-between shrink-0 sticky top-0 z-20 shadow-xs max-w-full">
        <div class="flex items-center gap-3 min-w-0">
            <button id="burger" type="button" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 shrink-0" onclick="openSb()">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="min-w-0">
                <h1 id="ttl" class="text-base md:text-lg font-bold text-slate-900 leading-tight truncate">Dashboard OPD</h1>
                <p id="sub" class="hidden text-xs text-slate-500 truncate">Lengkapi penilaian dan bukti fisik indikator</p>
            </div>
        </div>

        <div class="flex items-center gap-3 relative shrink-0">
            <button id="bell" type="button" class="relative p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors" aria-label="Notifikasi">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                @if(isset($unreadCount) && $unreadCount > 0)
                    <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-rose-500 ring-2 ring-white animate-pulse"></span>
                @endif
            </button>

            <div class="text-right hidden sm:block max-w-[220px]">
                <p class="text-xs font-semibold text-slate-800 leading-none truncate">{{ $opd->nama_opd }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Admin Instansi</p>
            </div>
            <div class="w-9 h-9 rounded-full bg-[#1c2a38] text-white flex items-center justify-center font-bold text-xs shadow-sm ring-2 ring-slate-100 shrink-0">
                OPD
            </div>

            <!-- Popup Dropdown Notifikasi -->
            <div id="pengumuman-notifikasi" class="absolute right-0 top-12 z-50 hidden w-[min(92vw,400px)] rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3 bg-slate-50/70">
                    <h3 class="font-bold text-xs md:text-sm text-slate-900">Notifikasi & Feedback</h3>
                    @if($unreadCount > 0)
                        <span class="text-[10px] bg-rose-100 text-rose-700 px-2 py-0.5 rounded-full font-bold">
                            {{ $unreadCount }} Baru
                        </span>
                    @else
                        <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full font-medium">
                            Semua Terbaca
                        </span>
                    @endif
                </div>
                
                <div class="max-h-[60vh] space-y-2 overflow-y-auto p-3">
                    @forelse($notifications as $notif)
                        <div class="p-3 rounded-xl text-xs transition-all {{ !$notif->is_read ? 'bg-blue-50/60 border border-blue-200/80' : 'bg-slate-50 border border-slate-100 opacity-80' }}">
                            <div class="flex items-center gap-2 font-bold text-slate-800">
                                @if(!$notif->is_read)
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                @endif
                                <span class="break-words">{{ $notif->title }}</span>
                            </div>
                            @if($notif->message)
                                <p class="mt-1 text-slate-600 leading-relaxed">{{ $notif->message }}</p>
                            @endif
                            <div class="mt-2 flex items-center justify-between text-[10px] text-slate-400 pt-1 border-t border-slate-200/60">
                                <span>{{ $notif->created_at->diffForHumans() }}</span>
                                @if(!$notif->is_read)
                                    <form action="{{ route('opd.notifications.read', $notif->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="font-semibold text-blue-600 hover:text-blue-800">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @else
                                    <span class="italic text-slate-400">Sudah dibaca</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-slate-400">
                            Tidak ada riwayat notifikasi.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 p-4 md:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto overflow-x-hidden">
        <!-- Flash Alerts -->
        @if(session('success'))
            <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs md:text-sm rounded-xl flex items-center gap-2.5 shadow-2xs">
                <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error') || $errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs md:text-sm rounded-xl flex items-center gap-2.5 shadow-2xs">
                <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') ?? $errors->first() }}</span>
            </div>
        @endif

        <!-- ==================== VIEW 1: DASHBOARD ==================== -->
        <div id="v-dashboard" class="space-y-6 w-full">
            
            <!-- 4 STAT CARDS -->
            <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                    <p class="text-[11px] font-semibold text-slate-500">Total Indikator</p>
                    <p class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">{{ $total }}</p>
                    <span class="text-[10px] text-slate-400">Poin Penilaian</span>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                    <p class="text-[11px] font-semibold text-emerald-600">Sudah Diinput</p>
                    <p class="text-2xl md:text-3xl font-extrabold text-emerald-600 mt-1">{{ $diinput }}</p>
                    <span class="text-[10px] font-bold text-emerald-500">({{ round($p($diinput, $total)) }}% dari total)</span>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                    <p class="text-[11px] font-semibold text-amber-600">Belum Diinput</p>
                    <p class="text-2xl md:text-3xl font-extrabold text-amber-600 mt-1">{{ $cN }}</p>
                    <span class="text-[10px] font-bold text-amber-500">({{ round($p($cN, $total)) }}% tersisa)</span>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
                    <p class="text-[11px] font-semibold text-blue-600">Skor Kepatuhan</p>
                    <p class="text-2xl md:text-3xl font-extrabold text-blue-600 mt-1">{{ $myScore }}%</p>
                    <span class="text-[10px] font-bold text-blue-500">Kategori Nilai</span>
                </div>
            </section>

            <!-- GRAFIK KEPATUHAN LINE CHART (ANTI BOCOR & ANTI TUMPANG TINDIH) -->
            <section class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs space-y-4 overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Grafik Kepatuhan Informasi Publik</h3>
                        <p class="text-xs text-slate-500">Arahkan kursor pada titik grafik untuk rincian indikator</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs font-semibold">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Lengkap</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Belum</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Tidak Ada</span>
                    </div>
                </div>

                <!-- Canvas Wrapper Terkunci -->
                <div class="relative h-64 w-full overflow-hidden">
                    <canvas id="opdKepatuhanChart"></canvas>
                </div>
            </section>

            <!-- DUA KOLOM: RINGKASAN & DONUT -->
            <section class="grid gap-5 lg:grid-cols-[1fr_320px]">
                <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs min-w-0">
                    <h3 class="text-sm font-bold text-slate-900 mb-2.5">Ringkasan Per Kategori</h3>
                    <ul class="space-y-2 text-xs">
                        @foreach($catStats as $cs)
                            <li class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 border border-slate-100 transition-colors gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-2 h-2 rounded-full shrink-0 {{ $cs['p'] >= 50 ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                                    <span class="font-semibold text-slate-800 truncate max-w-[220px]" title="{{ $cs['cat']->name }}">{{ $cs['cat']->name }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="font-bold text-slate-700 whitespace-nowrap">{{ $cs['l'] }}/{{ $cs['t'] }} ({{ number_format($cs['p'], 1) }}%)</span>
                                    <button type="button" data-goto="{{ $cs['cat']->id }}" class="p-1 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50" title="Buka Kategori">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                    <h3 class="text-sm font-bold text-slate-900 mb-2">Rekap Status Penilaian</h3>
                    <div class="flex items-center justify-around gap-4 py-2">
                        <div class="relative h-44 w-44 rounded-full shadow-inner shrink-0" style="background: conic-gradient(#10b981 0 {{ $dA }}%, #f59e0b {{ $dA }}% {{ $dB }}%, #f43f5e {{ $dB }}% 100%)">
                            <div class="absolute inset-[22%] rounded-full bg-white flex flex-col items-center justify-center">
                                <span class="text-xs font-bold text-slate-400">Skor</span>
                                <span class="text-base font-extrabold text-slate-800">{{ $myScore }}%</span>
                            </div>
                        </div>
                        <ul class="space-y-1.5 text-xs">
                            <li class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Lengkap: <b>{{ $cL }}</b></li>
                            <li class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Belum: <b>{{ $cB }}</b></li>
                            <li class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Tidak Ada: <b>{{ $cN }}</b></li>
                        </ul>
                    </div>
                    <p class="text-[11px] text-slate-400 text-center">Pastikan semua berkas lengkap sebelum evaluasi akhir.</p>
                </div>
            </section>

            <!-- PENGUMUMAN DINKOMINFO -->
            <section class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-900">Pengumuman Resmi Dinkominfo</h3>
                    <span class="text-[11px] text-slate-400">Instruksi Terbaru</span>
                </div>
                <div class="space-y-2.5">
                    @forelse($announcements as $ann)
                        <div class="p-3.5 rounded-xl bg-slate-50 border-l-4 border-blue-600">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-bold text-slate-800">{{ $ann->title }}</p>
                                <span class="text-[10px] text-slate-400 shrink-0">{{ $ann->created_at->format('d M Y') }}</span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $ann->content }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic text-center py-4">Belum ada pengumuman resmi yang diterbitkan.</p>
                    @endforelse
                </div>
            </section>

            <!-- LEADERBOARD 10 BESAR -->
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900">Leaderboard 10 Besar Kepatuhan OPD</h3>
                </div>
                <div class="overflow-x-auto max-w-full">
                    <table class="w-full text-left text-xs md:text-sm">
                        <thead>
                            <tr class="bg-slate-50/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100">
                                <th class="px-4 py-2.5 w-16 text-center">Rank</th>
                                <th class="px-4 py-2.5">Nama OPD</th>
                                <th class="px-4 py-2.5 w-32 text-center">Total Skor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($top10Opds as $rank => $item)
                                <tr class="hover:bg-slate-50/70 transition-colors {{ $item->id === $opd->id ? 'bg-amber-50/60 font-bold' : '' }}">
                                    <td class="px-4 py-2.5 text-center text-slate-500">
                                        @if($rank == 0)
                                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">🥇 1</span>
                                        @elseif($rank == 1)
                                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold bg-slate-200 text-slate-700">🥈 2</span>
                                        @elseif($rank == 2)
                                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold bg-amber-700/20 text-amber-900">🥉 3</span>
                                        @else
                                            #{{ $rank + 1 }}
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 text-slate-800">
                                        {{ $item->nama_opd }} 
                                        @if($item->id === $opd->id)
                                            <span class="text-[10px] text-blue-600 font-bold ml-1.5 px-2 py-0.5 rounded-md bg-blue-50 border border-blue-200">(Instansi Anda)</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 text-center font-bold text-slate-900">{{ $item->total_score }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400 text-xs">Belum ada data peringkat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- ==================== VIEW 2: FORM PENILAIAN ==================== -->
        <div id="v-penilaian" class="hidden space-y-6 w-full">
            
            <!-- HEADER INFO OPD & PROGRESS PENILAIAN -->
            <section class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <img src="{{ asset('images/logo-pemda.png') }}" alt="Logo" class="w-12 h-12 rounded-full object-contain shrink-0 border border-slate-200 p-0.5">
                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-slate-900 truncate">{{ $opd->nama_opd }}</h3>
                            <p class="text-xs text-slate-500">Kode OPD: <span class="font-semibold text-slate-700">{{ $opd->kode_opd }}</span></p>
                            <div class="flex items-center gap-3 text-xs text-blue-600 mt-0.5 flex-wrap">
                                @if(!empty($opd->website))<a href="{{ $opd->website }}" target="_blank" class="hover:underline truncate max-w-[200px]">{{ $opd->website }}</a>@endif
                                @if(!empty($opd->telepon))<span class="text-slate-500">{{ $opd->telepon }}</span>@endif
                                @if(!empty($opd->email))<span class="text-slate-500 truncate max-w-[200px]">{{ $opd->email }}</span>@endif
                            </div>
                        </div>
                    </div>

                    <!-- KOTAK 4 STAT KECIL -->
                    <div class="grid grid-cols-4 divide-x divide-slate-100 rounded-xl border border-slate-200 bg-slate-50/60 text-center py-2 shrink-0">
                        <div class="px-3"><p class="text-[10px] font-semibold text-slate-400">Total</p><p class="text-base font-bold text-slate-800">{{ $total }}</p></div>
                        <div class="px-3"><p class="text-[10px] font-semibold text-emerald-600">Lengkap</p><p class="text-base font-bold text-emerald-600">{{ $cL }}</p></div>
                        <div class="px-3"><p class="text-[10px] font-semibold text-amber-600">Belum</p><p class="text-base font-bold text-amber-600">{{ $cB }}</p></div>
                        <div class="px-3"><p class="text-[10px] font-semibold text-rose-600">Kosong</p><p class="text-base font-bold text-rose-600">{{ $cN }}</p></div>
                    </div>
                </div>

                <!-- PROGRESS BAR -->
                <div class="pt-2 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <span class="font-semibold text-slate-700">Progres Pengisian:</span>
                    <div class="flex-1 h-2.5 rounded-full bg-slate-100 overflow-hidden mx-2">
                        <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-emerald-500 transition-all duration-300" style="width: {{ $progressPercent }}%"></div>
                    </div>
                    <span class="font-bold text-emerald-600 shrink-0">{{ $diinput }}/{{ $total }} Indikator ({{ $progressPercent }}%)</span>
                </div>
            </section>

            <!-- TABS KATEGORI & TABEL PENILAIAN -->
            <section class="space-y-0 w-full overflow-hidden">
                <!-- Tab Buttons Navigation -->
                <div class="flex items-center gap-1 overflow-x-auto pb-1 border-b border-slate-200 max-w-full">
                    @foreach($tabs as $i => $cs)
                        <button type="button" data-tab="{{ $cs['cat']->id }}" 
                                class="tab-btn px-4 py-2 rounded-t-xl text-xs font-semibold whitespace-nowrap transition-colors {{ $i === 0 ? 'bg-white text-blue-600 border-t border-x border-slate-200 font-bold shadow-2xs' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100' }}">
                            {{ $cs['cat']->name }}
                        </button>
                    @endforeach
                </div>

                <!-- Tab Panels Container -->
                <div class="bg-white rounded-b-2xl rounded-tr-2xl border border-slate-200/80 shadow-xs p-4 md:p-5 overflow-hidden">
                    @forelse($tabs as $i => $cs)
                        @php $cat = $cs['cat']; @endphp
                        <div data-panel="{{ $cat->id }}" class="tab-panel {{ $i === 0 ? '' : 'hidden' }} space-y-4">
                            
                            <!-- Panel Header -->
                            <div class="border-b border-slate-100 pb-3">
                                <h4 class="font-bold text-sm text-slate-800">{{ chr(65 + $i) }}. {{ $cat->name }}</h4>
                                @if(!empty($cat->deadline))
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Bobot: <strong class="text-slate-700">{{ $cat->weight }}%</strong> · 
                                        Tenggat: <strong class="text-slate-700">{{ \Carbon\Carbon::parse($cat->deadline)->format('d M Y, H:i') }} WIB</strong> 
                                        @if($cat->description) · {{ $cat->description }} @endif
                                    </p>
                                @endif
                            </div>

                            @if(strcasecmp(trim($cat->name), 'Berita') === 0)
                                <!-- TABEL POSTINGAN BERITA -->
                                <div class="overflow-x-auto max-w-full">
                                    <table class="w-full text-left text-xs md:text-sm">
                                        <thead>
                                            <tr class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100">
                                                <th class="px-3.5 py-2.5 w-10 text-center">No</th>
                                                <th class="px-3.5 py-2.5">Judul Postingan</th>
                                                <th class="px-3.5 py-2.5">Link Bukti</th>
                                                <th class="px-3.5 py-2.5 w-40">Platform</th>
                                                <th class="px-3.5 py-2.5 w-32 text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 font-medium">
                                            @foreach($posts as $idx => $post)
                                                <tr class="hover:bg-slate-50/70 transition-colors">
                                                    <td class="px-3.5 py-2.5 text-center text-slate-400">{{ $idx + 1 }}</td>
                                                    <td class="px-3.5 py-2.5 text-slate-800 font-semibold">{{ $post->title }}</td>
                                                    <td class="px-3.5 py-2.5">
                                                        <a href="{{ $post->url }}" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-1 text-xs">
                                                            <span class="truncate max-w-[200px]">{{ $post->url }}</span>
                                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                        </a>
                                                    </td>
                                                    <td class="px-3.5 py-2.5">
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $post->platform === 'instagram' ? 'bg-pink-100 text-pink-700' : 'bg-blue-100 text-blue-700' }}">
                                                            {{ $post->platform === 'instagram' ? 'Sosmed (Instagram)' : 'Website' }}
                                                        </span>
                                                    </td>
                                                    <td class="px-3.5 py-2.5 text-center">
                                                        <div class="flex items-center justify-center gap-2">
                                                            <span class="font-bold text-emerald-600 text-xs">+{{ $post->points }}</span>
                                                            <form action="{{ route('opd.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus tautan ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-semibold">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach

                                            <!-- Form Baris Input Berita Baru -->
                                            <tr class="bg-blue-50/40 border-t-2 border-blue-200">
                                                <td class="px-3.5 py-2.5 text-center text-slate-400 font-bold">+</td>
                                                <td class="px-3.5 py-2.5">
                                                    <input form="f-post" type="text" name="title" id="title" placeholder="Judul postingan..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white" required>
                                                </td>
                                                <td class="px-3.5 py-2.5">
                                                    <input form="f-post" type="url" name="url" id="url" placeholder="https://..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white" required>
                                                </td>
                                                <td class="px-3.5 py-2.5">
                                                    <select form="f-post" name="platform" id="platform" class="w-full text-xs px-2 py-1.5 rounded-lg border border-slate-300 bg-white" required>
                                                        <option value="instagram">Sosmed (Instagram)</option>
                                                        <option value="website">Website</option>
                                                    </select>
                                                </td>
                                                <td class="px-3.5 py-2.5 text-center">
                                                    <form id="f-post" action="{{ route('opd.posts.store') }}" method="POST" class="hidden">@csrf</form>
                                                    <button type="button" onclick="submitPost(this)" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold shadow-2xs">Kirim (+5)</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <p class="text-xs text-slate-400 mt-2">{{ $posts->count() }} tautan berita terdaftar · Total skor publikasi: {{ $publicationPoints }} poin</p>

                            @else
                                <!-- TABEL INDIKATOR PENILAIAN BIASA -->
                                <div class="overflow-x-auto max-w-full">
                                    <table class="w-full text-left text-xs md:text-sm">
                                        <thead>
                                            <tr class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100">
                                                <th class="px-3.5 py-2.5 w-10 text-center">No</th>
                                                <th class="px-3.5 py-2.5">Indikator</th>
                                                <th class="px-3.5 py-2.5">Tautan Bukti Fisik</th>
                                                <th class="px-3.5 py-2.5 w-36 text-center">Status</th>
                                                <th class="px-3.5 py-2.5">Catatan Verifikator</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 font-medium">
                                            @forelse($cat->indicators as $idx => $ind)
                                                @php
                                                    $sub  = $ind->submissions->first();
                                                    $lock = $sub && $sub->status === 'approved';
                                                @endphp
                                                <tr class="hover:bg-slate-50/70 transition-colors align-top">
                                                    <td class="px-3.5 py-2.5 text-center text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                                                    <td class="px-3.5 py-2.5">
                                                        <p class="font-bold text-slate-800">{{ $ind->name }}</p>
                                                        <span class="text-[11px] text-slate-400 block mt-0.5">{{ $ind->description ?? '-' }} · Bobot: {{ $ind->weight }}%</span>
                                                    </td>
                                                    <td class="px-3.5 py-2.5">
                                                        @unless($lock)
                                                            <form id="f{{ $ind->id }}" action="{{ route('opd.submission.store', $ind->id) }}" method="POST" class="hidden">@csrf</form>
                                                        @endunless
                                                        <div class="flex items-center gap-2">
                                                            <input type="url" name="link_url"
                                                                   @unless($lock) form="f{{ $ind->id }}" @else readonly @endunless
                                                                   value="{{ $sub->link_url ?? '' }}"
                                                                   placeholder="https://drive.google.com/..."
                                                                   class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-300 {{ $lock ? 'bg-slate-100 text-slate-600' : 'bg-white' }}"
                                                                   required>
                                                            @if(!empty($sub->link_url))
                                                                <a href="{{ $sub->link_url }}" target="_blank" class="p-1 text-slate-400 hover:text-blue-600 shrink-0" title="Buka Link">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                                </a>
                                                            @endif
                                                        </div>

                                                        @unless($lock)
                                                            <input type="hidden" name="notes_opd" form="f{{ $ind->id }}" value="{{ $sub->notes_opd ?? '' }}">
                                                            <div class="mt-1.5">
                                                                <button type="button" onclick="submitIndikator('{{ $ind->id }}', this)" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold shadow-2xs">
                                                                    {{ $sub ? 'Update Berkas' : 'Kirim Berkas' }}
                                                                </button>
                                                            </div>
                                                        @endunless
                                                    </td>

                                                    <td class="px-3.5 py-2.5 text-center">
                                                        @if(!$sub)
                                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Tidak Ada</span>
                                                        @elseif($sub->status === 'approved')
                                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Lengkap</span>
                                                        @elseif($sub->status === 'rejected')
                                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Ditolak</span>
                                                        @else
                                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Belum Lengkap</span>
                                                        @endif
                                                    </td>

                                                    <td class="px-3.5 py-2.5">
                                                        @if(!empty($sub->rejection_reason))
                                                            <div class="p-2 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                                                                {{ $sub->rejection_reason }}
                                                            </div>
                                                        @else
                                                            <span class="text-slate-400 text-xs">—</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400 text-xs">Belum ada indikator untuk kategori ini.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic text-center py-6">Belum ada kategori penilaian aktif dari Master Admin.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
</div>

<!-- ==================== JAVASCRIPT ==================== -->
<script>
    function openSb() {
        document.getElementById('sb').classList.remove('-translate-x-full');
        document.getElementById('ov').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeSb() {
        document.getElementById('sb').classList.add('-translate-x-full');
        document.getElementById('ov').classList.add('hidden');
        document.body.style.overflow = '';
    }

    const titles = { dashboard: 'Dashboard OPD', penilaian: 'Form Penilaian Indikator' };
    function view(v) {
        document.getElementById('v-dashboard').classList.toggle('hidden', v !== 'dashboard');
        document.getElementById('v-penilaian').classList.toggle('hidden', v !== 'penilaian');
        document.getElementById('ttl').textContent = titles[v];
        document.getElementById('sub').classList.toggle('hidden', v !== 'penilaian');
        
        document.querySelectorAll('.nav-btn').forEach(b => {
            const isActive = b.dataset.view === v;
            b.classList.toggle('bg-blue-600', isActive);
            b.classList.toggle('text-white', isActive);
            b.classList.toggle('shadow-sm', isActive);
            b.classList.toggle('text-slate-300', !isActive);
        });

        closeSb();
        window.scrollTo(0, 0);

        if (v === 'dashboard') {
            setTimeout(initOpdChart, 50);
        }
    }

    function tab(id) {
        document.querySelectorAll('.tab-btn').forEach(b => {
            const on = b.dataset.tab == id;
            b.classList.toggle('bg-white', on);
            b.classList.toggle('text-blue-600', on);
            b.classList.toggle('font-bold', on);
            b.classList.toggle('border-t', on);
            b.classList.toggle('border-x', on);
            b.classList.toggle('text-slate-500', !on);
        });
        document.querySelectorAll('.tab-panel').forEach(p => {
            p.classList.toggle('hidden', p.dataset.panel != id);
        });
    }

    document.querySelectorAll('[data-view]').forEach(b => b.onclick = () => view(b.dataset.view));
    document.querySelectorAll('.tab-btn').forEach(b => b.onclick = () => tab(b.dataset.tab));
    document.querySelectorAll('[data-goto]').forEach(b => b.onclick = () => { view('penilaian'); tab(b.dataset.goto); });

    const bellBtn = document.getElementById('bell');
    const notifPopup = document.getElementById('pengumuman-notifikasi');
    if (bellBtn && notifPopup) {
        bellBtn.onclick = (e) => {
            e.stopPropagation();
            notifPopup.classList.toggle('hidden');
        };
        document.addEventListener('click', (e) => {
            if (!notifPopup.contains(e.target) && !bellBtn.contains(e.target)) {
                notifPopup.classList.add('hidden');
            }
        });
    }

    // AJAX Submit Indikator — stay di halaman penilaian tanpa redirect ke dashboard
    async function submitIndikator(indId, btn) {
        const form = document.getElementById('f' + indId);
        if (!form) return;

        const linkInput = btn.closest('tr').querySelector('[name="link_url"]');

        if (!linkInput || !linkInput.value.trim()) {
            showNotificationToast('Validasi Gagal', 'Tautan bukti fisik tidak boleh kosong.');
            return;
        }

        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Menyimpan…';

        const formData = new FormData(form);
        formData.set('link_url', linkInput.value.trim());

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (res.ok || res.redirected) {
                // Update badge status di kolom Status pada baris yang sama
                const row = btn.closest('tr');
                if (row) {
                    const statusCell = row.querySelector('td:nth-child(4)');
                    if (statusCell) {
                        statusCell.innerHTML = '<span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Belum Lengkap</span>';
                    }
                }
                btn.textContent = 'Update Berkas';
                showNotificationToast('Berkas Terkirim', 'Berkas berhasil dikirim. Menunggu verifikasi.');
            } else {
                throw new Error('Gagal menyimpan');
            }
        } catch (err) {
            showNotificationToast('Gagal', 'Terjadi kesalahan. Silakan coba lagi.');
            btn.textContent = originalText;
        }

        btn.disabled = false;
    }

    // AJAX Submit Postingan Berita — reload ke tab Berita, bukan ke Dashboard
    async function submitPost(btn) {
        const form = document.getElementById('f-post');
        const titleInput = document.getElementById('title');
        const urlInput = document.getElementById('url');
        const platformInput = document.getElementById('platform');

        if (!titleInput.value.trim() || !urlInput.value.trim()) {
            showNotificationToast('Validasi Gagal', 'Judul dan URL postingan wajib diisi.');
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Menyimpan…';

        const formData = new FormData(form);
        formData.set('title', titleInput.value.trim());
        formData.set('url', urlInput.value.trim());
        formData.set('platform', platformInput.value);

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (res.ok || res.redirected) {
                // Simpan tab aktif agar setelah reload kembali ke tab Berita
                const beritaTab = [...document.querySelectorAll('.tab-btn')].find(b => b.textContent.trim() === 'Berita');
                if (beritaTab) sessionStorage.setItem('activeTab', beritaTab.dataset.tab);
                sessionStorage.setItem('activeView', 'penilaian');
                window.location.reload();
            } else {
                throw new Error('Gagal');
            }
        } catch (err) {
            showNotificationToast('Gagal', 'Gagal menambah postingan. Silakan coba lagi.');
            btn.disabled = false;
            btn.textContent = 'Kirim (+5)';
        }
    }

    // LINE CHART RAPI (ANTI OVERFLOW & ANTI TUMPANG TINDIH)
    let opdChartInstance = null;

    function initOpdChart() {
        const canvas = document.getElementById('opdKepatuhanChart');
        if (!canvas) return;

        if (opdChartInstance) {
            opdChartInstance.destroy();
        }

        const ctx = canvas.getContext('2d');

        // 1. Data Asli Kategori Lengkap
        const rawCategories = [
            @foreach($catStats as $cs)
                "{{ addslashes($cs['cat']->name) }}",
            @endforeach
        ];

        // 2. Pemangkasan Nama Bersih untuk Tampilan X-Axis (Biar Gak Nabrak/Molor ke Kanan)
        const displayLabels = rawCategories.map(name => {
            let clean = name.replace(/^Informasi\s+(yang\s+berkaitan\s+dengan|mengenai|tentang)\s+/i, '');
            clean = clean.replace(/^Laporan\s+Tata\s+Cara\s+/i, '');
            if (clean.length > 18) {
                return clean.substring(0, 16) + '…';
            }
            return clean;
        });

        const dataLengkap = [
            @foreach($catStats as $cs)
                {{ $cs['l'] }},
            @endforeach
        ];

        const dataBelum = [
            @foreach($catStats as $cs)
                {{ $cs['b'] }},
            @endforeach
        ];

        const dataKosong = [
            @foreach($catStats as $cs)
                {{ $cs['n'] }},
            @endforeach
        ];

        opdChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: displayLabels,
                datasets: [
                    {
                        label: 'Lengkap',
                        data: dataLengkap,
                        borderColor: '#10b981',
                        backgroundColor: '#10b981',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4.5,
                        pointHoverRadius: 6.5,
                        tension: 0.25,
                        fill: false
                    },
                    {
                        label: 'Belum Lengkap',
                        data: dataBelum,
                        borderColor: '#f59e0b',
                        backgroundColor: '#f59e0b',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#f59e0b',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4.5,
                        pointHoverRadius: 6.5,
                        tension: 0.25,
                        fill: false
                    },
                    {
                        label: 'Tidak Ada',
                        data: dataKosong,
                        borderColor: '#f43f5e',
                        backgroundColor: '#f43f5e',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#f43f5e',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4.5,
                        pointHoverRadius: 6.5,
                        tension: 0.25,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 10,
                        titleFont: { size: 12, weight: 'bold', family: 'Plus Jakarta Sans' },
                        bodyFont: { size: 12, family: 'Plus Jakarta Sans' },
                        callbacks: {
                            // Munculkan nama lengkap resmi kategori saat di-hover kursor
                            title: function(tooltipItems) {
                                const idx = tooltipItems[0].dataIndex;
                                return rawCategories[idx] || tooltipItems[0].label;
                            },
                            label: function(context) {
                                return ` ${context.dataset.label}: ${context.parsed.y} Indikator`;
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
                            font: { family: 'Plus Jakarta Sans', size: 10, weight: '600' },
                            color: '#64748b',
                            maxRotation: 20,
                            minRotation: 0,
                            autoSkip: false
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Jumlah Indikator',
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
                            color: '#64748b',
                            padding: { bottom: 8 }
                        },
                        beginAtZero: true,
                        ticks: {
                            stepSize: 2,
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: 'bold' },
                            color: '#334155'
                        },
                        grid: { color: '#f1f5f9' },
                        border: { dash: [4, 4] }
                    }
                }
            }
        });
    }

    function showNotificationToast(title, message) {
        const toast = document.getElementById('realtime-toast');
        document.getElementById('toast-title').innerText = title;
        document.getElementById('toast-message').innerText = message;
        toast.classList.remove('hidden');
        setTimeout(() => { hideToast(); }, 6000);
    }

    function hideToast() {
        document.getElementById('realtime-toast').classList.add('hidden');
    }

    if (window.Echo) {
        window.Echo.private(`opd.{{ $opd->id }}`)
            .listen('.SubmissionReviewed', (e) => {
                showNotificationToast(e.title || 'Berkas Diverifikasi', e.message);
            });

        window.Echo.channel('announcements')
            .listen('.AnnouncementCreated', (e) => {
                showNotificationToast('Pengumuman Baru: ' + e.title, e.content);
            });
    }

    document.addEventListener("DOMContentLoaded", function () {
        // Restore view & tab jika ada yang disimpan di sessionStorage (misal setelah submit berita)
        const savedView = sessionStorage.getItem('activeView');
        const savedTab  = sessionStorage.getItem('activeTab');
        sessionStorage.removeItem('activeView');
        sessionStorage.removeItem('activeTab');

        if (savedView === 'penilaian') {
            view('penilaian');
            if (savedTab) tab(savedTab);
        } else {
            view(location.hash === '#penilaian' ? 'penilaian' : 'dashboard');
        }

        initOpdChart();
    });

    document.addEventListener("livewire:navigated", function () {
        initOpdChart();
        view(location.hash === '#penilaian' ? 'penilaian' : 'dashboard');
    });
</script>
</body>
</html>