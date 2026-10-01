<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Berkas - {{ $opd->nama_opd }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-6">
    <div class="max-w-7xl mx-auto bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Verifikasi Pengumpulan Berkas OPD</h1>
                <p class="text-sm text-slate-500 mt-1">Instansi: <span class="font-semibold text-blue-600">{{ $opd->nama_opd }}</span> ({{ $opd->kode_opd }})</p>
            </div>
            <a href="{{ route('admin.verifikasi.index') }}" class="text-sm text-blue-600 hover:underline">← Kembali ke Ranking OPD</a>
        </div>

        {{-- Flash Message Feedback --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if (session('warning'))
            <div class="bg-yellow-100 text-yellow-700 p-3 rounded-lg mb-4 text-sm font-medium">
                {{ session('warning') }}
            </div>
        @endif

        {{-- Tabel Berkas Khusus OPD Ini --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-100 text-slate-700 border-b">
                    <tr>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Indikator</th>
                        <th class="p-3">Tautan Berkas</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Feedback / Catatan</th>
                        <th class="p-3 text-center">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($submissions as $sub)
                        <tr>
                            <td class="p-3 font-medium text-slate-800">{{ $sub->category->name ?? '-' }}</td>
                            <td class="p-3 text-slate-600">{{ $sub->indicator->title ?? '-' }}</td>
                            <td class="p-3">
                                @if($sub->link_url)
                                    <a href="{{ $sub->link_url }}" target="_blank" class="text-blue-600 hover:underline flex items-center gap-1">
                                        Buka Link ↗
                                    </a>
                                @else
                                    <span class="text-slate-400 italic">Tidak ada tautan</span>
                                @endif
                                @if($sub->notes_opd)
                                    <span class="text-xs text-slate-500 block mt-1 italic">Ket: {{ $sub->notes_opd }}</span>
                                @endif
                            </td>
                            <td class="p-3">
                                @if ($sub->status === 'approved')
                                    <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Disetujui</span>
                                @elseif ($sub->status === 'rejected')
                                    <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Ditolak / Revisi</span>
                                @else
                                    <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">Menunggu Review</span>
                                @endif
                            </td>
                            <td class="p-3 text-slate-600">
                                {{ $sub->rejection_reason ?? '-' }}
                            </td>
                            <td class="p-3">
                                <div class="flex flex-col gap-2 items-center">
                                    {{-- FORM APPROVE --}}
                                    @if ($sub->status !== 'approved')
                                        <form action="{{ route('admin.verifikasi.update', $sub->id) }}" method="POST" class="w-full">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded text-xs font-medium">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    {{-- FORM REJECT (DENGAN ALASAN) --}}
                                    <details class="w-full">
                                        <summary class="cursor-pointer text-center bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 px-3 py-1 rounded text-xs font-medium list-none">
                                            Tolak / Revisi ▼
                                        </summary>
                                        <form action="{{ route('admin.verifikasi.update', $sub->id) }}" method="POST" class="mt-2 space-y-2 bg-slate-50 p-2 rounded border border-slate-200">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <textarea name="rejection_reason" required rows="2" placeholder="Tulis alasan revisi..." class="w-full text-xs p-1.5 border rounded outline-none"></textarea>
                                            <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white py-1 rounded text-xs">
                                                Kirim Feedback
                                            </button>
                                        </form>
                                    </details>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-400">Belum ada berkas yang dikirim oleh OPD ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>