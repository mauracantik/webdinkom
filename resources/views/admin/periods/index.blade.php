<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Periode Evaluasi - SIMONEVKOM</title>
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

    @include('admin.partials.sidebar')

    {{-- MAIN CONTENT --}}
    <main class="flex-1 flex flex-col overflow-y-auto min-w-0">

        <header class="bg-white border-b border-gray-200 px-4 md:px-8 py-4 flex items-center justify-between shrink-0 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button id="hamburger-btn" onclick="openSidebar()" class="lg:hidden p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg md:text-xl font-bold text-gray-800">Periode Evaluasi</h1>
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
                        Peringatan:
                    </div>
                    <ul class="list-disc list-inside text-xs pl-7 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ACTIVE PERIOD CARD --}}
            @if($activePeriod)
                <div class="bg-slate-800 rounded-xl p-5 md:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wider">Periode Aktif Saat Ini</span>
                            <h2 class="text-white font-bold text-base md:text-lg mt-0.5">{{ $activePeriod->name }}</h2>
                            <p class="text-slate-400 text-xs mt-0.5">
                                Tahun {{ $activePeriod->year }} · {{ $activePeriod->categories_count }} Kategori
                            </p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 self-start sm:self-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Aktif Berjalan
                    </span>
                </div>
            @endif

            {{-- HEADER ROW --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Semua Periode</h3>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $periods->count() }} periode terdaftar</p>
                </div>
                <button onclick="openPeriodModal()"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm self-start sm:self-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Periode
                </button>
            </div>

            {{-- TABEL PERIODE --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50 text-gray-400 uppercase text-[11px] tracking-wider">
                                <th class="px-5 py-3.5 text-left font-semibold">Tahun</th>
                                <th class="px-5 py-3.5 text-left font-semibold">Nama Periode</th>
                                <th class="px-5 py-3.5 text-center font-semibold hidden md:table-cell">Kategori</th>
                                <th class="px-5 py-3.5 text-center font-semibold">Status</th>
                                <th class="px-5 py-3.5 text-center font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($periods as $period)
                                <tr class="hover:bg-gray-50/60 transition-colors">
                                    <td class="px-5 py-4">
                                        <span class="font-bold font-mono text-gray-800 text-base">{{ $period->year }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="font-medium {{ $period->is_active ? 'text-gray-800' : 'text-gray-500' }}">
                                            {{ $period->name }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-center hidden md:table-cell">
                                        <span class="text-gray-400 font-mono text-xs">{{ $period->categories_count }} Kategori</span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        @if($period->is_active)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">
                                                Arsip
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            {{-- Lihat Instrumen --}}
                                            <a href="{{ route('admin.categories.index', ['period_id' => $period->id]) }}"
                                               class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                                                Instrumen
                                            </a>

                                            {{-- Aktifkan / Nonaktifkan --}}
                                            @if($period->is_active)
                                                <form method="POST" action="{{ route('admin.periods.deactivate', $period->id) }}"
                                                      onsubmit="return confirm('Nonaktifkan periode ini? OPD tidak akan melihat instrumen penilaian sampai ada periode yang diaktifkan kembali.');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" title="Nonaktifkan">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.periods.activate', $period->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors" title="Aktifkan">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    </button>
                                                </form>

                                                {{-- Hapus (hanya non-aktif) --}}
                                                <form method="POST" action="{{ route('admin.periods.destroy', $period->id) }}"
                                                      onsubmit="return confirm('Hapus periode tahun {{ $period->year }}? Aksi ini tidak bisa dibatalkan.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-xs text-gray-400 italic">
                                        Belum ada periode. Klik "Tambah Periode" untuk memulai.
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

{{-- MODAL TAMBAH PERIODE --}}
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
                {{-- Salin instrumen dari periode sebelumnya --}}
                {{-- @if($periods->count() > 0)
                    <div class="p-1.5 bg-blue-50 border border-blue-50 rounded-lg">
                        <label class="flex items-start gap-1.5 cursor-pointer">
                            <input type="checkbox" name="copy_from_previous" value="1">
                            <div>
                                <span class="text-xs font-semibold text-blue-800 block">Salin instrumen dari periode sebelumnya</span>
                                <span class="text-xs text-blue-600 mt-0.5 block">
                                    Kategori & indikator dari tahun <strong>{{ $periods->first()->year }}</strong>
                                    akan disalin ke periode ini. Bisa diedit setelahnya.
                                </span>
                            </div>
                        </label>
                    </div>
                @endif --}}
                <span>Langsung aktifkan periode ini (menonaktifkan tahun sebelumnya)</span>
            </label>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closePeriodModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">Simpan Periode</button>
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
    function openPeriodModal() {
        document.getElementById('modalPeriod').classList.remove('hidden');
    }
    function closePeriodModal() {
        document.getElementById('modalPeriod').classList.add('hidden');
    }
</script>
</body>
</html>