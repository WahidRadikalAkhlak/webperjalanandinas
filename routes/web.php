<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ApprovalController;

// Rute Default / Redirect
Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// RUTE TAMU (Hanya bisa diakses jika belum login)
// ==========================================
Route::middleware(['guest'])->group(function () {
    // Autentikasi Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Registrasi Khusus Pegawai Baru
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (Harus login terlebih dahulu)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// RUTE APLIKASI (Khusus Pengguna Login / Auth)
// ==========================================
Route::middleware(['auth'])->group(function () {
    // Dashboard & Riwayat
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/trips', [DashboardController::class, 'index'])->name('trips.index');

    // Pengajuan Perjalanan Dinas (Alur 2 Langkah) & Detail Pegawai
    Route::get('/trips/create', [TripController::class, 'create'])->name('trips.create');
    Route::post('/trips', [TripController::class, 'store'])->name('trips.store');
    Route::get('/trips/{id}', [TripController::class, 'show'])->name('trips.show');
    Route::get('/trips/{id}/upload-docs', [TripController::class, 'uploadStep'])->name('trips.upload');
    Route::post('/trips/{id}/upload-docs', [TripController::class, 'storeUpload'])->name('trips.upload.store');

    // Persetujuan & Verifikasi Khusus Atasan
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
    Route::get('/approvals/{id}', [ApprovalController::class, 'show'])->name('approvals.show');
    Route::post('/approvals/{id}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
    Route::post('/approvals/{id}/revisi', [ApprovalController::class, 'revisi'])->name('approvals.revisi');

    // Galeri Template Dokumen SPJ Rampung
    Route::get('/templates', [DocumentController::class, 'index'])->name('templates.index');

    // Input Daftar Pengeluaran Riil (DPR Tanpa Bukti Kuitansi)
    Route::get('/trips/{id}/dpr/create', [DocumentController::class, 'createDpr'])->name('trips.dpr.create');
    Route::post('/trips/{id}/dpr', [DocumentController::class, 'storeDpr'])->name('trips.dpr.store');

    // Cetak Dokumen Resmi Perjadin
    Route::get('/templates/print-st/{id?}', [DocumentController::class, 'printSuratTugas'])->name('templates.print.st');
    Route::get('/templates/print-spd-depan/{id?}', [DocumentController::class, 'printSpdDepan'])->name('templates.print.spd.depan');
    Route::get('/templates/print-visum/{id?}', [DocumentController::class, 'printVisum'])->name('templates.print.visum');
    Route::get('/templates/print-kuitansi/{id?}', [DocumentController::class, 'printKuitansi'])->name('templates.print.kuitansi');
    Route::get('/templates/print-nominatif/{id?}', [DocumentController::class, 'printNominatif'])->name('templates.print.nominatif');
    Route::get('/templates/print-sptjm/{id?}', [DocumentController::class, 'printSptjm'])->name('templates.print.sptjm');
    Route::get('/templates/print-rincian/{id?}', [DocumentController::class, 'printRincian'])->name('templates.print.rincian');
    Route::get('/templates/print-dpr/{id?}', [DocumentController::class, 'printDpr'])->name('templates.print.dpr');
    Route::get('/templates/print-laporan/{id?}', [DocumentController::class, 'printLaporan'])->name('templates.print.laporan');
});
