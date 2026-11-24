<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kategori & Indikator - SIMONEVKOM</title>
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
                <h1 class="text-lg md:text-xl font-bold text-gray-800">Kategori & Indikator Penilaian</h1>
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
                        Peringatan Validasi:
                    </div>
                    <ul class="list-disc list-inside text-xs pl-7 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- TOOLBAR: PERIOD SELECTOR + TAMBAH KATEGORI --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <form method="GET" action="{{ route('admin.categories.index') }}" class="flex items-center gap-2 bg-white border border-gray-200 rounded-lg px-3 py-2 shadow-sm">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <select id="period_select" name="period_id" onchange="this.form.submit()"
                                class="bg-transparent text-sm font-semibold text-gray-800 focus:outline-none cursor-pointer pr-1">
                            @forelse($periods as $p)
                                <option value="{{ $p->id }}" {{ $selectedPeriod?->id == $p->id ? 'selected' : '' }}>
                                    Tahun {{ $p->year }} — {{ $p->name }} {{ $p->is_active ? '(AKTIF)' : '' }}
                                </option>
                            @empty
                                <option value="">Belum ada periode</option>
                            @endforelse
                        </select>
                    </form>

                    @if($selectedPeriod)
                        @if($selectedPeriod->is_active)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Periode Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-xs font-bold bg-gray-200 text-gray-600">
                                Non-Aktif
                            </span>
                        @endif
                    @endif

                    <a href="{{ route('admin.periods.index') }}" class="inline-flex items-center gap-1 text-xs text-blue-600 hover:text-blue-800 hover:underline font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Kelola Periode
                    </a>
                </div>

                <button type="button" onclick="openCategoryModal()" {{ !$selectedPeriod ? 'disabled' : '' }}
                        class="shrink-0 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors shadow-sm self-start sm:self-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kategori
                </button>
            </div>

            {{-- HEADER INSTRUMEN --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 flex items-center gap-4">
                <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                <div>
                    <h2 class="text-base md:text-lg font-bold text-gray-800">
                        Instrumen Penilaian {{ $selectedPeriod ? 'Tahun ' . $selectedPeriod->year : '' }}
                    </h2>
                    <p class="text-sm text-gray-500">Kelola indikator dan bobot poin. Nilai total akumulasi seluruh indikator maksimal 100 poin per periode.</p>
                </div>
            </div>

            {{-- WIDGET TOTAL AKUMULASI --}}
            <div class="p-4 md:p-5 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm {{ $totalBobotSemua == 100.0 ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' }}">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-base {{ $totalBobotSemua == 100.0 ? 'bg-emerald-200 text-emerald-900' : 'bg-amber-200 text-amber-900' }}">
                        Σ
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Akumulasi Seluruh Indikator {{ $selectedPeriod ? '(Tahun ' . $selectedPeriod->year . ')' : '' }}</h4>
                        <p class="text-xs {{ $totalBobotSemua == 100.0 ? 'text-emerald-700' : 'text-amber-800' }}">
                            Total saat ini: <strong class="text-sm font-mono">{{ number_format($totalBobotSemua, 1) }} / 100.0 Poin</strong>
                            @if($totalBobotSemua < 100.0)
                                <span class="font-medium text-amber-700">(Sisa kuota: {{ number_format(100.0 - $totalBobotSemua, 1) }} poin)</span>
                            @elseif($totalBobotSemua > 100.0)
                                <span class="font-medium text-red-600">(Kelebihan: {{ number_format($totalBobotSemua - 100.0, 1) }} poin)</span>
                            @endif
                        </p>
                    </div>
                </div>
                <span class="text-xs px-3 py-1.5 rounded-full font-bold tracking-wide {{ $totalBobotSemua == 100.0 ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white' }}">
                    {{ $totalBobotSemua == 100.0 ? 'PAS 100 POIN' : 'BELUM GENAP 100' }}
                </span>
            </div>

            {{-- LIST KATEGORI & INDIKATOR --}}
            <div class="space-y-4">
                @forelse($categories as $category)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

                        <div class="p-4 md:p-5 bg-slate-50 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-3 cursor-pointer select-none"
                             onclick="toggleCategory(this)">
                            <div class="flex items-start md:items-center gap-3">
                                <span class="px-2.5 py-1 text-xs font-bold rounded bg-slate-800 text-white font-mono shrink-0">
                                    {{ $category->indicators->count() }} Indikator
                                </span>
                                <div>
                                    <h3 class="text-base font-bold text-gray-800">{{ $category->name }}</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $category->description ?? 'Tidak ada deskripsi' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 self-end md:self-center">
                                <span class="text-xs bg-slate-200 text-slate-700 px-2.5 py-1 rounded font-semibold font-mono">
                                    Subtotal: {{ number_format($category->indicators->sum('weight'), 1) }} Poin
                                </span>
                                <button type="button"
                                        onclick="event.stopPropagation(); openIndicatorModal({{ $category->id }}, '{{ addslashes($category->name) }}')"
                                        class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    Tambah Indikator
                                </button>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori ini beserta seluruh indikatornya?');"
                                      onclick="event.stopPropagation()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 rounded transition-colors" title="Hapus Kategori">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                                <svg class="cat-chevron w-5 h-5 text-gray-400 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <div class="cat-body hidden overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-gray-400 uppercase text-[11px] tracking-wider border-b border-gray-50">
                                        <th class="px-5 py-3 text-left font-semibold w-12">No</th>
                                        <th class="px-5 py-3 text-left font-semibold">Nama Indikator Instrumen</th>
                                        <th class="px-5 py-3 text-left font-semibold hidden md:table-cell">Keterangan / Berkas Wajib</th>
                                        <th class="px-5 py-3 text-center font-semibold w-32">Bobot Poin</th>
                                        <th class="px-5 py-3 text-center font-semibold w-28">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse($category->indicators as $idx => $indicator)
                                        <tr class="hover:bg-gray-50/70 transition-colors">
                                            <td class="px-5 py-3 text-gray-400 font-mono text-xs">{{ $idx + 1 }}</td>
                                            <td class="px-5 py-3 font-medium text-gray-800">
                                                {{ $indicator->name }}
                                                <div class="md:hidden text-xs text-gray-400 mt-0.5">{{ $indicator->description ?? '-' }}</div>
                                            </td>
                                            <td class="px-5 py-3 text-xs text-gray-500 hidden md:table-cell">
                                                {{ $indicator->description ?? '-' }}
                                            </td>
                                            <td class="px-5 py-3 text-center">
                                                <span class="inline-block px-2.5 py-1 text-xs font-bold font-mono rounded bg-blue-50 text-blue-700 border border-blue-200">
                                                    {{ number_format($indicator->weight, 1) }} Poin
                                                </span>
                                            </td>
                                            <td class="px-5 py-3 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <button type="button"
                                                            onclick="openEditIndicatorModal({{ $category->id }}, {{ $indicator->id }}, '{{ addslashes($indicator->name) }}', '{{ addslashes($indicator->description ?? '') }}', {{ $indicator->weight }})"
                                                            class="p-1.5 text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit Indikator & Bobot">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                    </button>
                                                    <form action="{{ route('admin.categories.indicators.destroy', [$category->id, $indicator->id]) }}" method="POST" onsubmit="return confirm('Hapus indikator ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 rounded transition-colors" title="Hapus Indikator">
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
                                            <td colspan="5" class="px-5 py-6 text-center text-xs text-gray-400 italic">
                                                Belum ada indikator pada kategori ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                @empty
                    <div class="bg-white rounded-xl p-12 text-center text-gray-400 text-sm border border-gray-100 shadow-sm">
                        Belum ada kategori penilaian pada periode ini. Klik tombol "Tambah Kategori" di atas untuk memulai.
                    </div>
                @endforelse
            </div>

        </div>
    </main>
</div>

{{-- MODAL TAMBAH KATEGORI --}}
<div id="modalCategory" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tambah Kategori Baru</h3>
                @if($selectedPeriod)
                    <p class="text-xs text-blue-600 font-medium">Periode: Tahun {{ $selectedPeriod->year }}</p>
                @endif
            </div>
            <button onclick="closeCategoryModal()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">×</button>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4 pt-4">
            @csrf
            <input type="hidden" name="period_id" value="{{ $selectedPeriod?->id }}">

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" required placeholder="Misal: Informasi Berkala"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="3" placeholder="Penjelasan cakupan kategori..."
                          class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TAMBAH INDIKATOR --}}
