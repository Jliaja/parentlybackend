<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Forum;
use Illuminate\Support\Facades\Validator;

class ForumController extends Controller
{
    // Lihat semua daftar pertanyaan di forum (buat dibaca di HP ortu)
    public function index(Request $request)
    {
        try {
            // FIX TOTAL: Ambil semua data tanpa filter whereNull biar yang udah dijawab tetep muncul!
            // Kita load juga relasi 'dokter' (biar ntar di Flutter bisa nampilin nama dokter yang ngejawab)
            $forum = Forum::with([
                'ortu' => function($q) { $q->select('id', 'name'); },
                'dokter' => function($q) { $q->select('id', 'name'); }
            ])
            ->latest() // urutkan dari yang paling baru diposting
            ->get();

            return response()->json([
                'status' => true,
                'message' => 'Semua data forum diskusi berhasil dimuat!',
                'data' => $forum
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal memuat forum ortu: ' . $e->getMessage()
            ], 500);
        }
    }

    // Ortu posting pertanyaan baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pertanyaan' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $forum = Forum::create([
            'user_id' => $request->user()->id, // ID Ortu yang nanya
            'pertanyaan' => $request->pertanyaan,
            'jawaban' => null // Belum dijawab dokter
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Pertanyaan lu berhasil dikirim ke forum, tunggu jawaban dokter ya!',
            'data' => $forum
        ], 201);
    }
}