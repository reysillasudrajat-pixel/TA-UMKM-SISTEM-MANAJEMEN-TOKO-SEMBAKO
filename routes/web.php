<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Models\Produk;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;

/* HALAMAN AWAL */
Route::get('/', function () {
    return view('auth.login');
});

/* AUTH - semua user yang sudah login */
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');

    Route::get('/struk/{id}', [TransaksiController::class, 'struk'])->name('struk');
    Route::get('/struk/{id}/pdf', [TransaksiController::class, 'downloadPdf'])->name('struk.pdf');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/* ADMIN ONLY */
Route::middleware(['auth'])->group(function () {

    Route::get('/produk', function () {
        if (auth()->user()->role !== 'admin') abort(403);
        $produk = Produk::all();
        return view('produk', compact('produk'));
    })->name('produk');

    Route::post('/produk/store', [ProdukController::class, 'store'])->name('produk.store');
    Route::post('/produk/update/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::get('/produk/delete/{id}', [ProdukController::class, 'destroy'])->name('produk.delete');

    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::post('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('/user/delete/{id}', [UserController::class, 'destroy'])->name('user.delete');

    // Laporan (termasuk keuangan)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::post('/laporan/keuangan/store', [LaporanController::class, 'storeKeuangan'])->name('laporan.keuangan.store');
    Route::post('/laporan/keuangan/update/{id}', [LaporanController::class, 'updateKeuangan'])->name('laporan.keuangan.update');
    Route::get('/laporan/keuangan/delete/{id}', [LaporanController::class, 'deleteKeuangan'])->name('laporan.keuangan.delete');
    Route::get('/laporan/download', [LaporanController::class, 'download'])->name('laporan.download');
});

require __DIR__.'/auth.php';