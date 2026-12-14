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
        Schema::create('poin_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('rubrik_id')->constrained('rubrik_p2pbm')->cascadeOnDelete();
            $table->string('nama_kegiatan');
            $table->string('dokumen_sertifikat');
            $table->integer('poin_diraih');
            $table->enum('status_validasi', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }
    // menampung jurnal poin & bukti sertifikat mahasiswa

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poin_mahasiswas');
    }
};
