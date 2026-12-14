<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Rubrik;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Rubrik::create(['kategori_kegiatan' => 'Lomba / Kompetisi Nasional (Juara)', 'bobot_estimasi_poin' => 30, 'is_skkni' => false]);
        Rubrik::create(['kategori_kegiatan' => 'Sertifikasi Kompetensi Kerja (SKKNI)', 'bobot_estimasi_poin' => 25, 'is_skkni' => true]);
        Rubrik::create(['kategori_kegiatan' => 'Magang Bersertifikat / MBKM', 'bobot_estimasi_poin' => 30, 'is_skkni' => false]);
        Rubrik::create(['kategori_kegiatan' => 'Seminar / Workshop Nasional', 'bobot_estimasi_poin' => 10, 'is_skkni' => false]);

        $dosen = User::create([
            'name' => 'Drs. Eka Fitrajaya Rahman, M.T.',
            'nim_nip' => '196402141990031003',
            'email' => 'ekafitrajaya@upi.edu',
            'password' => Hash::make('password123'),
            'role' => 'dosen_wali',
        ]);

        User::create([
            'name' => 'Admin Prodi Pilkom',
            'nim_nip' => '198801012015042001',
            'email' => 'admin@upi.edu',
            'password' => Hash::make('password123'),
            'role' => 'admin_prodi',
        ]);

        User::create([
            'name' => 'Fathia Rachma Dhiny',
            'nim_nip' => '2506634',
            'angkatan' => '2025',
            'email' => 'fathiaraaa@student.upi.edu',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'dosen_wali_id' => $dosen->id,
        ]);
        // mengisi tabel rubrik_p2pbm dan users secara otomatis dengan kata sandi terenkripsi
        // menghubungkan data mahasiswa ke dosen walinya
    }
}
// mengisi 4 data acuan poin P2PBM awal ke database agar dropdown rubrik tidak kosong saat dicoba

// php artisan db:seed di terminal
// menjalankan file DatabaseSeeder.php di atas untuk memasukkan data contoh ke MySQL