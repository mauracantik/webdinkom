<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Verifikasi Berkas - {{ $opd->nama_opd }}</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    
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
        #sidebar { transition: transform 0.28s cubic-bezier(.4, 0, .2, 1); }
        @media (min-width: 1024px) {
            #sidebar { position: relative !important; transform: none !important; }
            #sidebar-overlay, #hamburger-btn { display: none !important; }
        }
        @media (max-width: 1023px) {
            #sidebar { position: fixed; top: 0; left: 0; z-index: 50; transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
        }
        /* Hilangkan panah default details summary */
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 font-sans antialiased selection:bg-blue-500 selection:text-white">

<!-- OVERLAY (Mobile) -->
<div id="sidebar-overlay" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden" onclick="closeSidebar()"></div>

<div class="flex h-screen overflow-hidden">

    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col overflow-y-auto min-w-0 bg-[#f8fafc]">

        <!-- TOP BAR DENGAN TOMBOL BACK -->
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-6 py-3.5 flex items-center justify-between shrink-0 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="hamburger-btn" onclick="openSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="{{ route('admin.verifikasi.index') }}" title="Kembali ke Daftar OPD"
                   class="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-base md:text-lg font-bold text-slate-900 tracking-tight">Verifikasi Berkas OPD</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">Periksa dan berikan penilaian berkas yang dikirim OPD.</p>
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

            <!-- KARTU INFORMASI OPD + METRIK STATISTIK CEPAT -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 md:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <h2 class="text-base md:text-lg font-extrabold text-slate-900">{{ $opd->nama_opd }}</h2>
                        <span class="text-xs font-mono font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">{{ $opd->kode_opd }}</span>
                    </div>
                    <p class="text-xs text-slate-500">Evaluasi dan validasi dokumen keterbukaan informasi publik OPD bersangkutan.</p>
                </div>

                <!-- 4 Box Status Ringkas -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 shrink-0">
                    <div class="bg-blue-50/80 border border-blue-100/70 rounded-xl px-3.5 py-2 text-center min-w-[85px]">
                        <p class="text-[10px] font-semibold text-blue-600 uppercase tracking-wider">Total</p>
                        <p class="text-lg font-extrabold text-blue-900">{{ $submissions->count() }}</p>
                    </div>
                    <div class="bg-emerald-50/80 border border-emerald-100/70 rounded-xl px-3.5 py-2 text-center min-w-[85px]">
                        <p class="text-[10px] font-semibold text-emerald-600 uppercase tracking-wider">Disetujui</p>
                        <p class="text-lg font-extrabold text-emerald-800">{{ $submissions->where('status', 'approved')->count() }}</p>
                    </div>
                    <div class="bg-amber-50/80 border border-amber-100/70 rounded-xl px-3.5 py-2 text-center min-w-[85px]">
                        <p class="text-[10px] font-semibold text-amber-600 uppercase tracking-wider">Menunggu</p>
                        <p class="text-lg font-extrabold text-amber-800">{{ $submissions->whereNotIn('status', ['approved', 'rejected'])->count() }}</p>
                    </div>
                    <div class="bg-rose-50/80 border border-rose-100/70 rounded-xl px-3.5 py-2 text-center min-w-[85px]">
                        <p class="text-[10px] font-semibold text-rose-600 uppercase tracking-wider">Revisi</p>
                        <p class="text-lg font-extrabold text-rose-800">{{ $submissions->where('status', 'rejected')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- FLASH NOTIFIKASI -->
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-2.5 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-2xs">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('warning'))
                <div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-2.5 rounded-xl text-xs font-semibold flex items-center gap-2 shadow-2xs">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            <!-- GRUP SUBMISSIONS PER KATEGORI -->
            @php
                $groups = $submissions->groupBy(fn ($s) => $s->category->name ?? '-');
            @endphp

            @if ($groups->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center text-slate-400">
                    <div class="flex flex-col items-center justify-center gap-2">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <p class="text-sm font-medium">Belum ada berkas yang dikirim oleh OPD ini.</p>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    
                    <!-- TAB KATEGORI MODERN -->
                    <div class="flex overflow-x-auto bg-slate-50/70 border-b border-slate-200/80 px-2 pt-2 gap-1.5">
                        @foreach ($groups as $catName => $items)
                            @php 
                                $pending = $items->whereNotIn('status', ['approved', 'rejected'])->count(); 
                            @endphp
                            <button type="button" 
                                    data-tab="tab-{{ $loop->index }}" 
                                    onclick="showTab('tab-{{ $loop->index }}')"
                                    class="tab-btn shrink-0 flex items-center gap-2 px-4 py-2.5 rounded-t-xl text-xs font-bold transition-all {{ $loop->first ? 'bg-white text-blue-600 border-t-2 border-blue-600 shadow-2xs' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100/80' }}">
                                <span>{{ $catName }}</span>
                                @if ($pending > 0)
                                    <span class="px-1.5 py-0.2 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-700">
                                        {{ $pending }}
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    <!-- PANEL KONTEN KATEGORI -->
                    @foreach ($groups as $catName => $items)
                        <div id="tab-{{ $loop->index }}" class="tab-panel p-4 md:p-5 {{ $loop->first ? '' : 'hidden' }}">
                            
                            <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-3">
                                <h3 class="font-bold text-slate-800 text-sm md:text-base flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-extrabold">{{ chr(65 + $loop->index) }}</span>
                                    <span>{{ $catName }}</span>
                                </h3>
                                <span class="text-xs text-slate-400 font-medium">{{ $items->count() }} Indikator</span>
                            </div>

                            <div class="overflow-x-auto rounded-xl border border-slate-100">
                                <table class="w-full text-left text-xs">
                                    <thead>
                                        <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-100 text-[11px] uppercase tracking-wider">
                                            <th class="px-4 py-3">Indikator Penilaian</th>
                                            <th class="px-4 py-3 hidden sm:table-cell w-48">Tautan Dokumen</th>
                                            <th class="px-4 py-3 text-center w-28">Status</th>
                                            <th class="px-4 py-3 hidden md:table-cell">Catatan / Feedback</th>
                                            <th class="px-4 py-3 text-center w-44">Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($items as $sub) 
                                            <tr class="hover:bg-slate-50/70 transition-colors align-top">
                                                
                                                <!-- Indikator -->
                                                <td class="px-4 py-3.5">
                                                    <p class="font-semibold text-slate-800 text-xs md:text-sm leading-snug">{{ $sub->indicator->name ?? '-' }}</p>
                                                    
                                                    <!-- Info Tambahan di Mobile -->
                                                    <div class="sm:hidden mt-1.5 space-y-1">
                                                        @if($sub->link_url)
                                                            <a href="{{ $sub->link_url }}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 font-medium text-[11px] hover:underline">
                                                                <span>Buka Berkas</span>
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                            </a>
                                                        @else
                                                            <span class="text-slate-400 italic text-[11px]">Tidak ada tautan</span>
                                                        @endif

                                                        @if($sub->notes_opd)
                                                            <p class="text-[11px] text-slate-500 italic bg-slate-50 p-1.5 rounded">Ket: {{ $sub->notes_opd }}</p>
                                                        @endif
                                                    </div>

                                                    <div class="md:hidden mt-1 text-[11px]">
                                                        @if($sub->rejection_reason)
                                                            <span class="text-rose-600 italic">Feedback: {{ $sub->rejection_reason }}</span>
                                                        @endif
                                                    </div>
                                                </td>

                                                <!-- Tautan Dokumen (Desktop) -->
                                                <td class="px-4 py-3.5 hidden sm:table-cell">
                                                    @if($sub->link_url)
                                                        <a href="{{ $sub->link_url }}" target="_blank" 
                                                           class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 text-slate-600 font-medium text-xs transition-colors shadow-2xs">
                                                            <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                            <span>Buka Berkas</span>
                                                        </a>
                                                    @else
                                                        <span class="text-slate-400 italic text-xs">Tidak ada tautan</span>
                                                    @endif

                                                    @if($sub->notes_opd)
                                                        <p class="text-[11px] text-slate-400 italic mt-1 leading-tight">Ket: {{ $sub->notes_opd }}</p>
                                                    @endif
                                                </td>

                                                <!-- Status Badge -->
                                                <td class="px-4 py-3.5 text-center">
                                                    @if ($sub->status === 'approved')
                                                        <span class="inline-block px-2.5 py-0.5 bg-emerald-100 text-emerald-800 rounded-full text-[10px] font-bold">Disetujui</span>
                                                    @elseif ($sub->status === 'rejected')
                                                        <span class="inline-block px-2.5 py-0.5 bg-rose-100 text-rose-800 rounded-full text-[10px] font-bold">Ditolak</span>
                                                    @else
                                                        <span class="inline-block px-2.5 py-0.5 bg-amber-100 text-amber-800 rounded-full text-[10px] font-bold">Menunggu</span>
                                                    @endif
                                                </td>

                                                <!-- Catatan / Feedback (Desktop) -->
                                                <td class="px-4 py-3.5 text-slate-600 hidden md:table-cell">
                                                    @if($sub->rejection_reason)
                                                        <span class="text-rose-600 font-medium text-xs">{{ $sub->rejection_reason }}</span>
                                                    @else
                                                        <span class="text-slate-400 italic text-xs">-</span>
                                                    @endif
                                                </td>

                                                <!-- Aksi Verifikasi -->
                                                <td class="px-4 py-3.5">
                                                    <div class="flex flex-col gap-1.5 w-36 mx-auto">
                                                        
                                                        <!-- Tombol Setujui -->
                                                        @if ($sub->status !== 'approved')
                                                            <form action="{{ route('admin.verifikasi.update', $sub->id) }}" method="POST" class="w-full">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="approved">
                                                                <button type="submit" 
                                                                        class="w-full flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow-2xs transition-colors">
                                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                                    <span>Setujui</span>
                                                                </button>
                                                            </form>
                                                        @endif

                                                        <!-- Tombol & Form Tolak / Revisi -->
                                                        <details class="w-full relative group">
                                                            <summary class="cursor-pointer text-center bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors flex items-center justify-center gap-1 select-none">
                                                                <span>Tolak / Revisi</span>
                                                                <svg class="w-3 h-3 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                                            </summary>
                                                            
                                                            <form action="{{ route('admin.verifikasi.update', $sub->id) }}" method="POST" 
                                                                  class="mt-2 space-y-2 bg-slate-50 p-2.5 rounded-xl border border-slate-200 shadow-sm">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="rejected">
                                                                <textarea name="rejection_reason" required rows="2" 
                                                                          placeholder="Tulis alasan revisi..." 
                                                                          class="w-full text-xs p-2 bg-white border border-slate-200 rounded-lg outline-none focus:ring-1 focus:ring-rose-500 placeholder:text-slate-400"></textarea>
                                                                <button type="submit" 
                                                                        class="w-full bg-rose-600 hover:bg-rose-700 text-white py-1.5 rounded-lg text-xs font-semibold transition-colors shadow-2xs">
                                                                    Kirim Catatan
                                                                </button>
                                                            </form>
                                                        </details>

                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    @endforeach

                </div>
            @endif

        </div>
    </main>
</div>

<!-- SCRIPTS TAB & SIDEBAR -->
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

    function showTab(id) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
        document.getElementById(id).classList.remove('hidden');

        document.querySelectorAll('.tab-btn').forEach(b => {
            const on = b.dataset.tab === id;
            if (on) {
                b.classList.add('bg-white', 'text-blue-600', 'border-t-2', 'border-blue-600', 'shadow-2xs');
                b.classList.remove('text-slate-500', 'hover:bg-slate-100/80');
            } else {
                b.classList.remove('bg-white', 'text-blue-600', 'border-t-2', 'border-blue-600', 'shadow-2xs');
                b.classList.add('text-slate-500', 'hover:bg-slate-100/80');
            }
        });
    }
</script>
</body>
</html>