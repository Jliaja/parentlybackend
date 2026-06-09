<?php

namespace App\Http\Controllers\Api\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    // Lihat data profil dokter yang sedang login + INCLUDE RELASI MITRA RS
    public function show(Request $request)
    {
        // BENERNYA GINI: Ambil id user yang sedang login, lalu panggil relasi mitraRs nya!
        $dokter = User::with('mitraRs')->find($request->user()->id);

        return response()->json([
            'status' => true,
            'message' => 'Profil dokter berhasil dimuat!',
            'data' => $dokter
        ], 200);
    }

    // Update data profil dokter
    public function update(Request $request)
    {
        $dokter = User::find($request->user()->id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'password' => 'nullable|min:5',
            'foto_profile' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $dokter->name = $request->name;
        
        if ($request->password) {
            $dokter->password = Hash::make($request->password);
        }

        if ($request->hasFile('foto_profile')) {
            $file = $request->file('foto_profile');
            $namaFoto = 'dokter_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/profile'), $namaFoto);
            $dokter->profile_picture = 'storage/profile/' . $namaFoto;
        }

        $dokter->save();

        // BENERNYA GINI PAS UPDATE: Kirim balik data user yang udah nempel sama Rumah Sakitnya
        $dokterUpdated = User::with('mitraRs')->find($dokter->id);

        return response()->json([
            'status' => true,
            'message' => 'Profil medis dokter berhasil diperbarui!',
            'data' => $dokterUpdated
        ], 200);
    }
}