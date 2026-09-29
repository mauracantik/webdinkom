<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Kelola Berita OPD</title>
</head>
<body>

    <!-- Header & Navigasi Sederhana -->
    <p>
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
    </p>

    <hr>

    <h1>Peringkat & Publikasi Berita OPD</h1>
    <p>Perhitungan: <strong>5 poin</strong> per tautan postingan (Instagram / Website).</p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <!-- Bagian 1: Leaderboard Peringkat Berita OPD -->
    <h3>Top Peringkat Publikasi Berita OPD</h3>
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr bgcolor="#f2f2f2">
                <th width="50">Rank</th>
                <th>Nama OPD</th>
                <th width="120">Total Postingan</th>
                <th width="150">Total Skor (+5/post)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rankings as $idx => $item)
                <tr>
                    <td align="center">{{ $idx + 1 }}</td>
                    <td>{{ $item->nama_opd }}</td>
                    <td align="center">{{ $item->posts_count }}</td>
                    <td align="center"><strong>{{ $item->total_points }} Poin</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" align="center">Belum ada data postingan OPD.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br><br>

    <!-- Bagian 2: Log Tautan Masuk -->
    <h3>Daftar Tautan Berita Masuk dari OPD</h3>
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr bgcolor="#f2f2f2">
                <th width="50">No</th>
                <th>Nama OPD</th>
                <th width="100">Platform</th>
                <th>Judul Postingan</th>
                <th>Tautan (URL)</th>
                <th width="80">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentPosts as $idx => $post)
                <tr>
                    <td align="center">{{ $idx + 1 }}</td>
                    <td>{{ $post->opd->nama_opd }}</td>
                    <td align="center">{{ strtoupper($post->platform) }}</td>
                    <td>{{ $post->title }}</td>
                    <td><a href="{{ $post->url }}" target="_blank">{{ $post->url }}</a></td>
                    <td align="center">
                        <form action="{{ route('admin.news.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus tautan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" align="center">Belum ada tautan berita yang dikirim oleh OPD.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>