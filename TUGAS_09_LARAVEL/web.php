<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\MahasantriController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\BarangController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/satuan', [SatuanController::class, 'index']);
Route::get('/lokasi', [LokasiController::class, 'index']);
Route::get('/barang', [BarangController::class, 'index']);

Route::get('/mahasantri', [MahasantriController::class, 'index']);
Route::get('/mahasantri/create', [MahasantriController::class, 'create']);
Route::post('/mahasantri', [MahasantriController::class, 'store']);
Route::get('/mahasantri/{mahasantri}/edit', [MahasantriController::class, 'edit']);
Route::put('/mahasantri/{mahasantri}', [MahasantriController::class, 'update']);
Route::delete('/mahasantri/{mahasantri}', [MahasantriController::class, 'destroy']);

Route::get('/aboutus', [AboutUsController::class, 'index']);

Route::get('/profil-mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/kontak', [KontakController::class, 'index']);

Route::get('/produk', [ProdukController::class, 'index']);

Route::get('/profil', [ProfilController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});

//Route dgn value
Route::get('/hello', function () {
    return "Hello World!";
});

//Route dgn parameter
Route::get('/pegawai/{nama}/{divisi}', function ($nama,$divisi) {
    return "Nama Pegawai : ".$nama."<br/>Departemen : ".$divisi;
});

//Route redirect views
Route::get('/kabar', function () {
    return view('p3.kondisi');
});

// Route to UserController
Route::get("/user",[UserController::class, 'index']);

// Route to SantriController
Route::get("/santri",[SantriController::class, 'dataSantri']);

//Route redirect views nilai
Route::get('/nilai', function () {
    return view('p4.nilai');
});

//Route redirect views daftar_nilai
Route::get('/daftar_nilai', function () {
    return view('p4.daftar_nilai');
});

//Route redirect views layouts
Route::get('/framework', function () {
    return view('p4.layouts.index');
});
Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get("/home",[HomeController::class,"index"]);

// Pegawai
Route::get('/pegawai', [PegawaiController::class, 'index']);
Route::get('/pegawai/create', [PegawaiController::class, 'create']);
Route::post('/pegawai/store', [PegawaiController::class, 'store']);


