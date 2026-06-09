<!-- SIDEBAR SAKRAL ADMIN BY CUKI -->
<div class="w-64 bg-slate-900 text-slate-300 min-h-screen p-5 flex flex-col justify-between border-r border-slate-800 shadow-xl shrink-0">
    <div>
        <!-- LOGO BRANDING -->
        <div class="flex items-center space-x-3 px-2 mb-8 border-b border-slate-800 pb-5">
            <div class="bg-blue-600 p-2 rounded-xl text-white shadow-md shadow-blue-500/20">
                ✨
            </div>
            <span class="text-xl font-black text-white tracking-wider">Parently<span class="text-blue-500">.</span></span>
        </div>
        
        <!-- NAVIGASI UTAMA (VERTIKAL SINKRON RUTE) -->
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-3 mb-3">Menu Utama</p>
        <nav class="space-y-1.5">
            <a href="/admin/dashboard" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition duration-200 {{ Request::is('admin/dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/10' : 'hover:bg-slate-800/60 hover:text-white' }}">
                <span class="text-base">📊</span>
                <span>Overview</span>
            </a>
            
            <a href="/admin/dokter" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition duration-200 {{ Request::is('admin/dokter*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/10' : 'hover:bg-slate-800/60 hover:text-white' }}">
                <span class="text-base">🩺</span>
                <span>Kelola Dokter</span>
            </a>
            
            <a href="/admin/orang-tua" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition duration-200 {{ Request::is('admin/orang-tua*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/10' : 'hover:bg-slate-800/60 hover:text-white' }}">
                <span class="text-base">👶</span>
                <span>Kelola Ortu</span>
            </a>
            
            <a href="/admin/mitra-rs" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition duration-200 {{ Request::is('admin/mitra-rs*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/10' : 'hover:bg-slate-800/60 hover:text-white' }}">
                <span class="text-base">🏥</span>
                <span>Kelola Mitra RS</span>
            </a>
            <a href="/admin/kelolaedukasi" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition duration-200 {{ Request::is('admin/kelolaedukasi*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/10' : 'hover:bg-slate-800/60 hover:text-white' }}">
                <span class="text-base">📚</span>
                <span>Kelola Edukasi</span>
            </a>
            <a href="/admin/bookings" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-semibold transition duration-200 {{ Request::is('admin/bookings*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/10' : 'hover:bg-slate-800/60 hover:text-white' }}">
                <span class="text-base">📅</span>
                <span>Kelola Booking</span>
            </a>
        </nav>
    </div>

    <!-- FOOTER PROFILE & LOGOUT -->
    <div class="border-t border-slate-800 pt-4 mt-auto">
        <div class="flex items-center justify-between bg-slate-800/40 p-3 rounded-xl border border-slate-800/60 mb-3">
            <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-xs uppercase border border-blue-500/30">
                    AU
                </div>
                <div class="flex flex-col">
                    <span class="text-xs font-bold text-white leading-none mb-1">Admin Utama</span>
                    
                </div>
            </div>
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        </div>

        <form action="/logout" method="POST" class="block w-full m-0">
            @csrf
            <button type="submit" 
                    class="w-full bg-rose-600/10 hover:bg-rose-600 text-rose-500 hover:text-white py-2.5 px-4 rounded-xl font-bold text-xs transition duration-200 flex items-center justify-center space-x-2 cursor-pointer border border-rose-500/20 hover:border-transparent">
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>