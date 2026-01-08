<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\LihatEkskulSiswaController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\NilaiSiswaController;
use App\Http\Controllers\AbsensiSiswaController;

Route::get('/lihat-ekskul-siswa', [LihatEkskulSiswaController::class, 'index'])
->name('lihat-ekskul-siswa.index');

Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');
Route::get('/nilai/cetak', [NilaiController::class, 'cetak'])->name('nilai.cetak'); // ✅ GET (fix 405)

/** NILAI SISWA: lihat + cetak */
Route::get('/nilai-siswa', [NilaiSiswaController::class, 'index'])->name('nilai-siswa.index');
Route::get('/nilai-siswa/cetak', [NilaiSiswaController::class, 'cetak'])->name('nilai-siswa.cetak');
// Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
// Route::get('/nilai/{id_pendaftaran}/create', [NilaiController::class, 'create'])->name('nilai.create');
// Route::post('/nilai/{id_pendaftaran}', [NilaiController::class, 'store'])->name('nilai.store');

// Route::get('/nilai/print/ekskul/{id_ekskul}', [NilaiController::class, 'printPerEkskul'])->name('nilai.print.eks');
// Route::get('/nilai/print/saya', [NilaiController::class, 'printSaya'])->name('nilai.print.saya');

// Route::get('/nilai/input', [NilaiController::class, 'input'])->name('nilai.input');
// Route::post('/nilai/input', [NilaiController::class, 'store'])->name('nilai.store');

// // CETAK nilai (GET supaya menu tidak 405)
// Route::get('/nilai/cetak', [NilaiController::class, 'cetak'])->name('nilai.cetak');

Route::get('/', fn () => redirect()->route('login'));

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// DATA MASTER (ADMIN)
Route::get('/master/{table}', [MasterController::class, 'index'])->name('master.index');
Route::get('/master/{table}/create', [MasterController::class, 'create'])->name('master.create');
Route::post('/master/{table}', [MasterController::class, 'store'])->name('master.store');
Route::get('/master/{table}/{id}/edit', [MasterController::class, 'edit'])->name('master.edit');
Route::put('/master/{table}/{id}', [MasterController::class, 'update'])->name('master.update');
Route::delete('/master/{table}/{id}', [MasterController::class, 'destroy'])->name('master.destroy');

// JADWAL (ADMIN ONLY - dicek di controller)
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

// PENDAFTARAN
Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::post('/pendaftaran/{id}/approve', [PendaftaranController::class, 'approve'])->name('pendaftaran.approve');
Route::post('/pendaftaran/{id}/reject', [PendaftaranController::class, 'reject'])->name('pendaftaran.reject');

// ABSENSI
Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
Route::get('/absensi/{id_pendaftaran}/create', [AbsensiController::class, 'create'])->name('absensi.create');
Route::post('/absensi/{id_pendaftaran}', [AbsensiController::class, 'store'])->name('absensi.store');
Route::get('/absensi-siswa', [AbsensiSiswaController::class, 'index'])->name('absensi.siswa');
