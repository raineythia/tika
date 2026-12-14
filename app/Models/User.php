<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'nim_nip',
        'angkatan',   
        'email',
        'password',
        'role',
        'dosen_wali_id',
    ];
    // mendaftarkan kolom identitas akademik, role, dan ID dosen wali ke daftar aman mass assignment Laravel agar tidak terkena error MassAssignmentException saat menyimpan data pengguna

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function poinMahasiswa()
    {
        return $this->hasMany(PoinMahasiswa::class, 'user_id');
    }

    public function mahasiswaBimbingan()
    {
        return $this->hasMany(User::class, 'dosen_wali_id');
    }
}
// memudahkan doswal mengambil daftar mahasiswa bimbingannya dan rincian poin tiap mahasiswa