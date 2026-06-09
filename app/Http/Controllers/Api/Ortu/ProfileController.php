<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'status' => true,
            'message' => 'Profil orang tua berhasil dimuat!',
            'data' => $request->user()
        ], 200);
    }

    public function update(Request $request)
    {
        $ortu = User::find($request->user()->id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'password' => 'nullable|min:5',
            'alamat' => 'nullable|string', // Validasi dari request Flutter tetep gapapa 'alamat'
            'foto_profile' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $ortu->name = $request->name;
        $ortu->address = $request->alamat; // FIX: mapping input 'alamat' dari Flutter ke kolom 'address' DB
        
        if ($request->password) {
            $ortu->password = Hash::make($request->password);
        }

        // Handle upload foto profil ortu disesuaiin ke profile_picture
        if ($request->hasFile('foto_profile')) {
            $file = $request->file('foto_profile');
            $namaFoto = 'ortu_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/profile'), $namaFoto);
            $ortu->profile_picture = 'storage/profile/' . $namaFoto; 
        }

        $ortu->save();

        return response()->json([
            'status' => true,
            'message' => 'Profil orang tua berhasil diperbarui!',
            'data' => $ortu
        ], 200);
    }
}