<div class="card p-4">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold">Ranking Kepatuhan OPD</h3>
        <a href="{{ route('admin.dashboard') }}" 
           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg border border-slate-300 transition duration-150 shadow-sm">
            ← Kembali ke Dashboard
        </a>
    </div>

    <table class="w-full border-collapse">
        <thead>
            <tr class="text-left text-gray-500 uppercase text-xs border-b">
                <th class="p-2">NO</th>
                <th class="p-2">NAMA OPD</th>
                <th class="p-2">KODE</th>
                <th class="p-2">TOTAL SKOR</th>
                <th class="p-2">STATUS</th>
                <th class="p-2 text-center">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($opds as $index => $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $index + 1 }}</td>
                    <td class="p-3 font-semibold">{{ $item->nama_opd }}</td>
                    <td class="p-3 text-gray-600">{{ $item->kode_opd }}</td>
                    <td class="p-3">
                        <div class="flex items-center gap-2">
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $item->score }}%"></div>
                            </div>
                            <span class="font-bold">{{ $item->score }}%</span>
                        </div>
                    </td>
                    <td class="p-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $item->status['class'] }}">
                            {{ $item->status['text'] }}
                        </span>
                    </td>
                    <td class="p-3 text-center">
                        <a href="{{ route('admin.verifikasi.opd', $item->id) }}" 
                           class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded shadow">
                            Verifikasi Berkas 
                            @if($item->pending_count > 0)
                                <span class="bg-red-500 text-white rounded-full px-1.5 py-0.5 text-[10px] ml-1">{{ $item->pending_count }}</span>
                            @endif
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">Belum ada data OPD.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>