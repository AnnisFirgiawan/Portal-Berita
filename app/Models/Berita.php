<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'validator_id',
        'judul_berita',
        'isi_berita',
        'kategori',
        'hashtags',
        'viewed',
        'tanggal_publikasi',
        'status',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'datetime',
        'status' => 'integer',
        'viewed' => 'integer',
    ];

    // Status constants
    const STATUS_MENUNGGU = 1;
    const STATUS_DIPUBLIKASI = 2;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validator_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_DIPUBLIKASI)
                     ->whereNotNull('tanggal_publikasi');
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    public function scopeSearchByHashtag($query, $hashtag)
    {
        return $query->where('hashtags', 'like', '%' . $hashtag . '%');
    }

    public function incrementViewed()
    {
        $this->increment('viewed');
    }

    public function getStatusLabelAttribute()
    {
        return $this->status == self::STATUS_DIPUBLIKASI ? 'Dipublikasi' : 'Menunggu Validasi';
    }
}