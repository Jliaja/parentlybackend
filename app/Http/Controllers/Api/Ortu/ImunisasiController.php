<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ImunisasiController extends Controller
{
    // Ambil daftar checklist imunisasi milik 1 anak spesifik
    public function getJadwalImunisasi($anak_id)
    {
        $imunisasi = DB::table('imunisasi')
            ->where('anak_id', $anak_id)
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar riwayat dan jadwal imunisasi anak berhasil dimuat!',
            'data' => $imunisasi
        ], 200);
    }

    // Aksi ketika ortu selesai bawa anak ke posyandu asli, lalu nge-checklist di Flutter
    public function updateStatusImunisasi(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'tanggal_imunisasi' => 'required|date',
            'tempat_imunisasi' => 'required|string|max:150',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $check = DB::table('imunisasi')->where('id', $id)->first();

        if (!$check) {
            return response()->json(['status' => false, 'message' => 'Data imunisasi gak ketemu, bos!'], 404);
        }

        // Update status jadi true (selesai) di database MariaDB
        DB::table('imunisasi')->where('id', $id)->update([
            'tanggal_imunisasi' => $request->tanggal_imunisasi,
            'tempat_imunisasi' => $request->tempat_imunisasi,
            'status_selesai' => true,
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Mantap! Catatan imunisasi berhasil diperbarui, data resmi masuk DB!',
        ], 200);
    }
}