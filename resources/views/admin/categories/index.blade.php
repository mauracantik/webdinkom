<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kategori & Bobot - SIMONEVKOM</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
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
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 font-sans antialiased">

<!-- OVERLAY (Mobile) -->
<div id="sidebar-overlay" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden" onclick="closeSidebar()"></div>

<div class="flex h-screen overflow-hidden">

    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col overflow-y-auto min-w-0">

        <!-- TOP BAR -->
        <header class="bg-white border-b border-slate-200/80 px-4 md:px-8 py-3.5 flex items-center justify-between shrink-0 sticky top-0 z-20 shadow-xs">
            <div class="flex items-center gap-3">
                <button id="hamburger-btn" onclick="openSidebar()" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h1 class="text-base md:text-lg font-bold text-slate-900 leading-tight">Kategori & Bobot Penilaian</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">Kelola indikator kepatuhan informasi publik & alokasi skor</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-semibold text-slate-800 leading-none">Administrator</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">Diskominfo Banyumas</p>
                </div>
                <div class="w-9 h-9 rounded-full bg-[#1c2a38] text-white flex items-center justify-center font-bold text-xs shadow-sm ring-2 ring-slate-100">
                    AD
                </div>
            </div>
        </header>

        <div class="p-4 md:p-6 lg:p-8 space-y-5 max-w-7xl mx-auto w-full">

            <!-- ACTION BAR -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Daftar Kategori Penilaian</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Klik kategori untuk buka/tutup rincian indikator penilaian.</p>
                </div>
                <div class="flex items-center gap-2">
                    <!-- Tombol Buka/Tutup Semua -->
                    <button type="button" onclick="toggleAllCategories()"
                            class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/>
                        </svg>
                        <span id="btnToggleAllText">Buka Semua</span>
                    </button>

                    <!-- Tombol Tambah Kategori -->
                    <button onclick="document.getElementById('modalTambahKategori').classList.remove('hidden')"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-xs md:text-sm font-semibold rounded-xl shadow-sm shadow-blue-500/20 transition-all shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Kategori
                    </button>
                </div>
            </div>

            <!-- FLASH ALERTS -->
            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs md:text-sm rounded-xl flex items-center gap-2.5 shadow-2xs">
                    <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs md:text-sm rounded-xl flex items-center gap-2.5 shadow-2xs">
                    <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- CATEGORY ACCORDION LIST -->
            <div class="space-y-4">
                @forelse($categories as $catIndex => $category)
                    @php 
                        $totalWeight = $category->indicators->sum('weight'); 
                    @endphp
                    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 overflow-hidden transition-all hover:border-slate-300">
                        
                        <!-- CARD HEADER (KLIK UNTUK UP & DOWN) -->
                        <div onclick="toggleCategory('cat-content-{{ $category->id }}', 'cat-chevron-{{ $category->id }}')" 
                             class="p-4 md:px-5 md:py-3.5 bg-slate-50/70 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3 cursor-pointer hover:bg-slate-100/70 transition-colors select-none">
                            
                            <div class="flex items-center gap-3">
                                <!-- CHEVRON ICON (UP / DOWN) -->
                                <button type="button" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 bg-white border border-slate-200 shadow-2xs shrink-0">
                                    <svg id="cat-chevron-{{ $category->id }}" class="w-4 h-4 transition-transform duration-200 text-slate-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-sm md:text-base font-bold text-slate-900">{{ $category->name }}</h3>
                                        
                                        <!-- BADGE STATUS -->
                                        @if($category->is_active)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Non-Aktif
                                            </span>
                                        @endif

                                        <!-- BADGE JUMLAH INDIKATOR -->
                                        <span class="text-[11px] font-semibold text-slate-500 bg-white border border-slate-200 px-2 py-0.5 rounded-full">
                                            {{ $category->indicators->count() }} Indikator
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-3 text-[11px] text-slate-500 flex-wrap">
                                        @if($category->description)
                                            <span class="text-slate-400 truncate max-w-xs">{{ $category->description }}</span>
                                            <span class="text-slate-300">•</span>
                                        @endif
                                        <div class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>Tenggat: <strong class="text-slate-700 font-semibold">{{ \Carbon\Carbon::parse($category->deadline)->format('d M Y, H:i') }}</strong></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- RIGHT ACTIONS -->
                            <div class="flex items-center gap-2.5 shrink-0 flex-wrap pl-8 lg:pl-0">
                                <span class="px-2.5 py-1 rounded-xl text-xs font-bold border {{ $totalWeight == 100 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    Bobot: {{ $totalWeight }}% / 100%
                                </span>
                                
                                <!-- Tombol + Indikator (Stop propagation agar tidak memicu accordion) -->
                                <button type="button"
                                        onclick="event.stopPropagation(); openModalTambahIndikator('{{ $category->id }}', '{{ addslashes($category->name) }}', '{{ 100 - $totalWeight }}')"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-2xs transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    + Indikator
                                </button>
                                
                                <!-- Tombol Hapus (Stop propagation) -->
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" 
                                      onclick="event.stopPropagation()"
                                      onsubmit="return confirm('Hapus kategori ini beserta seluruh indikatornya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Kategori">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- COLLAPSIBLE CONTENT (TABEL INDIKATOR) -->
                        <div id="cat-content-{{ $category->id }}" class="hidden transition-all duration-300">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs md:text-sm">
                                    <thead>
                                        <tr class="bg-slate-50/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100">
                                            <th class="px-4 py-2.5 w-12 text-center">No</th>
                                            <th class="px-4 py-2.5">Nama Indikator</th>
                                            <th class="px-4 py-2.5 hidden md:table-cell">Deskripsi / Ketentuan</th>
                                            <th class="px-4 py-2.5 text-center w-28">Bobot</th>
                                            <th class="px-4 py-2.5 text-center w-16">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-medium">
                                        @forelse($category->indicators as $idx => $indicator)
                                            <tr class="hover:bg-slate-50/70 transition-colors">
                                                <td class="px-4 py-2.5 text-center text-slate-400 text-xs">{{ $idx + 1 }}</td>
                                                <td class="px-4 py-2.5 text-slate-800 font-semibold">{{ $indicator->name }}</td>
                                                <td class="px-4 py-2.5 text-slate-500 text-xs hidden md:table-cell">{{ $indicator->description ?? '-' }}</td>
                                                <td class="px-4 py-2.5 text-center">
                                                    <span class="inline-block px-2 py-0.5 rounded-md font-bold text-xs bg-blue-50 text-blue-700 border border-blue-100">
                                                        {{ $indicator->weight }}%
                                                    </span>
                                                </td>
                                                <td class="px-4 py-2.5 text-center">
                                                    <form action="{{ route('admin.categories.indicators.destroy', [$category->id, $indicator->id]) }}" method="POST" onsubmit="return confirm('Hapus indikator ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Indikator">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-4 py-6 text-center text-slate-400 text-xs">
                                                    Belum ada indikator. Klik <strong class="text-slate-600 font-semibold">+ Indikator</strong> di atas untuk menambahkan poin penilaian.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 p-10 text-center text-slate-400 text-xs">
                        Belum ada kategori penilaian. Klik <strong>+ Tambah Kategori</strong> untuk membuat penilaian baru.
                    </div>
                @endforelse
            </div>

        </div>
    </main>
