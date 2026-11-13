<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Laporan Kepatuhan & Evaluasi - SIMONEVKOM</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>

    <style>
        #sidebar { transition: transform 0.28s cubic-bezier(.4, 0, .2, 1); }
        @media (min-width: 1024px) {
            #sidebar { position: relative !important; transform: none !important; }
            #sidebar-overlay, #hamburger-btn { display: none !important; }
        }
        @media (max-width: 1023px) {
            #sidebar { position: fixed; top: 0; left: 0; z-index: 50; transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 font-sans antialiased">

<div id="sidebar-overlay" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden" onclick="closeSidebar()"></div>

<div class="flex h-screen overflow-hidden">

    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col overflow-y-auto min-w-0 bg-[#f8fafc]">

        <!-- TOP BAR -->
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-6 py-3.5 flex items-center justify-between shrink-0 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="hamburger-btn" onclick="openSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-base md:text-lg font-bold text-slate-900 tracking-tight">Laporan Rekap Kepatuhan OPD</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">Monitoring dan cetak rekap kepatuhan serta evaluasi publikasi dinas.</p>
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="text-xs font-semibold text-slate-700">Admin</span>
                <div class="w-8 h-8 rounded-full border border-slate-800 flex items-center justify-center text-slate-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
        </header>

        <!-- CONTAINER BODY -->
        <div class="p-4 md:p-6 space-y-4 max-w-[1600px] mx-auto w-full">

            <!-- FORM FILTER MODERN -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 md:p-5">
                <h3 class="font-bold text-slate-900 text-xs md:text-sm mb-3">Filter Data Laporan</h3>
                <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 items-end">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tahun Penilaian</label>
                        <select name="tahun" class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-xs bg-slate-50/50 focus:bg-white focus:ring-1 focus:ring-blue-500 outline-none">
                            @foreach([2024, 2025, 2026, 2027] as $thn)
                                <option value="{{ $thn }}" {{ $selectedYear == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pilih OPD</label>
                        <select name="opd_id" class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-xs bg-slate-50/50 focus:bg-white focus:ring-1 focus:ring-blue-500 outline-none">
                            <option value="">-- Semua OPD --</option>
                            @foreach($listOpd as $o)
                                <option value="{{ $o->id }}" {{ $selectedOpd == $o->id ? 'selected' : '' }}>{{ $o->nama_opd }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pilih Kategori</label>
                        <select name="category_id" class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-xs bg-slate-50/50 focus:bg-white focus:ring-1 focus:ring-blue-500 outline-none">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($listCategory as $c)
                                <option value="{{ $c->id }}" {{ $selectedCategory == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-1.5 px-3 rounded-lg text-xs font-semibold shadow-2xs transition-colors">
                            Terapkan
                        </button>
                        <a href="{{ route('admin.reports.index') }}" class="px-3 py-1.5 border border-slate-200 text-slate-600 rounded-lg text-xs font-medium hover:bg-slate-50 transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- TABEL HASIL & EKSPOR -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="text-xs bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full font-bold border border-blue-100">Tahun: {{ $selectedYear }}</span>
                        <span class="text-xs bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-full font-medium">{{ count($opds) }} OPD</span>
                    </div>
                    
                    <div class="flex gap-2">
                        <a href="{{ route('admin.reports.print-pdf', request()->query()) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-2xs transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Cetak PDF</span>
                        </a>
                        <a href="{{ route('admin.reports.export-excel', request()->query()) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-2xs transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Ekspor Excel</span>
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50/75 text-slate-500 font-semibold border-b border-slate-100 text-[11px] uppercase tracking-wider">
                                <th class="px-3.5 py-2.5 w-10 text-center">No</th>
                                <th class="px-3.5 py-2.5 hidden sm:table-cell w-24 text-center">Kode</th>
                                <th class="px-3.5 py-2.5">Nama OPD</th>
                                <th class="px-3.5 py-2.5 hidden md:table-cell text-center">Skor Kepatuhan</th>
                                <th class="px-3.5 py-2.5 hidden md:table-cell text-center">Total Post</th>
                                <th class="px-3.5 py-2.5 text-center">Skor Akhir</th>
                                <th class="px-3.5 py-2.5 text-center">Predikat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($opds as $idx => $row)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-3.5 py-2.5 text-center text-slate-400 font-medium">{{ $idx + 1 }}</td>
                                    <td class="px-3.5 py-2.5 text-center hidden sm:table-cell">
                                        <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-[11px]">{{ $row->kode_opd }}</span>
                                    </td>
                                    <td class="px-3.5 py-2.5">
                                        <p class="font-semibold text-slate-800 text-xs md:text-sm leading-snug">{{ $row->nama_opd }}</p>
                                        <p class="md:hidden text-[10px] text-slate-400 mt-0.5">
                                            Kepatuhan: <span class="text-blue-600 font-bold">{{ $row->compliance_score }}%</span> · Post: {{ $row->total_posts }}
                                        </p>
                                    </td>
                                    <td class="px-3.5 py-2.5 font-bold text-blue-600 hidden md:table-cell text-center">{{ $row->compliance_score }}%</td>
                                    <td class="px-3.5 py-2.5 text-slate-600 hidden md:table-cell text-center">{{ $row->total_posts }}</td>
                                    <td class="px-3.5 py-2.5 font-bold text-slate-800 text-center">{{ $row->total_score }}</td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700">
                                            {{ $row->predicate }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-slate-400 text-xs">Tidak ada data OPD sesuai filter yang dipilih.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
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