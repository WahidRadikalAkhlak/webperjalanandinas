<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\UserController;

// Halaman Utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Autentikasi Tamu
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Area Aplikasi (Wajib Login)
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Riwayat Penugasan
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/trips', [DashboardController::class, 'index'])->name('trips.index');

    // Halaman Panduan Penggunaan Sistem (Dapat diakses semua role yang login)
    Route::view('/panduan', 'panduan.index')->name('panduan.index');

    // Pengajuan Perjadin & Unggah Nota Dinas
    Route::get('/trips/create', [TripController::class, 'create'])->name('trips.create');
    Route::post('/trips', [TripController::class, 'store'])->name('trips.store');
    Route::get('/trips/{id}', [TripController::class, 'show'])->name('trips.show');

    // Alur SPJ Rampung Pasca-Dinas
    Route::get('/trips/{id}/upload-spj', [TripController::class, 'uploadSpjForm'])->name('trips.upload.spj');
    Route::post('/trips/{id}/upload-spj', [TripController::class, 'storeSpj'])->name('trips.store.spj');

    // Manajemen Pegawai Cepat
    Route::post('/employees/quick-store', [DocumentController::class, 'storeEmployeeQuick'])->name('employees.quick_store');

    // Modul Verifikasi & Penetapan Pos RAB (Bendahara & Penerbitan ST Kepegawaian)
    Route::prefix('approvals')->name('approvals.')->group(function () {
        Route::get('/', [ApprovalController::class, 'index'])->name('index');
        Route::get('/{id}', [ApprovalController::class, 'show'])->name('show');
        Route::post('/{id}/quick-approve', [ApprovalController::class, 'quickApprove'])->name('quick_approve');
        Route::post('/{id}/store-rab', [ApprovalController::class, 'storeRabAndApprove'])->name('store.rab');
        Route::post('/{id}/store-spj', [ApprovalController::class, 'storeSpjPostTrip'])->name('store.spj');
        Route::post('/{id}/terbitkan-st', [ApprovalController::class, 'terbitkanSuratTugas'])->name('terbitkan_st');
    });

    // Manajemen User (Akses untuk Admin, PPK/Kepegawaian, dan Bendahara Pengeluaran)
    Route::middleware(['role:admin,ppk,bendahara'])->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    // Galeri Template & Pencetakan Dokumen Resmi
    Route::prefix('templates')->name('templates.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');

        Route::get('/nota-dinas/create/{id?}', [DocumentController::class, 'createNotaDinas'])->name('nota_dinas.create');
        Route::match(['get', 'post'], '/print-nota-dinas/{id?}', [DocumentController::class, 'printNotaDinas'])->name('print.nota_dinas');
        Route::match(['get', 'post'], '/print-nominatif/{id?}', [DocumentController::class, 'printNominatif'])->name('print.nominatif');
        Route::match(['get', 'post'], '/print-laporan/{id?}', [DocumentController::class, 'printLaporan'])->name('print.laporan');

        Route::get('/print-st/{id?}', [DocumentController::class, 'printSuratTugas'])->name('print.st');
        Route::get('/print-spd-depan/{id?}', [DocumentController::class, 'printSpdDepan'])->name('print.spd.depan');
        Route::get('/print-visum/{id?}', [DocumentController::class, 'printVisum'])->name('print.visum');
        Route::get('/print-kuitansi/{id?}', [DocumentController::class, 'printKuitansi'])->name('print.kuitansi');
        Route::get('/print-sptjm/{id?}', [DocumentController::class, 'printSptjm'])->name('print.sptjm');
        Route::get('/print-rincian/{id?}', [DocumentController::class, 'printRincian'])->name('print.rincian');
        Route::get('/print-dpr/{id?}', [DocumentController::class, 'printDpr'])->name('print.dpr');
        Route::get('/print-spp/{id?}', [DocumentController::class, 'printSpp'])->name('print.spp');
        Route::get('/print-checklist-spm/{id?}', [DocumentController::class, 'printChecklistSpm'])->name('print.checklist_spm');

        Route::delete('/document/{id}/delete', [DocumentController::class, 'deleteDocument'])->name('document.delete');
    });
});
