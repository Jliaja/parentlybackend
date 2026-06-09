<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Konsultasi;
use App\Events\SystemUpdated;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Log; // Jangan lupa import ini di paling atas!
class BookingController extends Controller
{
    // --- FITUR ORTU (MOBILE) ---

    // 1. Ambil list booking user
    public function index(Request $request) {
        return response()->json(['status' => true, 'data' => Booking::where('user_id', $request->user()->id)->get()]);
    }

    // 2. Create Booking (Ortu)
    public function store(Request $request)
    {
        $request->validate([
            'konsultasi_id' => 'required',
            'jadwal' => 'required|date'
        ]);

        $booking = Booking::firstOrCreate(
            ['konsultasi_id' => $request->konsultasi_id], 
            [
                'user_id' => $request->user()->id,
                'dokter_id' => Konsultasi::find($request->konsultasi_id)->dokter_id,
                'jadwal' => $request->jadwal,
                'status' => 'unpaid',
            ]
        );

        return response()->json(['status' => true, 'data' => $booking], 200);
    }

    // 3. Update Status jadi 'paid' (Mobile)
    // Update bagian ini di BookingController
    public function pay($id) {
        $booking = Booking::find($id);
        
        // Pake Auth::user()->id (Ini 100% pasti ambil ID angka)
        $currentUserId = Auth::user()->id; 

        if (!$booking) {
            return response()->json(['message' => 'Booking ID ' . $id . ' tidak ditemukan.'], 404);
        }

        if ((int)$booking->user_id !== (int)$currentUserId) {
            Log::error("Mismatch: Booking user " . $booking->user_id . " vs Login ID " . $currentUserId);
            return response()->json(['message' => 'Booking milik orang lain'], 403);
        }
        
        $booking->update(['status' => 'paid']);
        return response()->json(['status' => true, 'message' => 'Status jadi PAID']);
    }

    // --- FITUR DOKTER (MOBILE) ---

    // 4. Konfirmasi Booking (Dokter)
    public function confirmBooking($id) {
        $booking = Booking::where('dokter_id', Auth::id())->find($id);
        if (!$booking || $booking->status !== 'verified') {
            return response()->json(['message' => 'Belum diverifikasi Admin atau data salah!'], 403);
        }

        $booking->update(['status' => 'confirmed']);
        return response()->json(['status' => true, 'message' => 'Jadwal sukses dikonfirmasi!']);
    }

    // 5. Get List Booking yang udah diverifikasi Admin
    public function getVerifiedBookings(Request $request) {
        return response()->json([
            'status' => true, 
            'data' => Booking::where('dokter_id', $request->user()->id)
                             ->where('status', 'verified')
                             ->with('ortu')
                             ->get()
        ]);
    }

    // --- FITUR ADMIN (WEB) ---

    // 6. Tampilan Tabel Admin
    public function adminIndex() {
        $bookings = Booking::with(['ortu', 'dokter'])->orderBy('created_at', 'desc')->get();
        return view('admin.kelolabooking', compact('bookings'));
    }

    // 7. Action Verifikasi Admin (Web)
    public function adminVerify($id) {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'verified']);

        // Tembak event real-time
        event(new SystemUpdated('booking_verified', ['booking_id' => $id]));
        
        return back()->with('success', 'Booking berhasil diverifikasi!');
    }

    // 8. API Verifikasi Admin (Jika dipakai di Mobile)
    public function verify($id) {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['message' => 'Booking not found'], 404);

        $booking->update(['status' => 'verified']);
        event(new SystemUpdated('booking_verified', ['booking_id' => $id]));
        
        return response()->json(['status' => true, 'message' => 'Booking verified, notif ke dokter dikirim.']);
    }
    public function destroy($id) {
    $booking = Booking::where('user_id', Auth::id())->where('status', 'unpaid')->find($id);
    if (!$booking) return response()->json(['message' => 'Booking tidak bisa dibatalkan atau tidak ditemukan'], 404);
    
    $booking->delete();
    return response()->json(['status' => true, 'message' => 'Booking berhasil dibatalkan']);
    }
    // Tambahin di BookingController
    public function getConfirmedBookings(Request $request) {
        return response()->json([
            'status' => true, 
            'data' => Booking::where('dokter_id', $request->user()->id)
                            ->where('status', 'confirmed')
                            ->with('ortu')
                            ->get()
        ]);
    }
}