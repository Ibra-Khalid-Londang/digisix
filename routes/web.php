<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PesanController;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// API endpoint untuk mengambil anggota tim berdasarkan layanan (dipakai oleh modal JS)
Route::get('/api/team/{serviceKey}', [HomeController::class, 'teamByService'])->name('team.by.service');
Route::post('/kirim-pesan', [PesanController::class, 'simpan'])->name('pesan.simpan');