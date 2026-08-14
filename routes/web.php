<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DivisiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama / welcome
Route::get('/', function () {
    return view('welcome');
});

// Satu baris ini sudah otomatis mencakup index, create, store, edit, update, dan destroy
Route::resource('divisi', DivisiController::class);
