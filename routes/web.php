<?php

use App\Http\Controllers\JadwalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/cari', [JadwalController::class, 'cari'])->name('jadwal.cari');