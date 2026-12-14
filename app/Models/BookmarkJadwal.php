<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookmarkJadwal extends Model
{
    protected $table = 'bookmark_jadwal';

    protected $fillable = [
        'user_id',
        'kegiatan_id',
        'tanggal_pengingat',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }
}
// menghubungkan Model ke tabel bookmark_jadwal dan membuat relasi kegiatan() agar detail nama kegiatan dan tenggat pendaftarannya bisa langsung tampil