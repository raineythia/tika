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
        Schema::create('arsip_karya', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul_karya');
            $table->string('nama_peserta');
            $table->string('nama_lomba');
            $table->year('tahun_lomba');
            $table->string('kategori_bidang');
            $table->string('dokumen_karya');
            $table->timestamps();
        });
    }
    // menampung arsip karya prestasi

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsip_karyas');
    }
};
