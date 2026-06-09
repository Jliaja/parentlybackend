<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Parently</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-100 font-sans flex m-0 p-0">
    
    @include('admin.navbar')

    <div class="flex-1 p-8">
        
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8 bg-white p-5 rounded-2xl shadow-xs border border-slate-200/60">
            <div>
                <h1 class="text-xl font-bold text-slate-800 tracking-tight flex items-center gap-2">📊 Dashboard Overview</h1>
                <p class="text-xs text-slate-400 mt-1">Pantau performa ekosistem aplikasi Parently, kelola invoice, dan data mitra secara live.</p>
            </div>
            <span class="bg-blue-50 text-blue-700 px-4 py-2 rounded-xl text-xs font-bold border border-blue-100 flex items-center gap-1.5 animate-pulse">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                Selamat Datang, Admin Utama
            </span>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200/60 hover:shadow-sm transition-all group">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Dokter Aktif</h3>
                        <p class="text-3xl font-extrabold text-slate-800 mt-2 tracking-tight">{{ $totalDokter }}</p>
                    </div>
                    <span class="bg-blue-50 text-blue-600 p-2.5 rounded-xl text-lg group-hover:scale-110 transition-transform">🩺</span>
                </div>
                <a href="/admin/dokter" class="text-[11px] text-blue-600 font-bold mt-4 block hover:text-blue-700 no-underline">Kelola Dokter ➜</a>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200/60 hover:shadow-sm transition-all group">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Orang Tua Terdaftar</h3>
                        <p class="text-3xl font-extrabold text-slate-800 mt-2 tracking-tight">{{ $totalOrtu }}</p>
                    </div>
                    <span class="bg-amber-50 text-amber-600 p-2.5 rounded-xl text-lg group-hover:scale-110 transition-transform">👪</span>
                </div>
                <a href="/admin/orang-tua" class="text-[11px] text-amber-600 font-bold mt-4 block hover:text-amber-700 no-underline">Data Orang Tua ➜</a>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200/60 hover:shadow-sm transition-all group">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Total Anak / Bayi</h3>
                        <p class="text-3xl font-extrabold text-slate-800 mt-2 tracking-tight">{{ $totalAnak }}</p>
                    </div>
                    <span class="bg-emerald-50 text-emerald-600 p-2.5 rounded-xl text-lg group-hover:scale-110 transition-transform">👶</span>
                </div>
                <span class="text-[10px] text-slate-400 mt-4 block font-medium">Terdata Otomatis dari Mobile</span>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200/60 hover:shadow-sm transition-all group">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-slate-400 font-bold uppercase text-[10px] tracking-wider">Bayar Pending</h3>
                        <p class="text-3xl font-extrabold text-rose-600 mt-2 tracking-tight">{{ $pembayaranPending }}</p>
                    </div>
                    <span class="bg-rose-50 text-rose-600 p-2.5 rounded-xl text-lg group-hover:scale-110 transition-transform">💳</span>
                </div>
                <a href="/admin/payment-monitor" class="text-[11px] text-rose-600 font-bold mt-4 block hover:text-rose-700 no-underline">Payment Gateway ➜</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-xs border border-slate-200/60">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-slate-800 font-bold text-sm tracking-tight flex items-center gap-2">📈 Statistik Pertumbuhan Ekosistem</h3>
                    <span class="text-[10px] bg-slate-100 text-slate-500 font-bold px-2 py-1 rounded-md">Realtime Data</span>
                </div>
                
                <div class="w-full relative h-[300px] flex items-center justify-center">
                    <canvas id="parentlyChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200/60 flex flex-col justify-between">
                <div>
                    <h3 class="text-slate-800 font-bold text-sm tracking-tight mb-4 flex items-center gap-2">⚡ Konsol Operasional</h3>
                    <hr class="border-slate-100 mb-4">
                    <p class="text-xs text-slate-400 mb-4 font-medium">Jalan pintas instruksi cepat untuk mengoperasikan data server utama:</p>
                    
                    <div class="space-y-3">
                        <a href="/admin/kelolaedukasi" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100 hover:bg-blue-50/50 hover:border-blue-200 transition-all group no-underline text-slate-700">
                            <span class="bg-white p-1.5 rounded-lg text-sm shadow-2xs group-hover:bg-blue-50">📚</span>
                            <div class="flex-1">
                                <h4 class="text-xs font-bold text-slate-800 mb-0.5">Tulis Artikel Edukasi</h4>
                                
                            </div>
                        </a>

                        <a href="/admin/mitra-rs" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100 hover:bg-emerald-50/50 hover:border-emerald-200 transition-all group no-underline text-slate-700">
                            <span class="bg-white p-1.5 rounded-lg text-sm shadow-2xs group-hover:bg-emerald-50">🏥</span>
                            <div class="flex-1">
                                <h4 class="text-xs font-bold text-slate-800 mb-0.5">Kelola Kemitraan B2B</h4>
                                
                            </div>
                        </a>

                        <a href="/admin/payment-monitor" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100 hover:bg-rose-50/50 hover:border-rose-200 transition-all group no-underline text-slate-700">
                            <span class="bg-white p-1.5 rounded-lg text-sm shadow-2xs group-hover:bg-rose-50">⚙️</span>
                            <div class="flex-1">
                                <h4 class="text-xs font-bold text-slate-800 mb-0.5">Approve Invoice Pending</h4>
                                
                            </div>
                        </a>
                    </div>
                </div>

                <div class="bg-blue-50/70 border border-blue-100 rounded-xl p-3 text-center mt-4 lg:mt-0">
                    <span class="text-[10px] text-blue-800 font-extrabold tracking-wider uppercase block mb-0.5">ADMINISTRATOR</span>
                </div>
            </div>

        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Ambil data real variable php dari controller
            const totalDokter = {{ $totalDokter }};
            const totalOrtu = {{ $totalOrtu }};
            const totalAnak = {{ $totalAnak }};
            const pembayaranPending = {{ $pembayaranPending }};

            // Inisialisasi Canvas Chart.js
            const ctx = document.getElementById('parentlyChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar', // Tipe Bar Chart biar keliatan gagah mi
                data: {
                    labels: ['Dokter Aktif', 'Orang Tua', 'Total Anak / Bayi', 'Invoice Pending'],
                    datasets: [{
                        label: 'Jumlah Terdata',
                        data: [totalDokter, totalOrtu, totalAnak, pembayaranPending],
                        backgroundColor: [
                            'rgba(37, 99, 235, 0.85)',  // Blue-600
                            'rgba(217, 119, 6, 0.85)',   // Amber-600
                            'rgba(5, 150, 105, 0.85)',  // Emerald-600
                            'rgba(225, 29, 72, 0.85)'    // Rose-600
                        ],
                        borderColor: [
                            '#2563eb',
                            '#d97706',
                            '#059669',
                            '#e11d68'
                        ],
                        borderWidth: 1.5,
                        borderRadius: 8, // Bikin ujung batangnya membulat estetik
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false // Sembunyikan label legend kotak atas biar clean
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(241, 245, 249, 1)' // Warna border grid line abu samar
                            },
                            ticks: {
                                font: {
                                    family: 'sans-serif',
                                    size: 11
                                },
                                color: '#94a3b8'
                            }
                        },
                        x: {
                            grid: {
                                display: false // Matikan garis grid vertikal biar gak pusing ngebacanya
                            },
                            ticks: {
                                font: {
                                    family: 'sans-serif',
                                    size: 11,
                                    weight: 'bold'
                                },
                                color: '#475569'
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>