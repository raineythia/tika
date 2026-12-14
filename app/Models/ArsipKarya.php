<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipKarya extends Model
{
    protected $table = 'arsip_karya';

    protected $fillable = [
        'user_id',
        'judul_karya',
        'nama_peserta',
        'nama_lomba',
        'tahun_lomba',
        'kategori_bidang',
        'dokumen_karya',
    ];
}
// menghubungkan Model ke tabel arsip_karya dan mengizinkan seluruh kolom arsip diisi lewat form