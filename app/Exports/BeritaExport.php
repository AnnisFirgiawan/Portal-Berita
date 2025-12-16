<?php

namespace App\Exports;

use App\Models\Berita;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BeritaExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Berita::with(['user', 'validator'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Judul Berita',
            'Kategori',
            'Penulis',
            'Validator',
            'Views',
            'Tanggal Publikasi',
            'Status',
            'Hashtags',
            'Created At',
        ];
    }

    public function map($berita): array
    {
        return [
            $berita->id,
            $berita->judul_berita,
            $berita->kategori,
            $berita->user->name,
            $berita->validator ? $berita->validator->name : '-',
            $berita->viewed,
            $berita->tanggal_publikasi ? $berita->tanggal_publikasi->format('d/m/Y H:i') : '-',
            $berita->status_label,
            $berita->hashtags,
            $berita->created_at->format('d/m/Y H:i'),
        ];
    }
}