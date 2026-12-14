<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perwalian extends Model
{
    protected $table = 'perwalian';

    protected $fillable = [
        'pengirim_id',
        'penerima_id',
        'judul_pesan',
        'isi_pesan',
    ];

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }

    public function penerima()
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }
}
// menghubungkan Model ke tabel perwalian dan relasi pengirim ke penerima