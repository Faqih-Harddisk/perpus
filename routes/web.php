<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\TransaksiController;

// ===== Halaman awal & Auth =====
Route::get('/', [AuthController::class, 'showLoginSiswa'])->name('login.siswa');
Route::get('/login-admin', [AuthController::class, 'showLoginAdmin'])->name('login.admin');
Route::post('/login-siswa', [AuthController::class, 'loginSiswa'])->name('proses.login.siswa');
Route::post('/login-admin', [AuthController::class, 'loginAdmin'])->name('proses.login.admin');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('daftar');
Route::post('/daftar', [AuthController::class, 'register'])->name('proses.daftar');
Route::get('/daftar-admin', [AuthController::class, 'showRegisterAdmin'])->name('daftar.admin');
Route::post('/daftar-admin', [AuthController::class, 'registerAdmin'])->name('proses.daftar.admin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== Middleware: hanya admin yang login =====
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('buku', BukuController::class)->except(['show']);
    Route::resource('anggota', AnggotaController::class)->except(['show']);

    Route::get('/transaksi', [PeminjamanController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::get('/transaksi/export-excel', [TransaksiController::class, 'exportExcel'])->name('transaksi.export.excel');
    Route::get('/transaksi/export-pdf', [TransaksiController::class, 'exportPdf'])->name('transaksi.export.pdf');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::post('/transaksi/{id}/kembali', [PeminjamanController::class, 'tandaiKembali'])->name('transaksi.kembali');
    Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
    Route::put('/transaksi/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
});

// ===== Middleware: hanya siswa yang login =====
Route::middleware('siswa')->prefix('siswa')->group(function () {
    Route::get('/dashboard', function () {
        $peminjamanSiswa = \App\Models\Peminjaman::where('siswa_id', session('siswa_id'))->get();

        $totalDipinjam = $peminjamanSiswa->where('status', 'Dipinjam')->count();
        $totalDenda = $peminjamanSiswa->sum('denda');

        return view('siswa.dashboard', compact('totalDipinjam', 'totalDenda'));
    })->name('siswa.dashboard');

    Route::get('/pinjam', [PeminjamanController::class, 'formPinjam'])->name('siswa.pinjam');
    Route::post('/pinjam', [PeminjamanController::class, 'prosesPinjam'])->name('siswa.proses.pinjam');
    Route::get('/kembalikan', [PeminjamanController::class, 'formKembalikan'])->name('siswa.kembalikan');
    Route::post('/kembalikan/{id}', [PeminjamanController::class, 'prosesKembalikan'])->name('siswa.proses.kembalikan');
    Route::get('/riwayat', [PeminjamanController::class, 'riwayat'])->name('siswa.riwayat');
    Route::delete('/riwayat/{id}/batal', [PeminjamanController::class, 'batalkan'])->name('siswa.batal');
});