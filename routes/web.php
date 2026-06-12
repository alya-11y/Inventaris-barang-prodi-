<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }

    return view('login');
});

Route::get('/test-barang', function () {
    return 'Test page - Halaman test berhasil dibuka!';
});
 
Route::post('/test-barang', [BarangController::class, 'store']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function(){

    Route::get('/dashboard',[DashboardController::class,'index']);

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); 
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Akses Semua User
    Route::get('/riwayat', [PeminjamanController::class, 'history'])->name('peminjaman.history');
    Route::get('/pengembalian', [PeminjamanController::class, 'pengembalian'])->name('peminjaman.pengembalian');
    Route::resource('peminjaman',PeminjamanController::class);
    Route::post('/kembali/{peminjaman}', [PeminjamanController::class,'kembali'])->name('peminjaman.kembali');
    Route::post('/peminjaman/{peminjaman}/batal', [PeminjamanController::class, 'batal'])->name('peminjaman.batal');
    Route::put('/peminjaman/{peminjaman}/edit-tanggal', [PeminjamanController::class, 'editTanggalKembali'])->name('peminjaman.edit-tanggal');

    // Akses Khusus Admin
    Route::middleware(['role:admin'])->group(function() {
        Route::resource('barang',BarangController::class);
        
        Route::resource('user', UserController::class);
        
        // Approval
        Route::post('/peminjaman/{peminjaman}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
        Route::post('/peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
        
        // Export Barang
        Route::get('/export-pdf', [BarangController::class, 'exportPdf'])->name('barang.exportPdf');
        Route::get('/export-excel', [BarangController::class, 'exportExcel'])->name('barang.exportExcel');
        Route::get('/download-latest-report', [BarangController::class, 'downloadLatestReport'])->name('barang.downloadLatestReport');
        
        // Export Peminjaman
        Route::get('/peminjaman-export-pdf', [PeminjamanController::class, 'exportPdf'])->name('peminjaman.exportPdf');
        Route::get('/peminjaman-export-excel', [PeminjamanController::class, 'exportExcel'])->name('peminjaman.exportExcel');
    });

});