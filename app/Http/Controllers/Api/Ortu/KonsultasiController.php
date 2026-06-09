<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\Validator;

class KonsultasiController extends Controller
{
    // Ambil riwayat milik ortu
    public function index(Request $request)
    {
        $riwayat = Konsultasi::where('user_id', $request->user()->id)
            ->with('dokter:id,name,profile_picture') 
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Riwayat sesi konsultasi lu berhasil dimuat!',
            'data' => $riwayat
        ], 200);
    }

    // Mulai sesi awal
    public function startChat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dokter_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $cekSesi = Konsultasi::where('user_id', $request->user()->id)
            ->where('dokter_id', $request->dokter_id)
            ->where('status_konsultasi', 'active')
            ->first();

        if ($cekSesi) {
            return response()->json([
                'status' => true,
                'message' => 'Sesi chat lama masih aktif!',
                'data' => $cekSesi
            ], 200);
        }

        $konsultasi = Konsultasi::create([
            'user_id' => $request->user()->id,
            'dokter_id' => $request->dokter_id,
            'bukti_transfer' => null, 
            'status_pembayaran' => 'free_chat', 
            'status_konsultasi' => 'active'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Sesi chat berhasil dibuka!',
            'data' => $konsultasi
        ], 201);
    }

    // Booking Offline
    public function bookOffline(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'konsultasi_id' => 'required|exists:konsultasi,id',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $konsultasi = Konsultasi::where('user_id', $request->user()->id)->where('id', $request->konsultasi_id)->first();

        if (!$konsultasi) {
            return response()->json(['status' => false, 'message' => 'Sesi ghaib!'], 404);
        }

        $path = null;
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $namaFile = 'struk_offline_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/bukti_transfer'), $namaFile);
            $path = 'storage/bukti_transfer/' . $namaFile;
        }

        $konsultasi->update([
            'bukti_transfer' => $path,
            'status_pembayaran' => 'pending', 
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Booking tempat sukses!',
            'data' => $konsultasi
        ], 200);
    }
}