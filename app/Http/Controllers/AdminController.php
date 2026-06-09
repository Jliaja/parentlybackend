<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Anak;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalOrtu = User::where('role', 'ortu')->count();
        $totalDokter = User::where('role', 'dokter')->count();
        $totalAnak = Anak::count();
        $pembayaranPending = Konsultasi::where('status_pembayaran', 'pending')->count();

        return view('admin.dashboard', compact('totalOrtu', 'totalDokter', 'totalAnak', 'pembayaranPending'));
    }
    // ===================================================
    // 2. MANAGEMENT DATA DOKTER + REAL TOGGLE STATUS
    // ===================================================
    public function listDokter(Request $request)
    {
        $keyword = $request->get('search');

        // Ambil data dokter beserta relasi RS Mitranya (pake eager loading 'mitraRs')
        $dokter = User::where('role', 'dokter')
            ->with('mitraRs') 
            ->when($keyword, function($query) use ($keyword) {
                return $query->where(function($q) use ($keyword) {
                    $q->where('name', 'LIKE', '%' . $keyword . '%')
                      ->orWhere('email', 'LIKE', '%' . $keyword . '%');
                });
            })
            ->orderBy('is_active', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // SINKRONISASI: Tarik semua data Mitra RS buat ditampilin di dropdown Form Add Dokter
        $listMitra = DB::table('mitra_rumah_sakit')->orderBy('nama_rs', 'asc')->get();

        return view('admin.keloladokter', compact('dokter', 'keyword', 'listMitra'));
    }

    public function storeDokter(Request $request)
    {
        // Tambahin validasi mitra_rs_id
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5|confirmed',
            'mitra_rs_id' => 'required|integer', // Admin wajib milih RS!
        ], [
            'email.unique' => 'Email dokter ini udah terdaftar di sistem',
            'password.confirmed' => 'Password ama konfirmasinya tidak sama',
        ]);

        $usernameOtomat = strtolower(str_replace(' ', '_', $request->name));

        User::create([
            'name' => $request->name,
            'username' => $usernameOtomat,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'dokter', 
            'is_active' => 1,
            'mitra_rs_id' => $request->mitra_rs_id, // Langsung nge-link dari sini!
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'Dokter baru berhasil terdaftar dan langsung di-link ke RS Mitra!');
    }

    public function toggleStatusDokter($id)
{
    $dokter = DB::table('users')->where('role', 'dokter')->where('id', $id)->first();

    if (!$dokter) {
        return back()->with('error', 'Data dokter tidak ditemukan, Bos!');
    }

    $statusBaru = $dokter->is_active ? 0 : 1;

    DB::table('users')->where('id', $id)->update([
        'is_active' => $statusBaru,
        'updated_at' => now()
    ]);

    // 🟢 LOGIC SAKTI PEMBEDA WARNA ALERT
    if ($statusBaru == 0) {
        // Kalau dipecat, kita kirim status lewat session 'error' biar warnanya merah galak!
        return back()->with('error', "Status akun dokter {$dokter->name} berhasil dinonaktifkan (akses aplikasi diblokir).");
    } else {
        // Kalau diaktifkan lagi, tetep lewat 'success' biar warna ijo adem
        return back()->with('success', "Status akun dokter {$dokter->name} berhasil diaktifkan kembali.");
    }
}

    // ===================================================
    // 3. MANAGEMENT DATA ORANG TUA + SEARCH + ANAK RELATION
    // ===================================================
    public function listOrtu(Request $request)
    {
        $keyword = $request->get('search');

        $ortu = User::where('role', 'ortu')
            ->with('anak') 
            ->withCount('anak')
            ->when($keyword, function($query) use ($keyword) {
                return $query->where('name', 'LIKE', $keyword . '%')
                             ->orWhere('name', 'LIKE', '%' . $keyword . '%')
                             ->orWhere('email', 'LIKE', '%' . $keyword . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.kelolaortu', compact('ortu', 'keyword'));
    }

    // ===================================================
    // 4. MANAGEMENT MITRA RUMAH SAKIT + SEARCH
    // ===================================================
    public function listMitraRs(Request $request)
    {
        $keyword = $request->get('search');

        $mitra = DB::table('mitra_rumah_sakit')
            ->when($keyword, function($query) use ($keyword) {
                return $query->where('nama_rs', 'LIKE', $keyword . '%')
                             ->orWhere('nama_rs', 'LIKE', '%' . $keyword . '%')
                             ->orWhere('kode_referral', 'LIKE', '%' . $keyword . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.kelolamitrars', compact('mitra', 'keyword'));
    }

    public function storeMitraRs(Request $request)
    {
        $request->validate([
            'nama_rs' => 'required|string|max:150',
            'alamat' => 'required|string',
            'kode_referral' => 'required|string|max:50|unique:mitra_rumah_sakit,kode_referral',
            'kontak_rs' => 'required|string|max:20',
        ], [
            'kode_referral.unique' => 'Kode referral RS ini udah kepake, Bos!',
        ]);

        DB::table('mitra_rumah_sakit')->insert([
            'nama_rs' => $request->nama_rs,
            'alamat' => $request->alamat,
            'kode_referral' => strtoupper($request->kode_referral),
            'kontak_rs' => $request->kontak_rs,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Rumah Sakit Mitra baru berhasil ditambahkan secara live!');
    }

    public function updateMitraRs(Request $request, $id)
    {
        $request->validate([
            'nama_rs' => 'required|string|max:150',
            'alamat' => 'required|string',
            'kode_referral' => 'required|string|max:50|unique:mitra_rumah_sakit,kode_referral,' . $id,
            'kontak_rs' => 'required|string|max:20',
        ], [
            'kode_referral.unique' => 'Kode referral RS ini udah kepake sama RS lain, Bos!',
        ]);

        DB::table('mitra_rumah_sakit')->where('id', $id)->update([
            'nama_rs' => $request->nama_rs,
            'alamat' => $request->alamat,
            'kode_referral' => strtoupper($request->kode_referral),
            'kontak_rs' => $request->kontak_rs,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Data Rumah Sakit Mitra B2B berhasil diperbarui secara live!');
    }

    public function destroyMitraRs($id)
    {
        $deleted = DB::table('mitra_rumah_sakit')->where('id', $id)->delete();
        if (!$deleted) return back()->with('error', 'Gagal hapus, data RS gak ketemu, Bos!');
        return back()->with('success', 'Kemitraan Rumah Sakit berhasil dihapus dari database.');
    }

    // ===================================================
    // 5. MANAGEMENT DATA EDUKASI (FULL CRUD DUAL-MODE + BASE64 ENGINE)
    // ===================================================
    public function listEdukasi(Request $request)
    {
        $keyword = $request->get('search');

        $edukasi = DB::table('edukasi')
            ->when($keyword, function($query) use ($keyword) {
                return $query->where('judul', 'LIKE', '%' . $keyword . '%')
                             ->orWhere('kategori', 'LIKE', '%' . $keyword . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.kelolaedukasi', compact('edukasi', 'keyword'));
    }

    public function storeEdukasi(Request $request)
    {
        // FIX VALIDASI: Diubah jadi nullable string biar format teks panjang Base64 lolos sensor
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'konten' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', 
            'img_url' => 'nullable|string', 
        ]);

        $imagePath = null;

        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = 'edukasi_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage'), $imageName);
            $imagePath = $imageName; 
        } elseif ($request->filled('img_url')) {
            // DETEKSI ENGINE: Jika string inputan berupa Base64 Data URI
            if (str_starts_with($request->img_url, 'data:image')) {
                $type = explode('/', explode(';', $request->img_url)[0])[1];
                $imageName = 'edukasi_b64_' . time() . '.' . $type;
                $replace = substr($request->img_url, strpos($request->img_url, ',') + 1);
                $imageBinary = base64_decode($replace);
                
                file_put_contents(public_path('storage/' . $imageName), $imageBinary);
                $imagePath = $imageName;
            } else {
                // Jika berupa URL tautan internet biasa (http/https)
                $imagePath = $request->img_url; 
            }
        }

        DB::table('edukasi')->insert([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'konten' => $request->konten,
            'img' => $imagePath, 
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Artikel edukasi parenting baru berhasil diterbitkan secara live!');
    }

    public function updateEdukasi(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'konten' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'img_url' => 'nullable|string', // Diubah jadi string longgar
        ]);

        $edukasi = DB::table('edukasi')->where('id', $id)->first();
        if (!$edukasi) {
            return back()->with('error', 'Artikel tidak ditemukan!');
        }

        $imagePath = $edukasi->img; 

        if ($request->hasFile('img')) {
            if ($edukasi->img && !str_starts_with($edukasi->img, 'http')) {
                if (file_exists(public_path('storage/' . $edukasi->img))) {
                    unlink(public_path('storage/' . $edukasi->img));
                }
            }
            $image = $request->file('img');
            $imageName = 'edukasi_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage'), $imageName);
            $imagePath = $imageName;
        } 
        elseif ($request->filled('img_url')) {
            // Bersihin asset lama di lokal kalau ganti haluan
            if ($edukasi->img && !str_starts_with($edukasi->img, 'http')) {
                if (file_exists(public_path('storage/' . $edukasi->img))) {
                    unlink(public_path('storage/' . $edukasi->img));
                }
            }

            // DETEKSI ENGINE SAAT UPDATE: Ubah Base64 jadi file fisik lokal
            if (str_starts_with($request->img_url, 'data:image')) {
                $type = explode('/', explode(';', $request->img_url)[0])[1];
                $imageName = 'edukasi_b64_' . time() . '.' . $type;
                $replace = substr($request->img_url, strpos($request->img_url, ',') + 1);
                $imageBinary = base64_decode($replace);
                
                file_put_contents(public_path('storage/' . $imageName), $imageBinary);
                $imagePath = $imageName;
            } else {
                $imagePath = $request->img_url;
            }
        }

        DB::table('edukasi')->where('id', $id)->update([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'konten' => $request->konten,
            'img' => $imagePath,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Artikel edukasi berhasil diperbarui, Bos!');
    }

    public function destroyEdukasi($id)
    {
        $edukasi = DB::table('edukasi')->where('id', $id)->first();
        
        if (!$edukasi) {
            return back()->with('error', 'Data edukasi gagal ditemukan, Bos!');
        }

        if ($edukasi->img && !str_starts_with($edukasi->img, 'http://') && !str_starts_with($edukasi->img, 'https://')) {
            if (file_exists(public_path('storage/' . $edukasi->img))) {
                unlink(public_path('storage/' . $edukasi->img));
            }
        }

        DB::table('edukasi')->where('id', $id)->delete();

        return back()->with('success', 'Artikel edukasi berhasil dihapus dari database.');
    }
    
}