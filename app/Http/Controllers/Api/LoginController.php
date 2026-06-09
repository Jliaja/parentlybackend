<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['status' => false, 'message' => 'Email atau password salah!'], 401);
        }

        // Tangkal admin biar gak iseng login di aplikasi HP
        if ($user->role === 'admin') {
            return response()->json(['status' => false, 'message' => 'Admin dilarang login di aplikasi mobile!'], 403);
        }

        // Bikin token Sanctum sisa warisan laundry
        $token = $user->createToken('parently_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login mobile sukses, selamat datang!',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role, // Penting buat navigasi UI Flutter (ortu/dokter)
                'foto_profile' => $user->foto_profile
            ]
        ], 200);
    }

    public function logout(Request $request)
    {
        // Hapus token yang lagi dipake di HP saat ini
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout sukses, token hangus!'
        ], 200);
    }
}