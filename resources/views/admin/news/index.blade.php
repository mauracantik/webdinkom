<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Kelola Berita OPD - SIMONEVKOM</title>
    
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
                <h1 class="text-base md:text-lg font-bold text-slate-900 tracking-tight">Kelola Berita</h1>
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

            <!-- HEADER BANNER & INFO PERHITUNGAN -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 md:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-0.5">
                    <h2 class="text-sm md:text-base font-bold text-slate-900 tracking-tight">Peringkat & Publikasi Berita OPD</h2>
                    <p class="text-xs text-slate-500">
                        Skema Penilaian: 
                        <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-100 font-bold text-[11px] px-2 py-0.5 rounded-full">
                            +5 poin
                        </span>
                        per tautan postingan berita terverifikasi (Instagram / Portal Web).
                    </p>
                </div>
            </div>

            <!-- FLASH SUCCESS -->
            @if(session('success'))
                <div class="flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-2.5 rounded-xl text-xs font-semibold shadow-2xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 font-bold text-base leading-none">&times;</button>
                </div>
            @endif

            <!-- BAGIAN 1: LEADERBOARD PERINGKAT -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-2.5">
                    <div class="w-7 h-7 bg-amber-50 rounded-lg flex items-center justify-center shrink-0 text-amber-500">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-xs md:text-sm">Top Peringkat Publikasi Berita OPD</h3>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50/75 text-slate-500 font-semibold border-b border-slate-100 text-[11px] uppercase tracking-wider">
                                <th class="px-3.5 py-2.5 w-16 text-center">Rank</th>
                                <th class="px-3.5 py-2.5">Nama OPD</th>
                                <th class="px-3.5 py-2.5 text-center w-36 hidden sm:table-cell">Total Postingan</th>
                                <th class="px-3.5 py-2.5 text-center w-36">Total Skor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($rankings as $idx => $item)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-3.5 py-2.5 text-center">
                                        @if($idx === 0)
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-400 text-white font-extrabold text-[11px] shadow-2xs">1</span>
                                        @elseif($idx === 1)
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-300 text-slate-700 font-extrabold text-[11px] shadow-2xs">2</span>
                                        @elseif($idx === 2)
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-600 text-white font-extrabold text-[11px] shadow-2xs">3</span>
                                        @else
                                            <span class="text-slate-400 font-mono text-xs">{{ $idx + 1 }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3.5 py-2.5 font-semibold text-slate-800 text-xs md:text-sm">{{ $item->nama_opd }}</td>
                                    <td class="px-3.5 py-2.5 text-center text-slate-600 hidden sm:table-cell font-mono">{{ $item->posts_count }}</td>
                                    <td class="px-3.5 py-2.5 text-center">
                                        <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 font-bold px-2.5 py-0.5 rounded-md text-xs border border-blue-100">
                                            {{ $item->total_points }} Poin
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-slate-400 text-xs">Belum ada data postingan OPD.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- BAGIAN 2: LOG TAUTAN MASUK -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-2.5">
                    <div class="w-7 h-7 bg-blue-50 rounded-lg flex items-center justify-center shrink-0 text-blue-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-xs md:text-sm">Daftar Tautan Berita Masuk dari OPD</h3>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50/75 text-slate-500 font-semibold border-b border-slate-100 text-[11px] uppercase tracking-wider">
                                <th class="px-3.5 py-2.5 w-10 text-center">No</th>
                                <th class="px-3.5 py-2.5">Nama OPD</th>
                                <th class="px-3.5 py-2.5 w-28 hidden sm:table-cell text-center">Platform</th>
                                <th class="px-3.5 py-2.5 hidden md:table-cell">Judul Postingan</th>
                                <th class="px-3.5 py-2.5 hidden md:table-cell">Tautan (URL)</th>
                                <th class="px-3.5 py-2.5 text-center w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentPosts as $idx => $post)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-3.5 py-2.5 text-center text-slate-400 font-mono text-[11px]">{{ $idx + 1 }}</td>
                                    
                                    <td class="px-3.5 py-2.5">
                                        <p class="font-semibold text-slate-800 text-xs md:text-sm leading-snug">{{ $post->opd->nama_opd }}</p>
                                        <p class="md:hidden text-[11px] text-slate-500 mt-0.5 line-clamp-1">{{ $post->title }}</p>
                                        <a href="{{ $post->url }}" target="_blank" class="md:hidden text-[11px] text-blue-600 hover:underline mt-0.5 block truncate max-w-[200px]">
                                            {{ $post->url }}
                                        </a>
                                    </td>

                                    <!-- Platform Badge -->
                                    <td class="px-3.5 py-2.5 hidden sm:table-cell text-center">
                                        @php $platform = strtolower($post->platform); @endphp
                                        @if($platform === 'instagram')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-pink-50 text-pink-700 border border-pink-200">
                                                Instagram
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                                {{ strtoupper($post->platform) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-3.5 py-2.5 text-slate-700 hidden md:table-cell leading-snug max-w-xs truncate">{{ $post->title }}</td>

                                    <td class="px-3.5 py-2.5 hidden md:table-cell">
                                        <a href="{{ $post->url }}" target="_blank"
                                           class="text-blue-600 hover:text-blue-800 hover:underline text-xs inline-flex items-center gap-1 font-medium truncate max-w-[220px]">
                                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            <span class="truncate">{{ $post->url }}</span>
                                        </a>
                                    </td>

                                    <!-- Tombol Hapus -->
                                    <td class="px-3.5 py-2.5 text-center">
                                        <form action="{{ route('admin.news.destroy', $post->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus tautan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Hapus Tautan"
                                                    class="p-1 rounded-lg border border-slate-200 text-rose-600 bg-white hover:bg-rose-50 transition-colors shadow-2xs">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-xs">Belum ada tautan berita yang dikirim oleh OPD.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- SCRIPTS SIDEBAR -->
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