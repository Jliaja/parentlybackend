<?php

namespace App\Http\Controllers\Api\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Konsultasi;

class KonsultasiController extends Controller
{
    // Tampilkan list pasien aktif yang status pembayarannya free_chat, pending, atau paid
    public function index(Request $request)
    {
        $chatMasuk = Konsultasi::where('dokter_id', $request->user()->id)
            ->whereIn('status_pembayaran', ['free_chat', 'pending', 'paid']) 
            ->where('status_konsultasi', 'active') 
            ->with('ortu:id,name,profile_picture') 
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar chat aktif berhasil dimuat di side dokter!',
            'data' => $chatMasuk
        ], 200);
    }

    // Penerbitan rujukan B2B
    public function berikanRujukan(Request $request, $id)
    {
        $konsultasi = Konsultasi::where('dokter_id', $request->user()->id)->where('id', $id)->first();

        if (!$konsultasi) {
            return response()->json(['status' => false, 'message' => 'Sesi konsultasi tidak valid!'], 404);
        }

        $request->validate([
            'mitra_rs_id' => 'required|exists:mitra_rumah_sakit,id'
        ]);

        $konsultasi->update([
            'mitra_rs_id' => $request->mitra_rs_id,
            'status_konsultasi' => 'closed' 
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Rujukan ke Rumah Sakit Mitra berhasil dibuat!',
            'data' => $konsultasi
        ], 200);
    }
}