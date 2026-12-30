<?php

use App\Http\Controllers\JadwalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/cari', [JadwalController::class, 'cari'])->name('jadwal.cari');
Route::post('/simpan', [JadwalController::class, 'simpan'])->name('jadwal.simpan');
Route::get('/jadwal', [JadwalController::class, 'daftar'])->name('jadwal.daftar');
Route::post('/jadwal/{kegiatan}/konfirmasi', [JadwalController::class, 'konfirmasi'])->name('jadwal.konfirmasi');