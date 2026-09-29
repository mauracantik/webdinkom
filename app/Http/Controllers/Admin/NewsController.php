<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\OpdPost;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        // 1. Leaderboard Berita OPD (Hitung total post x 5 poin)
        $rankings = Opd::withCount('posts')
            ->get()
            ->map(function ($opd) {
                $opd->total_points = $opd->posts_count * 5;
                return $opd;
            })
            ->sortByDesc('total_points')
            ->values();

        // 2. Daftar riwayat postingan terbaru
        $recentPosts = OpdPost::with('opd')->latest()->paginate(15);

        return view('admin.news.index', compact('rankings', 'recentPosts'));
    }

    public function destroy(OpdPost $news)
    {
        $news->delete();
        return back()->with('success', 'Tautan publikasi berhasil dihapus.');
    }
}