<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Konsultasi;
use App\Events\MessageSent;

class ChatController extends Controller
{
    public function show($konsultasi_id)
{
    $messages = DB::table('messages')
        ->where('konsultasi_id', $konsultasi_id)
        ->orderBy('created_at', 'asc')
        ->get()
        ->map(function ($message) {
            // PAKSA sender_id jadi integer buat Flutter
            $message->sender_id = (int) $message->sender_id;
            return $message;
        });

    return response()->json(['status' => true, 'data' => $messages], 200);
}

    public function kirim(Request $request, $konsultasi_id)
    {
        $sesi = Konsultasi::find($konsultasi_id);
        if (!$sesi) return response()->json(['message' => 'Sesi tidak ada'], 404);

        // Validasi: Biarkan chat mengalir untuk status ini
        if (!in_array($sesi->status_pembayaran, ['free_chat', 'pending', 'paid'])) {
            return response()->json(['message' => 'Chat digembok!'], 403);
        }

        $messageId = DB::table('messages')->insertGetId([
            'konsultasi_id' => $konsultasi_id,
            'sender_id' => $request->user()->id, // <--- ID LOGIN YG BENER
            'pesan' => $request->pesan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $messageReal = DB::table('messages')->where('id', $messageId)->first();
        event(new MessageSent($messageReal));
        \Log::info('EVENT FIRED', [
    'id' => $messageReal->id
]);
        return response()->json(['status' => true, 'data' => $messageReal], 201);
    }
}