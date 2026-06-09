<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Ortu - Parently</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 font-sans flex min-h-screen">
    @include('admin.navbar')

    <!-- MAIN CONTENT -->
    <div class="flex-1 p-8">
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 bg-white p-4 rounded-xl shadow-xs">
            <div>
                <h1 class="text-xl font-bold text-slate-800">👶 Data Akun Orang Tua & Jumlah Anak</h1>
                <p class="text-xs text-slate-400 mt-0.5">Klik tombol rincian anak untuk melihat daftar buah hati mereka secara live.</p>
            </div>
            
            <!-- FORM INPUT SEARCH GACOR -->
            <form action="/admin/orang-tua" method="GET" class="flex gap-2 w-full md:w-auto m-0">
                <input type="text" name="search" value="{{ $keyword ?? '' }}" 
                       placeholder="Cari nama ortu atau email..." 
                       class="border px-3 py-2 rounded-lg text-sm bg-slate-50 focus:bg-white focus:outline-blue-500 w-full md:w-64">
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-bold transition cursor-pointer">Cari</button>
                @if($keyword)
                    <a href="/admin/orang-tua" class="bg-rose-100 text-rose-600 px-3 py-2 rounded-lg text-sm font-semibold flex items-center hover:bg-rose-200">Reset</a>
                @endif
            </form>
        </header>

        <!-- Read Data Ortu Sekaligus Data Anak Bawaan Eloquent Count -->
        <div class="bg-white rounded-2xl shadow-xs overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-800 text-white text-xs uppercase">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Nama Orang Tua</th>
                        <th class="p-4">Email Akun</th>
                        <th class="p-4">Jumlah Anak</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @forelse($ortu as $index => $o)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-semibold">{{ $index + 1 }}</td>
                        <td class="p-4 font-bold text-amber-600">{{ $o->name }}</td>
                        <td class="p-4 font-mono text-xs text-slate-600">{{ $o->email }}</td>
                        <td class="p-4">
                            <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full font-bold text-xs">
                                {{ $o->anak_count }} Anak
                            </span>
                        </td>
                        <td class="p-4">
                            <!-- BUTTON PEMICU MODAL POPUP JAVASCRIPT -->
                            <button type="button" 
                                    onclick="bukaModalAnak('{{ $o->name }}', '{{ json_encode($o->anak) }}')"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg font-bold text-xs transition cursor-pointer shadow-xs">
                                🔍 Rincian Anak
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-400">Data orang tua tidak ditemukan, Bos!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===================================================
         COMPONENTS MODAL POPUP (AWALNYA INVISIBLE)
         =================================================== -->
    <div id="modalAnak" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden z-50 animate-fade-in">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden transform scale-95 transition-all duration-200">
            <!-- Header Modal -->
            <div class="bg-slate-800 p-4 text-white flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-base">👶 Daftar Anak Kandung</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Orang Tua: <span id="modalNamaOrtu" class="text-amber-400 font-bold"></span></p>
                </div>
                <button onclick="tutupModalAnak()" class="text-slate-400 hover:text-white text-xl font-bold p-1 cursor-pointer">&times;</button>
            </div>
            
            <!-- Isi List Anak (Di-inject lewat Javascript) -->
            <div class="p-5 max-h-96 overflow-y-auto">
                <div id="listAnakContainer" class="space-y-3">
                    <!-- Template List Item Muncul di Sini -->
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="bg-slate-50 p-3 border-t flex justify-end">
                <button onclick="tutupModalAnak()" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-bold cursor-pointer">Tutup Monitor</button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT ENGINE UNTUK MENGURUS MODAL POPUP -->
    <script>
        function bukaModalAnak(namaOrtu, dataAnakJson) {
            const modal = document.getElementById('modalAnak');
            const namaOrtuPlaceholder = document.getElementById('modalNamaOrtu');
            const container = document.getElementById('listAnakContainer');
            
            // Set nama orang tua di judul modal
            namaOrtuPlaceholder.innerText = namaOrtu;
            container.innerHTML = ''; // Reset penampung list lama

            const anakList = JSON.parse(dataAnakJson);

            if(anakList.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-6 text-slate-400 text-sm font-medium">
                        ⚠️ Orang tua ini belum mendaftarkan anak mereka di aplikasi Flutter, Bos!
                    </div>`;
            } else {
                anakList.forEach((anak, idx) => {
                    const jkBadge = anak.jenis_kelamin === 'L' 
                        ? '<span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-md text-[10px] font-bold">👦 Laki-Laki</span>' 
                        : '<span class="bg-pink-100 text-pink-700 px-2 py-0.5 rounded-md text-[10px] font-bold">👧 Perempuan</span>';

                    container.innerHTML += `
                        <div class="bg-slate-50 border border-slate-200 p-3.5 rounded-xl flex justify-between items-center hover:bg-slate-100/70 transition">
                            <div>
                                <div class="font-bold text-slate-800 text-sm">${idx + 1}. ${anak.nama_anak}</div>
                                <div class="text-xs text-slate-400 mt-1 flex items-center gap-2">
                                    📅 Tanggal Lahir: <span class="font-semibold text-slate-600">${anak.tanggal_lahir}</span>
                                </div>
                            </div>
                            <div>${jkBadge}</div>
                        </div>`;
                });
            }

            // Munculkan Modal dengan menghapus class hidden
            modal.classList.remove('hidden');
        }

        function tutupModalAnak() {
            document.getElementById('modalAnak').classWithCount = document.getElementById('modalAnak').classList.add('hidden');
        }
    </script>
</body>
</html>