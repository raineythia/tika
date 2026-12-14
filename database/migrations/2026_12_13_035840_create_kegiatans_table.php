<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rubrik_id')->constrained('rubrik_p2pbm')->cascadeOnDelete();
            $table->string('nama_kegiatan');
            $table->string('penyelenggara');
            $table->date('tenggat_pendaftaran');
            $table->string('tautan_daftar');
            $table->integer('estimasi_poin');
            $table->timestamps();
        });
    }
    // menyimpan daftar info lomba, seminar, magang, atau sertifikasi yang tampil pada katalog halaman Tamu dan Mahasiswa

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
