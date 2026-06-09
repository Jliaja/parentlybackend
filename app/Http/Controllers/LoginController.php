<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:1',
    ]);

    $user = User::where('email', $request->email)->first();

    // Validasi ketat: Harus admin
    if ($user && $user->role === 'admin' && Hash::check($request->password, $user->password)) {
        
        // FIX DISINI: Paksa pake guard 'web' biar Session & Cookie-nya nempel di browser!
        Auth::guard('web')->login($user, true); 
        
        // Disaranin tetep di-regenerate biar session ID baru dan aman, tapi di bawah guard
        $request->session()->regenerate(); 

        return redirect()->route('admin.dashboard')->with('success', 'Selamat datang Admin Parently!');
    }

    return back()->with('error', 'Akses ditolak! Lu bukan admin atau password salah.')->withInput();
}

    // INI DIA LOGOUT BUAT ADMIN NYA BOS!
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        
        $request->session()->invalidate(); // Hancurkan session lama
        $request->session()->regenerateToken(); // Reset token CSRF biar aman dari hacker

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}