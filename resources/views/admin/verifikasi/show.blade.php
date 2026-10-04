<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Verifikasi Berkas - {{ $opd->nama_opd }}</title>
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
                <a href="{{ route('admin.verifikasi.index') }}" title="Kembali"
                   class="text-gray-500 hover:text-gray-800 transition-colors">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-lg md:text-xl font-bold text-gray-800">Verifikasi Berkas OPD</h1>
                    <p class="text-xs md:text-sm text-gray-500 hidden sm:block">Periksa berkas yang dikirim oleh OPD ini.</p>
                </div>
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

        <div class="p-4 md:p-8 space-y-6">

            {{-- INFO OPD + RINGKASAN --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div>
                    <h2 class="text-base md:text-lg font-bold text-gray-800">{{ $opd->nama_opd }}</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Kode OPD: <span class="font-medium text-gray-700">{{ $opd->kode_opd }}</span></p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                    <div class="bg-blue-50 rounded-lg px-4 py-2.5">
                        <p class="text-xs text-gray-500">Total</p>
                        <p class="text-xl font-bold text-blue-900">{{ $submissions->count() }}</p>
                    </div>
                    <div class="bg-green-50 rounded-lg px-4 py-2.5">
                        <p class="text-xs text-gray-500">Disetujui</p>
                        <p class="text-xl font-bold text-green-700">{{ $submissions->where('status', 'approved')->count() }}</p>
                    </div>
                    <div class="bg-yellow-50 rounded-lg px-4 py-2.5">
                        <p class="text-xs text-gray-500">Menunggu</p>
                        <p class="text-xl font-bold text-yellow-700">{{ $submissions->whereNotIn('status', ['approved', 'rejected'])->count() }}</p>
                    </div>
                    <div class="bg-red-50 rounded-lg px-4 py-2.5">
                        <p class="text-xs text-gray-500">Revisi</p>
                        <p class="text-xl font-bold text-red-700">{{ $submissions->where('status', 'rejected')->count() }}</p>
                    </div>
                </div>
            </div>

            {{-- FLASH --}}
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-lg text-sm font-medium">{{ session('success') }}</div>
            @endif
            @if (session('warning'))
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-3 rounded-lg text-sm font-medium">{{ session('warning') }}</div>
            @endif

            {{-- LIST --}}
            @php
                $groups = $submissions->groupBy(fn ($s) => $s->category->name ?? '-');
            @endphp

            @if ($groups->isEmpty())
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-10 text-center text-gray-400 text-sm">
                    Belum ada berkas yang dikirim oleh OPD ini.
                </div>
            @else
                <div>
                    {{-- TAB KATEGORI --}}
                    <div class="flex max-w-full overflow-x-auto bg-white rounded-t-xl shadow-sm divide-x divide-gray-200">
                        @foreach ($groups as $catName => $items)
                            @php $pending = $items->whereNotIn('status', ['approved', 'rejected'])->count(); @endphp
                            <button type="button" data-tab="tab-{{ $loop->index }}" onclick="showTab('tab-{{ $loop->index }}')"
                                    class="tab-btn shrink-0 px-4 md:px-5 py-3 text-xs font-semibold border-b-2 transition-colors {{ $loop->first ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-800' }}">
                                {{ $catName }}
                                @if ($pending > 0)
                                    <span class="ml-1.5 px-1.5 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-700">{{ $pending }}</span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    {{-- PANEL PER KATEGORI --}}
                    @foreach ($groups as $catName => $items)
                        <div id="tab-{{ $loop->index }}" class="tab-panel bg-blue-50 rounded-xl rounded-tl-none shadow-sm p-3 md:p-5 {{ $loop->first ? '' : 'hidden' }}">
                            <h3 class="px-2 pb-4 font-bold text-gray-800">{{ chr(65 + $loop->index) }}. {{ $catName }}</h3>
                            <div class="overflow-x-auto bg-white rounded-lg">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-gray-200 text-gray-800 text-sm">
                                            <th class="px-4 md:px-6 py-3 text-left font-semibold">Indikator</th>
                                            <th class="px-4 md:px-6 py-3 text-left font-semibold hidden sm:table-cell">Tautan Berkas</th>
                                            <th class="px-4 md:px-6 py-3 text-left font-semibold">Status</th>
                                            <th class="px-4 md:px-6 py-3 text-left font-semibold hidden md:table-cell">Feedback / Catatan</th>
                                            <th class="px-4 md:px-6 py-3 text-center font-semibold">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach ($items as $sub)
                                            <tr class="hover:bg-gray-50 transition-colors align-top">
                                                <td class="px-4 md:px-6 py-3">
                                                    <p class="font-medium text-gray-800">{{ $sub->indicator->title ?? '-' }}</p>
                                                    {{-- Tautan & feedback tampil di mobile --}}
                                                    <div class="sm:hidden mt-1">
                                                        @if($sub->link_url)
                                                            <a href="{{ $sub->link_url }}" target="_blank" class="text-blue-600 hover:underline text-xs">Buka Link ↗</a>
                                                        @else
                                                            <span class="text-gray-400 italic text-xs">Tidak ada tautan</span>
                                                        @endif
                                                    </div>
                                                    @if($sub->notes_opd)
                                                        <span class="text-xs text-gray-500 block mt-1 italic">Ket: {{ $sub->notes_opd }}</span>
                                                    @endif
                                                    <div class="md:hidden mt-1 text-xs text-gray-500">
                                                        @if($sub->rejection_reason)
                                                            <span class="italic">{{ $sub->rejection_reason }}</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="px-4 md:px-6 py-3 hidden sm:table-cell">
                                                    @if($sub->link_url)
                                                        <a href="{{ $sub->link_url }}" target="_blank" class="text-blue-600 hover:underline">Buka Link ↗</a>
                                                    @else
                                                        <span class="text-gray-400 italic">Tidak ada tautan</span>
                                                    @endif
                                                    @if($sub->notes_opd)
                                                        <span class="text-xs text-gray-500 block mt-1 italic">Ket: {{ $sub->notes_opd }}</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 md:px-6 py-3">
                                                    @if ($sub->status === 'approved')
                                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold whitespace-nowrap">Disetujui</span>
                                                    @elseif ($sub->status === 'rejected')
                                                        <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold whitespace-nowrap">Ditolak</span>
                                                    @else
                                                        <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold whitespace-nowrap">Menunggu</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 md:px-6 py-3 text-gray-600 hidden md:table-cell">{{ $sub->rejection_reason ?? '-' }}</td>
                                                <td class="px-4 md:px-6 py-3">
                                                    <div class="flex flex-col gap-2 items-center w-36 md:w-44 mx-auto">
                                                        @if ($sub->status !== 'approved')
                                                            <form action="{{ route('admin.verifikasi.update', $sub->id) }}" method="POST" class="w-full">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="approved">
                                                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">Setujui</button>
                                                            </form>
                                                        @endif
                                                        <details class="w-full">
                                                            <summary class="cursor-pointer text-center bg-white hover:bg-red-50 text-red-600 border border-red-200 px-3 py-1.5 rounded-lg text-xs font-medium list-none">Tolak / Revisi ▼</summary>
                                                            <form action="{{ route('admin.verifikasi.update', $sub->id) }}" method="POST" class="mt-2 space-y-2 bg-gray-50 p-2 rounded-lg border border-gray-200">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="rejected">
                                                                <textarea name="rejection_reason" required rows="2" placeholder="Tulis alasan revisi..." class="w-full text-xs p-1.5 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-1.5 rounded-lg text-xs font-medium">Kirim Feedback</button>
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
            b.classList.toggle('border-blue-600', on);
            b.classList.toggle('text-blue-600', on);
            b.classList.toggle('border-transparent', !on);
            b.classList.toggle('text-gray-500', !on);
        });
    }
</script>
</body>
</html>