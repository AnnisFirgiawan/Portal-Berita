<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BeritaExport;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::with(['user', 'validator']);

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

        $beritas = $query->latest()->paginate(10);
        
        // Get all unique categories - ensure it's always an array/collection
        $kategoris = Berita::select('kategori')
            ->distinct()
            ->whereNotNull('kategori')
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('dashboard.berita.index', compact('beritas', 'kategoris'));
    }

    public function create()
    {
        return view('dashboard.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_berita' => 'required|string|max:255',
            'isi_berita' => 'required|string',
            'kategori' => 'required|string',
            'hashtags' => 'nullable|string',
        ], [
            'judul_berita.required' => 'Judul berita wajib diisi',
            'isi_berita.required' => 'Isi berita wajib diisi',
            'kategori.required' => 'Kategori wajib dipilih',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = Berita::STATUS_MENUNGGU;

        Berita::create($validated);

        return redirect()->route('beritas.index')
            ->with('success', 'Berita berhasil ditambahkan dan menunggu validasi.');
    }

    public function edit(Berita $berita)
    {
        return view('dashboard.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $validated = $request->validate([
            'judul_berita' => 'required|string|max:255',
            'isi_berita' => 'required|string',
            'kategori' => 'required|string',
            'hashtags' => 'nullable|string',
        ], [
            'judul_berita.required' => 'Judul berita wajib diisi',
            'isi_berita.required' => 'Isi berita wajib diisi',
            'kategori.required' => 'Kategori wajib dipilih',
        ]);

        $berita->update($validated);

        return redirect()->route('beritas.index')
            ->with('success', 'Berita berhasil diupdate.');
    }

    public function destroy(Berita $berita)
    {
        $berita->delete();

        return redirect()->route('beritas.index')
            ->with('success', 'Berita berhasil dihapus (soft delete).');
    }

    public function restore($id)
    {
        $berita = Berita::withTrashed()->findOrFail($id);
        $berita->restore();

        return redirect()->route('beritas.index')
            ->with('success', 'Berita berhasil direstore.');
    }

    public function validate(Request $request, Berita $berita)
    {
        $validated = $request->validate([
            'status' => 'required|in:1,2',
        ]);

        $updateData = [
            'status' => $validated['status'],
            'validator_id' => Auth::id(),
        ];

        // Set tanggal publikasi jika status dipublikasi
        if ($validated['status'] == Berita::STATUS_DIPUBLIKASI) {
            $updateData['tanggal_publikasi'] = now();
        }

        $berita->update($updateData);

        $message = $validated['status'] == Berita::STATUS_DIPUBLIKASI 
            ? 'Berita berhasil dipublikasikan.' 
            : 'Status berita berhasil diupdate.';

        return redirect()->route('beritas.index')
            ->with('success', $message);
    }

    public function export()
    {
        return Excel::download(new BeritaExport, 'berita-' . now()->format('Y-m-d') . '.xlsx');
    }
}