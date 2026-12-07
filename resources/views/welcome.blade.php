<!doctype html>
<html lang="id" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <title>SIMONEVKOM - Sistem Informasi Monitoring dan Evaluasi</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Aclonica&family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap"
      rel="stylesheet"
      <link rel="icon" href="{{ asset('favicon.ico') }}">
    />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              logo: ["Aclonica", "sans-serif"],
              sans: ['"Plus Jakarta Sans"', "Arial", "sans-serif"],
            },
            colors: { navy: "#06275F", deep: "#092A50", brand: "#0984E3", lime: "#C7D17E" },
          },
        },
      };
    </script>
    <style>
      :root {
        box-sizing: border-box;
        padding-top: env(safe-area-inset-top, 0px);
      }
      html,
      body {
        background: #fff;
        color: #0f172a;
      }
      .rv {
        opacity: 0;
        transform: translateY(24px);
        transition:
          opacity 0.7s ease,
          transform 0.7s ease;
      }
      .rv.in {
        opacity: 1;
        transform: none;
      }
      .bar {
        width: 0;
        transition: width 1.2s cubic-bezier(0.2, 0.8, 0.2, 1);
      }
      @@keyframes fl {
        0%,
        100% {
          transform: translateY(0);
        }
        50% {
          transform: translateY(-10px);
        }
      }
      .fl {
        animation: fl 5s ease-in-out infinite;
      }
      .grid-bg {
        background-image: radial-gradient(#06275f14 1px, transparent 1px);
        background-size: 22px 22px;
      }
    </style>
  </head>
  <body class="font-sans antialiased overflow-x-hidden">
@php
  $mini = [
    ['Website', 83],
    ['Sosial Media', 62],
    ['DIP', 70],
  ];

  $stats = [
    ['30', 'OPD dimonitor'],
    ['87%', 'Kelengkapan'],
    ['24', 'Website Aktif'],
    ['28', 'DIP tersedia'],
  ];

  $fitur = [
    
['E-checklist',
    'Pengisian Indikator Penilaian',
    'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
['Monitoring Web',
    'Cek Kepatuhan PPID',
    'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'],
['Evaluasi',
    'Rekap Nilai dan Tindak Lanjut',
    'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
['Real-Time Based Data',
    'Pemantauan Aktif secara Langsung',
    'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z'],
['Ekspor Laporan',
    'Siap Unduh dan Unggah',
    'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
  ];

  $ranks = [
    
['Dinas Komunikasi dan Infomatika',
    'PPID Dinkominfo Banyumas',
    '97.80',83.4,'#FFCD29'],
['Bappedalitbang',
    'Badan Perencanaan, Penelitian dan Pengembangan Daerah',
    '95.40',77.4,'#14AE5C'],
['Dinas Kesehatan',
    'PPID Dinkes Banyumas',
    '93.20',70.8,'#554CD0'],
['DPMPTSP Kab. Banyumas',
    'Dinas Penanaman Modal & PTSP',
    '92.15',65,'#FE3232'],
['RSUD Banyumas',
    'Rumah Sakit Umum | PPID Layanan Kesehatan',
    '91.75',61,'#F5C400'],
  ];

  $alur = [
    'Pihak instansi/OPD mengajukan akun resmi melalui super admin wilayah.',
    'Login menggunakan akun yang diberikan sesuai jenis role admin.',
    'Admin OPD menginput file/berkas pelaporan',
    'Super admin melakukan penilaian, memvalidasi dan memverifikasi kelengkapan berkas.',
    'Admin OPD mengecek progres pelaporan dan crosscheck kelengkapan berkas',
  ];

  $reg = [
    'UU No. 14 Tahun 2008 tentang Keterbukaan Informasi Publik',
    'UU No. 25 Tahun 2009 tentang Pelayanan Publik',
    'PP No. 61 Tahun 2010 tentang Pelaksanaan UU No. 14 Tahun 2008',
    'Perki No. 1 Tahun 2021 tentang Standar Layanan Informasi Publik',
    'Perki No. 1 Tahun 2022 tentang Monitoring dan Evaluasi Keterbukaan Informasi Publik',
    'Perbup Banyumas No. 21 Tahun 2020 tentang Pedoman Pelayanan Publik',
    'Perbup Banyumas No. 45 Tahun 2022 tentang Pedoman Pelayanan Informasi Publik di Lingkungan Pemerintah Kabupaten',
  ];

  $indeks = [
    ['Dinas Komunikasi dan Informatika', 'PPID Dinkominfo Banyumas', 1, 45, 55],
    ['Bappedalitbang', 'Badan Perencanaan, Penelitian dan Pengembangan Daerah', 2, 40, 60],
    ['Dinas Kesehatan', 'PPID Dinkes Banyumas', 3, 38, 62],
  ];
@endphp

    <header
      id="nav"
      class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-100 shadow-sm transition"
      style="padding-top: env(safe-area-inset-top, 0px)"
    >
      <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <!-- Brand Logo -->
        <a href="#home" class="flex items-center gap-3">
          <img src="{{ asset('images/logo-pemda.png') }}" alt="Logo Pemda"class="h-9 -scale-x-100" />
          <span class="font-black text-xl tracking-tight text-slate-900">SIMONEVKOM</span>
        </a>
        <!-- Nav Links -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
          <a href="#home" class="hover:text-blue-700 transition">Home</a>
          <a href="#fitur" class="hover:text-blue-700 transition">Fitur</a>
          <a href="#peringkat" class="hover:text-blue-700 transition">Peringkat</a>
          <a href="#alur-regulasi" class="hover:text-blue-700 transition">Alur &amp; Regulasi</a>
          <a href="#kontak" class="hover:text-blue-700 transition">Kontak</a>
        </nav>
        <!-- Login Button -->
        <a
          href="{{ route('login') }}"
          class="bg-navy hover:bg-brand text-white text-xs font-semibold px-6 py-2.5 rounded-full transition shadow-md"
        >
          LOGIN
        </a>
      </div>
    </header>

    <!-- HERO -->
    <section id="home" class="grid-bg relative overflow-hidden pb-40 pt-36">
      <div
        class="absolute -left-40 -top-40 h-[520px] w-[520px] rounded-full bg-gradient-to-br from-[#2D408B]/50 to-[#5B97B7]/40 blur-3xl"
      ></div>
      <div
        class="absolute -right-32 top-20 h-[460px] w-[460px] rounded-full bg-gradient-to-br from-lime/50 to-brand/30 blur-3xl"
      ></div>
      <div class="relative mx-auto grid max-w-6xl items-center gap-14 px-6 lg:grid-cols-[1.1fr_1fr]">
        <div class="rv">
          <h1
            class="inline-block bg-clip-text font-logo text-5xl leading-tight text-transparent sm:text-6xl lg:text-7xl"
            style="
              background-image: linear-gradient(90deg, #06275f 0%, #c7d17e 80%);
              -webkit-background-clip: text;
              background-clip: text;
              -webkit-text-fill-color: transparent;
            "
          >
            SIMONEVKOM
          </h1>
          <h2 class="mt-3 text-2xl font-extrabold sm:text-3xl">Sistem Informasi Monitoring dan Evaluasi</h2>
          <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-500">
            Memantau dan mengevaluasi keterbukaan informasi publik seluruh OPD Kabupaten Banyumas oleh Dinas
            Komunikasi dan Informatika.
          </p>
          <div class="mt-9 flex flex-wrap gap-4">
            <a
              href="{{ route('login') }}"
              class="rounded-full bg-navy px-9 py-4 font-bold text-white shadow-xl shadow-navy/30 transition hover:-translate-y-1 hover:bg-brand"
            >
              LOGIN
            </a>
            <a
              href="#peringkat"
              class="rounded-full border-2 border-navy/80 bg-white/70 px-8 py-4 font-bold text-navy backdrop-blur transition hover:-translate-y-1 hover:bg-navy hover:text-white"
            >
              Lihat Peringkat →
            </a>
          </div>
        </div>

        <!-- dashboard visual -->
        <div class="rv relative mx-auto w-full max-w-md" style="transition-delay: 0.15s">
          <div
            class="absolute inset-0 -rotate-6 rounded-[2.5rem] bg-gradient-to-br from-navy to-brand opacity-90"
          ></div>
          <div
            class="relative rotate-2 rounded-[2.5rem] border border-white/70 bg-white p-7 shadow-2xl shadow-navy/20"
          >
            <div class="flex items-center justify-between">
              <p class="text-sm font-bold text-slate-500">Skor Kepatuhan PPID</p>
              <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-600">
                2026
              </span>
            </div>
            <div class="mt-5 flex items-center gap-6">
              <div class="relative h-32 w-32 shrink-0">
                <svg viewBox="0 0 36 36" class="h-full w-full -rotate-90">
                  <circle cx="18" cy="18" r="15.9" fill="none" stroke="#E2E8F0" stroke-width="3.5" />
                  <circle
                    id="ring"
                    cx="18"
                    cy="18"
                    r="15.9"
                    fill="none"
                    stroke="#0984E3"
                    stroke-width="3.5"
                    stroke-linecap="round"
                    stroke-dasharray="0 100"
                    style="transition: stroke-dasharray 1.6s ease"
                  />
                </svg>
                <div class="absolute inset-0 grid place-items-center text-center">
                  <div>
                    <p class="text-3xl font-extrabold text-navy">87%</p>
                    <p class="text-[10px] font-semibold text-slate-400">Kelengkapan</p>
                  </div>
                </div>
              </div>
              <div class="flex-1 space-y-3">
                @foreach ($mini as [$l, $v])
                <div>
                  <div class="flex justify-between text-[11px] font-bold text-slate-500">
                    <span>{{ $l }}</span>
                    <span>{{ $v }}%</span>
                  </div>
                  <div class="mt-1 h-2 rounded-full bg-slate-100">
                    <div
                      class="bar h-full rounded-full bg-gradient-to-r from-navy to-brand"
                      data-w="{{ $v }}"
                    ></div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
          <div
            class="fl absolute -bottom-8 -left-6 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-xl"
          >
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-100 text-lg">🏆</span>
            <div>
              <p class="text-[11px] font-semibold text-slate-400">Peringkat #1</p>
              <p class="text-sm font-extrabold">Dinkominfo · 97.80</p>
            </div>
          </div>
          <div
            class="fl absolute -right-4 -top-6 rounded-2xl bg-white px-4 py-3 shadow-xl"
            style="animation-delay: 1.5s"
          >
            <p class="text-[11px] font-semibold text-slate-400">Website aktif</p>
            <p class="text-xl font-extrabold text-brand">24 OPD</p>
          </div>
        </div>
      </div>
    </section>

    <!-- STATS -->
    <section class="relative z-10 -mt-24 px-6">
      <div
        class="rv mx-auto grid max-w-5xl grid-cols-2 overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-2xl shadow-navy/10 md:grid-cols-4"
      >
        @foreach ($stats as $i => [$n, $l])
        <div class="px-6 py-9 text-center {{ $i ? 'md:border-l border-slate-100' : '' }} {{ $i == 2 ? 'border-t md:border-t-0' : '' }} {{ $i == 3 ? 'border-t md:border-t-0' : '' }} {{ $i == 1 ? 'border-l' : '' }}">
          <p class="text-5xl font-extrabold text-brand">{{ $n }}</p>
          <p class="mt-1 font-semibold text-slate-600">{{ $l }}</p>
        </div>
        @endforeach
      </div>
    </section>

    <!-- FITUR -->
    <section id="fitur" class="px-6 py-24">
      <div class="mx-auto max-w-6xl">
        <div class="rv mx-auto max-w-2xl text-center">
          <p class="text-sm font-bold uppercase tracking-widest text-brand">Fitur</p>
          <h3 class="mt-2 text-3xl font-extrabold sm:text-4xl">Fitur Unggulan</h3>
          <p class="mt-3 text-slate-500">
            Semua kebutuhan monitoring dan evaluasi keterbukaan informasi dalam satu sistem.
          </p>
        </div>
        <div class="mt-14 flex flex-wrap justify-center gap-6">
          @foreach ($fitur as $k => [$t, $d, $i])
          <div
            class="rv group relative w-full overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-navy to-[#0b3a85] p-8 text-white shadow-xl shadow-navy/20 transition duration-300 hover:-translate-y-2 sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)]"
            style="transition-delay: {{ $k * 70 }}ms"
          >
            <div
              class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 transition group-hover:scale-150"
            ></div>
            <span
              class="relative grid h-14 w-14 place-items-center rounded-2xl bg-white/15 ring-1 ring-white/25"
            >
              <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $i }}" />
              </svg>
            </span>
            <h4 class="relative mt-6 text-xl font-extrabold">{{ $t }}</h4>
            <p class="relative mt-1 text-white/75">{{ $d }}</p>
          </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- PERINGKAT -->
    <section id="peringkat" class="bg-gradient-to-b from-[#F0F5FB] to-white px-6 py-14">
      <div class="mx-auto max-w-5xl">
        <div class="rv mx-auto max-w-2xl text-center">
          <p class="text-sm font-bold uppercase tracking-widest text-brand">Leaderboard</p>
          <h3 class="mt-8 text-2xl font-extrabold sm:text-3xl">Top 5 Peringkat Kinerja OPD Tahun 2026</h3>
          <p class="mt-3 text-slate-500">
            Ringkasan peringkat pantauan tingkat kepatuhan &amp; skor penilaian PPID pelaksana seluruh OPD di
            wilayah Banyumas.
          </p>
        </div>
        <div class="mt-8 space-y-3">
          @foreach ($ranks as $i => [$n, $s, $sc, $w, $c])
          <div
            class="rv flex flex-col gap-3 rounded-2xl border {{ $i == 0 ? 'border-amber-300 bg-gradient-to-r from-amber-50 to-white shadow-xl shadow-amber-200/40' : 'border-slate-100 bg-white shadow-md' }} p-4 sm:flex-row sm:items-center"
            style="transition-delay: {{ $i * 80 }}ms"
          >
            <span
              class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-xl font-extrabold {{ $i == 0 ? 'bg-amber-400 text-white' : 'bg-navy/5 text-navy' }}"
            >
              {{ $i + 1 }}
            </span>
            <div class="min-w-0 flex-1">
              <p class="text-lg font-extrabold text-[#15304A] sm:text-lg">{{ $n }}</p>
              <p class="text-sm text-slate-500">{{ $s }}</p>
            </div>
            <div class="w-full sm:w-56">
              <div class="h-2.5 rounded-full bg-slate-200">
                <div class="bar h-full rounded-full" data-w="{{ $w }}" style="background: {{ $c }}"></div>
              </div>
            </div>
            <p class="text-xl font-extrabold text-navy sm:w-16 sm:text-right">{{ $sc }}</p>
          </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- INDEKS KEAKTIFAN -->
    <section id="indeks" class="px-6 pb-24 pt-8">
      <div class="mx-auto max-w-5xl">
        <h3 class="rv text-center text-2xl font-extrabold sm:text-3xl">
          Daftar Indeks Keaktifan Digital OPD
        </h3>
        <div class="mt-10 space-y-4">
          @foreach ($indeks as $i => [$n, $s, $r, $w, $m])
          <details
            class="rv group rounded-3xl border border-slate-200 bg-white px-6 py-5 shadow-sm transition open:shadow-lg"
            {{ $i == 2 ? 'open' : '' }}
          >
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
              <div>
                <p class="text-lg font-extrabold sm:text-xl">{{ $n }}</p>
                <p class="text-sm text-slate-500">{{ $s }}</p>
              </div>
              <div class="flex shrink-0 items-center gap-3">
                <span class="rounded-full bg-navy px-4 py-2 text-sm font-bold text-white">
                  Peringkat #{{ $r }}
                </span>
                <svg
                  class="h-6 w-6 text-navy transition group-open:rotate-180"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="3"
                  viewBox="0 0 24 24"
                >
                  <path d="M6 9l6 6 6-6" />
                </svg>
              </div>
            </summary>
            <div class="mt-6">
              <div class="flex h-3.5 overflow-hidden rounded-full bg-slate-200">
                <div style="width: {{ $w }}%; background: #554cd0"></div>
                <div style="width: {{ $m }}%; background: #ffcd29"></div>
              </div>
              <div class="mt-3 flex justify-between text-xs text-slate-600">
                <span class="flex items-center gap-2">
                  <i class="inline-block h-2.5 w-2.5 bg-[#554CD0]"></i>
                  Website resmi ({{ $w }}%)
                </span>
                <span class="flex items-center gap-2">
                  <i class="inline-block h-2.5 w-2.5 bg-[#FFCD29]"></i>
                  Sosial Media ({{ $m }}%)
                </span>
              </div>
            </div>
          </details>
          @endforeach
        </div>
      </div>
    </section>

    <!-- ALUR & REGULASI -->
    <section id="alur-regulasi" class="px-6 py-16">
      <div class="mx-auto grid max-w-5xl items-start gap-8 lg:grid-cols-2">
        <div class="rv rounded-[1.5rem] border border-slate-100 bg-white p-6 shadow-xl shadow-navy/10 sm:p-8">
          <h3 class="text-xl font-extrabold sm:text-2xl">Alur Penilaian Monev</h3>
          <ol
            class="relative mt-8 space-y-5 before:absolute before:bottom-4 before:left-5 before:top-4 before:w-0.5 before:bg-gradient-to-b before:from-navy before:to-brand/20"
          >
            @foreach ($alur as $i => $s)
            <li class="relative flex items-start gap-4">
              <span
                class="z-10 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-navy font-extrabold text-white ring-4 ring-white"
              >
                {{ $i + 1 }}
              </span>
              <p class="pt-1.5 text-sm leading-snug text-slate-700">{{ $s }}</p>
            </li>
            @endforeach
          </ol>
          <a
            href="{{ route('login') }}"
            class="mt-9 inline-block rounded-full bg-navy px-10 py-3.5 font-bold text-white shadow-lg shadow-navy/30 transition hover:-translate-y-0.5 hover:bg-brand"
          >
            LOGIN
          </a>
        </div>
        <div class="rv" style="transition-delay: 0.1s">
          <h3 class="text-2xl font-extrabold sm:text-3xl">Regulasi</h3>
          <p class="mt-1 text-slate-500">Landasan hukum penyelenggaraan sistem</p>
          <div class="mt-6 grid gap-3 sm:grid-cols-2">
            @foreach ($reg as $i => $r)
            @php [$a, $b] = explode(' tentang ', $r, 2); @endphp
            <div
              class="rounded-2xl bg-navy p-4 text-white shadow-lg shadow-navy/20 transition hover:-translate-y-1 hover:bg-[#0b3a85] {{ $i == 6 ? 'sm:col-span-2' : '' }}"
            >
              <p class="text-{10px} font-bold uppercase tracking-wider text-lime">⚖ Regulasi {{ $i + 1 }}</p>
              <p class="mt-2 text-sm font-extrabold">{{ $a }}</p>
              <p class="mt-1 text-xs text-white/75">tentang {{ $b }}</p>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer id="kontak" class="bg-navy text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-blue-900/50">
      <!-- Brand -->
      <div class="md:col-span-5 space-y-4">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold text-xs">
            <img src="{{ asset('images/logo-pemda.png') }}" alt="Logo Pemda" class="w-full h-full object-contain" /><span class="font-logo text-4xl"></span>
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
          Dinas Komunikasi dan Informatika<br />
          Kompleks Perkantoran Pemerintah Daerah<br />
          Jl. Kabupaten No. 1, Banyumas<br />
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
          <li><a href="#alur-regulasi" class="hover:text-white transition">Alur &amp; Regulasi</a></li>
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

    <div class="max-w-7xl mx-auto px-6 pt-6 text-center text-[11px] text-blue-300/60 space-y-1.5">
      <p>&copy; 2026 SIMONEVKOM.</p>
      <p><a href="https://instagram.com/k11dinkominfo_unisaziu" target="_blank" rel="noopener" class="font-semibold text-blue-200/80 hover:text-white transition">@k11dinkominfo_unisaziu</a></p>
      <p>Maura - Kiki - Abel - Balqis - Farah</p>
    </div>
  </footer>

    <script>
      const $ = (id) => document.getElementById(id);
      const io = new IntersectionObserver(
        (es) =>
          es.forEach((e) => {
            if (!e.isIntersecting) return;
            e.target.classList.add("in");
            e.target.querySelectorAll(".bar").forEach((b) => (b.style.width = b.dataset.w + "%"));
            if (e.target.querySelector("#ring")) {
            }
            io.unobserve(e.target);
          }),
        { threshold: 0.15 },
      );
      document.querySelectorAll(".rv").forEach((el) => io.observe(el));
      setTimeout(() => {
        $("ring").style.strokeDasharray = "87 100";
        document.querySelectorAll("#mini .bar").forEach((b) => (b.style.width = b.dataset.w + "%"));
      }, 400);
      document.querySelectorAll(".rv").forEach((el) =>
        setTimeout(() => {
          if (el.getBoundingClientRect().top < innerHeight) el.classList.add("in");
        }, 100),
      );
    </script>
  </body>
</html>