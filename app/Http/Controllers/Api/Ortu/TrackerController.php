<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TumbuhKembang;
use App\Models\Anak;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TrackerController extends Controller
{
    public function index($anak_id)
    {
        $riwayat = TumbuhKembang::where('anak_id', $anak_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Riwayat tumbuh kembang anak berhasil dimuat, bos!',
            'data' => $riwayat
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'anak_id' => 'required|exists:anak,id',
            'berat_badan' => 'required|numeric', 
            'tinggi_badan' => 'required|numeric', 
            'lingkar_kepala' => 'required|numeric', 
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $anak = Anak::find($request->anak_id);
        $tanggalLahir = Carbon::parse($anak->tanggal_lahir);
        $umurBulan = $tanggalLahir->diffInMonths(Carbon::now());

        $bb = $request->berat_badan;
        $statusGizi = 'Gizi Baik (Normal)'; 

        if ($umurBulan <= 3) {
            if ($bb < 4.0) $statusGizi = 'Gizi Kurang (Underweight)';
            elseif ($bb > 7.5) $statusGizi = 'Gizi Lebih (Overweight)';
        } elseif ($umurBulan > 3 && $umurBulan <= 6) {
            if ($bb < 5.5) $statusGizi = 'Gizi Kurang (Underweight)';
            elseif ($bb > 9.0) $statusGizi = 'Gizi Lebih (Overweight)';
        } elseif ($umurBulan > 6 && $umurBulan <= 12) {
            if ($bb < 7.0) $statusGizi = 'Gizi Kurang / Resiko Stunting';
            elseif ($bb > 11.5) $statusGizi = 'Gizi Lebih (Obesitas Anak)';
        } elseif ($umurBulan > 12 && $umurBulan <= 24) {
            if ($bb < 9.0) $statusGizi = 'Gizi Kurang / Resiko Stunting';
            elseif ($bb > 14.5) $statusGizi = 'Gizi Lebih (Obesitas Anak)';
        } else {
            if ($bb < 11.0) $statusGizi = 'Gizi Kurang';
            elseif ($bb > 18.0) $statusGizi = 'Gizi Lebih';
        }

        $tracker = TumbuhKembang::create([
            'anak_id' => $request->anak_id,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_kepala' => $request->lingkar_kepala,
            'status_gizi' => $statusGizi, 
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data tumbuh kembang berhasil dicatat riil database!',
            'detail_analisa' => [
                'nama_anak' => $anak->nama_anak,
                'umur_anak' => $umurBulan . ' Bulan',
                'kesimpulan_gizi' => $statusGizi
            ],
            'data' => $tracker
        ], 201);
    }

    // ===================================================
    // UPGRADE: BABY LOG METHODS (SUSU & POPOK ONE-TAP)
    // ===================================================

    // Ambil riwayat eek ama nenen si orok
    public function babyLogIndex($anak_id)
    {
        $logs = DB::table('baby_logs')
            ->where('anak_id', $anak_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Riwayat log aktivitas bayi berhasil dimuat!',
            'data' => $logs
        ], 200);
    }

    // Simpan aktivitas log baru
    public function babyLogStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'anak_id' => 'required|exists:anak,id',
            'tipe' => 'required|in:susu,popok',
            'detail' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $detailAktivitas = $request->detail ?? ($request->tipe == 'susu' ? 'Susu botol/ASI disuplai' : 'Popok basah diganti baru');

        $log = DB::table('baby_logs')->insertGetId([
            'anak_id' => $request->anak_id,
            'tipe' => $request->tipe,
            'detail' => $detailAktivitas,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Aktivitas bayi berhasil dicatat real-time!',
            'id' => $log
        ], 201);
    }
}