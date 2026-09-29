<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard OPD - SIMONEVKOM</title>
</head>
<body>

    <!-- Header & Navigasi -->
    <p>
        <strong>SIMONEVKOM - Panel OPD ({{ $opd->nama_opd }})</strong> | 
        <a href="{{ route('opd.dashboard') }}">Dashboard</a> | 
        <a href="#pengumuman-notifikasi" style="font-weight: bold; color: {{ $notifications->count() > 0 ? 'red' : '#0066cc' }};">
            🔔 Notifikasi ({{ $notifications->count() }} Baru)
        </a> |

        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </p>

    <hr>

    <h1>Dashboard Instansi: {{ $opd->nama_opd }} ({{ $opd->kode_opd }})</h1>

    @if(session('success'))
        <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red; font-weight: bold;">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <p style="color: red; font-weight: bold;">{{ $errors->first() }}</p>
    @endif

    <!-- Kotak Notifikasi & Pengumuman -->
    <div id="pengumuman-notifikasi" style="background-color: #f7f7f7; padding: 12px; border: 1px solid #bbb; margin-bottom: 20px;">
        <h3>🔔 Pengumuman & Pemberitahuan</h3>

        @if($notifications->count() > 0)
            <p><strong>Pemberitahuan Khusus Instansi Anda:</strong></p>
            <ul>
                @foreach($notifications as $notif)
                    <li>
                        {{ $notif->message ?? $notif->title }} ({{ $notif->created_at->diffForHumans() }})
                        <form action="{{ route('opd.notifications.read', $notif->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" style="font-size: 11px;">[Tandai Dibaca]</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @else
            <p><em>Tidak ada notifikasi kepatuhan yang belum dibaca.</em></p>
        @endif

        <h4>Pengumuman Resmi Dinkominfo:</h4>
        @forelse($announcements as $ann)
            <div style="border-left: 3px solid #0066cc; padding-left: 8px; margin-bottom: 8px;">
                <strong>{{ $ann->title }}</strong> <small>({{ $ann->created_at->format('d M Y') }})</small><br>
                <span>{{ $ann->content }}</span>
            </div>
        @empty
            <p><em>Belum ada pengumuman resmi yang diterbitkan.</em></p>
        @endforelse
    </div>

    <!-- Bagian 1: Ringkasan Kinerja -->
    <h3>1. Ringkasan Kinerja Instansi</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <td><strong>Total Skor Kepatuhan Berkas:</strong></td>
            <td><strong>{{ $myScore }}%</strong></td>
        </tr>
        <tr>
            <td><strong>Progres Pengumpulan Berkas:</strong></td>
            <td>{{ $progressPercent }}% Selesai</td>
        </tr>
        <tr>
            <td><strong>Total Postingan Berita (Web & IG):</strong></td>
            <td>{{ $posts->count() }} Tautan</td>
        </tr>
        <tr>
            <td><strong>Skor Publikasi Berita (+5/post):</strong></td>
            <td><strong>{{ $publicationPoints }} Poin</strong></td>
        </tr>
    </table>

    <br><hr>

    <!-- Bagian 2: Pengumpulan Tugas Bukti Per Indikator -->
    <h3>2. Pengumpulan Tugas / Bukti Dokumen Kepatuhan</h3>
    <p>Silakan isi tautan bukti berkas untuk masing-masing indikator di bawah ini:</p>

    @forelse($categories as $cat)
        <div style="border: 2px solid #666; padding: 14px; margin-bottom: 20px; background-color: #fafafa;">
            <h3 style="margin-top: 0;">Kategori: {{ $cat->name }} (Bobot Kategori: {{ $cat->weight }}%)</h3>
            <p>
                <strong>Tenggat:</strong> {{ \Carbon\Carbon::parse($cat->deadline)->format('d M Y, H:i') }} WIB | 
                <em>{{ $cat->description }}</em>
            </p>

            <table border="1" cellpadding="6" cellspacing="0" width="100%" bgcolor="#ffffff">
                <thead>
                    <tr bgcolor="#eeeeee">
                        <th width="40">No</th>
                        <th>Indikator Penilaian</th>
                        <th width="80">Bobot</th>
                        <th width="130">Status</th>
                        <th>Tautan Bukti & Form Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cat->indicators as $idx => $ind)
                        @php
                            // Ambil submission milik OPD ini spesifik untuk indikator ini
                            $sub = $ind->submissions->first();
                        @endphp
                        <tr>
                            <td align="center">{{ $idx + 1 }}</td>
                            <td>
                                <strong>{{ $ind->name }}</strong>
                                <br><small>{{ $ind->description ?? '-' }}</small>
                            </td>
                            <td align="center">{{ $ind->weight }}%</td>
                            <td align="center">
                                @if(!$sub)
                                    <span style="color: red; font-weight: bold;">Belum Unggah</span>
                                @elseif($sub->status === 'approved')
                                    <span style="color: green; font-weight: bold;">Disetujui</span>
                                @elseif($sub->status === 'rejected')
                                    <span style="color: red; font-weight: bold;">Ditolak</span>
                                    <br><small style="color: #444;">Alasan: {{ $sub->rejection_reason }}</small>
                                @else
                                    <span style="color: orange; font-weight: bold;">Menunggu Review</span>
                                @endif
                            </td>
                            <td>
                                @if(!$sub || $sub->status !== 'approved')
                                    <form action="{{ route('opd.submission.store', $ind->id) }}" method="POST">
                                        @csrf
                                        <table cellpadding="2" style="border: none; width: 100%;">
                                            <tr>
                                                <td>
                                                    <input type="url" name="link_url" style="width: 95%;" placeholder="https://drive.google.com/..." value="{{ $sub->link_url ?? '' }}" required>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <input type="text" name="notes_opd" style="width: 95%;" placeholder="Catatan opsional..." value="{{ $sub->notes_opd ?? '' }}">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <button type="submit">{{ $sub ? 'Update Link' : 'Kirim Bukti' }}</button>
                                                </td>
                                            </tr>
                                        </table>
                                    </form>
                                @else
                                    <a href="{{ $sub->link_url }}" target="_blank">Lihat Tautan Bukti</a>
                                    @if($sub->notes_opd)
                                        <br><small>Catatan: {{ $sub->notes_opd }}</small>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" align="center"><em>Belum ada indikator untuk kategori ini.</em></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @empty
        <p><em>Belum ada tugas/kategori yang aktif dari Master Admin.</em></p>
    @endforelse

    <!-- Bagian 3: Input Publikasi Berita / IG (+5 Poin) -->
    <h3>3. Input Publikasi Berita / Instagram (+5 Poin)</h3>
    <form action="{{ route('opd.posts.store') }}" method="POST">
        @csrf
        <table cellpadding="4">
            <tr>
                <td><label for="platform">Platform:</label></td>
                <td>
                    <select name="platform" id="platform" required>
                        <option value="instagram">Instagram</option>
                        <option value="website">Website Resmi</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="title">Judul Postingan:</label></td>
                <td><input type="text" name="title" id="title" size="45" placeholder="Misal: Siaran Pers Rapat Koordinasi" required></td>
            </tr>
            <tr>
                <td><label for="url">Tautan (URL):</label></td>
                <td><input type="url" name="url" id="url" size="55" placeholder="https://..." required></td>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit">Kirim Postingan (+5 Poin)</button></td>
            </tr>
        </table>
    </form>

    <br>
    <h4>Riwayat Publikasi yang Dikirim</h4>
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr bgcolor="#f2f2f2">
                <th width="40">No</th>
                <th width="100">Platform</th>
                <th>Judul Postingan</th>
                <th>Tautan</th>
                <th width="80">Poin</th>
                <th width="80">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $idx => $post)
                <tr>
                    <td align="center">{{ $idx + 1 }}</td>
                    <td align="center">{{ strtoupper($post->platform) }}</td>
                    <td>{{ $post->title }}</td>
                    <td><a href="{{ $post->url }}" target="_blank">{{ $post->url }}</a></td>
                    <td align="center">+{{ $post->points }}</td>
                    <td align="center">
                        <form action="{{ route('opd.posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus tautan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" align="center">Belum ada tautan berita yang diunggah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br><hr>

    <!-- Bagian 4: Leaderboard Top 10 Kepatuhan OPD -->
    <h3>4. Leaderboard 10 Besar Kepatuhan OPD</h3>
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr bgcolor="#f2f2f2">
                <th width="50">Rank</th>
                <th>Nama OPD</th>
                <th width="140">Total Skor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($top10Opds as $rank => $item)
                <tr @if($item->id === $opd->id) style="background-color: #fffde7; font-weight: bold;" @endif>
                    <td align="center">#{{ $rank + 1 }}</td>
                    <td>
                        {{ $item->nama_opd }}
                        @if($item->id === $opd->id) (Instansi Anda) @endif
                    </td>
                    <td align="center">{{ $item->total_score }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" align="center">Belum ada data peringkat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>