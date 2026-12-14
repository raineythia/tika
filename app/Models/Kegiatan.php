<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $fillable = [
        'rubrik_id',
        'nama_kegiatan',
        'penyelenggara',
        'tenggat_pendaftaran',
        'tautan_daftar',
        'estimasi_poin',
    ];

    public function rubrik()
    {
        return $this->belongsTo(Rubrik::class, 'rubrik_id');
    }
}
// selain mengatur $table dan $fillable, fungsi rubrik() menghubungkan tiap kegiatan ke kategori P2PBM-nya agar nama kategori bisa langsung ditampilkan di halaman web