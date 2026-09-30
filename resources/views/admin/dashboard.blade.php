<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard (Raw Wireframe)</title>
    <style>
        body { font-family: sans-serif; padding: 20px; line-height: 1.5; }
        .nav { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ccc; }
        .nav a { margin-right: 15px; }
        .box { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>

    <div class="nav">
        <strong>SIMONEVKOM - Master Admin</strong> |
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.verifikasi.index') }}">Verifikasi Berkas</a>
        <a href="{{ route('admin.opds.index') }}">Kelola OPD</a>
        <a href="{{ route('admin.categories.index') }}">Kategori & Bobot</a>
        <a href="{{ route('admin.announcements.index') }}">Pengumuman</a>
        <a href="{{ route('admin.news.index') }}">Kelola Berita</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <h1>Ringkasan Dashboard (Data Backend)</h1>

    <div class="box">
        <h3>Statistik Sistem</h3>
        <ul>
            <li>Total OPD: <strong>{{ $totalOpd }}</strong></li>
            <li>Total Kategori: <strong>{{ $totalCategories }}</strong></li>
            <li>Berkas Menunggu Review: <strong>{{ $pendingSubmissionsCount }}</strong></li>
            <li>Berkas Approved: <strong>{{ $approvedSubmissionsCount }}</strong></li>
        </ul>
    </div>

    <div class="box">
        <h3>Top 5 Kepatuhan OPD</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama OPD</th>
                    <th>Kode</th>
                    <th>Total Skor</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topOpds as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nama_opd }}</td>
                        <td>{{ $item->kode_opd }}</td>
                        <td><strong>{{ $item->total_score }}%</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data nilai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>