<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalBerita = Berita::count();
        $beritaPublished = Berita::published()->count();
        $beritaPending = Berita::pending()->count();
        $totalUsers = User::count();
        $totalViews = Berita::sum('viewed');

        // Chart data - Berita per kategori
        $beritaPerKategori = Berita::published()
            ->select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->get();

        // Chart data - Berita per bulan (6 bulan terakhir)
        $beritaPerBulan = Berita::published()
            ->select(
                DB::raw('MONTH(tanggal_publikasi) as bulan'),
                DB::raw('YEAR(tanggal_publikasi) as tahun'),
                DB::raw('count(*) as total')
            )
            ->where('tanggal_publikasi', '>=', now()->subMonths(6))
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        // Recent activities
        $recentBerita = Berita::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Top viewed berita
        $topViewedBerita = Berita::published()
            ->orderBy('viewed', 'desc')
            ->take(5)
            ->get();

        return view('dashboard/berita.index', compact(
            'totalBerita',
            'beritaPublished',
            'beritaPending',
            'totalUsers',
            'totalViews',
            'beritaPerKategori',
            'beritaPerBulan',
            'recentBerita',
            'topViewedBerita'
        ));
    }
}