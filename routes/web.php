<?php

use App\Http\Controllers\Api\DivisiApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\KartuPegawaiController;
use App\Http\Controllers\MengikutiPelatihanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PelatihanController;
use App\Models\MengikutiPelatihan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama diarahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// RUTE UTAMA AUTHENTICATION (Pindahkan ke Atas)
// ==========================================

// Register
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'prosesregister'])->name('proses.register');

// Login
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'proseslogin'])->name('proses.login');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');


// ==========================================
// RUTE CRUD DIVISI (Letakkan di Paling Bawah)
// ==========================================

// Ini ditaruh paling bawah agar tidak memotong atau menabrak rute lain
Route::resource('divisi', DivisiController::class);

//ROUTE PEGAWAI
//1. READ->MENAMPILKAN DATA PEGAWAI
Route::get('/pegawai',[PegawaiController::class,'index'])->name('pegawai.index');

//2. CREATE->MENAMPILKAN HALAMAN TAMBAH PEGAWAI
Route::get('/pegawai/create',[PegawaiController::class,'create'])->name('pegawai.create');

//3. CREATE->PROSES UNTUK MENAMBAH DATA PEGAWAI
Route::post('/pegawai',[PegawaiController::class,'store'])->name('pegawai.store');

//4. UPDATE->MENAMPILKAN HALAMAN EDIT PEGAWAI
Route::get('/pegawai/edit/{pegawai}',[PegawaiController::class,'edit'])->name('pegawai.edit');

//5. UPDATE->PROSES UPDATE DATA PEGAWAI
Route::put('/pegawai/edit/{pegawai}',[PegawaiController::class,'update'])->name('pegawai.update');

//6. DELETE->PROSES HAPUS DATA
Route::delete('/pegawai/{pegawai}',[PegawaiController::class,'delete'])->name('pegawai.delete');

//Route kartu pegawai
//1. Read
Route::get('/kartu-pegawai',[KartuPegawaiController::class,'index'])->name('kartu-pegawai.index');

//2. CREATE->MENAMPILKAN HALAMAN CREATE
Route::get('/kartu-pegawai/create',[KartuPegawaiController::class,'create'])->name('kartu-pegawai.create');

//3. CREATE->PROSES TAMBAH KARTU PEGAWAI
Route::post('/kartu-pegawai',[KartuPegawaiController::class,'store'])->name('kartu-pegawai.store');

// 4. UPDATE->MENAMPILKAN HALAMAN EDIT KARTU PEGAWAI
Route::get('/kartu-pegawai/edit/{id}', [KartuPegawaiController::class, 'edit'])->name('kartu-pegawai.edit');

// 5. UPDATE->PROSES UPDATE KARTU PEGAWAI
Route::put('/kartu-pegawai/edit/{id}', [KartuPegawaiController::class, 'update'])->name('kartu-pegawai.update');

// 6. DELETE->PROSES HAPUS DATA
Route::delete('/kartu-pegawai/{id}', [KartuPegawaiController::class, 'delete'])->name('kartu-pegawai.delete');

//ROUTE PELATIHAN
//1. READ -> Menampilkan halaman utama pelatihan
Route::get('/pelatihan', [PelatihanController::class, 'index'])->name('pelatihan.index');

//2. CREATE -> Menampilkan halaman tambah pelatihan
Route::get('/pelatihan/create', [PelatihanController::class, 'create'])->name('pelatihan.create');

//3. STORE -> Proses menyimpan data pelatihan baru
Route::post('/pelatihan', [PelatihanController::class, 'store'])->name('pelatihan.store');

//4. EDIT -> Menampilkan halaman edit 
Route::get('/pelatihan/edit/{pelatihan}', [PelatihanController::class, 'edit'])->name('pelatihan.edit');

//5. UPDATE -> Proses memperbarui data pelatihan
Route::put('/pelatihan/{pelatihan}', [PelatihanController::class, 'update'])->name('pelatihan.update');

//6. DELETE -> Proses menghapus data pelatihan
Route::delete('/pelatihan/{pelatihan}', [PelatihanController::class, 'delete'])->name('pelatihan.delete');

//ROUTE MENGIKUTI PELATIHAN
Route::resource('mengikuti-pelatihan',MengikutiPelatihanController::class);

