<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMONEVKOM - Sistem Informasi Monitoring dan Evaluasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Aclonica&family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        logo: ['Aclonica', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif']
                    },
                    colors: {
                        brand: {
                            navy: '#062047',
                            deep: '#092A50',
                            brand: '#0984E3',
                            muted: '#74777E',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans text-slate-800 bg-white antialiased overflow-x-hidden">

    <!-- ================= NAVBAR ================= -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-100 shadow-sm transition">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="#" class="flex items-center gap-3">
                <img src="logobms.png" alt="Logo Banyumas" class="h-9 -scale-x-100">
                <span class="font-black text-xl tracking-tight text-slate-900">SIMONEVKOM</span>
            </a>

            <!-- Nav Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#home" class="hover:text-blue-700 transition">Home</a>
                <a href="#fitur" class="hover:text-blue-700 transition">Fitur</a>
                <a href="#peringkat" class="hover:text-blue-700 transition">Peringkat</a>
                <a href="#alur-regulasi" class="hover:text-blue-700 transition">Alur & Regulasi</a>
                <a href="#berita" class="hover:text-blue-700 transition">Berita</a>
                <a href="#kontak" class="hover:text-blue-700 transition">Kontak</a>
            </nav>

            <!-- Login Button -->
            <a href="{{ route('login') }}" class="bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold px-6 py-2.5 rounded-full transition shadow-md">
                LOGIN
            </a>
        </div>
    </header>

    <!-- ================= HERO SECTION ================= -->
    <section id="home" class="relative pt-36 pb-20 overflow-hidden bg-gradient-to-b from-blue-50/60 via-white to-white">
        <!-- Background Organic Curve SVG (Water/Wave Motif) -->
        <div class="absolute inset-0 pointer-events-none opacity-40 z-0">
            <svg class="w-full h-full" viewBox="0 0 1440 600" fill="none" preserveAspectRatio="none">
                <path d="M-100,80 C300,-40 500,200 900,60 C1200,-50 1400,120 1600,40 L1600,600 L-100,600 Z" fill="#93C5FD" fill-opacity="0.35"/>
                <path d="M-50,220 C250,120 650,340 1050,180 C1300,80 1500,220 1600,180 L1600,600 L-50,600 Z" fill="#BFDBFE" fill-opacity="0.4"/>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Headline -->
            <div class="lg:col-span-7 space-y-6">
                <div>
                    <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight text-brand-gold">
                        SIMONEVKOM
                    </h2>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">
                        Sistem Informasi Monitoring dan Evaluasi
                    </h1>
                </div>

                <p class="text-sm md:text-base text-slate-600 leading-relaxed max-w-xl">
                    Memantau dan mengoptimalkan kepatuhan serta transparansi seluruh OPD Kabupaten Banyumas oleh Dinas Komunikasi dan Informatika.
                </p>

                <div class="flex items-center gap-4 pt-2">
                    <a href="{{ route('login') }}" class="bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold px-7 py-3 rounded-full shadow-lg transition">
                        LOGIN
                    </a>
                    <a href="#alur-regulasi" class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold px-7 py-3 rounded-full transition shadow-sm">
                        Alur Penilaian
                    </a>
                </div>
            </div>

            <!-- Right Circular Image (Landmark Menara) -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-64 h-64 sm:w-80 sm:h-80 md:w-96 md:h-96 rounded-full p-2 bg-gradient-to-tr from-blue-300 to-transparent shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1519501025264-65ba15a82390?auto=format&fit=crop&w=800&q=80" 
                         alt="Menara Landmark" 
                         class="w-full h-full object-cover rounded-full shadow-inner border-4 border-white">
                </div>
            </div>
        </div>
    </section>

    <!-- ================= FITUR UNGGULAN ================= -->
    <section id="fitur" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <h3 class="text-center font-bold text-lg md:text-xl text-slate-800 mb-10">Fitur Unggulan</h3>

            <!-- Row 1: 3 Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                <div class="bg-brand-navy hover:bg-brand-blue p-6 rounded-2xl text-white transition shadow-md hover:-translate-y-1 duration-200">
                    <svg class="w-8 h-8 mb-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <h4 class="font-bold text-sm">E-Checklist</h4>
                    <p class="text-xs text-blue-200/80 mt-1">Pengumpulan data berkas mudah</p>
                </div>

                <div class="bg-brand-navy hover:bg-brand-blue p-6 rounded-2xl text-white transition shadow-md hover:-translate-y-1 duration-200">
                    <svg class="w-8 h-8 mb-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    <h4 class="font-bold text-sm">Monitoring Web</h4>
                    <p class="text-xs text-blue-200/80 mt-1">Pemantauan website OPD</p>
                </div>

                <div class="bg-brand-navy hover:bg-brand-blue p-6 rounded-2xl text-white transition shadow-md hover:-translate-y-1 duration-200">
                    <svg class="w-8 h-8 mb-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <h4 class="font-bold text-sm">Evaluasi</h4>
                    <p class="text-xs text-blue-200/80 mt-1">Penilaian berkala secara otomatis</p>
                </div>
            </div>

            <!-- Row 2: 2 Cards Centered -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-5 max-w-xl mx-auto">
                <div class="bg-brand-navy hover:bg-brand-blue p-6 rounded-2xl text-white transition shadow-md hover:-translate-y-1 duration-200">
                    <svg class="w-8 h-8 mb-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7c0-2-1-3-3-3H7C5 4 4 5 4 7zm0 4h16"/></svg>
                    <h4 class="font-bold text-sm">Rekapitulasi Real-Time</h4>
                    <p class="text-xs text-blue-200/80 mt-1">Pantau progres dan status verifikasi</p>
                </div>

                <div class="bg-brand-navy hover:bg-brand-blue p-6 rounded-2xl text-white transition shadow-md hover:-translate-y-1 duration-200">
                    <svg class="w-8 h-8 mb-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <h4 class="font-bold text-sm">Ekspor Laporan</h4>
                    <p class="text-xs text-blue-200/80 mt-1">Unduh laporan dan rekap</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= METRIK STATISTIK ================= -->
    <section class="py-12 bg-gradient-to-r from-blue-50/50 via-sky-50 to-blue-50/50 border-y border-slate-100">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <span class="text-3xl sm:text-4xl font-extrabold text-sky-600">30</span>
                <p class="text-xs font-semibold text-slate-600 mt-1 uppercase tracking-wide">Uji Aksesibilitas</p>
            </div>
            <div>
                <span class="text-3xl sm:text-4xl font-extrabold text-sky-600">87%</span>
                <p class="text-xs font-semibold text-slate-600 mt-1 uppercase tracking-wide">Kelengkapan</p>
            </div>
            <div>
                <span class="text-3xl sm:text-4xl font-extrabold text-sky-600">24</span>
                <p class="text-xs font-semibold text-slate-600 mt-1 uppercase tracking-wide">Website Aktif</p>
            </div>
            <div>
                <span class="text-3xl sm:text-4xl font-extrabold text-sky-600">28</span>
                <p class="text-xs font-semibold text-slate-600 mt-1 uppercase tracking-wide">OPD Terafiliasi</p>
            </div>
        </div>
    </section>

    <!-- ================= LEADERBOARD TOP 5 ================= -->
    <section id="peringkat" class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-10">
                <h3 class="text-xl md:text-2xl font-bold text-slate-900">Top 5 Peringkat Kinerja OPD Tahun 2026</h3>
                <p class="text-xs text-slate-500 mt-1">Ringkasan peringkat pemenuhan regulasi kepatuhan 5 komponen atas OPD pelaksana seluruh OPD di wilayah Banyumas.</p>
            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-10 shadow-sm space-y-6">
                <!-- Rank 1 -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center text-xs sm:text-sm">
                        <div>
                            <span class="font-bold text-slate-800">1. Dinas Komunikasi dan Informatika</span>
                            <p class="text-[11px] text-slate-400">PPID Utama dan Pelayanan</p>
                        </div>
                        <span class="font-bold text-slate-800">87.50</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-amber-400 h-2.5 rounded-full" style="width: 87.5%"></div>
                    </div>
                </div>

                <!-- Rank 2 -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center text-xs sm:text-sm">
                        <div>
                            <span class="font-bold text-slate-800">2. Bappedalitbang</span>
                            <p class="text-[11px] text-slate-400">Badan Perencanaan, Penelitian dan Pengembangan Daerah</p>
                        </div>
                        <span class="font-bold text-slate-800">85.40</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-emerald-500 h-2.5 rounded-full" style="width: 85.4%"></div>
                    </div>
                </div>

                <!-- Rank 3 -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center text-xs sm:text-sm">
                        <div>
                            <span class="font-bold text-slate-800">3. Dinas Kesehatan</span>
                            <p class="text-[11px] text-slate-400">PPID Pembantu Pelayanan</p>
                        </div>
                        <span class="font-bold text-slate-800">83.20</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-indigo-600 h-2.5 rounded-full" style="width: 83.2%"></div>
                    </div>
                </div>

                <!-- Rank 4 -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center text-xs sm:text-sm">
                        <div>
                            <span class="font-bold text-slate-800">4. DPMPTSP Kab. Banyumas</span>
                            <p class="text-[11px] text-slate-400">Dinas Penanaman Modal & PTSP</p>
                        </div>
                        <span class="font-bold text-slate-800">82.15</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-rose-500 h-2.5 rounded-full" style="width: 82.15%"></div>
                    </div>
                </div>

                <!-- Rank 5 -->
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center text-xs sm:text-sm">
                        <div>
                            <span class="font-bold text-slate-800">5. RSUD Banyumas</span>
                            <p class="text-[11px] text-slate-400">Rumah Sakit Umum Daerah Kelas B Banyumas</p>
                        </div>
                        <span class="font-bold text-slate-800">81.75</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-amber-300 h-2.5 rounded-full" style="width: 81.75%"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= ALUR & REGULASI ================= -->
    <section id="alur-regulasi" class="py-20 bg-slate-50 border-t border-slate-100">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- Left: Alur Penilaian Monav -->
            <div class="lg:col-span-6 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
                <div class="text-center mb-8">
                    <h3 class="text-xl font-bold text-slate-900">Alur Penilaian</h3>
                    <p class="text-xs text-slate-500 mt-1">Monev</p>
                </div>

                <ol class="space-y-5">
                    <li class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-7 h-7 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center">1</span>
                        <p class="text-xs text-slate-700 leading-relaxed pt-1">
                            <strong>Pihak Instansi/OPD</strong> mengajukan akun resmi melalui super admin wilayah.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-7 h-7 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center">2</span>
                        <p class="text-xs text-slate-700 leading-relaxed pt-1">
                            <strong>Login menggunakan akun</strong> yang diberikan sesuai peran/role admin.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-7 h-7 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center">3</span>
                        <p class="text-xs text-slate-700 leading-relaxed pt-1">
                            <strong>Admin OPD</strong> mengunggah berkas/link pelaporan.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-7 h-7 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center">4</span>
                        <p class="text-xs text-slate-700 leading-relaxed pt-1">
                            <strong>Super admin melakukan penilaian</strong>, memvalidasi dan memverifikasi kelengkapan berkas.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex-shrink-0 w-7 h-7 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center">5</span>
                        <p class="text-xs text-slate-700 leading-relaxed pt-1">
                            <strong>Admin OPD mengecek</strong> progres pelaporan dan crosscheck kelengkapan berkas.
                        </p>
                    </li>
                </ol>

                <div class="mt-8 text-center">
                    <a href="{{ route('login') }}" class="inline-block bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold px-8 py-2.5 rounded-full transition shadow">
                        LOGIN
                    </a>
                </div>
            </div>

            <!-- Right: Regulasi Grid -->
            <div class="lg:col-span-6 space-y-6">
                <div class="text-center">
                    <h3 class="text-xl font-bold text-slate-900">Regulasi</h3>
                    <p class="text-xs text-slate-500 mt-1">Landasan hukum monitoring publik di wilayah Banyumas</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-brand-navy text-white p-4 rounded-2xl text-center shadow">
                        <p class="text-xs font-semibold">UU No. 14 Tahun 2008</p>
                        <p class="text-[11px] text-blue-200 mt-1">tentang Keterbukaan Informasi Publik</p>
                    </div>

                    <div class="bg-brand-navy text-white p-4 rounded-2xl text-center shadow">
                        <p class="text-xs font-semibold">UU No. 25 Tahun 2009</p>
                        <p class="text-[11px] text-blue-200 mt-1">tentang Pelayanan Publik</p>
                    </div>

                    <div class="bg-brand-navy text-white p-4 rounded-2xl text-center shadow">
                        <p class="text-xs font-semibold">PP No. 61 Tahun 2010</p>
                        <p class="text-[11px] text-blue-200 mt-1">tentang Pelaksanaan UU No. 14 Tahun 2008</p>
                    </div>

                    <div class="bg-brand-navy text-white p-4 rounded-2xl text-center shadow">
                        <p class="text-xs font-semibold">Perki No. 1 Tahun 2021</p>
                        <p class="text-[11px] text-blue-200 mt-1">tentang Standar Layanan Informasi Publik</p>
                    </div>

                    <div class="bg-brand-navy text-white p-4 rounded-2xl text-center shadow">
                        <p class="text-xs font-semibold">Perda No. 1 Tahun 2020</p>
                        <p class="text-[11px] text-blue-200 mt-1">tentang Monitoring dan Evaluasi Keterbukaan Informasi Publik</p>
                    </div>

                    <div class="bg-brand-navy text-white p-4 rounded-2xl text-center shadow">
                        <p class="text-xs font-semibold">Perbup Banyumas No. 42 Tahun 2020</p>
                        <p class="text-[11px] text-blue-200 mt-1">tentang Keterbukaan Informasi Publik</p>
                    </div>
                </div>

                <!-- Highlight Regulation Banner -->
                <div class="bg-brand-navy text-white p-5 rounded-2xl text-center shadow">
                    <p class="text-xs font-semibold">Instruksi Bupati No. 01 Tahun 2023</p>
                    <p class="text-[11px] text-blue-200 mt-1">tentang Percepatan Keterbukaan Informasi Publik di Lingkungan Pemerintah Kabupaten</p>
                </div>
            </div>

        </div>
    </section>
    
<!-BERITA-!>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse($newsList as $item)
        <article class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition">
            <div class="relative h-44 bg-slate-100 overflow-hidden">
                <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://images.unsplash.com/photo-1541888946425-d0fbb1861593?auto=format&fit=crop&w=600&q=80' }}" 
                     alt="{{ $item->title }}" class="w-full h-full object-cover">
                <span class="absolute top-3 left-3 bg-[#062047] text-white text-[10px] font-bold px-2.5 py-1 rounded-md uppercase">
                    {{ \Carbon\Carbon::parse($item->published_at)->format('d M') }}
                </span>
            </div>
            <div class="p-5 space-y-2">
                <h4 class="font-bold text-sm text-slate-900 leading-snug line-clamp-2">
                    {{ $item->title }}
                </h4>
                <p class="text-xs text-slate-500 line-clamp-3">
                    {{ $item->excerpt }}
                </p>
            </div>
        </article>
    @empty
        <div class="col-span-3 text-center text-xs text-slate-400 py-10">
            Belum ada berita OPD yang diterbitkan.
        </div>
    @endforelse
</div>
            <!-- Dots Indicator Slider -->
            <div class="flex justify-center items-center gap-2 mt-8">
                <span class="w-2 h-2 rounded-full bg-slate-700"></span>
                <span class="w-2 h-2 rounded-full bg-slate-300"></span>
            </div>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer id="kontak" class="bg-brand-navy text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-blue-900/50">
            <!-- Brand -->
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold text-xs">
                        <img src="logobms.png" alt="" class="h-[50px] -scale-x-100"><span class="font-logo text-4xl"></span>
                    </div>
                    <span class="font-black text-lg tracking-tight">SIMONEVKOM</span>
                </div>
                <p class="text-xs text-blue-200/80 leading-relaxed max-w-sm">
                    Sistem Informasi Monitoring dan Evaluasi Keterbukaan Informasi Publik di Lingkungan Pemerintah Kabupaten.
                </p>
            </div>

            <!-- Location -->
            <div class="md:col-span-3 space-y-2">
                <h5 class="text-xs font-bold uppercase tracking-wider text-white">Our Location</h5>
                <p class="text-xs text-blue-200/80 leading-relaxed">
                    Dinas Komunikasi dan Informatika<br>
                    Kompleks Perkantoran Pemerintah Daerah<br>
                    Jl. Kabupaten No. 1, Banyumas<br>
                    Jawa Tengah 53115
                </p>
            </div>

            <!-- Popular Pages -->
            <div class="md:col-span-2 space-y-2">
                <h5 class="text-xs font-bold uppercase tracking-wider text-white">Popular Pages</h5>
                <ul class="text-xs space-y-1.5 text-blue-200/80">
                    <li><a href="#home" class="hover:text-white transition">Home</a></li>
                    <li><a href="#fitur" class="hover:text-white transition">Fitur</a></li>
                    <li><a href="#peringkat" class="hover:text-white transition">Peringkat</a></li>
                    <li><a href="#alur-regulasi" class="hover:text-white transition">Alur & Regulasi</a></li>
                </ul>
            </div>

            <!-- Contact Us -->
            <div class="md:col-span-2 space-y-2">
                <h5 class="text-xs font-bold uppercase tracking-wider text-white">Contact Us</h5>
                <div class="text-xs text-blue-200/80 space-y-1">
                    <p>Telp: (0281) 636000</p>
                    <p>dinkominfo@banyumaskab.go.id</p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 pt-6 text-center text-[11px] text-blue-300/60">
            &copy; 2026 SIMONEVKOM - TIM DESAIN TEKNIS.
        </div>
    </footer>

</body>
</html>