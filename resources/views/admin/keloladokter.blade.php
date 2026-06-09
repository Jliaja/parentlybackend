<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dokter - Parently</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 font-sans flex m-0 p-0">
    
    @include('admin.navbar')

    <div class="flex-1 p-8">
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 bg-white p-4 rounded-xl shadow-xs">
            <div>
                <h1 class="text-xl font-bold text-slate-800 mb-0">💡 Manajemen Data Dokter</h1>
                <p class="text-xs text-slate-400 mt-1">Daftarkan dokter baru atau kelola status aktifasi dokter Parently</p>
            </div>
            
            <form action="/admin/dokter" method="GET" class="flex gap-2 w-full md:w-auto m-0">
                <input type="text" name="search" value="{{ $keyword ?? '' }}" 
                       placeholder="Cari nama dokter atau email..." 
                       class="border border-slate-200 px-3 py-2 rounded-lg text-sm bg-slate-50 focus:bg-white focus:outline-hidden focus:border-blue-500 w-full md:w-64">
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-bold transition cursor-pointer">Cari</button>
                @if($keyword)
                    <a href="/admin/dokter" class="bg-rose-100 text-rose-600 px-3 py-2 rounded-lg text-sm font-semibold flex items-center hover:bg-rose-200 no-underline">Reset</a>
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
                <h3 class="text-sm font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Daftarkan Dokter Baru</h3>
                <form action="/admin/dokter" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Nama Dokter</label>
                        <input type="text" name="name" class="w-full border border-slate-200 px-3 py-2.5 rounded-xl text-sm focus:outline-hidden focus:border-blue-500" value="{{ old('name') }}" required placeholder="Dr. Tia Sp.A">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Email</label>
                        <input type="email" name="email" class="w-full border border-slate-200 px-3 py-2.5 rounded-xl text-sm focus:outline-hidden focus:border-blue-500" value="{{ old('email') }}" required placeholder="dokter@gmail.com">
                        @error('email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Lokasi Praktik (Mitra RS)</label>
                        <select name="mitra_rs_id" class="w-full border border-slate-200 px-3 py-2.5 rounded-xl text-sm focus:outline-hidden focus:border-blue-500 bg-white" required>
                            <option value="">-- Pilih Rumah Sakit --</option>
                            @foreach($listMitra as $rs)
                                <option value="{{ $rs->id }}" {{ old('mitra_rs_id') == $rs->id ? 'selected' : '' }}>{{ $rs->nama_rs }}</option>
                            @endforeach
                        </select>
                        @error('mitra_rs_id') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Password</label>
                        <input type="password" name="password" class="w-full border border-slate-200 px-3 py-2.5 rounded-xl text-sm focus:outline-hidden focus:border-blue-500 @error('password') border-rose-500 @enderror" required placeholder="Minimal 5 Karakter">
                        @error('password') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="w-full border border-slate-200 px-3 py-2.5 rounded-xl text-sm focus:outline-hidden focus:border-blue-500" required placeholder="Ulangi Password Di Atas">
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition-colors shadow-xs cursor-pointer">Simpan Data Dokter</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-xs overflow-hidden p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                                <th class="pb-3" width="40">No</th>
                                <th class="pb-3">Nama</th>
                                <th class="pb-3">Email</th>
                                <th class="pb-3">Tempat Praktik</th> <th class="pb-3 text-center" width="80">Status</th>
                                <th class="pb-3 text-center" width="100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-50">
                            @foreach($dokter as $index => $d)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-4 font-semibold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-4 font-bold text-slate-800">{{ $d->name }}</td>
                                <td class="py-4 text-slate-600">{{ $d->email }}</td>
                                
                                <td class="py-4 text-slate-700 font-medium">
                                    {{ $d->mitraRs->nama_rs ?? 'Belum Di-plot' }}
                                </td>

                                <td class="py-4 text-center">
                                    @if($d->is_active)
                                        <span class="inline-block bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Aktif</span>
                                    @else
                                        <span class="inline-block bg-rose-100 text-rose-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Tidak Aktif</span>
                                    @endif
                                </td>

                                <td class="py-4 text-center">
                                    <form action="{{ route('admin.dokter.toggle', $d->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status aktifasi dokter {{ $d->name }}?');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg font-bold text-xs transition-colors cursor-pointer {{ $d->is_active ? 'bg-rose-100 text-rose-600 hover:bg-rose-200' : 'bg-emerald-100 text-emerald-600 hover:bg-emerald-200' }}">
                                            {{ $d->is_active ? 'Pecat' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>