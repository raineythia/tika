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
        Schema::create('perwalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengirim_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('penerima_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('judul_pesan');
            $table->text('isi_pesan');
            $table->timestamps();
        });
    }
    // pesan perwalian atau pengumuman

    // php artisan migrate di terminal
    // mengeksekusi seluruh file migration di database\migrations dan membuatkan semua tabelnya secara otomatis di dalam database db_tika

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perwalians');
    }
};
