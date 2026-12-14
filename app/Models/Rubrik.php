<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rubrik extends Model
{
    protected $table = 'rubrik_p2pbm';

    protected $fillable = [
        'kategori_kegiatan',
        'bobot_estimasi_poin',
        'is_skkni',
    ];
}
// menghubungkan Model Rubrik ke tabel rubrik_p2pbm dan mengizinkan kolomnya diisi data