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
        Schema::create('rubrik_p2pbm', function (Blueprint $table) {
            $table->id();
            $table->string('kategori_kegiatan');
            $table->integer('bobot_estimasi_poin');
            $table->boolean('is_skkni')->default(false);
            $table->timestamps();
        });
    }
    // menyimpan kategori resmi Panduan P2PBM UPI Edisi IV, bobot poinnya, dan penanda apakah kategori tersebut termasuk sertifikat wajib SKKNI

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rubriks');
    }
};
