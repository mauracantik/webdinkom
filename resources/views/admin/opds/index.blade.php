<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kelola OPD - SIMONEVKOM</title>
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
                <button onclick="closeSidebar()"
                        class="lg:hidden p-1 rounded hover:bg-slate-700 transition-colors"
                        aria-label="Tutup menu">
                    <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <nav class="flex-1 py-4">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.verifikasi.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.verifikasi.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Verifikasi Berkas
            </a>

            <a href="{{ route('admin.reports.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.reports.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Laporan & Rekap
            </a>

            <a href="{{ route('admin.opds.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.opds.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Kelola OPD
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                Kategori & Bobot
            </a>

            <a href="{{ route('admin.announcements.index') }}"
               class="flex items-center gap-3 px-6 py-3 {{ request()->routeIs('admin.announcements.*') ? 'bg-blue-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-700 hover:text-white transition-colors' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                Pengumuman
            </a>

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
                <button id="hamburger-btn"
                        onclick="openSidebar()"
                        class="lg:hidden p-1.5 rounded-lg hover:bg-gray-100 transition-colors"
                        aria-label="Buka menu">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg md:text-xl font-bold text-gray-800">Kelola OPD</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:block font-semibold text-gray-700">Master Admin</span>
                <div class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
        </header>

        <div class="p-4 md:p-8 space-y-6">

            {{-- NOTIFIKASI SUKSES / ERROR --}}
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm shadow-sm space-y-1">
                    <div class="font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Terjadi kesalahan validasi:
                    </div>
                    <ul class="list-disc list-inside text-xs pl-7 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- BANNER --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl bg-slate-800 text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base md:text-lg font-bold text-gray-800">Kelola Data OPD</h2>
                        <p class="text-sm text-gray-500">Tambah, ubah profil, atau atur akun akses OPD di Kabupaten Banyumas.</p>
                    </div>
                </div>
                <button type="button" onclick="openModal('Tambah OPD')"
                        class="shrink-0 inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah OPD
                </button>
            </div>

            {{-- SEARCH & FILTER --}}
            <div class="flex flex-col sm:flex-row gap-3 justify-between">
                <div class="relative w-full sm:w-96">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input id="searchOpd" type="text" placeholder="Cari nama OPD atau kode..."
                           class="w-full pl-10 pr-3 py-2.5 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <select id="filterKategori" onchange="filterByCategory()" class="w-full sm:w-52 px-3 py-2.5 bg-white border border-gray-200 rounded-lg text-sm text-gray-600 focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Semua Kategori</option>
                    <option value="Dinas">Dinas</option>
                    <option value="Badan">Badan</option>
                    <option value="Sekretariat">Sekretariat</option>
                    <option value="Satuan">Satuan</option>
                    <option value="RSUD">RSUD</option>
                    <option value="Kecamatan">Kecamatan</option>
                </select>
            </div>

            {{-- TABEL DATA OPD --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wide">
                                <th class="px-4 md:px-6 py-3.5 text-left font-semibold">No</th>
                                <th class="px-4 md:px-6 py-3.5 text-left font-semibold">Nama Instansi / OPD</th>
                                <th class="px-4 md:px-6 py-3.5 text-left font-semibold hidden md:table-cell">Kanal Website</th>
                                <th class="px-4 md:px-6 py-3.5 text-left font-semibold hidden lg:table-cell">Akun Login (Staf)</th>
                                <th class="px-4 md:px-6 py-3.5 text-left font-semibold hidden xl:table-cell">Kontak & Email</th>
                                <th class="px-4 md:px-6 py-3.5 text-center font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="opdBody" class="divide-y divide-gray-100">
                            @forelse($opds as $idx => $opd)
                            <tr class="hover:bg-gray-50 transition-colors opd-row" data-kategori="{{ $opd->kategori }}">
                                <td class="px-4 md:px-6 py-3.5 text-gray-400 font-mono text-xs">{{ $idx + 1 }}</td>
                                <td class="px-4 md:px-6 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 text-[10px] font-semibold tracking-wider uppercase rounded bg-slate-100 text-slate-700">
                                            {{ $opd->kategori ?? 'OPD' }}
                                        </span>
                                        <p class="font-medium text-gray-800 opd-name">{{ $opd->nama_opd }}</p>
                                    </div>
                                    <div class="text-[11px] text-gray-400 mt-0.5 font-mono">Kode: {{ $opd->kode_opd }}</div>
                                    @if($opd->website)
                                        <a href="{{ $opd->website }}" target="_blank"
                                           class="md:hidden text-xs text-blue-600 hover:underline mt-1 block truncate max-w-[200px]">
                                            {{ $opd->website }}
                                        </a>
                                    @endif
                                </td>
                                <td class="px-4 md:px-6 py-3.5 hidden md:table-cell">
                                    @if($opd->website)
                                        <a href="{{ $opd->website }}" target="_blank" class="text-blue-600 hover:underline text-xs flex items-center gap-1.5 font-medium">
                                            <span>{{ str_replace(['https://', 'http://'], '', $opd->website) }}</span>
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Belum disetel</span>
                                    @endif
                                </td>
                                <td class="px-4 md:px-6 py-3.5 hidden lg:table-cell">
                                    <div class="space-y-1 font-mono text-xs">
                                        <div class="text-slate-700 bg-slate-100 px-2 py-0.5 rounded inline-block">
                                            U: <span class="font-bold">{{ $opd->user->username ?? '-' }}</span>
                                        </div>
                                        <div class="text-slate-500 bg-slate-100 px-2 py-0.5 rounded inline-block ml-1">
                                            P: <span class="font-semibold">{{ $opd->user->plain_password ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 md:px-6 py-3.5 hidden xl:table-cell text-xs text-gray-600">
                                    <div>{{ $opd->kontak ?? '-' }}</div>
                                    <div class="text-gray-400 text-[11px]">{{ $opd->email ?? '-' }}</div>
                                </td>
                                <td class="px-4 md:px-6 py-3.5">
                                    <div class="flex items-center justify-center gap-1">
                                        {{-- Tombol Edit --}}
                                        <button type="button" 
                                                onclick="editOpd({{ json_encode($opd) }})"
                                                title="Ubah Profil OPD"
                                                class="p-2 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.83a4 4 0 01-1.414.943L6 18l1.227-4.414A4 4 0 018 13z"/>
                                            </svg>
                                        </button>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('admin.opds.destroy', $opd->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $opd->nama_opd }}? Akun dan berkas terkait akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Hapus OPD"
                                                    class="p-2 rounded-lg text-red-500 hover:bg-red-50 transition-colors">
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
                                <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">
                                    Belum ada data OPD yang terdaftar.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER / JUMLAH DATA --}}
                <div class="px-4 md:px-6 py-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                    <span>Total: <strong class="text-gray-800">{{ count($opds) }}</strong> Badan Publik / OPD</span>
                    <span>SIMONEVKOM Banyumas</span>
                </div>
            </div>

        </div>
    </main>
</div>

{{-- MODAL TAMBAH / UBAH OPD --}}
<div id="modalOpd" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 transition-all">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 id="modalTitle" class="text-base font-bold text-gray-800">Tambah OPD</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
        </div>

        <form id="formOpd" method="POST" action="{{ route('admin.opds.store') }}" class="space-y-4 pt-4">
            @csrf
            <div id="methodField"></div>

            {{-- Kode OPD (Hanya muncul saat Tambah Baru) --}}
            <div id="kodeContainer">
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Unik OPD</label>
                <input type="text" name="kode_opd" id="modal_kode_opd" placeholder="Misal: DINPERINDAG"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none uppercase font-mono tracking-wide">
                <p class="text-[11px] text-gray-400 mt-1">Digunakan untuk format otomatis username (opd_kode) & password akun.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Instansi / OPD</label>
                <input type="text" name="nama_opd" id="modal_nama_opd" required placeholder="Misal: DINAS KESEHATAN KAB. BANYUMAS"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori Organisasi</label>
                    <select name="kategori" id="modal_kategori" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                        <option value="Dinas">Dinas</option>
                        <option value="Badan">Badan</option>
                        <option value="Sekretariat">Sekretariat</option>
                        <option value="Satuan">Satuan</option>
                        <option value="RSUD">RSUD</option>
                        <option value="Kecamatan">Kecamatan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Telepon / Kontak</label>
                    <input type="text" name="kontak" id="modal_kontak" placeholder="(0281) xxxxxx"
                           class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Domain Website Resmi</label>
                <input type="url" name="website" id="modal_website" placeholder="https://dinkes.banyumaskab.go.id"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Akun Media Sosial (Opsional)</label>
                    <input type="url" name="medsos" id="modal_medsos" placeholder="https://instagram.com/..."
                           class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Email Resmi</label>
                    <input type="email" name="email" id="modal_email" placeholder="opd@banyumaskab.go.id"
                           class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeModal()"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                    Simpan Data
                </button>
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

    function openModal(title) {
        document.getElementById('modalTitle').innerText = title;
        document.getElementById('formOpd').action = "{{ route('admin.opds.store') }}";
        document.getElementById('methodField').innerHTML = '';
        document.getElementById('kodeContainer').style.display = 'block';
        document.getElementById('modal_kode_opd').required = true;
        document.getElementById('formOpd').reset();
        document.getElementById('modalOpd').classList.remove('hidden');
    }

    function editOpd(data) {
        document.getElementById('modalTitle').innerText = 'Ubah Data OPD: ' + data.nama_opd;
        document.getElementById('formOpd').action = "/admin/opds/" + data.id;
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('kodeContainer').style.display = 'none';
        document.getElementById('modal_kode_opd').required = false;

        document.getElementById('modal_nama_opd').value = data.nama_opd ?? '';
        document.getElementById('modal_kategori').value = data.kategori ?? 'Dinas';
        document.getElementById('modal_kontak').value = data.kontak ?? '';
        document.getElementById('modal_website').value = data.website ?? '';
        document.getElementById('modal_medsos').value = data.medsos ?? '';
        document.getElementById('modal_email').value = data.email ?? '';

        document.getElementById('modalOpd').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('modalOpd').classList.add('hidden');
    }

    // Filter Pencarian Text
    document.getElementById('searchOpd').addEventListener('input', function () {
        filterRows();
    });

    // Filter Kategori Dropdown
    function filterByCategory() {
        filterRows();
    }

    function filterRows() {
        const query = document.getElementById('searchOpd').value.toLowerCase();
        const selectedKat = document.getElementById('filterKategori').value;

        document.querySelectorAll('#opdBody .opd-row').forEach(tr => {
            const name = tr.querySelector('.opd-name')?.innerText.toLowerCase() ?? '';
            const kat = tr.getAttribute('data-kategori') ?? '';

            const matchQuery = name.includes(query);
            const matchKat = !selectedKat || kat === selectedKat;

            tr.style.display = (matchQuery && matchKat) ? '' : 'none';
        });
    }
</script>
</body>
</html>