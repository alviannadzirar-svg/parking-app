<?php

namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
use App\Models\LogAktivitas; // Pastikan Model ini di-import 
 
class AuthController extends Controller 
{ 
    public function showLogin() 
    { 
        return view('auth.login'); 
    } 
 
    public function login(Request $request) 
    { 
        // 1. Validasi Input 
        $credentials = $request->validate([ 
            'username' => 'required', 
            'password' => 'required', 
        ]); 
 
        // 2. Cek Credential (Laravel otomatis cek hash password) 
        // Karena Model User sudah kita set $table = 'tb_user', Auth::attempt akan cek ke sana. 
        if (Auth::attempt($credentials)) { 
            $request->session()->regenerate(); 
            $user = Auth::user(); 
 
            // Cek Status Aktif (Sesuai Diagram ada status_aktif) 
            if ($user->status_aktif != 1) { 
                Auth::logout(); 
                return back()->withErrors(['username' => 'Akun dinonaktifkan.']); 
            } 
 
            // 3. Catat Log Aktivitas (Sesuai Diagram tb_log_aktivitas) 
            LogAktivitas::create([ 
                'id_user' => $user->id_user, // Primary Key custom 
                'aktivitas' => 'Login ke sistem', 
                'waktu_aktivitas' => now(), 
            ]); 
 
            // 4. Redirect sesuai Role 
            switch ($user->role) { 
                case 'admin': 
                    return redirect()->route('admin.dashboard'); 
                case 'petugas': 
                    return redirect()->route('transaksi.index'); 
                case 'owner': 
                    return redirect()->route('owner.dashboard'); 
                default: 
                    Auth::logout(); 
                    return back()->withErrors(['username' => 'Role tidak dikenali.']); 
            } 
        }
         return back()->withErrors(['username' => 'Username atau password salah.']); 
    } 
 
    public function logout(Request $request) 
    { 
        // Catat Log Logout sebelum session hancur 
        if (Auth::check()) { 
            LogAktivitas::create([ 
                'id_user' => Auth::user()->id_user, 
                'aktivitas' => 'Logout dari sistem', 
                'waktu_aktivitas' => now(), 
            ]); 
        } 
 
        Auth::logout(); 
        $request->session()->invalidate(); 
        $request->session()->regenerateToken(); 
        return redirect('/'); 
    } 
}