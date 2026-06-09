<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Edukasi - Admin Parently</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 font-sans flex m-0 p-0">

    @include('admin.navbar')

    <div class="flex-1 p-8">
        
        <header class="flex justify-between items-center mb-8 bg-white p-4 rounded-xl shadow-xs">
            <div>
                <h1 class="text-xl font-bold text-slate-800">📚 Kelola Artikel Edukasi</h1>
                <p class="text-xs text-slate-400 mt-1">Tambah, edit, dan atur artikel edukasi dengan opsi gambar lokal atau link internet</p>
            </div>
            <a href="/admin/dashboard" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-300 transition-colors no-underline">
                Kembali ke Dashboard
            </a>
        </header>

        @if(session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-xl mb-6 shadow-xs text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-100 border-l-4 border-rose-500 text-rose-800 p-4 rounded-xl mb-6 shadow-xs text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="bg-white p-6 rounded-2xl shadow-xs h-fit">
                <h3 class="text-slate-800 font-bold text-base mb-4 flex items-center gap-2">✍️ Tulis Artikel Baru</h3>
                <hr class="border-slate-100 mb-4">
                
                <form action="{{ route('admin.edukasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Judul Artikel</label>
                        <input type="text" name="judul" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-hidden focus:border-blue-500" placeholder="Contoh: Tips Mengatasi Anak Tantrum" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                        <select name="kategori" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:outline-hidden focus:border-blue-500" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="Nutrisi">Nutrisi</option>
                            <option value="Psikologi">Psikologi</option>
                            <option value="Kesehatan">Kesehatan</option>
                            <option value="Tips">Tips</option>
                        </select>
                    </div>

                    <div class="border border-slate-200 p-4 rounded-xl bg-slate-50/70 space-y-3 @error('img') border-rose-500 @enderror @error('img_url') border-rose-500 @enderror">
    <label class="block text-xs font-bold text-blue-900 uppercase tracking-wider">🖼️ Opsi Cover Gambar</label>
    
    <div>
        <span class="text-[10px] text-slate-500 block mb-1 font-medium">Opsi A: Upload File Lokal</span>
        <input type="file" name="img" class="w-full text-xs text-slate-500 border border-slate-200 p-1.5 rounded-lg bg-white" accept="image/*">
        @error('img') <p class="text-rose-500 text-[11px] mt-1 font-semibold">{{ $message }}</p> @enderror
    </div>

    <div class="text-center text-[10px] text-slate-400 font-bold uppercase tracking-widest">— ATAU —</div>

    <div>
        <span class="text-[10px] text-slate-500 block mb-1 font-medium">Opsi B: Ambil URL Gambar Internet</span>
        <input type="url" name="img_url" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs bg-white focus:outline-hidden focus:border-blue-500" placeholder="https://images.unsplash.com/...">
        @error('img_url') <p class="text-rose-500 text-[11px] mt-1 font-semibold">{{ $message }}</p> @enderror
    </div>
</div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Isi Konten Edukasi</label>
                        <textarea name="konten" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-hidden focus:border-blue-500" rows="6" placeholder="Tulis edukasi lengkap di sini..." required></textarea>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2.5 rounded-xl text-sm hover:bg-blue-700 transition-colors shadow-xs cursor-pointer">
                        🚀 Terbitkan Artikel
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-xs">
                
                <form action="{{ route('admin.edukasi.list') }}" method="GET" class="mb-4">
                    <div class="flex gap-2">
                        <input type="text" name="search" class="flex-1 px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-hidden focus:border-blue-500" placeholder="Cari judul atau kategori artikel..." value="{{ $keyword ?? '' }}">
                        <button class="bg-slate-800 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-slate-900 transition-colors cursor-pointer" type="submit">Cari</button>
                        @if($keyword)
                            <a href="{{ route('admin.edukasi.list') }}" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-200 flex items-center no-underline">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                                <th class="pb-3 text-center" width="40">No</th>
                                <th class="pb-3" width="70">Cover</th>
                                <th class="pb-3">Detail Artikel</th>
                                <th class="pb-3 text-center" width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 text-sm">
                            @forelse($edukasi as $index => $item)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-4 text-center text-slate-400 font-medium">{{ $index + 1 }}</td>
                                    <td class="py-4">
                                        @if($item->img)
                                            @if(str_contains($item->img, 'http://') || str_contains($item->img, 'https://'))
                                                <img src="{{ $item->img }}" class="rounded-xl object-cover w-[50px] h-[50px] border border-slate-100 shadow-2xs">
                                            @else
                                                <img src="{{ asset('storage/' . $item->img) }}" class="rounded-xl object-cover w-[50px] h-[50px] border border-slate-100 shadow-2xs">
                                            @endif
                                        @else
                                            <div class="bg-slate-100 rounded-xl w-[50px] h-[50px] flex items-center justify-center text-[9px] text-slate-400 font-bold uppercase text-center p-1">No Img</div>
                                        @endif
                                    </td>
                                    <td class="py-4 pr-4">
                                        <span class="inline-block bg-blue-50 text-blue-700 text-[10px] font-bold px-2.5 py-0.5 rounded-md mb-1">{{ $item->kategori }}</span>
                                        <h4 class="font-bold text-slate-800 text-sm mb-0.5">{{ $item->judul }}</h4>
                                        <p class="text-xs text-slate-400 line-clamp-1 m-0 max-w-md">{{ $item->konten }}</p>
                                    </td>
                                    <td class="py-4 text-center flex justify-center items-center gap-2 mt-1">
                                        <button type="button" 
                                            onclick="openEditEdukasiModal({{ json_encode($item) }})" 
                                            class="text-amber-600 bg-amber-50 hover:bg-amber-100 px-2.5 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                                            Edit
                                        </button>
                                        
                                        <form action="{{ route('admin.edukasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus artikel ini dari sistem Parently, Bos?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 bg-rose-50 hover:bg-rose-100 px-2.5 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-slate-400 text-xs font-medium">Belum ada artikel edukasi yang ditulis. Yuk ketik satu!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="editEdukasiModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center hidden z-50">
        <div class="bg-white w-full max-w-lg p-6 rounded-2xl shadow-xl space-y-4 m-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="text-slate-800 font-bold text-base">📝 Edit Artikel Edukasi</h3>
                <button type="button" onclick="closeEditEdukasiModal()" class="text-slate-400 hover:text-slate-600 font-bold text-xl cursor-pointer">&times;</button>
            </div>

            <form id="editEdukasiForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Judul Artikel</label>
                    <input type="text" id="edit_judul" name="judul" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-hidden focus:border-blue-500" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                    <select id="edit_kategori" name="kategori" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-hidden focus:border-blue-500" required>
                        <option value="Nutrisi">Nutrisi</option>
                        <option value="Psikologi">Psikologi</option>
                        <option value="Kesehatan">Kesehatan</option>
                        <option value="Tips">Tips</option>
                    </select>
                </div>

                <div class="border border-slate-200 p-3 rounded-xl bg-slate-50 space-y-3">
                    <label class="block text-xs font-bold text-amber-800 uppercase tracking-wider">🔄 Ganti Cover Gambar</label>
                    <div>
                        <span class="text-[10px] text-slate-500 block mb-1">Opsi A: Ganti via Upload File Lokal</span>
                        <input type="file" name="img" class="w-full text-xs text-slate-500 border border-slate-200 p-1.5 rounded-lg bg-white" accept="image/*">
                    </div>
                    <div class="text-center text-[9px] text-slate-400 font-bold uppercase">— ATAU —</div>
                    <div>
                        <span class="text-[10px] text-slate-500 block mb-1">Opsi B: Ganti via URL Internet</span>
                        <input type="url" id="edit_img_url" name="img_url" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:outline-hidden focus:border-blue-500" placeholder="https://images.unsplash.com/photo-xxx...">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Isi Konten Edukasi</label>
                    <textarea id="edit_konten" name="konten" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-hidden focus:border-blue-500" rows="5" required></textarea>
                </div>

                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeEditEdukasiModal()" class="flex-1 bg-slate-100 text-slate-600 font-semibold py-2 rounded-xl text-sm hover:bg-slate-200 transition-colors cursor-pointer">Batal</button>
                    <button type="submit" class="flex-1 bg-amber-600 text-white font-semibold py-2 rounded-xl text-sm hover:bg-amber-700 transition-colors shadow-xs cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditEdukasiModal(item) {
            // 1. Set URL Action PUT dinamis ke routing update edukasi
            document.getElementById('editEdukasiForm').action = '/admin/kelolaedukasi/' + item.id;
            
            // 2. Isi text form field modal dari baris tabel terkait
            document.getElementById('edit_judul').value = item.judul;
            document.getElementById('edit_kategori').value = item.kategori;
            document.getElementById('edit_konten').value = item.konten;
            
            // 3. Cek cerdas: kalau data gambarnya string URL internet, inject langsung ke field URL biar keliatan link lamanya
            if(item.img && (item.img.includes('http://') || item.img.includes('https://'))) {
                document.getElementById('edit_img_url').value = item.img;
            } else {
                document.getElementById('edit_img_url').value = '';
            }

            // 4. Buka modal popup (hilangkan class hidden)
            document.getElementById('editEdukasiModal').classList.remove('hidden');
        }

        function closeEditEdukasiModal() {
            document.getElementById('editEdukasiModal').classList.add('hidden');
        }
    </script>
</body>
</html>