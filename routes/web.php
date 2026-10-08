<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\DocumentController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Khusus Pengguna Login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Alias trips.index diarahkan langsung ke dashboard
    Route::get('/trips', [DashboardController::class, 'index'])->name('trips.index');

    // Pengajuan Perjalanan Dinas
    Route::get('/trips/create', [TripController::class, 'create'])->name('trips.create');
    Route::post('/trips', [TripController::class, 'store'])->name('trips.store');

    // Galeri Template Dokumen (mengirim data trip terkini)
    Route::get('/templates', [DocumentController::class, 'index'])->name('templates.index');

    // Rute Cetak Dokumen Resmi Perjadin
    Route::get('/templates/print-st/{id?}', [DocumentController::class, 'printSuratTugas'])->name('templates.print.st');
    Route::get('/templates/print-spd-depan/{id?}', [DocumentController::class, 'printSpdDepan'])->name('templates.print.spd.depan');
    Route::get('/templates/print-visum/{id?}', [DocumentController::class, 'printVisum'])->name('templates.print.visum');
    Route::get('/templates/print-kuitansi/{id?}', [DocumentController::class, 'printKuitansi'])->name('templates.print.kuitansi');
    Route::get('/templates/print-nominatif/{id?}', [DocumentController::class, 'printNominatif'])->name('templates.print.nominatif');
    Route::get('/templates/print-sptjm/{id?}', [DocumentController::class, 'printSptjm'])->name('templates.print.sptjm');
    Route::get('/templates/print-rincian/{id?}', [DocumentController::class, 'printRincian'])->name('templates.print.rincian');
    Route::get('/templates/print-dpr/{id?}', [DocumentController::class, 'printDpr'])->name('templates.print.dpr');
    Route::get('/templates/print-laporan/{id?}', [DocumentController::class, 'printLaporan'])->name('templates.print.laporan');

    // Persetujuan Khusus Atasan
    Route::get('/approvals', function () {
        $trips = \App\Models\Trip::where('status', 'Menunggu')->orderBy('id', 'desc')->get();
        return view('dashboard', compact('trips'));
    })->name('approvals.index');
});