</div>

<!-- MODAL TAMBAH KATEGORI -->
<div id="modalTambahKategori" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-5 shadow-2xl border border-slate-100">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="font-bold text-slate-800 text-sm md:text-base">Tambah Kategori Penilaian</h3>
            <button type="button" onclick="document.getElementById('modalTambahKategori').classList.add('hidden')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" placeholder="Misal: Kepatuhan Standar Website" required
                       class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Ringkas</label>
                <textarea name="description" rows="2" placeholder="Penjelasan umum kategori..."
                          class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bobot (%)</label>
                    <input type="number" name="weight" value="100" min="0" max="100" required
                           class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Penilaian Aktif?</label>
                    <select name="is_scored" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="1">Ya (Dinilai)</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tenggat Waktu (Deadline)</label>
                <input type="datetime-local" name="deadline" required
                       class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahKategori').classList.add('hidden')"
                        class="px-3.5 py-2 border border-slate-300 rounded-xl text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors">Batal</button>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold shadow-xs transition-colors">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH INDIKATOR -->
<div id="modalTambahIndikator" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-5 shadow-2xl border border-slate-100">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-2">
            <div>
                <h3 class="font-bold text-slate-800 text-sm md:text-base">Tambah Indikator Penilaian</h3>
                <p id="labelCategoryModal" class="text-xs text-slate-500 mt-0.5 font-medium"></p>
            </div>
            <button type="button" onclick="document.getElementById('modalTambahIndikator').classList.add('hidden')" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <form id="formIndikator" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Indikator</label>
                <input type="text" name="name" placeholder="Misal: Ketersediaan Daftar Informasi Publik (DIP)" required
                       class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi / Format Bukti</label>
                <textarea name="description" rows="2" placeholder="Misal: Lampirkan link SK atau PDF dokumen DIP..."
                          class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="text-xs font-semibold text-slate-700">Bobot Poin (%)</label>
                    <span id="sisaBobotText" class="text-xs text-blue-600 font-bold"></span>
                </div>
                <input type="number" name="weight" id="inputBobot" placeholder="Misal: 30" min="1" max="100" required
                       class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahIndikator').classList.add('hidden')"
                        class="px-3.5 py-2 border border-slate-300 rounded-xl text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors">Batal</button>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold shadow-xs transition-colors">Simpan Indikator</button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPTS SIDEBAR & ACCORDION -->
<script>
    // Sidebar toggle (mobile)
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

    // Modal Tambah Indikator
    function openModalTambahIndikator(categoryId, categoryName, sisaBobot) {
        document.getElementById('labelCategoryModal').innerText = 'Kategori: ' + categoryName;
        document.getElementById('sisaBobotText').innerText = 'Sisa kuota: ' + sisaBobot + '%';
        document.getElementById('inputBobot').max = sisaBobot;
        document.getElementById('formIndikator').action = '/admin/categories/' + categoryId + '/indicators';
        document.getElementById('modalTambahIndikator').classList.remove('hidden');
    }

    // Toggle Per Kategori (Up & Down Accordion)
    function toggleCategory(contentId, chevronId) {
        const content = document.getElementById(contentId);
        const chevron = document.getElementById(chevronId);
        
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
        } else {
            content.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
        }
    }

    // Toggle Buka / Tutup Semua Kategori Sekaligus
    let allExpanded = false;
    function toggleAllCategories() {
        allExpanded = !allExpanded;
        
        document.querySelectorAll('[id^="cat-content-"]').forEach(el => {
            if (allExpanded) {
                el.classList.remove('hidden');
            } else {
                el.classList.add('hidden');
            }
        });

        document.querySelectorAll('[id^="cat-chevron-"]').forEach(el => {
            if (allExpanded) {
                el.classList.add('rotate-180');
            } else {
                el.classList.remove('rotate-180');
            }
        });

        document.getElementById('btnToggleAllText').innerText = allExpanded ? 'Tutup Semua' : 'Buka Semua';
    }
</script>
</body>
</html>