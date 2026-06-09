<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Parently</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-md w-96">
        <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Parently Admin Web</h2>
        
        @if(session('error'))
            <div class="bg-rose-100 text-rose-800 p-3 rounded-lg mb-4 text-xs font-semibold text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Email Admin</label>
                <input type="email" name="email" class="w-full border p-2 rounded-lg text-sm" placeholder="admin@gmail.com" required value="{{ old('email') }}">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-semibold mb-1">Password</label>
                <input type="password" name="password" class="w-full border p-2 rounded-lg text-sm" placeholder="••••••••" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded-lg font-bold hover:bg-blue-700 transition">Gass Login</button>
        </form>
    </div>
</body>
</html>