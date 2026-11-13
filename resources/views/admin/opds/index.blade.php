<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kelola OPD - SIMONEVKOM</title>
    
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
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 font-sans antialiased selection:bg-blue-500 selection:text-white">

<!-- OVERLAY (Mobile) -->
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
                <h1 class="text-base md:text-lg font-bold text-slate-900 tracking-tight">Kelola OPD</h1>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="text-xs font-semibold text-slate-700">Master Admin</span>
                <div class="w-8 h-8 rounded-full border border-slate-800 flex items-center justify-center text-slate-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
        </header>

        <!-- CONTAINER BODY -->
        <div class="p-4 md:p-6 space-y-4 max-w-[1600px] mx-auto w-full">

            <!-- NOTIFIKASI SUKSES / ERROR -->
            @if(session('success'))
                <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-xs font-semibold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 font-bold text-base leading-none">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs shadow-2xs space-y-1">
                    <div class="font-bold flex items-center gap-1.5">
                        <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Terjadi kesalahan validasi:
                    </div>
                    <ul class="list-disc list-inside text-[11px] pl-5 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- BANNER SLEEK & COMPACT -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 md:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 md:w-11 md:h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm md:text-base font-bold text-slate-900 tracking-tight">Kelola Data OPD</h2>
                        <p class="text-xs text-slate-500">Kelola profil, domain portal informasi, dan akun staf OPD Kab. Banyumas.</p>
                    </div>
                </div>

                <button type="button" onclick="openModal('Tambah OPD')"
                        class="shrink-0 inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors shadow-2xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah OPD</span>
                </button>
            </div>

            <!-- SEARCH & FILTER -->
            <div class="flex flex-col sm:flex-row gap-2.5 justify-between">
                <div class="relative w-full sm:w-80">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input id="searchOpd" type="text" placeholder="Cari nama OPD atau kode unik..."
                           class="w-full pl-9 pr-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-1 focus:ring-blue-500 outline-none">
                </div>

                <select id="filterKategori" onchange="filterByCategory()" 
                        class="w-full sm:w-48 px-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-1 focus:ring-blue-500 outline-none">
                    <option value="">Semua Kategori</option>
                    <option value="Dinas">Dinas</option>
                    <option value="Badan">Badan</option>
                    <option value="Sekretariat">Sekretariat</option>
                    <option value="Satuan">Satuan</option>
                    <option value="RSUD">RSUD</option>
                    <option value="Kecamatan">Kecamatan</option>
                </select>
            </div>

            <!-- TABEL DATA OPD COMPACT -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50/75 text-slate-500 font-semibold border-b border-slate-100 text-[11px] uppercase tracking-wider">
                                <th class="px-3.5 py-2.5 w-10 text-center">No</th>
                                <th class="px-3.5 py-2.5">Nama Instansi / OPD</th>
                                <th class="px-3.5 py-2.5 hidden md:table-cell">Kanal Website</th>
                                <th class="px-3.5 py-2.5 hidden lg:table-cell">Akun Login (Staf)</th>
                                <th class="px-3.5 py-2.5 hidden xl:table-cell">Kontak & Email</th>
                                <th class="px-3.5 py-2.5 text-center w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="opdBody" class="divide-y divide-slate-100">
                            @forelse($opds as $idx => $opd)
                            <tr class="hover:bg-slate-50/70 transition-colors opd-row" data-kategori="{{ $opd->kategori }}">
                                <td class="px-3.5 py-2.5 text-center text-slate-400 font-mono text-[11px]">{{ $idx + 1 }}</td>
                                
                                <td class="px-3.5 py-2.5">
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-1.5 py-0.2 text-[9px] font-bold uppercase rounded bg-slate-100 text-slate-600">
                                            {{ $opd->kategori ?? 'OPD' }}
                                        </span>
                                        <p class="font-semibold text-slate-800 text-xs md:text-sm leading-snug opd-name">{{ $opd->nama_opd }}</p>
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-mono mt-0.5">Kode: {{ $opd->kode_opd }}</div>
                                    @if($opd->website)
                                        <a href="{{ $opd->website }}" target="_blank"
                                           class="md:hidden text-[11px] text-blue-600 hover:underline mt-1 block truncate max-w-[200px]">
                                            {{ $opd->website }}
                                        </a>
                                    @endif
                                </td>

                                <td class="px-3.5 py-2.5 hidden md:table-cell">
                                    @if($opd->website)
                                        <a href="{{ $opd->website }}" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-1 font-medium text-[11px]">
                                            <span class="truncate max-w-[180px]">{{ str_replace(['https://', 'http://'], '', $opd->website) }}</span>
                                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Belum disetel</span>
                                    @endif
                                </td>

                                <td class="px-3.5 py-2.5 hidden lg:table-cell font-mono text-[11px]">
                                    <div class="space-y-0.5">
                                        <div class="text-slate-700 bg-slate-100 px-1.5 py-0.2 rounded inline-block">
                                            U: <span class="font-bold">{{ $opd->user->username ?? '-' }}</span>
                                        </div>
                                        <div class="text-slate-500 bg-slate-100 px-1.5 py-0.2 rounded inline-block ml-1">
                                            P: <span class="font-semibold">{{ $opd->user->plain_password ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-3.5 py-2.5 hidden xl:table-cell text-[11px] text-slate-600">
                                    <div>{{ $opd->kontak ?? '-' }}</div>
                                    <div class="text-slate-400 text-[10px]">{{ $opd->email ?? '-' }}</div>
                                </td>

                                <td class="px-3.5 py-2.5 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <!-- Tombol Edit -->
                                        <button type="button" 
                                                onclick="editOpd({{ json_encode($opd) }})"
                                                title="Ubah Profil OPD"
                                                class="p-1.5 rounded-lg border border-slate-200 text-blue-600 bg-white hover:bg-blue-50 transition-colors shadow-2xs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.768-6.768a2 2 0 112.828 2.828L11.828 15.83a4 4 0 01-1.414.943L6 18l1.227-4.414A4 4 0 018 13z"/>
                                            </svg>
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('admin.opds.destroy', $opd->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $opd->nama_opd }}? Akun dan berkas terkait akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Hapus OPD"
                                                    class="p-1.5 rounded-lg border border-slate-200 text-rose-600 bg-white hover:bg-rose-50 transition-colors shadow-2xs">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-xs">
                                    Belum ada data OPD yang terdaftar.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- FOOTER -->
                <div class="px-4 py-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                    <span>Total: <strong class="text-slate-800">{{ count($opds) }}</strong> Badan Publik / OPD</span>
                    <span>SIMONEVKOM Banyumas</span>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- MODAL TAMBAH / UBAH OPD -->
<div id="modalOpd" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-5 md:p-6 shadow-2xl border border-slate-100 transition-all">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 id="modalTitle" class="text-sm md:text-base font-bold text-slate-900">Tambah OPD</h3>
            <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>

        <form id="formOpd" method="POST" action="{{ route('admin.opds.store') }}" class="space-y-3.5 pt-3.5 text-xs">
            @csrf
            <div id="methodField"></div>

            <div id="kodeContainer">
                <label class="block font-semibold text-slate-700 mb-1">Kode Unik OPD</label>
                <input type="text" name="kode_opd" id="modal_kode_opd" placeholder="Misal: DINPERINDAG"
                       class="w-full px-3 py-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-blue-500 outline-none uppercase font-mono tracking-wide">
                <p class="text-[10px] text-slate-400 mt-0.5">Digunakan otomatis untuk username staf (opd_kode) & password akun.</p>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Instansi / OPD</label>
                <input type="text" name="nama_opd" id="modal_nama_opd" required placeholder="Misal: DINAS KESEHATAN KAB. BANYUMAS"
                       class="w-full px-3 py-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-blue-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kategori Organisasi</label>
                    <select name="kategori" id="modal_kategori" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-blue-500 outline-none bg-white">
                        <option value="Dinas">Dinas</option>
                        <option value="Badan">Badan</option>
                        <option value="Sekretariat">Sekretariat</option>
                        <option value="Satuan">Satuan</option>
                        <option value="RSUD">RSUD</option>
                        <option value="Kecamatan">Kecamatan</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Telepon / Kontak</label>
                    <input type="text" name="kontak" id="modal_kontak" placeholder="(0281) xxxxxx"
                           class="w-full px-3 py-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Domain Website Resmi</label>
                <input type="url" name="website" id="modal_website" placeholder="https://dinkes.banyumaskab.go.id"
                       class="w-full px-3 py-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-blue-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Media Sosial (Opsional)</label>
                    <input type="url" name="medsos" id="modal_medsos" placeholder="https://instagram.com/..."
                           class="w-full px-3 py-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email Resmi</label>
                    <input type="email" name="email" id="modal_email" placeholder="opd@banyumaskab.go.id"
                           class="w-full px-3 py-1.5 border border-slate-200 rounded-lg focus:ring-1 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModal()"
                        class="px-3.5 py-1.5 border border-slate-200 rounded-xl text-slate-600 hover:bg-slate-50 transition-colors font-medium">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition-colors shadow-2xs">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPTS SIDEBAR & MODAL -->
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

    document.getElementById('searchOpd').addEventListener('input', function () {
        filterRows();
    });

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