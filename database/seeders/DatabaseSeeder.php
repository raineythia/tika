<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Rubrik;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Rubrik::create([
            'kategori_kegiatan' => 'Lomba / Kompetisi Nasional (Juara)',
            'bobot_estimasi_poin' => 30,
            'is_skkni' => false,
        ]);

        Rubrik::create([
            'kategori_kegiatan' => 'Sertifikasi Kompetensi Kerja (SKKNI)',
            'bobot_estimasi_poin' => 25,
            'is_skkni' => true,
        ]);

        Rubrik::create([
            'kategori_kegiatan' => 'Magang Bersertifikat / MBKM',
            'bobot_estimasi_poin' => 30,
            'is_skkni' => false,
        ]);

        Rubrik::create([
            'kategori_kegiatan' => 'Seminar / Workshop Nasional',
            'bobot_estimasi_poin' => 10,
            'is_skkni' => false,
        ]);
    }
}
// mengisi 4 data acuan poin P2PBM awal ke database agar dropdown rubrik tidak kosong saat dicoba

// php artisan db:seed di terminal
// menjalankan file DatabaseSeeder.php di atas untuk memasukkan data contoh ke MySQL