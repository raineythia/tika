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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nim_nip', 20)->unique()->nullable();
            $table->string('angkatan', 10)->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['mahasiswa', 'admin_prodi', 'dosen_wali'])->default('mahasiswa');
            $table->foreignId('dosen_wali_id')->nullable()->constrained('users')->nullOnDelete();
            $table->rememberToken();
            $table->timestamps();
        });
    }
    // menyimpan akun Mahasiswa, Admin Prodi, dan Dosen Wali
    // membedakan hak akses lewat kolom role
    // menghubungkan mahasiswa ke Dosen Wali pembimbingnya lewat dosen_wali_id

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
