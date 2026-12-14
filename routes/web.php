<?php

use App\Http\Controllers\KegiatanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PoinMahasiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// halaman publik (tamu)
Route::get('/', [KegiatanController::class, 'index'])->name('home');
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');

// halaman autentikasi (login\logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// halaman mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/mahasiswa/dashboard', [PoinMahasiswaController::class, 'dashboard'])->name('mahasiswa.dashboard');
    Route::resource('poin', PoinMahasiswaController::class)->except(['show']);
});

// halaman admin (include CRUD kegiatan)
Route::middleware(['auth', 'role:admin_prodi'])->group(function () {
    Route::get('/admin/dashboard', fn () => view('admin.dashboard'))->name('admin.dashboard');
    Route::resource('kegiatan', KegiatanController::class)->except(['index']);
    Route::get('/admin/validasi-poin', [PoinMahasiswaController::class, 'daftarValidasi'])->name('admin.validasi');
    Route::patch('/admin/validasi-poin/{poin}', [PoinMahasiswaController::class, 'prosesValidasi'])->name('admin.validasi.proses');
});
// menghubungkan URL dashboard dan CRUD jurnal poin ke hak akses Mahasiswa, serta URL validasi poin ke hak akses Admin Prodi

// halaman doswal
Route::middleware(['auth', 'role:dosen_wali'])->group(function () {
    Route::get('/dosen/dashboard', fn () => view('dosen.dashboard'))->name('dosen.dashboard');
});
// mengatur izin akses tiap halaman

Route::get('/', [KegiatanController::class, 'index']);
Route::resource('kegiatan', KegiatanController::class);
// baris Route::resource otomatis mendaftarkan 7 jalur URL CRUD (index, create, store, show, edit, update, destroy) untuk KegiatanController