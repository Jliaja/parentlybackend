<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingController;

// ===================================================
// 1. JALUR UMUM (Bisa Diakses Browser Sebelum Login)//
// ===================================================

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// ===================================================
// 2. JALUR SAKRAL ADMIN (Menggunakan Middleware CekLogin Lu)
// ===================================================
Route::middleware(['\App\Http\Middleware\CekLogin:admin'])->group(function () {
    
    // Halaman Utama Dashboard Web Admin Parently
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Jalur Sakti Manajemen Dokter Live Toggle
    Route::get('/admin/dokter', [AdminController::class, 'listDokter'])->name('admin.dokter.list');
    Route::post('/admin/dokter', [AdminController::class, 'storeDokter'])->name('admin.dokter.store');
    Route::post('/admin/dokter/toggle/{id}', [AdminController::class, 'toggleStatusDokter'])->name('admin.dokter.toggle');

    // Manajemen Data Orang Tua & Detail Anak (Sesuai rute di kelolaortu.blade)
    Route::get('/admin/orang-tua', [AdminController::class, 'listOrtu'])->name('admin.ortu.index');
    Route::get('/admin/orang-tua/{id}', [AdminController::class, 'showOrtu'])->name('admin.ortu.show');

    // Real CRUD Mitra Rumah Sakit B2B (Lapak baru biar gak statis!)
    Route::get('/admin/mitra-rs', [AdminController::class, 'listMitraRs'])->name('admin.mitra.index');
    Route::post('/admin/mitra-rs', [AdminController::class, 'storeMitraRs'])->name('admin.mitra.store');
    Route::delete('/admin/mitra-rs/{id}', [AdminController::class, 'destroyMitraRs'])->name('admin.mitra.destroy');

    // Route tambahan khusus untuk Update Data Kemitraan RS B2B
    Route::put('/admin/mitra-rs/{id}', [AdminController::class, 'updateMitraRs'])->name('admin.mitra.update');

    // Monitoring Invoice Antrean Bayar dari Flutter
    Route::get('/admin/payment-monitor', [PaymentController::class, 'index'])->name('admin.payment.index');
    Route::post('/admin/payment-monitor/{id}/approve', [PaymentController::class, 'approve'])->name('admin.payment.approve');

    // Jalur web pengelolaan artikel edukasi real DB
    Route::get('/admin/kelolaedukasi', [AdminController::class, 'listEdukasi'])->name('admin.edukasi.list');
    Route::post('/admin/kelolaedukasi', [AdminController::class, 'storeEdukasi'])->name('admin.edukasi.store');
    Route::delete('/admin/kelolaedukasi/{id}', [AdminController::class, 'destroyEdukasi'])->name('admin.edukasi.destroy');
    Route::put('/admin/kelolaedukasi/{id}', [AdminController::class, 'updateEdukasi'])->name('admin.edukasi.update');
    // Konfirmasi booking
    Route::get('/admin/bookings', [BookingController::class, 'adminIndex'])->name('admin.bookings.index');
    Route::post('/admin/bookings/{id}/verify', [BookingController::class, 'adminVerify'])->name('admin.bookings.verify');

});