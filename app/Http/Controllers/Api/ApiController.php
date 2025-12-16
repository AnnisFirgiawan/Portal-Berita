<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Fetch berita yang sudah dipublikasi berdasarkan kategori (paginated)
     */
    public function byKategori(Request $request, $kategori)
    {
        $beritas = Berita::published()
            ->byKategori($kategori)
            ->with('user')
            ->latest('tanggal_publikasi')
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $beritas,
        ]);
    }

    /**
     * Fetch berita yang sudah dipublikasi berdasarkan pencarian judul (paginated)
     */
    public function searchByJudul(Request $request)
    {
        $judul = $request->get('judul', '');
        
        $beritas = Berita::published()
            ->where('judul_berita', 'like', '%' . $judul . '%')
            ->with('user')
            ->latest('tanggal_publikasi')
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $beritas,
        ]);
    }

    /**
     * Fetch berita yang sudah dipublikasi berdasarkan ID (single item)
     */
    public function show($id)
    {
        $berita = Berita::published()
            ->with(['user', 'validator'])
            ->find($id);

        if (!$berita) {
            return response()->json([
                'success' => false,
                'message' => 'Berita tidak ditemukan',
            ], 404);
        }

        // Increment viewed
        $berita->incrementViewed();

        return response()->json([
            'success' => true,
            'data' => $berita,
        ]);
    }
}