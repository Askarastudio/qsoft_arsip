<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Route
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Management Routes (Admin Only)
    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::get('users-data', [\App\Http\Controllers\UserController::class, 'data'])->name('users.data');
    
    // Master Data Routes (Admin & Petugas)
    Route::resource('instrument-klasifikasi', \App\Http\Controllers\InstrumentKlasifikasiController::class);
    Route::resource('jenis-naskah-dinas', \App\Http\Controllers\JenisNaskahDinasController::class);
    Route::resource('pencipta-arsip', \App\Http\Controllers\PenciptaArsipController::class);
    Route::resource('gudang', \App\Http\Controllers\GudangController::class);
    Route::resource('rak', \App\Http\Controllers\RakController::class);
    Route::resource('subrak', \App\Http\Controllers\SubrakController::class);
    Route::get('rak-by-gudang/{gudang}', [\App\Http\Controllers\SubrakController::class, 'getRakByGudang']);
    
    // Berkas (Phase 4)
    Route::resource('berkas', \App\Http\Controllers\BerkasController::class);
    Route::get('berkas-data', [\App\Http\Controllers\BerkasController::class, 'data'])->name('berkas.data');
    Route::get('berkas-rak-by-gudang/{gudang}', [\App\Http\Controllers\BerkasController::class, 'getRakByGudang'])->name('berkas.rak-by-gudang');
    Route::get('berkas-subrak-by-rak/{rak}', [\App\Http\Controllers\BerkasController::class, 'getSubrakByRak'])->name('berkas.subrak-by-rak');
    Route::get('berkas-instrument-details/{instrument}', [\App\Http\Controllers\BerkasController::class, 'getInstrumentDetails'])->name('berkas.instrument-details');
    
    // Arsip (Phase 5)
    Route::resource('arsip', \App\Http\Controllers\ArsipController::class);
    Route::get('arsip-data', [\App\Http\Controllers\ArsipController::class, 'data'])->name('arsip.data');
    
    // Arsip File Operations (Phase 5.7 - File Upload)
    Route::get('arsip/{arsip}/download', [\App\Http\Controllers\ArsipController::class, 'download'])->name('arsip.download');
    Route::get('arsip/{arsip}/preview', [\App\Http\Controllers\ArsipController::class, 'preview'])->name('arsip.preview');
    
    // Peminjaman Arsip (Phase 6)
    Route::resource('peminjaman', \App\Http\Controllers\PeminjamanArsipController::class);
    Route::get('peminjaman-data', [\App\Http\Controllers\PeminjamanArsipController::class, 'data'])->name('peminjaman.data');
    Route::get('peminjaman/{peminjaman}/return', [\App\Http\Controllers\PeminjamanArsipController::class, 'return'])->name('peminjaman.return');
    Route::post('peminjaman/{peminjaman}/process-return', [\App\Http\Controllers\PeminjamanArsipController::class, 'processReturn'])->name('peminjaman.process-return');
    Route::post('peminjaman/{peminjaman}/mark-as-lost', [\App\Http\Controllers\PeminjamanArsipController::class, 'markAsLost'])->name('peminjaman.mark-as-lost');
    
    // Pencarian Arsip (Phase 7)
    Route::get('pencarian-arsip', [\App\Http\Controllers\ArsipSearchController::class, 'index'])->name('pencarian-arsip.index');
    Route::get('pencarian-arsip/search', [\App\Http\Controllers\ArsipSearchController::class, 'search'])->name('pencarian-arsip.search');
    
    // Laporan (Phase 7)
    Route::prefix('laporan')->name('laporan.')->group(function () {
        // Laporan Arsip
        Route::get('arsip', [\App\Http\Controllers\ReportController::class, 'arsipReport'])->name('arsip');
        Route::get('arsip/generate', [\App\Http\Controllers\ReportController::class, 'generateArsipReport'])->name('arsip.generate');
        Route::get('arsip/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportArsipReportPdf'])->name('arsip.export-pdf');
        
        // Laporan Retensi
        Route::get('retensi', [\App\Http\Controllers\ReportController::class, 'retensiReport'])->name('retensi');
        Route::get('retensi/generate', [\App\Http\Controllers\ReportController::class, 'generateRetensiReport'])->name('retensi.generate');
        Route::get('retensi/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportRetensiReportPdf'])->name('retensi.export-pdf');
        
        // Laporan Peminjaman
        Route::get('peminjaman', [\App\Http\Controllers\ReportController::class, 'peminjamanReport'])->name('peminjaman');
        Route::get('peminjaman/generate', [\App\Http\Controllers\ReportController::class, 'generatePeminjamanReport'])->name('peminjaman.generate');
        Route::get('peminjaman/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportPeminjamanReportPdf'])->name('peminjaman.export-pdf');
    });
});
