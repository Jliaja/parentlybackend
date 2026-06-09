<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\MitraRumahSakit;

class MasterDataController extends Controller
{
    // Ambil daftar semua user yang role-nya dokter
    public function getDokter()
    {
        $dokter = User::where('role', 'dokter')
            ->select('id', 'name', 'email', 'profile_picture') // FIX: Udah diganti jadi profile_picture sesuai migration & seeder lu, Bos!
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'List dokter berhasil dimuat, bos!',
            'data' => $dokter
        ], 200);
    }

    // Ambil daftar semua Rumah Sakit mitra B2B
    public function getMitraRs()
    {
        $mitra = MitraRumahSakit::all();

        return response()->json([
            'status' => true,
            'message' => 'List mitra Rumah Sakit berhasil dimuat!',
            'data' => $mitra
        ], 200);
    }
}