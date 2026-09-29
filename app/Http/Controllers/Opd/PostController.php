<?php

namespace App\Http\Controllers\Opd;

use App\Http\Controllers\Controller;
use App\Models\OpdPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Menyimpan tautan postingan Instagram / Website (+5 Poin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'platform' => 'required|in:instagram,website',
            'title'    => 'required|string|max:255',
            'url'      => 'required|url',
        ]);

        $opd = Auth::user()->opd;

        OpdPost::create([
            'opd_id'    => $opd->id,
            'platform'  => $request->platform,
            'title'     => $request->title,
            'url'       => $request->url,
            'points'    => 5,
            'posted_at' => now(),
        ]);

        return back()->with('success', 'Tautan publikasi berhasil dikirim (+5 poin)!');
    }

    /**
     * Menghapus tautan postingan milik sendiri
     */
    public function destroy(OpdPost $post)
    {
        if ($post->opd_id !== Auth::user()->opd->id) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $post->delete();

        return back()->with('success', 'Tautan publikasi berhasil dihapus.');
    }
}