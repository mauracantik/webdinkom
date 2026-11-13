<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kelola Pengumuman - SIMONEVKOM</title>
    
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
                    <h1 class="text-base md:text-lg font-bold text-slate-900 leading-tight">Pengumuman & Instruksi</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">Siarkan informasi atau batalkan arahan untuk seluruh OPD</p>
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
                <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs md:text-sm rounded-xl flex items-start gap-2.5 shadow-2xs">
                    <svg class="w-4 h-4 shrink-0 text-rose-600 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM BUAT PENGUMUMAN (GRID COMPACT) -->
            <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg bg-blue-600 text-white flex items-center justify-center shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">Buat Pengumuman Baru</h2>
                            <p class="text-[11px] text-slate-500">Akan langsung tampil pada dashboard utama setiap OPD</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.announcements.store') }}" method="POST" class="p-4 md:p-5 space-y-3.5">
                    @csrf

                    <!-- ROW 1: JUDUL & TENGGAT DALAM 1 BARIS GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">
                                Judul Pengumuman <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}"
                                   placeholder="Contoh: Perpanjangan Tenggat Waktu Pengumpulan Berkas..."
                                   required
                                   class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all placeholder-slate-400">
                        </div>

                        <div class="md:col-span-1">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">
                                Tenggat Waktu <span class="text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <div class="relative">
                                <input type="date" name="deadline" value="{{ old('deadline') }}"
                                       class="w-full text-xs px-3 py-2.5 border border-slate-300 rounded-xl bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all text-slate-700">
                            </div>
                        </div>
                    </div>

                    <!-- ROW 2: ISI PESAN -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Isi Pesan / Instruksi <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="content" rows="3"
                                  placeholder="Tuliskan arahan resmi untuk seluruh admin OPD..."
                                  required
                                  class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-xl bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all resize-none placeholder-slate-400">{{ old('content') }}</textarea>
                    </div>

                    <!-- ACTIONS -->
                    <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                        <button type="reset" class="text-xs font-medium text-slate-400 hover:text-slate-600 transition-colors">
                            Reset Form
                        </button>
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-xs font-semibold rounded-xl shadow-sm shadow-blue-500/20 transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                            </svg>
                            Terbitkan ke Semua OPD
                        </button>
                    </div>
                </form>
            </div>

            <!-- TABEL DAFTAR PENGUMUMAN -->
            <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xs md:text-sm font-bold text-slate-800">Daftar Pengumuman Terbit</h3>
                        <span class="text-[10px] font-semibold text-slate-500 bg-white border border-slate-200 px-2 py-0.5 rounded-full">
                            Total: {{ $announcements->total() }}
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs md:text-sm">
                        <thead>
                            <tr class="bg-slate-50/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100">
                                <th class="px-4 py-2.5">Judul & Isi Pengumuman</th>
                                <th class="px-4 py-2.5 w-32 hidden sm:table-cell text-center">Tenggat</th>
                                <th class="px-4 py-2.5 w-44 hidden md:table-cell text-center">Status</th>
                                <th class="px-4 py-2.5 text-center w-48">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse($announcements as $item)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-4 py-2.5 max-w-xs md:max-w-md">
                                        <p class="font-bold text-slate-900 text-xs md:text-sm leading-snug">{{ $item->title }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-2 leading-relaxed">{{ $item->content }}</p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-[10px] text-slate-400">
                                                Dibuat: {{ $item->created_at->format('d M Y, H:i') }}
                                            </span>
                                            <!-- Badge mobile -->
                                            <span class="md:hidden inline-flex items-center gap-1 px-1.5 py-0.5 text-[10px] font-bold rounded-full
                                                {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                {{ $item->status === 'published' ? 'Aktif' : 'Dibatalkan' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2.5 text-xs text-slate-600 hidden sm:table-cell text-center">
                                        @if($item->deadline)
                                            <span class="inline-flex items-center gap-1 font-semibold text-slate-700">
                                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 hidden md:table-cell text-center">
                                        @if($item->status === 'published')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold rounded-full">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif (Muncul)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold rounded-full">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Dibatalkan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 text-center">
                                        <div class="flex items-center justify-center gap-1.5 flex-wrap">

                                            <!-- Toggle Cancel / Publish -->
                                            <form action="{{ route('admin.announcements.toggle-cancel', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                @if($item->status === 'published')
                                                    <button type="submit"
                                                            title="Tarik / Batalkan pengumuman"
                                                            class="inline-flex items-center gap-1 text-[11px] font-semibold bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-lg transition-colors">
                                                        <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                        </svg>
                                                        Batalkan
                                                    </button>
                                                @else
                                                    <button type="submit"
                                                            title="Terbitkan kembali pengumuman"
                                                            class="inline-flex items-center gap-1 text-[11px] font-semibold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-lg transition-colors">
                                                        <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        Aktifkan
                                                    </button>
                                                @endif
                                            </form>

                                            <!-- Hapus Permanen -->
                                            <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus permanen pengumuman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        title="Hapus Pengumuman"
                                                        class="p-1 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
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
                                    <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-xs">
                                        Belum ada pengumuman yang diterbitkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                @if($announcements->hasPages())
                    <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">
                        {{ $announcements->links() }}
                    </div>
                @endif
            </div>

        </div>
    </main>
</div>
</body>
</html>