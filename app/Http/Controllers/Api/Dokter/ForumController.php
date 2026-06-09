<?php

namespace App\Http\Controllers\Api\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Forum;
use Illuminate\Support\Facades\Validator;

class ForumController extends Controller
{
    // Dokter ngeliat daftar pertanyaan yang butuh jawaban medis
    public function index()
    {
        // FIX SAKTI: Tambahin user_id ke dalam select relasi 'ortu'
        $forumBelumDijawab = Forum::whereNull('jawaban')
            ->with(['ortu' => function($query) {
                $query->select('id', 'name', 'profile_picture'); // Ini cara paling aman dan bersih!
            }])
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Daftar pertanyaan ortu yang belum dijawab',
            'data' => $forumBelumDijawab
        ], 200);
    }

    // Dokter ngasih jawaban terverifikasi
    public function jawab(Request $request, $id)
    {
        $forum = Forum::find($id);

        if (!$forum) {
            return response()->json(['status' => false, 'message' => 'Pertanyaan forum gak ketemu, bos!'], 404);
        }

        $validator = Validator::make($request->all(), [
            'jawaban' => 'required|string|min:5',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $forum->update([
            'dokter_id' => $request->user()->id, // ID Dokter yang ngejawab
            'jawaban' => $request->jawaban
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Jawaban medis lu berhasil dipublikasikan!',
            'data' => $forum
        ], 200);
    }
}