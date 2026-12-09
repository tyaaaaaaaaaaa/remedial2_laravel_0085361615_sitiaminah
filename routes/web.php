<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\PaketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('welcome');
});

Route::get('/',[PaketController::class,'index']);
Route::get('/paket',[PaketController::class,'index'])->name('paket.index');
Route::get('/paket/tambah',[PaketController::class,'create'])->name('paket.tambah');
Route::POST('/paket/simpan',[PaketController::class,'store'])->name('paket.simpan');
Route::POST('/paket/hapus/{id}',[PaketController::class,'destroy'])->name('paket.hapus');
Route::delete('/paket/{id_paket}',[PaketController::class,'destroy']);