<div id="modalIndicator" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Tambah Indikator</h3>
                <p id="subCategoryName" class="text-xs text-blue-600 font-medium"></p>
            </div>
            <button onclick="closeIndicatorModal()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">×</button>
        </div>

        <form id="formAddIndicator" method="POST" action="" class="space-y-4 pt-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Indikator</label>
                <input type="text" name="name" required placeholder="Misal: Laporan Realisasi Anggaran (LRA)"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Bobot Poin (Total Seluruh Indikator = 100)</label>
                <input type="number" step="0.5" min="0.5" max="100" name="weight" required placeholder="Contoh: 10"
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan / Berkas Wajib</label>
                <textarea name="description" rows="3" placeholder="Sebutkan format berkas atau tautan yang harus diunggah..."
                          class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeIndicatorModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">Simpan Indikator</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT INDIKATOR & BOBOT --}}
<div id="modalEditIndicator" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Edit Indikator & Poin</h3>
                <p class="text-xs text-gray-400">Perbarui nama, bobot poin, atau deskripsi berkas</p>
            </div>
            <button onclick="closeEditIndicatorModal()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">×</button>
        </div>

        <form id="formEditIndicator" method="POST" action="" class="space-y-4 pt-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Indikator</label>
                <input type="text" id="edit_indicator_name" name="name" required
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Bobot Poin (Skala 100)</label>
                <input type="number" step="0.5" min="0.5" max="100" id="edit_indicator_weight" name="weight" required
                       class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan / Berkas Wajib</label>
                <textarea id="edit_indicator_desc" name="description" rows="3"
                          class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeEditIndicatorModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">Perbarui Indikator</button>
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
    function openCategoryModal() {
        document.getElementById('modalCategory').classList.remove('hidden');
    }
    function closeCategoryModal() {
        document.getElementById('modalCategory').classList.add('hidden');
    }
    function openIndicatorModal(categoryId, categoryName) {
        const form = document.getElementById('formAddIndicator');
        form.action = `/admin/categories/${categoryId}/indicators`;
        document.getElementById('subCategoryName').innerText = 'Kategori: ' + categoryName;
        document.getElementById('modalIndicator').classList.remove('hidden');
    }
    function closeIndicatorModal() {
        document.getElementById('modalIndicator').classList.add('hidden');
    }
    function toggleCategory(header) {
        const body = header.nextElementSibling;
        const chevron = header.querySelector('.cat-chevron');
        const isOpen = !body.classList.contains('hidden');
        body.classList.toggle('hidden', isOpen);
        chevron.style.transform = isOpen ? '' : 'rotate(180deg)';
    }
    function openEditIndicatorModal(categoryId, indicatorId, name, description, weight) {
        const form = document.getElementById('formEditIndicator');
        form.action = `/admin/categories/${categoryId}/indicators/${indicatorId}`;
        document.getElementById('edit_indicator_name').value = name;
        document.getElementById('edit_indicator_desc').value = description || '';
        document.getElementById('edit_indicator_weight').value = weight;
        document.getElementById('modalEditIndicator').classList.remove('hidden');
    }
    function closeEditIndicatorModal() {
        document.getElementById('modalEditIndicator').classList.add('hidden');
    }
</script>
</body>
</html>