<?php

namespace App\Http\Controllers\Api\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Forum; // <-- PANGGIL MODEL FORUM LU DI SINI BOLO

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dokterId = $request->user()->id;

        // 1. Hitung antrean chat yang masih aktif khusus dokter ini
        $chatAktif = DB::table('konsultasi')
    ->where('dokter_id', $dokterId)
    ->where('status_konsultasi', 'active')
    ->whereIn('status_pembayaran', ['free_chat', 'pending', 'paid']) // <--- SUNTIK INI BIAR SAMA PERSIS KANAN KIRI!
    ->count();

        // 2. Hitung berapa pasien yang sudah pernah dirujuk oleh dokter ini
        $totalRujukan = DB::table('konsultasi')
            ->where('dokter_id', $dokterId)
            ->whereNotNull('bukti_transfer') 
            ->count();

        // 3. FIX EROR MELEDAK: Pake Eloquent Model biar otomatis nembak tabel 'forum' tanpa 's'
        $forumBelumDijawab = Forum::whereNull('jawaban')->count();

        return response()->json([
            'status' => true,
            'message' => 'Statistik dashboard dokter berhasil dimuat langsung dari MariaDB!',
            'data' => [
    'dokter_id' => $request->user()->id,

    'antrean_chat_aktif' => $chatAktif,
    'total_rujukan_rs' => $totalRujukan,
    'forum_belum_dijawab' => $forumBelumDijawab
]
        ], 200);
    }
}