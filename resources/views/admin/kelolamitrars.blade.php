<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mitra RS - Parently</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 font-sans flex m-0 p-0">
    
    @include('admin.navbar')

    <div class="flex-1 p-8">
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 bg-white p-4 rounded-xl shadow-xs">
            <div>
                <h1 class="text-xl font-bold text-slate-800 mb-0">🏥 Manajemen Data Rumah Sakit Mitra B2B</h1>
                <p class="text-xs text-slate-400 mt-1">Kelola data rumah sakit rekanan resmi yang terintegrasi dengan kode referral Parently</p>
            </div>
            
            <form action="/admin/mitra-rs" method="GET" class="flex gap-2 w-full md:w-auto m-0">
                <input type="text" name="search" value="{{ $keyword ?? '' }}" 
                       placeholder="Cari nama RS atau kode..." 
                       class="border border-slate-200 px-3 py-2 rounded-lg text-sm bg-slate-50 focus:bg-white focus:outline-hidden focus:border-blue-500 w-full md:w-64">
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-bold transition cursor-pointer">Cari</button>
                @if($keyword)
                    <a href="/admin/mitra-rs" class="bg-rose-100 text-rose-600 px-3 py-2 rounded-lg text-sm font-semibold flex items-center hover:bg-rose-200 no-underline">Reset</a>
                @endif
            </form>
        </header>

        @if(session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-xl mb-4 text-sm font-medium shadow-xs">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-800 p-4 rounded-xl mb-4 text-sm font-medium shadow-xs">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-xs h-fit">
                <h3 class="text-sm font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Tambah Kemitraan Baru</h3>
                <form action="/admin/mitra-rs" method="POST" class="space-y-4">
                    @csrf 
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Nama Rumah Sakit</label>
                        <input type="text" name="nama_rs" class="w-full border border-slate-200 px-3 py-2.5 rounded-xl text-sm focus:outline-hidden focus:border-blue-500" required placeholder="Contoh: RS Swasta Sentra Medika">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Alamat Lengkap</label>
                        <textarea name="alamat" class="w-full border border-slate-200 px-3 py-2.5 rounded-xl text-sm focus:outline-hidden focus:border-blue-500 h-20 resize-none" required placeholder="Jl. Raya Indramayu No. X..."></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Kode Referral (B2B)</label>
                        <input type="text" name="kode_referral" class="w-full border border-slate-200 px-3 py-2.5 rounded-xl text-sm font-mono focus:outline-hidden focus:border-blue-500 uppercase" required placeholder="Contoh: RS-SM-03">
                        @error('kode_referral') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">No. Kontak / Telp RS</label>
                        <input type="text" name="kontak_rs" class="w-full border border-slate-200 px-3 py-2.5 rounded-xl text-sm focus:outline-hidden focus:border-blue-500" required placeholder="Contoh: 0234-xxxxxx">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition-colors shadow-xs cursor-pointer">Daftarkan Mitra RS</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-xs overflow-hidden p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                                <th class="pb-3" width="50">No</th>
                                <th class="pb-3">Nama RS / Alamat</th>
                                <th class="pb-3" width="130">Kode Referral</th>
                                <th class="pb-3" width="130">Kontak</th>
                                <th class="pb-3 text-center" width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-50">
                            @forelse($mitra as $index => $m)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-4 font-semibold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-4">
                                    <div class="font-bold text-emerald-600">{{ $m->nama_rs }}</div>
                                    <div class="text-slate-400 text-xs mt-0.5">{{ $m->alamat }}</div>
                                </td>
                                <td class="py-4">
                                    <span class="inline-block bg-blue-50 text-blue-700 font-mono font-bold text-xs px-2.5 py-1 rounded-md uppercase">
                                        {{ $m->kode_referral }}
                                    </span>
                                </td>
                                <td class="py-4 text-xs font-semibold text-slate-600">
                                    📞 {{ $m->kontak_rs }}
                                </td>
                                <td class="py-4 text-center flex justify-center items-center gap-2 mt-1">
                                    <button type="button" 
                                            onclick="openEditRsModal({{ json_encode($m) }})"
                                            class="bg-amber-50 text-amber-600 px-2.5 py-1.5 rounded-lg font-bold text-xs hover:bg-amber-100 transition-colors cursor-pointer">
                                        Edit
                                    </button>

                                    <form action="/admin/mitra-rs/{{ $m->id }}" method="POST" onsubmit="return confirm('Yakin mau putus kemitraan dengan RS {{ $m->nama_rs }}, Bos?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-50 text-rose-600 px-2.5 py-1.5 rounded-lg font-bold text-xs hover:bg-rose-100 transition-colors cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400 font-medium">Belum ada Rumah Sakit mitra yang terdaftar live, Bos!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="editRsModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center hidden z-50">
        <div class="bg-white w-full max-w-md p-6 rounded-2xl shadow-xl space-y-4 m-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="text-slate-800 font-bold text-base">🏢 Edit Kemitraan Rumah Sakit</h3>
                <button type="button" onclick="closeEditRsModal()" class="text-slate-400 hover:text-slate-600 font-bold text-xl cursor-pointer">&times;</button>
            </div>

            <form id="editRsForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Nama Rumah Sakit</label>
                    <input type="text" id="edit_nama_rs" name="nama_rs" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-hidden focus:border-blue-500" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Alamat Lengkap</label>
                    <textarea id="edit_alamat" name="alamat" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-hidden focus:border-blue-500 h-20 resize-none" required></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Kode Referral (B2B)</label>
                    <input type="text" id="edit_kode_referral" name="kode_referral" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm font-mono focus:outline-hidden focus:border-blue-500 uppercase" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">No. Kontak / Telp RS</label>
                    <input type="text" id="edit_kontak_rs" name="kontak_rs" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-hidden focus:border-blue-500" required>
                </div>

                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeEditRsModal()" class="flex-1 bg-slate-100 text-slate-600 font-semibold py-2 rounded-xl text-sm hover:bg-slate-200 transition-colors cursor-pointer">Batal</button>
                    <button type="submit" class="flex-1 bg-amber-600 text-white font-semibold py-2 rounded-xl text-sm hover:bg-amber-700 transition-colors shadow-xs cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditRsModal(mitra) {
            // Set URL action target PUT data secara dinamis
            document.getElementById('editRsForm').action = '/admin/mitra-rs/' + mitra.id;
            
            // Isi value modal dengan record asli dari row database
            document.getElementById('edit_nama_rs').value = mitra.nama_rs;
            document.getElementById('edit_alamat').value = mitra.alamat;
            document.getElementById('edit_kode_referral').value = mitra.kode_referral;
            document.getElementById('edit_kontak_rs').value = mitra.kontak_rs;
            
            // Lepas status hidden modal
            document.getElementById('editRsModal').classList.remove('hidden');
        }

        function closeEditRsModal() {
            document.getElementById('editRsModal').classList.add('hidden');
        }
    </script>
</body>
</html>