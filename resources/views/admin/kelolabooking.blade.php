<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Booking - Parently Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 font-sans flex m-0 p-0">
    
    @include('admin.navbar')

    <div class="flex-1 p-8">
        <header class="flex justify-between items-center mb-6 bg-white p-4 rounded-xl shadow-xs">
            <div>
                <h1 class="text-xl font-bold text-slate-800 mb-0">📅 Data Booking RS</h1>
                <p class="text-xs text-slate-400 mt-1">Kelola verifikasi pembayaran booking rumah sakit dari orang tua</p>
            </div>
            <a href="/admin/dashboard" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-slate-200 transition no-underline">Kembali</a>
        </header>

        @if(session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-xl mb-4 text-sm font-medium shadow-xs">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-2xl shadow-xs overflow-hidden p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                            <th class="pb-3 pl-2">Ortu</th>
                            <th class="pb-3">Dokter</th>
                            <th class="pb-3">Jadwal</th>
                            <th class="pb-3 text-center">Status</th>
                            <th class="pb-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-50">
                        @forelse($bookings as $b)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 pl-2 font-bold text-slate-800">{{ $b->ortu->name ?? 'Unknown' }}</td>
                            <td class="py-4 text-slate-600">{{ $b->dokter->name ?? 'Unknown' }}</td>
                            <td class="py-4 text-slate-600">{{ \Carbon\Carbon::parse($b->jadwal)->format('d M Y, H:i') }}</td>
                            <td class="py-4 text-center">
                                @if($b->status == 'verified')
                                    <span class="inline-block bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase">Verified</span>
                                @elseif($b->status == 'paid')
                                    <span class="inline-block bg-sky-50 text-sky-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase">Paid</span>
                                @else
                                    <span class="inline-block bg-slate-100 text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase">{{ $b->status }}</span>
                                @endif
                            </td>
                            <td class="py-4 text-center">
                                @if($b->status == 'paid')
                                    <form action="{{ route('admin.bookings.verify', $b->id) }}" method="POST" onsubmit="return confirm('Yakin ingin memverifikasi booking ini?');">
                                        @csrf
                                        <button type="submit" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg font-bold text-xs hover:bg-emerald-700 transition-colors cursor-pointer shadow-xs">
                                            Verifikasi
                                        </button>
                                    </form>
                                @else
                                    <button class="bg-slate-100 text-slate-400 px-3 py-1.5 rounded-lg font-bold text-xs cursor-not-allowed" disabled>
                                        Verifikasi
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400 text-sm">Belum ada data booking masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>