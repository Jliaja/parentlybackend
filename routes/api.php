<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingController; // Booking Controller Lu
use App\Http\Controllers\Api\Ortu\AnakController;
use App\Http\Controllers\Api\Ortu\TrackerController;
use App\Http\Controllers\Api\Ortu\KonsultasiController;
use App\Http\Controllers\Api\Ortu\ProfileController as OrtuProfile;
use App\Http\Controllers\Api\Ortu\ForumController as OrtuForum;
use App\Http\Controllers\Api\Ortu\EdukasiController;
use App\Http\Controllers\Api\Ortu\ImunisasiController;
use App\Http\Controllers\Api\Dokter\ProfileController as DokterProfile;
use App\Http\Controllers\Api\Dokter\ForumController as DokterForum;
use App\Http\Controllers\Api\Dokter\KonsultasiController as DokterKonsultasi;
use App\Http\Controllers\Api\Dokter\DashboardController as DokterDashboard;
use App\Http\Controllers\Api\Dokter\ResepController;


// ===================================================
// 1. ENDPOINT TERBUKA
// ===================================================
Route::post('/login', [LoginController::class, 'login']);
Route::post('/register', [AccountController::class, 'register']);
Route::post('/forgot-password', [AccountController::class, 'forgotPassword']);
Route::post('/check-email', [AccountController::class, 'checkEmail']);
Route::post('/reset-password', [AccountController::class, 'resetPassword']);

// ===================================================
// 2. ENDPOINT TERKUNCI (Auth:Sanctum)
// ===================================================
Route::middleware('auth:sanctum')->group(function () {
    
    // Aksi Logout
    Route::post('/logout', [LoginController::class, 'logout']);

    // --- SHARED FEATURES ---
    Route::get('/master/dokter', [MasterDataController::class, 'getDokter']);
    Route::get('/master/mitra-rs', [MasterDataController::class, 'getMitraRs']);
    Route::get('/chat/room/{konsultasi_id}', [ChatController::class, 'show']);
    Route::post('/chat/room/{konsultasi_id}/kirim', [ChatController::class, 'kirim']);
    Route::get('/konsultasi/{konsultasi_id}/resep', [ResepController::class, 'lihatResep']);

    // --- ORANG TUA (ORTU) FEATURES ---
    Route::get('/ortu/profile', [OrtuProfile::class, 'show']);
    Route::post('/ortu/profile/update', [OrtuProfile::class, 'update']);
    Route::get('/ortu/anak', [AnakController::class, 'index']);
    Route::post('/ortu/anak', [AnakController::class, 'store']);
    Route::get('/ortu/tracker/{anak_id}', [TrackerController::class, 'index']);
    Route::post('/ortu/tracker', [TrackerController::class, 'store']);
    Route::get('/ortu/forum', [OrtuForum::class, 'index']);
    Route::post('/ortu/forum', [OrtuForum::class, 'store']);
    Route::get('/ortu/edukasi', [EdukasiController::class, 'index']);
    Route::get('/ortu/edukasi/categories', [EdukasiController::class, 'getCategories']);
    Route::get('/ortu/imunisasi/{anak_id}', [ImunisasiController::class, 'getJadwalImunisasi']);
    Route::post('/ortu/imunisasi/{id}/check', [ImunisasiController::class, 'updateStatusImunisasi']);
    
    Route::get('/ortu/milestone/{anak_id}', [AnakController::class, 'milestoneIndex']);
    Route::post('/ortu/milestone/{id}/toggle', [AnakController::class, 'milestoneToggle']);
    Route::get('/ortu/baby-log/{anak_id}', [TrackerController::class, 'babyLogIndex']);
    Route::post('/ortu/baby-log', [TrackerController::class, 'babyLogStore']);
    
    Route::get('/ortu/konsultasi', [KonsultasiController::class, 'index']);
    Route::post('/ortu/konsultasi/start-chat', [KonsultasiController::class, 'startChat']);
    Route::post('/ortu/konsultasi/book-offline', [KonsultasiController::class, 'bookOffline']);

    // --- NEW BOOKING FLOW (ORTU) ---
    Route::get('/ortu/bookings', [BookingController::class, 'index']);
    Route::post('/ortu/bookings/create', [BookingController::class, 'store']);
    Route::post('/ortu/bookings/{id}/pay', [BookingController::class, 'pay']);
    Route::delete('/ortu/bookings/{id}', [BookingController::class, 'destroy']);

    // --- DOKTER FEATURES ---
    Route::get('/dokter/dashboard', [DokterDashboard::class, 'index']);
    Route::get('/dokter/profile', [DokterProfile::class, 'show']);
    Route::post('/dokter/profile/update', [DokterProfile::class, 'update']);
    Route::get('/dokter/konsultasi', [DokterKonsultasi::class, 'index']);
    Route::post('/dokter/konsultasi/{id}/rujukan', [DokterKonsultasi::class, 'berikanRujukan']);
    Route::get('/dokter/forum', [DokterForum::class, 'index']);
    Route::post('/dokter/forum/{id}/jawab', [DokterForum::class, 'jawab']);
    Route::post('/dokter/resep', [ResepController::class, 'berikanResep']);
    Route::get('/dokter/bookings/history', [BookingController::class, 'getConfirmedBookings']);

    // --- NEW BOOKING FLOW (DOKTER) ---
    Route::get('/dokter/bookings', [BookingController::class, 'getVerifiedBookings']);
    Route::post('/dokter/bookings/{id}/confirm', [BookingController::class, 'confirmBooking']);

    // --- PAYMENT FALLBACK ---
    Route::post('/payment/fallback', [PaymentController::class, 'processFallbackPayment']);
});