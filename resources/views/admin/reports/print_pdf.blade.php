<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kepatuhan SIMONEVKOM - {{ $selectedYear }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 20mm;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            color: #000;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }

        /* Tombol print saat di layar monitor */
        .no-print {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            font-family: Arial, sans-serif;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }
        .btn-print { background: #2563eb; color: #fff; }
        .btn-close { background: #e2e8f0; color: #334155; }

        @media print {
            .no-print { display: none !important; }
        }

        /* AREA KOP SURAT */
        .kop-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding-bottom: 8px;
            border-bottom: 3px double #000; /* Garis ganda khas surat resmi */
            margin-bottom: 20px;
        }

        .kop-logo {
            position: absolute;
            left: 10px;
            top: 5px;
            width: 80px;
            height: auto;
        }

        .kop-text {
            text-align: center;
            width: 100%;
            padding-left: 90px; /* Ruang agar tidak tertimpa logo */
            padding-right: 90px;
        }

        .kop-text h4 {
            margin: 0;
            font-size: 14pt;
            font-weight: normal;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .kop-text h2 {
            margin: 2px 0;
            font-size: 16pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .kop-text p {
            margin: 0;
            font-size: 9.5pt;
            color: #222;
        }

        /* JUDUL LAPORAN */
        .judul-laporan {
            text-align: center;
            margin: 15px 0 20px;
        }

        .judul-laporan h3 {
            margin: 0;
            font-size: 13pt;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .judul-laporan span {
            font-size: 10.5pt;
        }

        /* META DATA */
        .meta-table {
            width: 100%;
            margin-bottom: 12px;
            font-size: 10.5pt;
        }
        .meta-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        /* TABEL DATA */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5pt;
        }

        table.data-table th, 
        table.data-table td {
            border: 1px solid #000;
            padding: 6px 8px;
        }

        table.data-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* TANDA TANGAN PEJABAT */
        .ttd-wrapper {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }

        .ttd-box {
            width: 250px;
            text-align: center;
            font-size: 11pt;
        }

        .ttd-space {
            height: 70px;
        }
    </style>
</head>
<body>

    {{-- Tombol Navigasi (Hilang saat diprint) --}}
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak / Simpan PDF</button>
        <button onclick="window.close()" class="btn btn-close">Tutup Tab</button>
    </div>

    {{-- KOP SURAT KEDINASAN RESMI --}}
    <div class="kop-wrapper">
        {{-- Logo Instansi --}}
        <img src="{{ asset('images/logo-pemda.png') }}" 
             alt="Logo Pemda" 
             class="kop-logo">

        <div class="kop-text">
            <h4>PEMERINTAH DAERAH</h4>
            <h2>DINAS KOMUNIKASI DAN INFORMATIKA</h2>
            <p>Jl. Jenderal Sudirman No. 01, Kode Pos 53100</p>
            <p>Telepon: (0281) 636330 | Email: kominfo@kab.go.id | Website: kominfo.kab.go.id</p>
        </div>
    </div>

    {{-- JUDUL LAPORAN --}}
    <div class="judul-laporan">
        <h3>REKAPITULASI PENILAIAN & KEPATUHAN OPD (SIMONEVKOM)</h3>
        <span>Tahun Anggaran / Penilaian: <strong>{{ $selectedYear }}</strong></span>
    </div>

    {{-- META KETERANGAN --}}
    <table class="meta-table">
        <tr>
            <td width="18%"><strong>Filter Instansi</strong></td>
            <td width="2%">:</td>
            <td>{{ $selectedOpd ? ($opds->first()->nama_opd ?? 'OPD Terpilih') : 'Seluruh OPD / Perangkat Daerah' }}</td>
            <td width="18%" class="text-right"><strong>Tanggal Cetak</strong></td>
            <td width="2%" class="text-center">:</td>
            <td width="25%">{{ $printedAt }}</td>
        </tr>
        <tr>
            <td><strong>Filter Kategori</strong></td>
            <td>:</td>
            <td>{{ $selectedCategory ? ($categories->first()->name ?? 'Kategori Terpilih') : 'Semua Kategori Aktif' }}</td>
            <td class="text-right"><strong>Total Indikator</strong></td>
            <td class="text-center">:</td>
            <td>{{ $totalActiveIndicators }} Indikator</td>
        </tr>
    </table>

    {{-- TABEL DATA KEPATUHAN --}}
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">NO</th>
                <th width="14%">KODE OPD</th>
                <th>NAMA PERANGKAT DAERAH / INSTANSI</th>
                <th width="14%">SKOR KEPATUHAN</th>
                <th width="12%">POSTINGAN</th>
                <th width="12%">SKOR AKHIR</th>
                <th width="16%">PREDIKAT</th>
            </tr>
        </thead>
        <tbody>
            @forelse($opds as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $item->kode_opd }}</td>
                    <td>{{ $item->nama_opd }}</td>
                    <td class="text-center"><strong>{{ $item->compliance_score }}%</strong></td>
                    <td class="text-center">{{ $item->total_posts }}</td>
                    <td class="text-center"><strong>{{ $item->total_score }}</strong></td>
                    <td class="text-center">{{ $item->predicate }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px;">
                        Tidak ada data yang sesuai dengan filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- AREA TANDA TANGAN (TTD) --}}
    <div class="ttd-wrapper">
        <div class="ttd-box">
            <p>Ditetapkan di: Purwokerto<br>Pada tanggal: {{ now()->translatedFormat('d F Y') }}</p>
            <p style="margin-top: 5px; font-weight: bold;">Kepala Dinas Komunikasi dan Informatika</p>
            <div class="ttd-space"></div>
            <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">(...................................................)</p>
            <p>Pembina Utama Muda<br>NIP. ........................................</p>
        </div>
    </div>

    <script>
        // Membuka dialog print otomatis saat tab terbuka
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>