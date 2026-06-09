<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Edukasi; // Panggil model real

class EdukasiController extends Controller
{
    // List semua artikel edukasi dari database real
    public function index(Request $request)
    {
        $query = Edukasi::query();

        // Fitur Cari berdasarkan judul secara real SQL
        if ($request->has('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter berdasarkan kategori real SQL
        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $artikel = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'message' => 'Artikel edukasi Parently real database berhasil dimuat!',
            'data' => $artikel
        ], 200);
    }
    // TAMBAHAN: Buat ngambil semua list kategori unik yang ada di database
public function getCategories()
{
    // Mengambil nama kategori unik, mengabaikan yang kosong, lalu diubah jadi array
    $kategori = Edukasi::select('kategori')
        ->distinct()
        ->whereNotNull('kategori')
        ->pluck('kategori')
        ->toArray();

    // Selipkan opsi 'Semua' di urutan paling awal biar Flutter punya tombol reset filter
    array_unshift($kategori, 'Semua');

    return response()->json([
        'status' => true,
        'message' => 'List kategori edukasi real database berhasil dimuat!',
        'data' => $kategori
    ], 200);
}
}