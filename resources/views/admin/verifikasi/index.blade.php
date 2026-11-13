<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Verifikasi Berkas - SIMONEVKOM</title>
    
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
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">Verifikasi Berkas</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">Pilih OPD untuk memeriksa berkas yang telah dikirim.</p>
                </div>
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

        <!-- CONTAINER BODY -->
        <div class="p-4 md:p-6 lg:p-8 space-y-6 max-w-[1600px] mx-auto w-full">

            <div class="bg-white rounded-2xl shadow-[0_2px_12px_rgba(0,0,0,0.03)] border border-slate-100/90 overflow-hidden">

                <div class="px-6 py-4.5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-base md:text-lg tracking-tight">Ranking Kepatuhan OPD</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar OPD untuk proses verifikasi berkas.</p>
                    </div>

                    <!-- Input Live Filter -->
                    <div class="relative w-full sm:w-64">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               id="searchInput" 
                               onkeyup="filterTable()" 
                               placeholder="Cari nama atau kode OPD..." 
                               class="w-full pl-9 pr-3 py-1.5 text-xs md:text-sm rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all placeholder:text-slate-400">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs md:text-sm text-left">
                        <thead>
                            <tr class="bg-slate-50/75 text-slate-500 font-semibold border-b border-slate-100 uppercase tracking-wider text-[11px]">
                                <th class="px-5 py-3.5 w-12 text-center">No</th>
                                <th class="px-4 py-3.5">Nama OPD</th>
                                <th class="px-4 py-3.5 hidden sm:table-cell text-center">Kode</th>
                                <th class="px-4 py-3.5 text-center">Total Skor</th>
                                <th class="px-5 py-3.5 hidden md:table-cell text-center">Status</th>
                                <th class="px-5 py-3.5 text-center w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="opdTableBody" class="divide-y divide-slate-100">
                            @forelse($opds as $index => $item)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-5 py-4 text-center text-slate-500 font-medium">{{ $index + 1 }}</td>
                                    <td class="px-4 py-4">
                                        <p class="font-bold text-slate-800 text-sm md:text-base">{{ $item->nama_opd }}</p>
                                        <div class="flex items-center gap-2 mt-1 sm:hidden">
                                            <span class="text-[11px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">{{ $item->kode_opd }}</span>
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $item->status['class'] }}">
                                                {{ $item->status['text'] }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-center hidden sm:table-cell">
                                        <span class="inline-block px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 font-mono text-xs font-medium">
                                            {{ $item->kode_opd }}
                                        </span>
                                    </td>
                                    
                                    <!-- TOTAL SKOR: Angka Biasa Tanpa Simbol % -->
                                    <td class="px-4 py-4 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[44px] px-3 py-1 rounded-lg bg-slate-100/80 text-slate-800 font-extrabold text-sm md:text-base tracking-tight shadow-sm">
                                            {{ $item->score }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-center hidden md:table-cell">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold tracking-wide {{ $item->status['class'] }}">
                                            {{ $item->status['text'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <a href="{{ route('admin.verifikasi.opd', $item->id) }}" 
                                           title="Verifikasi Berkas {{ $item->nama_opd }}"
                                           class="relative inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-slate-700 bg-white hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50/60 font-semibold text-xs shadow-sm transition-all duration-150">
                                            <svg class="w-4 h-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span class="hidden sm:inline">Periksa</span>
                                            @if($item->pending_count > 0)
                                                <span class="absolute -top-2 -right-2 bg-rose-500 text-white rounded-full min-w-[20px] h-[20px] px-1 flex items-center justify-center text-[10px] font-extrabold ring-2 ring-white shadow-sm animate-pulse">
                                                    {{ $item->pending_count }}
                                                </span>
                                            @endif
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                            </svg>
                                            <span class="text-sm font-medium">Belum ada data OPD yang dikirim.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- SCRIPTS -->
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

    function filterTable() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#opdTableBody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    }
</script>
</body>
</html>