<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoinMahasiswa extends Model
{
    protected $table = 'poin_mahasiswa';

    protected $fillable = [
        'user_id',
        'rubrik_id',
        'nama_kegiatan',
        'dokumen_sertifikat',
        'poin_diraih',
        'status_validasi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rubrik()
    {
        return $this->belongsTo(Rubrik::class, 'rubrik_id');
    }
}
// menghubungkan Model ke tabel poin_mahasiswa
// mengizinkan kolom diisi lewat form ($fillable)
// membuat relasi user() dan rubrik() agar data pemilik dan kategori P2PBM mudah dipanggil