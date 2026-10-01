<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kepatuhan & Evaluasi - Dinkominfo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-6">
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Header & Navigasi --}}
        <div class="flex justify-between items-center bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Laporan Rekap Kepatuhan OPD</h1>
                <p class="text-sm text-slate-500 mt-1">Monitoring dan cetak rekap kepatuhan serta evaluasi publikasi dinas.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-600 hover:underline">← Kembali ke Dashboard</a>
        </div>

        {{-- Form Filter --}}
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wider mb-4">Filter Laporan</h3>
            <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                {{-- Filter Tahun --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tahun Penilaian</label>
                    <select name="tahun" class="w-full border border-slate-300 rounded-lg p-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                        @foreach([2024, 2025, 2026, 2027] as $thn)
                            <option value="{{ $thn }}" {{ $selectedYear == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter OPD --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih OPD</label>
                    <select name="opd_id" class="w-full border border-slate-300 rounded-lg p-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Semua OPD --</option>
                        @foreach($listOpd as $o)
                            <option value="{{ $o->id }}" {{ $selectedOpd == $o->id ? 'selected' : '' }}>{{ $o->nama_opd }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Kategori --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Kategori</label>
                    <select name="category_id" class="w-full border border-slate-300 rounded-lg p-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($listCategory as $c)
                            <option value="{{ $c->id }}" {{ $selectedCategory == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tombol Terapkan --}}
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-sm font-semibold transition">
                        Terapkan
                    </button>
                    <a href="{{ route('admin.reports.index') }}" class="px-3 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm hover:bg-slate-100">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Tabel Hasil Filter & Aksi Ekspor --}}
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <span class="text-xs bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full font-semibold">
                        Tahun: {{ $selectedYear }}
                    </span>
                    <span class="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-full font-semibold ml-1">
                        Ditemukan: {{ count($opds) }} OPD
                    </span>
                </div>

                {{-- Tombol Ekspor (Membawa Query String Filter yang Sama) --}}
                <div class="flex gap-2">
                    <a href="{{ route('admin.reports.print-pdf', request()->query()) }}" target="_blank" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                        📄 Cetak PDF
                    </a>
                    <a href="{{ route('admin.reports.export-excel', request()->query()) }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                        📊 Ekspor Excel
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-slate-100 text-slate-700 border-b">
                        <tr>
                            <th class="p-3">NO</th>
                            <th class="p-3">KODE</th>
                            <th class="p-3">NAMA OPD</th>
                            <th class="p-3">SKOR KEPATUHAN</th>
                            <th class="p-3">TOTAL POST</th>
                            <th class="p-3">SKOR AKHIR</th>
                            <th class="p-3">PREDIKAT</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($opds as $idx => $row)
                            <tr class="hover:bg-slate-50">
                                <td class="p-3">{{ $idx + 1 }}</td>
                                <td class="p-3 font-mono text-slate-600">{{ $row->kode_opd }}</td>
                                <td class="p-3 font-semibold text-slate-800">{{ $row->nama_opd }}</td>
                                <td class="p-3 font-bold text-blue-600">{{ $row->compliance_score }}%</td>
                                <td class="p-3">{{ $row->total_posts }}</td>
                                <td class="p-3 font-semibold text-slate-700">{{ $row->total_score }}</td>
                                <td class="p-3">
                                    <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-full text-xs font-medium">
                                        {{ $row->predicate }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-slate-400">Tidak ada data OPD sesuai filter yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>