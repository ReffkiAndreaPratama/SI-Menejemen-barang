<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssetController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // KELOLA ASSETS (The single table)
    Route::resource('assets', AssetController::class);

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('profile.uploadPhoto');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.deletePhoto');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // MENGEMBALIKAN FITUR PENDUKUNG
    
    // Kelola User (Hanya role admin - jika role middleware tidak ada, pakai auth sementara, bisa dibatasi di UI)
    // Asumsi: RoleMiddleware dengan nama 'role' belum diregister ulang atau masih ada. Kita asumsikan masih ada.
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', \App\Http\Controllers\UserController::class);
    });

    // Import Data
    Route::get('/import/assets', [\App\Http\Controllers\ImportController::class, 'create'])->name('import.create');
    Route::post('/import/assets', [\App\Http\Controllers\ImportController::class, 'store'])->name('import.store');
    Route::get('/import/template', [\App\Http\Controllers\ImportController::class, 'template'])->name('import.template');

    // Laporan
    Route::get('/laporan', [\App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/assets', [\App\Http\Controllers\LaporanController::class, 'aset'])->name('laporan.aset');
    Route::get('/laporan/assets/cetak', [\App\Http\Controllers\LaporanController::class, 'cetakAset'])->name('laporan.aset.cetak');
    Route::get('/laporan/assets/export', [\App\Http\Controllers\LaporanController::class, 'exportAset'])->name('laporan.aset.export');

    // QR Code
    Route::post('/qrcode/batch-print', [\App\Http\Controllers\QrCodeController::class, 'batchPrint'])->name('qrcode.batch-print');
    Route::get('/qrcode/scanner', [\App\Http\Controllers\QrCodeController::class, 'scanner'])->name('qrcode.scanner');
    Route::get('/qrcode/search', [\App\Http\Controllers\QrCodeController::class, 'search'])->name('qrcode.search');
    Route::get('/qrcode/{id}/generate', [\App\Http\Controllers\QrCodeController::class, 'generate'])->name('qrcode.generate');
    Route::get('/qrcode/{id}/download', [\App\Http\Controllers\QrCodeController::class, 'download'])->name('qrcode.download');
    Route::get('/qrcode/{id}/scan-result', [\App\Http\Controllers\QrCodeController::class, 'scan'])->name('qrcode.scan');

    // Public Asset Detail (Untuk diakses lewat QR Code Scan UI atau generate link)
    Route::get('/assets/{id}/detail', [AssetController::class, 'detail'])->name('assets.detail');

    // Mutasi (Barang Masuk/Keluar)
    Route::get('/mutasi', [\App\Http\Controllers\MutasiController::class, 'index'])->name('mutasi.index');
    Route::post('/mutasi/masuk', [\App\Http\Controllers\MutasiController::class, 'masuk'])->name('mutasi.masuk');
    Route::post('/mutasi/keluar', [\App\Http\Controllers\MutasiController::class, 'keluar'])->name('mutasi.keluar');
    Route::get('/mutasi/riwayat', [\App\Http\Controllers\MutasiController::class, 'riwayat'])->name('mutasi.riwayat');

    // Audit Log
    Route::get('/audit-log', [\App\Http\Controllers\AuditLogController::class, 'index'])->name('audit-log.index');
});
