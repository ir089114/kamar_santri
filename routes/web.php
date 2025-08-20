<?php

//use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});
use App\Http\Controllers\KamarSantriController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\PerpindahanController;

Route::get('/kamar-santri', [KamarSantriController::class, 'index'])->name('kamar.santri');
Route::post('/pindah-santri', [KamarSantriController::class, 'pindahSantri'])->name('santri.pindah.form');

Route::get('/santri', [SantriController::class, 'index'])->name('santri.index');
Route::get('/santri/{id}/pindah', [SantriController::class, 'pindahForm'])->name('santri.pindah.form');

Route::post('/santri/pindah', [SantriController::class, 'pindah'])->name('santri.pindah.form');
Route::get('/santri/{id}/riwayat', [SantriController::class, 'riwayat'])->name('santri.riwayat');
