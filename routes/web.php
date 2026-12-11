<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TagihanKasController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/tagihan', [TagihanKasController::class, 'index'])->name('tagihan.index');
    Route::post('/tagihan/{tagihan}/bayar', [TagihanKasController::class, 'bayar'])->name('tagihan.bayar');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

    Route::middleware('admin')->group(function () {
        Route::post('/tagihan/generate', [TagihanKasController::class, 'updateSettingAndGenerate'])->name('tagihan.generate');
        Route::post('/tagihan/{tagihan}/verifikasi', [TagihanKasController::class, 'verifikasi'])->name('tagihan.verifikasi');

        Route::redirect('/transaksi', '/transaksi/pemasukan')->name('transaksi.index');
        Route::get('/transaksi/pemasukan', [TransaksiController::class, 'pemasukanIndex'])->name('transaksi.pemasukan.index');
        Route::post('/transaksi/pemasukan', [TransaksiController::class, 'storePemasukan'])->name('transaksi.pemasukan.store');

        Route::get('/transaksi/pengeluaran', [TransaksiController::class, 'pengeluaranIndex'])->name('transaksi.pengeluaran.index');
        Route::post('/transaksi/pengeluaran', [TransaksiController::class, 'storePengeluaran'])->name('transaksi.pengeluaran.store');
    });
});