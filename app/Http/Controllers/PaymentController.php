<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    // ===================================================
    // 1. ENDPOINT API (Khusus Flutter)
    // ===================================================
    public function processFallbackPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'konsultasi_id' => 'required|exists:konsultasi,id',
            'nominal' => 'required|numeric',
            'metode_pembayaran' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $konsultasi = Konsultasi::find($request->konsultasi_id);

        if ($konsultasi->status_pembayaran === 'paid') {
            return response()->json(['status' => false, 'message' => 'Transaksi ini udah lunas, bos!'], 400);
        }

        $konsultasi->update(['status_pembayaran' => 'pending']);

        return response()->json([
            'status' => true,
            'message' => 'Payment Success! Menunggu verifikasi admin.',
            'invoice_details' => [
                'order_id' => 'INV-' . time() . '-' . $konsultasi->id,
                'total' => $request->nominal,
                'status' => 'pending'
            ]
        ], 200);
    }

    // ===================================================
    // 2. ENDPOINT WEB (Khusus Dashboard Admin)
    // ===================================================
    public function index()
    {
        $antreanBayar = Konsultasi::where('status_pembayaran', 'pending')
            ->with(['ortu', 'dokter'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.payment.index', compact('antreanBayar'));
    }

    public function approve($id)
{
    $konsultasi = Konsultasi::find($id);

    if (!$konsultasi) {
        return back()->with('error', 'Invoice gaib!');
    }

    // 1. Update status
    $konsultasi->update(['status_pembayaran' => 'paid']);

    // 2. TEMBAK NOTIF REAL-TIME (PENTING!)
    // Biar Flutter Ortu tau pembayaran mereka udah di-approve
    event(new \App\Events\SystemUpdated('payment_verified', [
        'konsultasi_id' => $konsultasi->id,
        'message' => 'Pembayaran sudah dikonfirmasi Admin!'
    ]));

    return back()->with('success', 'Invoice sukses di-approve! User langsung dapet notif.');
}
}