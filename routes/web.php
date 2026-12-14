<?php

use App\Http\Controllers\KegiatanController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [KegiatanController::class, 'index']);
Route::resource('kegiatan', KegiatanController::class);
// baris Route::resource otomatis mendaftarkan 7 jalur URL CRUD (index, create, store, show, edit, update, destroy) untuk KegiatanController