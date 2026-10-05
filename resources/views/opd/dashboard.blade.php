<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Dashboard OPD - SIMONEVKOM</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style type="text/tailwindcss">
@layer components{
body{font-family:Inter,ui-sans-serif,system-ui,sans-serif}
.card{@apply rounded-xl bg-white shadow-[0_3px_10px_rgba(30,60,120,.2)];background-image:linear-gradient(135deg,#fff 45%,#e6f0ff)}
.ic{@apply h-5 w-5 shrink-0 fill-none stroke-current stroke-2;stroke-linecap:round;stroke-linejoin:round}
.pill{@apply rounded-full px-3 py-1 text-xs font-semibold}
.th{@apply px-3 py-2 text-left text-xs font-bold}
.nav{@apply flex w-full items-center gap-3 rounded-lg px-4 py-2.5 text-left text-sm font-semibold}
}
html{overflow-x:hidden}
</style>
</head>
<body class="min-h-screen overflow-x-hidden bg-white text-slate-800">
<svg width="0" height="0" class="absolute"><defs>
<symbol id="i-home" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8M5 9.5V20h5v-6h4v6h5V9.5"/></symbol>
<symbol id="i-clip" viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 3h6v3H9zM9 12h6M9 16h6"/></symbol>
<symbol id="i-out" viewBox="0 0 24 24"><path d="M10 4H5v16h5M15 8l4 4-4 4M19 12H9"/></symbol>
<symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0112 0v4l2 3H4l2-3zM10 19a2 2 0 004 0"/></symbol>
<symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="10" r="3"/><path d="M6 19c1-3 3-4 6-4s5 1 6 4"/></symbol>
<symbol id="i-doc" viewBox="0 0 24 24"><rect x="4" y="3" width="14" height="18" rx="1"/><path d="M8 8h6M8 12h6M8 16h3"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M8 12l3 3 5-6"/></symbol>
<symbol id="i-warn" viewBox="0 0 24 24"><path d="M12 3l10 18H2z"/><path d="M12 10v5M12 18v.01"/></symbol>
<symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-4 8-8 9-4-1-8-4-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></symbol>
<symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
<symbol id="i-ext" viewBox="0 0 24 24"><path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/></symbol>
<symbol id="i-chev" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></symbol>
<symbol id="i-reset" viewBox="0 0 24 24"><path d="M4 12a8 8 0 108-8H7M7 1L4 4l3 3"/></symbol>
<symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
<symbol id="i-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
</defs></svg>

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
    $total = $catStats->sum('t'); $cL = $catStats->sum('l'); $cB = $catStats->sum('b'); $cN = $catStats->sum('n');
    $diinput = $cL + $cB;
    $dA = $p($cL, $total); $dB = $dA + $p($cB, $total);
@endphp

<!-- Overlay sidebar (mobile) -->
<div id="ov" class="fixed inset-0 z-30 hidden bg-black/40 md:hidden"></div>

<!-- Sidebar -->
<aside id="sb" class="fixed inset-y-0 left-0 z-40 w-56 -translate-x-full bg-[#16396f] text-white transition-transform duration-200 md:translate-x-0">
    <div class="flex items-center gap-3 border-b border-white/30 px-5 py-5">
        <img src="{{ asset('images/logo-pemda.png') }}" alt="Logo" class="h-9 w-9 shrink-0 rounded-full bg-white object-contain">
        <b class="flex-1 text-lg tracking-wide">SIMONEVKOM</b>
        <button id="sb-close" type="button" class="md:hidden" aria-label="Tutup menu"><svg class="ic"><use href="#i-x"/></svg></button>
    </div>
    <nav class="space-y-1 p-3">
        <button type="button" data-view="dashboard" class="nav"><svg class="ic"><use href="#i-home"/></svg>Dashboard</button>
        <button type="button" data-view="penilaian" class="nav"><svg class="ic"><use href="#i-clip"/></svg>Penilaian</button>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav hover:bg-white/10"><svg class="ic"><use href="#i-out"/></svg>Logout</button>
        </form>
    </nav>
</aside>

<div class="min-w-0 md:pl-56">
    <!-- Topbar -->
    <header class="relative flex items-start justify-between gap-3 px-4 pt-5 sm:px-6">
        <div class="flex min-w-0 items-start gap-3">
            <button id="burger" type="button" class="mt-0.5 text-[#1a3f7a] md:hidden" aria-label="Buka menu"><svg class="ic h-6 w-6"><use href="#i-menu"/></svg></button>
            <div class="min-w-0">
                <h1 id="ttl" class="text-xl font-bold text-[#1a3f7a]">Dashboard</h1>
                <p id="sub" class="hidden text-xs text-[#1a3f7a] sm:text-sm">Lengkapi penilaian berdasarkan indikator yang tersedia</p>
            </div>
        </div>
       <div class="flex shrink-0 items-center gap-3 text-[#1a3f7a] sm:gap-5">
            <button id="bell" type="button" class="relative" aria-label="Notifikasi">
                <svg class="ic h-6 w-6 fill-current"><use href="#i-bell"/></svg>
                @if(isset($unreadCount) && $unreadCount > 0)
                    <span class="absolute right-0 top-0 h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
                @endif
            </button>
            <b class="hidden text-lg sm:inline">Admin</b>
            <svg class="ic h-8 w-8 sm:h-9 sm:w-9"><use href="#i-user"/></svg>
        </div>

        <!-- Popup Notifikasi -->
<div id="pengumuman-notifikasi" class="absolute right-2 top-14 z-30 hidden w-[min(92vw,560px)] rounded-md border border-slate-300 bg-white shadow-lg sm:right-16">
    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-3">
        <h3 class="font-bold text-slate-900">Notifikasi</h3>
        @if($unreadCount > 0)
            <span class="text-xs bg-red-100 text-red-600 px-2.5 py-0.5 rounded-full font-bold">
                {{ $unreadCount }} Belum Dibaca
            </span>
        @else
            <span class="text-xs bg-slate-100 text-slate-500 px-2.5 py-0.5 rounded-full font-medium">
                Semua Sudah Dibaca
            </span>
        @endif
    </div>
    
    <div class="max-h-[70vh] space-y-3 overflow-y-auto p-4">
        @forelse($notifications as $notif)
            <div class="relative rounded-md p-4 text-sm transition-all {{ !$notif->is_read ? 'bg-[#d8e2ee] border-l-4 border-blue-600' : 'bg-slate-50 border border-slate-200 opacity-75' }}">
                
                <div class="flex items-center gap-2 font-bold text-slate-800">
                    @if(!$notif->is_read)
                        <span class="inline-block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
                    @endif
                    
                    <span class="min-w-0 break-words">{{ $notif->title }}</span>
                </div>
                
                @if($notif->message)
                    <p class="mt-1 break-words pl-5 text-slate-600">{{ $notif->message }}</p>
                @endif
                
                <div class="mt-2 flex items-center justify-between pl-5 text-xs text-slate-500">
                    <span>{{ $notif->created_at->diffForHumans() }}</span>
                    
                    @if(!$notif->is_read)
                        <form action="{{ route('opd.notifications.read', $notif->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="font-semibold text-blue-700 hover:text-blue-900 hover:underline cursor-pointer">
                                Tandai Dibaca
                            </button>
                        </form>
                    @else
                        <span class="italic text-slate-400">Sudah dibaca</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="py-8 text-center text-sm text-slate-500">
                <p>Tidak ada riwayat notifikasi.</p>
            </div>
        @endforelse
    </div>
</div>
    </header>

    <main class="space-y-5 px-4 pb-12 pt-4 sm:px-6">
        @if(session('success'))<p class="rounded-md bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">{{ session('success') }}</p>@endif
        @if(session('error'))<p class="rounded-md bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">{{ session('error') }}</p>@endif
        @if($errors->any())<p class="rounded-md bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">{{ $errors->first() }}</p>@endif

        <!-- ============ VIEW: DASHBOARD ============ -->
        <div id="v-dashboard" class="space-y-5">
            <section class="card flex items-center justify-between gap-3 px-4 py-4 sm:px-6">
                <div class="min-w-0">
                    <p class="text-slate-600">Selamat Datang,</p>
                    <h2 class="text-xl font-bold text-black sm:text-2xl">Admin OPD</h2>
                    <p class="text-xs text-[#2f6bc4] sm:text-sm">Sistem Informasi Monitoring dan Evaluasi Keterbukaan Informasi Publik</p>
                </div>
                <svg viewBox="0 0 120 90" class="h-16 w-20 shrink-0 sm:h-24 sm:w-32"><rect x="10" y="25" width="45" height="60" fill="#2f5fa8"/><rect x="50" y="5" width="50" height="80" fill="#3f7bc9"/><path d="M20 35h25M20 47h25M20 59h25M20 71h25M60 15h30M60 27h30M60 39h30M60 51h30M60 63h30M60 75h30" stroke="#fff" stroke-width="5" stroke-dasharray="5 4"/><path d="M0 85h120" stroke="#2f5fa8" stroke-width="3"/></svg>
            </section>

            <section class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                <div class="card px-3 py-3 text-center sm:px-4">
                    <div class="flex items-center justify-center gap-2 text-xs font-semibold sm:text-sm"><svg class="ic h-6 w-6 text-[#2f5fa8] sm:h-7 sm:w-7"><use href="#i-doc"/></svg>Total Indikator</div>
                    <p class="text-3xl font-bold text-[#16396f] sm:text-4xl">{{ $total }}</p>
                </div>
                <div class="card px-3 py-3 text-center sm:px-4">
                    <div class="flex items-center justify-center gap-2 text-xs font-semibold sm:text-sm"><svg class="ic h-6 w-6 text-emerald-500"><use href="#i-check"/></svg>Sudah Diinput</div>
                    <p class="text-3xl font-bold text-[#16396f] sm:text-4xl">{{ $diinput }} <span class="text-xs font-medium text-emerald-500">({{ round($p($diinput, $total)) }}%)</span></p>
                </div>
                <div class="card px-3 py-3 text-center sm:px-4">
                    <div class="flex items-center justify-center gap-2 text-xs font-semibold sm:text-sm"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-amber-400 text-sm font-bold text-white">!</span>Belum Diinput</div>
                    <p class="text-3xl font-bold text-[#16396f] sm:text-4xl">{{ $cN }} <span class="text-xs font-medium text-amber-400">({{ round($p($cN, $total)) }}%)</span></p>
                </div>
                <div class="card px-3 py-3 text-center sm:px-4">
                    <div class="flex items-center justify-center gap-2 text-xs font-semibold sm:text-sm"><svg class="ic h-6 w-6 text-emerald-500"><use href="#i-shield"/></svg>Kepatuhan</div>
                    <p class="text-3xl font-bold text-[#16396f] sm:text-4xl">{{ $myScore }}%</p>
                </div>
            </section>

            <!-- Grafik Kepatuhan -->
            <section class="card min-w-0 p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <h3 class="text-sm font-bold">Grafik Kepatuhan</h3>
                    <div class="flex flex-wrap gap-x-3 gap-y-1 text-[10px]">
                        <span class="flex items-center gap-1"><i class="h-2 w-2 rounded-full bg-[#1fb11a]"></i>Lengkap</span>
                        <span class="flex items-center gap-1"><i class="h-2 w-2 rounded-full bg-[#f7c51f]"></i>Belum Lengkap</span>
                        <span class="flex items-center gap-1"><i class="h-2 w-2 rounded-full bg-[#ee3d34]"></i>Tidak Ada</span>
                        <span class="flex items-center gap-1"><i class="h-2 w-2 rounded-full bg-slate-300"></i>Tidak Relevan</span>
                    </div>
                </div>
                <div class="mt-2 flex gap-2 sm:gap-3">
                    <div class="flex h-[170px] flex-col justify-between text-[10px] font-bold sm:text-xs"><span>100</span><span>80</span><span>60</span><span>40</span><span>20</span><span>0</span></div>
                    <div class="flex min-w-0 flex-1 justify-around gap-1">
                        @foreach($catStats as $cs)
                            <div class="flex min-w-0 flex-1 flex-col items-center">
                                <div class="flex h-[170px] items-end gap-0.5 border-b border-slate-300 sm:gap-1">
                                    <i class="w-2 rounded-t bg-[#1fb11a] sm:w-3.5" style="height: {{ $p($cs['l'], $cs['t']) }}%"></i>
                                    <i class="w-2 rounded-t bg-[#f7c51f] sm:w-3.5" style="height: {{ $p($cs['b'], $cs['t']) }}%"></i>
                                    <i class="w-2 rounded-t bg-[#ee3d34] sm:w-3.5" style="height: {{ $p($cs['n'], $cs['t']) }}%"></i>
                                    <i class="w-2 rounded-t bg-slate-300 sm:w-3.5" style="height: 0%"></i>
                                </div>
                                <span class="mt-1 w-full break-words text-center text-[9px] leading-tight sm:max-w-[90px] sm:text-[10px]">{{ $cs['cat']->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="grid gap-5 lg:grid-cols-[1.2fr_1fr]">
                <div class="card min-w-0 p-4 sm:p-5">
                    <h3 class="mb-3 text-sm font-bold">Ringkasan Per Kategori</h3>
                    <ul class="space-y-3 text-sm">
                        @foreach($catStats as $i => $cs)
                            <li class="flex items-center gap-3">
                                <i class="h-3.5 w-3.5 shrink-0 rounded-full {{ $cs['p'] >= 50 ? 'bg-[#1fb11a]' : 'bg-[#f7c51f]' }}"></i>
                                <span class="min-w-0 flex-1">{{ $cs['cat']->name }}</span>
                                <span class="shrink-0 text-xs sm:text-sm">{{ $cs['l'] }} / {{ $cs['t'] }} ({{ number_format($cs['p'], 2, ',', '.') }}%)</span>
                                <button type="button" data-goto="{{ $cs['cat']->id }}" aria-label="Buka kategori"><svg class="ic h-4 w-4 text-slate-500"><use href="#i-chev"/></svg></button>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="card min-w-0 p-4 sm:p-5">
                    <h3 class="mb-3 text-sm font-bold">Rekap Status Penilaian</h3>
                    <div class="flex flex-wrap items-center justify-around gap-4">
                        <div class="relative h-40 w-40 rounded-full" style="background: conic-gradient(#1fb11a 0 {{ $dA }}%, #f7ec1f {{ $dA }}% {{ $dB }}%, #ee3d34 {{ $dB }}% 100%)">
                            <div class="absolute inset-[24%] rounded-full bg-white"></div>
                        </div>
                        <ul class="space-y-1 text-xs">
                            <li class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-[#1fb11a]"></i>Lengkap</li>
                            <li class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-[#f7ec1f]"></i>Belum Lengkap</li>
                            <li class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-[#ee3d34]"></i>Tidak Ada</li>
                            <li class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-slate-300"></i>Tidak Relevan</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Pengumuman -->
            <section class="card min-w-0 p-4 sm:p-5">
                <h3 class="mb-3 text-sm font-bold">Pengumuman Resmi Dinkominfo</h3>
                @forelse($announcements as $ann)
                    <div class="mb-2 border-l-4 border-[#3f7bc9] pl-3 text-sm">
                        <p class="font-semibold">{{ $ann->title }} <span class="text-xs font-normal text-slate-400">({{ $ann->created_at->format('d M Y') }})</span></p>
                        <p class="break-words text-slate-600">{{ $ann->content }}</p>
                    </div>
                @empty
                    <p class="text-sm italic text-slate-500">Belum ada pengumuman resmi yang diterbitkan.</p>
                @endforelse
            </section>

            <!-- Leaderboard -->
            <section class="card min-w-0 p-4 sm:p-5">
                <h3 class="mb-3 text-sm font-bold">Leaderboard 10 Besar Kepatuhan OPD</h3>
                <table class="w-full table-fixed text-sm">
                    <thead class="bg-slate-200"><tr><th class="th w-14 sm:w-16">Rank</th><th class="th">Nama OPD</th><th class="th w-20 sm:w-32">Total Skor</th></tr></thead>
                    <tbody>
                        @forelse($top10Opds as $rank => $item)
                            <tr class="border-t border-slate-200 {{ $item->id === $opd->id ? 'bg-yellow-50 font-bold' : '' }}">
                                <td class="px-3 py-2">#{{ $rank + 1 }}</td>
                                <td class="break-words px-3 py-2">{{ $item->nama_opd }} @if($item->id === $opd->id)<span class="text-xs text-[#2f6bc4]">(Instansi Anda)</span>@endif</td>
                                <td class="px-3 py-2">{{ $item->total_score }}%</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-3 py-5 text-center text-slate-500">Belum ada data peringkat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>

        <!-- ============ VIEW: PENILAIAN ============ -->
        <div id="v-penilaian" class="hidden space-y-5">
            <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_200px]">
                <section class="card min-w-0 px-4 py-4 sm:px-6 lg:col-start-1">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex min-w-0 items-center gap-4">
                            <img src="{{ asset('images/logo-pemda.png') }}" alt="Logo" class="h-14 w-14 shrink-0 rounded-full object-contain">
                            <div class="min-w-0 text-[11px] leading-snug text-slate-600">
                                <p class="text-sm font-bold text-slate-900">{{ $opd->nama_opd }}</p>
                                <p>Kode OPD: {{ $opd->kode_opd }}</p>
                                @if(!empty($opd->website))<p class="break-all text-[#1a4fa0] underline">{{ $opd->website }}</p>@endif
                                <p class="flex flex-wrap items-center gap-x-3">@if(!empty($opd->telepon))<span class="flex items-center gap-1"><svg class="ic h-3 w-3" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>{{ $opd->telepon }}</span>@endif @if(!empty($opd->email))<span class="flex items-center gap-1 break-all"><svg class="ic h-3 w-3" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>{{ $opd->email }}</span>@endif</p>
                            </div>
                        </div>
                        <div class="grid w-full grid-cols-4 divide-x divide-slate-200 overflow-hidden rounded-md border border-slate-200 bg-white text-center sm:flex sm:w-auto">
                            <div class="px-1 py-1.5 sm:w-24 sm:px-3"><p class="text-[8px] font-bold sm:text-[9px]">Total Indikator</p><p class="text-xl font-semibold text-[#16396f] sm:text-2xl">{{ $total }}</p></div>
                            <div class="px-1 py-1.5 sm:w-24 sm:px-3"><p class="text-[8px] font-bold sm:text-[9px]">Lengkap</p><p class="text-xl font-semibold text-[#16396f] sm:text-2xl">{{ $cL }}</p></div>
                            <div class="px-1 py-1.5 sm:w-24 sm:px-3"><p class="text-[8px] font-bold sm:text-[9px]">Belum Lengkap</p><p class="text-xl font-semibold text-[#16396f] sm:text-2xl">{{ $cB }}</p></div>
                            <div class="px-1 py-1.5 sm:w-24 sm:px-3"><p class="text-[8px] font-bold sm:text-[9px]">Tidak Ada</p><p class="text-xl font-semibold text-[#16396f] sm:text-2xl">{{ $cN }}</p></div>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px]">
                        <b>Progres Penilaian:</b>
                        <div class="order-last h-3 w-full rounded-full bg-slate-200 sm:order-none sm:w-auto sm:flex-1"><div class="h-3 rounded-full bg-gradient-to-r from-emerald-700 to-emerald-400" style="width: {{ $progressPercent }}%"></div></div>
                        <span class="text-slate-500">{{ $diinput }}/{{ $total }} Indikator</span>
                        <b class="text-xl text-emerald-500">{{ $progressPercent }}%</b>
                    </div>
                </section>

                <section class="min-w-0 lg:col-start-1">
                    <div class="flex flex-wrap">
                        @foreach($tabs as $i => $cs)
                            <button type="button" data-tab="{{ $cs['cat']->id }}" class="tab-btn border border-slate-300 px-3 py-1.5 text-[11px] font-semibold sm:px-4 {{ $i === 0 ? 'bg-[#e3ecf8] text-[#16396f]' : 'bg-white' }}">{{ $cs['cat']->name }}</button>
                        @endforeach
                    </div>
                    <div class="card min-w-0 rounded-tl-none p-4 sm:p-5">
                        @forelse($tabs as $i => $cs)
                            @php $cat = $cs['cat']; @endphp
                            <div data-panel="{{ $cat->id }}" class="tab-panel {{ $i === 0 ? '' : 'hidden' }}">
                                <p class="font-semibold">{{ chr(65 + $i) }}. {{ $cat->name }}</p>
                                @if(!empty($cat->deadline))
                                <p class="mb-3 text-xs text-slate-500">Bobot {{ $cat->weight }}% · Tenggat {{ \Carbon\Carbon::parse($cat->deadline)->format('d M Y, H:i') }} WIB · {{ $cat->description }}</p>
                                @endif

                                @if(strcasecmp(trim($cat->name), 'Berita') === 0)
                                    {{-- Tab Berita --}}
                                    <div class="overflow-x-auto">
                                        <table class="w-full min-w-[640px] text-sm">
                                            <thead class="bg-slate-200">
                                                <tr>
                                                    <th class="th w-10">No.</th>
                                                    <th class="th">Judul Postingan</th>
                                                    <th class="th">Link Bukti</th>
                                                    <th class="th w-44">Jenis Berita</th>
                                                    <th class="th w-32">Poin</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($posts as $idx => $post)
                                                    <tr class="border-t border-slate-200 align-top">
                                                        <td class="px-3 py-2.5">{{ $idx + 1 }}</td>
                                                        <td class="px-3 py-2.5">{{ $post->title }}</td>
                                                        <td class="px-3 py-2.5">
                                                            <div class="flex items-center gap-2">
                                                                <input type="url" value="{{ $post->url }}" readonly class="w-full min-w-[150px] rounded bg-[#dbe7f7] px-2 py-1 text-xs text-[#1a4fa0] underline">
                                                                <a href="{{ $post->url }}" target="_blank" aria-label="Buka tautan" class="text-slate-600"><svg class="ic h-4 w-4"><use href="#i-ext"/></svg></a>
                                                            </div>
                                                        </td>
                                                        <td class="px-3 py-2.5"><span class="pill bg-[#dbe7f7] text-[#16396f]">{{ $post->platform === 'instagram' ? 'Sosmed (Instagram)' : 'Website' }}</span></td>
                                                        <td class="px-3 py-2.5">
                                                            <div class="flex items-center gap-2">
                                                                <b class="text-emerald-600">+{{ $post->points }}</b>
                                                                <form action="{{ route('opd.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus tautan ini?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <tr class="border-t border-slate-200 bg-slate-50 align-top">
                                                    <td class="px-3 py-2.5">{{ $posts->count() + 1 }}</td>
                                                    <td class="px-3 py-2.5"><input form="f-post" type="text" name="title" id="title" placeholder="Judul postingan" class="w-full min-w-[140px] rounded bg-[#dbe7f7] px-2 py-1 text-xs" required></td>
                                                    <td class="px-3 py-2.5"><input form="f-post" type="url" name="url" id="url" placeholder="https://..." class="w-full min-w-[150px] rounded bg-[#dbe7f7] px-2 py-1 text-xs" required></td>
                                                    <td class="px-3 py-2.5">
                                                        <select form="f-post" name="platform" id="platform" class="w-full rounded bg-[#dbe7f7] px-2 py-1 text-xs" required>
                                                            <option value="instagram">Sosmed (Instagram)</option>
                                                            <option value="website">Website</option>
                                                        </select>
                                                    </td>
                                                    <td class="px-3 py-2.5">
                                                        <form id="f-post" action="{{ route('opd.posts.store') }}" method="POST" class="hidden">@csrf</form>
                                                        <button type="submit" form="f-post" class="rounded bg-[#16396f] px-3 py-1 text-xs font-semibold text-white">Kirim (+5)</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p class="mt-2 text-xs text-slate-500">{{ $posts->count() }} tautan · {{ $publicationPoints }} poin</p>

                                @else
                                    {{-- Tab Indikator biasa --}}
                                    <div class="overflow-x-auto">
                                        <table class="w-full min-w-[700px] text-sm">
                                            <thead class="bg-slate-200">
                                                <tr>
                                                    <th class="th w-10">No.</th>
                                                    <th class="th">Indikator</th>
                                                    <th class="th">Link Bukti</th>
                                                    <th class="th w-36">Status Penilaian</th>
                                                    <th class="th">Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($cat->indicators as $idx => $ind)
                                                    @php
                                                        $sub  = $ind->submissions->first();
                                                        $lock = $sub && $sub->status === 'approved';
                                                        $rejected = $sub && $sub->status === 'rejected';
                                                        // Tampilkan button jika belum approved (null, pending, rejected)
                                                        $showBtn = !$lock;
                                                    @endphp
                                                    <tr class="border-t border-slate-200 align-top">
                                                        <td class="px-3 py-2.5">{{ $idx + 1 }}</td>

                                                        {{-- Indikator --}}
                                                        <td class="px-3 py-2.5">
                                                            {{ $ind->name }}
                                                            <span class="block text-[11px] text-slate-400">{{ $ind->description ?? '-' }} · Bobot {{ $ind->weight }}%</span>
                                                        </td>

                                                        {{-- Link Bukti + form + button (jika bukan approved) --}}
                                                        <td class="px-3 py-2.5">
                                                            @unless($lock)
                                                                <form id="f{{ $ind->id }}" action="{{ route('opd.submission.store', $ind->id) }}" method="POST" class="hidden">@csrf</form>
                                                            @endunless
                                                            <div class="flex items-center gap-2">
                                                                <input
                                                                    type="url"
                                                                    name="link_url"
                                                                    @unless($lock) form="f{{ $ind->id }}" @else readonly @endunless
                                                                    value="{{ $sub->link_url ?? '' }}"
                                                                    placeholder="https://drive.google.com/..."
                                                                    class="w-full min-w-[150px] rounded bg-[#dbe7f7] px-2 py-1 text-xs text-[#1a4fa0] underline placeholder:no-underline"
                                                                    required
                                                                >
                                                                <a href="{{ $sub->link_url ?? '#' }}" target="_blank" aria-label="Buka tautan" class="text-slate-600"><svg class="ic h-4 w-4"><use href="#i-ext"/></svg></a>
                                                            </div>
                                                            {{-- Button: hanya tampil jika BUKAN approved --}}
                                                            @unless($lock)
                                                                <input type="hidden" name="notes_opd" form="f{{ $ind->id }}" value="{{ $sub->notes_opd ?? '' }}">
                                                                <div class="mt-1.5">
                                                                    <button type="submit" form="f{{ $ind->id }}" class="rounded bg-[#16396f] px-3 py-1 text-xs font-semibold text-white">
                                                                        {{ $sub ? 'Update' : 'Kirim' }}
                                                                    </button>
                                                                </div>
                                                            @endunless
                                                        </td>

                                                        {{-- Status Penilaian --}}
                                                        <td class="px-3 py-2.5">
                                                            @if(!$sub)
                                                                <span class="pill bg-red-100 text-red-600">Tidak Ada</span>
                                                            @elseif($sub->status === 'approved')
                                                                <span class="pill bg-[#dbe7f7] text-[#16396f]">Lengkap</span>
                                                            @elseif($sub->status === 'rejected')
                                                                <span class="pill bg-red-100 text-red-600">Ditolak</span>
                                                            @else
                                                                <span class="pill bg-amber-100 text-amber-700">Belum Lengkap</span>
                                                            @endif
                                                        </td>

                                                        {{-- Keterangan: feedback/rejection_reason dari superadmin --}}
                                                        <td class="px-3 py-2.5">
                                                            @if(!empty($sub->rejection_reason))
                                                                <div class="rounded bg-[#dbe7f7] px-2 py-1.5 text-[11px] leading-snug text-[#16396f]">
                                                                    {{ $sub->rejection_reason }}
                                                                </div>
                                                            @else
                                                                <span class="text-[11px] text-slate-400">—</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="5" class="px-3 py-6 text-center italic text-slate-500">Belum ada indikator untuk kategori ini.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="italic text-slate-500">Belum ada tugas/kategori yang aktif dari Master Admin.</p>
                        @endforelse
                        <div class="mt-4">
                            <button type="button" id="reset" class="flex items-center gap-2 rounded-md px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-100"><svg class="ic h-4 w-4"><use href="#i-reset"/></svg>Reset</button>
                        </div>
                    </div>
                </section>

                <aside class="min-w-0 space-y-3 lg:col-start-2 lg:row-start-2">
                    <div class="card p-4 text-xs">
                        <h4 class="mb-2 text-sm font-bold">Ringkasan Penilaian</h4>
                        <p class="flex justify-between py-1"><span>Total Indikator</span><b>{{ $total }}</b></p>
                        <p class="flex justify-between py-1"><span>Lengkap</span><b>{{ $cL }}</b></p>
                        <p class="flex justify-between py-1"><span>Belum Lengkap</span><b>{{ $cB }}</b></p>
                        <hr class="my-2">
                        <p class="font-bold">Nilai Kepatuhan</p>
                        <p class="text-right text-[11px] font-bold text-emerald-500">{{ $myScore }}%</p>
                    </div>
                    <div class="rounded-md bg-[#f3e6b0] p-3 text-[11px]">
                        <p class="font-bold">Tips Penilaian</p>
                        <p>Pastikan untuk mengecek link bukti pada setiap indikator sebelum mengirimkan penilaian.</p>
                    </div>
                </aside>
            </div>
        </div>
    </main>
</div>

<script>
    const $ = s => document.querySelectorAll(s);
    const titles = { dashboard: 'Dashboard', penilaian: 'Form Penilaian OPD' };
    const sb = $('#sb')[0], ov = $('#ov')[0];
    const openSb = () => { sb.classList.remove('-translate-x-full'); ov.classList.remove('hidden'); };
    const closeSb = () => { sb.classList.add('-translate-x-full'); ov.classList.add('hidden'); };
    $('#burger')[0].onclick = openSb;
    $('#sb-close')[0].onclick = closeSb;
    ov.onclick = closeSb;
    function view(v) {
        $('#v-dashboard')[0].classList.toggle('hidden', v !== 'dashboard');
        $('#v-penilaian')[0].classList.toggle('hidden', v !== 'penilaian');
        $('#ttl')[0].textContent = titles[v];
        $('#sub')[0].classList.toggle('hidden', v !== 'penilaian');
        $('[data-view]').forEach(b => b.classList.toggle('bg-[#3f7bc9]', b.dataset.view === v));
        closeSb();
        window.scrollTo(0, 0);
    }
    function tab(id) {
        $('.tab-btn').forEach(b => { const on = b.dataset.tab == id; b.classList.toggle('bg-[#e3ecf8]', on); b.classList.toggle('text-[#16396f]', on); b.classList.toggle('bg-white', !on); });
        $('.tab-panel').forEach(p => p.classList.toggle('hidden', p.dataset.panel != id));
    }
    $('[data-view]').forEach(b => b.onclick = () => view(b.dataset.view));
    $('.tab-btn').forEach(b => b.onclick = () => tab(b.dataset.tab));
    $('[data-goto]').forEach(b => b.onclick = () => { view('penilaian'); tab(b.dataset.goto); });
    $('#reset')[0].onclick = () => $('.tab-panel:not(.hidden) input[form]').forEach(i => i.value = i.defaultValue);
    const np = $('#pengumuman-notifikasi')[0];
    $('#bell')[0].onclick = e => { e.stopPropagation(); np.classList.toggle('hidden'); };
    document.onclick = e => { if (!np.contains(e.target)) np.classList.add('hidden'); };
    view(location.hash === '#penilaian' ? 'penilaian' : 'dashboard');
</script>
</body>
</html>