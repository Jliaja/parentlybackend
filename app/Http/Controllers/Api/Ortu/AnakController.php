<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Anak;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AnakController extends Controller
{
    public function index(Request $request)
    {
        $anak = Anak::where('user_id', $request->user()->id)->get();
        
        return response()->json([
            'status' => true,
            'message' => 'Daftar anak berhasil dimuat, bos!',
            'data' => $anak
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_anak' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date|before:tomorrow', 
        ], [
            'tanggal_lahir.before' => 'Lu mau daftar anak dari masa depan ya?'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        $anak = Anak::create([
            'user_id' => $request->user()->id,
            'nama_anak' => $request->nama_anak,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        // 1. OTOMATISASI IMUNISASI
        $daftarVaksin = [
            'Hepatitis B (0 Bulan)',
            'BCG & Polio 1 (1 Bulan)',
            'DPT-HB-Hib 1 & Polio 2 (2 Bulan)',
            'DPT-HB-Hib 2 & Polio 3 (3 Bulan)',
            'DPT-HB-Hib 3, Polio 4 & IPV (4 Bulan)',
            'Campak / MR (9 Bulan)',
            'DPT-HB-Hib Lanjutan (18 Bulan)'
        ];

        foreach ($daftarVaksin as $vaksin) {
            DB::table('imunisasi')->insert([
                'anak_id' => $anak->id,
                'nama_vaksin' => $vaksin,
                'status_selesai' => false,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Data anak berhasil ditambahkan & Jadwal Imunisasi otomatis di-generate, Bos!',
            'data' => $anak
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $anak = Anak::where('user_id', $request->user()->id)->where('id', $id)->first();

        if (!$anak) {
            return response()->json(['status' => false, 'message' => 'Data anak tidak ditemukan atau bukan hak lu!'], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail anak ditemukan!',
            'data' => $anak
        ], 200);
    }

    // ===================================================
    // UPGRADE: MILESTONE TRACKER METHODS (ANTI-FOMO)
    // ===================================================
    
    // Ambil list perkembangan anak
    public function milestoneIndex($anak_id)
    {
        $milestones = DB::table('milestone_trackers')->where('anak_id', $anak_id)->get();

        // Auto-generate master data jika pertama kali dibuka
        if ($milestones->isEmpty()) {
            $masterMilestone = [
                ['kategori_umur' => '0-3 Bulan', 'nama_perkembangan' => 'Bisa mengangkat kepala sebentar saat tengkurap'],
                ['kategori_umur' => '0-3 Bulan', 'nama_perkembangan' => 'Bisa tersenyum balik pas diajak ngobrol'],
                ['kategori_umur' => '3-6 Bulan', 'nama_perkembangan' => 'Bisa tengkurap mandiri tanpa dibantu'],
                ['kategori_umur' => '3-6 Bulan', 'nama_perkembangan' => 'Mulai meraih benda di sekitarnya'],
                ['kategori_umur' => '6-9 Bulan', 'nama_perkembangan' => 'Bisa duduk sendiri tanpa disangga'],
                ['kategori_umur' => '6-9 Bulan', 'nama_perkembangan' => 'Mulai belajar merangkak'],
                ['kategori_umur' => '9-12 Bulan', 'nama_perkembangan' => 'Bisa berdiri sendiri sambil pegangan'],
                ['kategori_umur' => '9-12 Bulan', 'nama_perkembangan' => 'Mulai meniru kata sederhana (Mama/Papa)'],
            ];

            foreach ($masterMilestone as $data) {
                DB::table('milestone_trackers')->insert([
                    'anak_id' => $anak_id,
                    'kategori_umur' => $data['kategori_umur'],
                    'nama_perkembangan' => $data['nama_perkembangan'],
                    'is_checked' => false,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            $milestones = DB::table('milestone_trackers')->where('anak_id', $anak_id)->get();
        }

        return response()->json([
            'status' => true,
            'message' => 'Milestone perkembangan anak ready, no cap!',
            'data' => $milestones
        ], 200);
    }

    // Toggle status checklist milestone
    public function milestoneToggle($id)
    {
        $milestone = DB::table('milestone_trackers')->where('id', $id)->first();
        if (!$milestone) {
            return response()->json(['status' => false, 'message' => 'Data milestone tidak ditemukan!'], 404);
        }

        DB::table('milestone_trackers')->where('id', $id)->update([
            'is_checked' => !$milestone->is_checked,
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Status perkembangan anak berhasil diperbarui!',
        ], 200);
    }
}