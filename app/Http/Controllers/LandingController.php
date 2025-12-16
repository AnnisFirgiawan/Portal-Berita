<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::published()->with('user');

        // Filter berdasarkan kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        // Filter berdasarkan judul
        if ($request->has('judul') && $request->judul) {
            $query->where('judul_berita', 'like', '%' . $request->judul . '%');
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal') && $request->tanggal) {
            $query->whereDate('tanggal_publikasi', $request->tanggal);
        }

        // Filter berdasarkan hashtag
        if ($request->has('hashtag') && $request->hashtag) {
            $query->where('hashtags', 'like', '%#' . $request->hashtag . '%');
        }

        $beritas = $query->latest('tanggal_publikasi')->paginate(12);
        
        // Data untuk landing page
        $totalBerita = Berita::published()->count();
        $beritaTerbaru = Berita::published()
            ->with('user')
            ->latest('tanggal_publikasi')
            ->take(3)
            ->get();
        
        // Get unique categories from published berita
        $kategoris = Berita::published()
            ->select('kategori')
            ->distinct()
            ->whereNotNull('kategori')
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('landing.index', compact('beritas', 'totalBerita', 'beritaTerbaru', 'kategoris'));
    }

    public function show($id)
    {
        $berita = Berita::published()->with(['user', 'validator'])->findOrFail($id);
        
        // Increment viewed count
        $berita->incrementViewed();

        // Related news
        $relatedNews = Berita::published()
            ->where('id', '!=', $berita->id)
            ->where('kategori', $berita->kategori)
            ->latest('tanggal_publikasi')
            ->take(4)
            ->get();

        return view('landing.show', compact('berita', 'relatedNews'));
    }

    public function searchByHashtag($hashtag)
    {
        $beritas = Berita::published()
            ->searchByHashtag($hashtag)
            ->with('user')
            ->latest('tanggal_publikasi')
            ->paginate(12);

        $totalBerita = Berita::published()->count();
        $beritaTerbaru = Berita::published()
            ->with('user')
            ->latest('tanggal_publikasi')
            ->take(3)
            ->get();
    
        $kategoris = Berita::published()
            ->select('kategori')
            ->distinct()
            ->whereNotNull('kategori')
            ->orderBy('kategori')
            ->pluck('kategori');
        return view('landing.index', compact('beritas', 'hashtag', 'totalBerita', 'beritaTerbaru', 'kategoris'));
    }
}