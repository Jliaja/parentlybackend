<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function register(Request $request)
    {
        // validasi super ketat, nomer hp ga boleh duplikat dan harus angka
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:users,email',
            'nomer_hp' => 'required|numeric|digits_between:10,15|unique:users,nomer_hp',
            'password' => 'required|min:5',
            'confirm_password' => 'required|same:password',
        ], [
            'name.required' => 'Nama lengkap wajib diisi, Bos!',
            'email.unique' => 'Email udah kepake, cari yang lain!',
            'email.email' => 'Format email lu ngawur!',
            'nomer_hp.required' => 'Nomer HP wajib diisi!',
            'nomer_hp.numeric' => 'Nomer HP harus angka doang, kocak!',
            'nomer_hp.digits_between' => 'Nomer HP gak valid (10-15 digit)!',
            'nomer_hp.unique' => 'Nomer HP ini udah terdaftar!',
            'password.min' => 'Password minimal 5 karakter biar aman!',
            'confirm_password.same' => 'Konfirmasi password beda nih!',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'username' => Str::slug($request->name) . '-' . rand(1000, 9999), 
            'email' => $request->email,
            'nomer_hp' => $request->nomer_hp, // masukin nomer hp ke db
            'password' => Hash::make($request->password),
            'role' => 'ortu',
            'email_verified_at' => now(),
        ]);

        $token = $user->createToken('parently_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Mantap! Registrasi Orang Tua Berhasil!',
            'token' => $token,
            'user' => $user
        ], 201);
    }

    public function forgotPassword(Request $request)
{
    // Validasi email harus ada, dan minta password baru langsung
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|exists:users,email',
        'password' => 'required|min:5',
        'password_confirmation' => 'required|same:password',
    ], [
        'email.exists' => 'Email ini belum terdaftar di sistem kita, Bos!',
        'password.min' => 'Password minimal 5 karakter!',
        'password_confirmation.same' => 'Password baru gak cocok!',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
    }

    // Email ketemu, langsung update password-nya
    $user = User::where('email', $request->email)->first();
    $user->update([
        'password' => Hash::make($request->password)
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Password berhasil diubah, Bos! Langsung login aja.'
    ], 200);
}
// Tambahin ini di AccountController.php
public function checkEmail(Request $request) {
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|exists:users,email',
    ], [
        'email.exists' => 'Email ini belum terdaftar di sistem kita, Bos!',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
    }
    return response()->json(['status' => true, 'message' => 'Email ditemukan!']);
}

public function resetPassword(Request $request) {
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|exists:users,email',
        'password' => 'required|min:5',
        'password_confirmation' => 'required|same:password',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
    }

    $user = User::where('email', $request->email)->first();
    $user->update(['password' => Hash::make($request->password)]);

    return response()->json(['status' => true, 'message' => 'Password berhasil diubah, Bos!']);
}
}