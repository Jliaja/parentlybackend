<?php

namespace App\Http\Controllers\Api\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ResepController extends Controller
{
    // 1. Dokter menginput resep obat elektronik dari HP-nya
    public function berikanResep(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'konsultasi_id' => 'required|exists:konsultasi,id',
            'deskripsi_resep' => 'required|string|min:5', // Contoh: "Paracetamol Sirup 3x1 cth"
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        // Cek dulu apakah resep buat sesi konsultasi ini udah pernah dibikin apa belum
        $existing = DB::table('resep_obat')->where('konsultasi_id', $request->konsultasi_id)->first();
        if ($existing) {
            return response()->json(['status' => false, 'message' => 'Resep buat sesi ini udah dibikin sebelumnya, bos!'], 400);
        }

        // Simpan real ke database tabel resep_obat
        DB::table('resep_obat')->insert([
            'konsultasi_id' => $request->konsultasi_id,
            'deskripsi_resep' => $request->deskripsi_resep,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'E-Resep obat berhasil diterbitkan, Dok!',
        ], 201);
    }

    // 2. Ortu maupun Dokter bisa nge-fetch detail resep berdasarkan ID Sesi Konsultasi
    public function lihatResep($konsultasi_id)
    {
        $resep = DB::table('resep_obat')
            ->where('konsultasi_id', $konsultasi_id)
            ->first();

        if (!$resep) {
            return response()->json([
                'status' => false,
                'message' => 'Belum ada resep obat yang dikeluarkan untuk sesi konsultasi ini.',
                'data' => null
            ], 200); // Return 200 biar Flutter lu gak gampang crash pas baca null
        }

        return response()->json([
            'status' => true,
            'message' => 'Data resep obat berhasil ditemukan!',
            'data' => $resep
        ], 200);
    }
}