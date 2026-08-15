<?php 
namespace App\Http\Controllers; 

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 

class AuthController extends Controller 
{
    // SATU FUNGSI PINTAR UNTUK SEMUA LOGIN
    public function prosesLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // 1. Sistem mencoba login sebagai ADMIN terlebih dahulu
        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect('/dashboardAdmin');
        }

        // 2. Jika gagal, sistem mencoba login sebagai KARYAWAN
        if (Auth::guard('karyawan')->attempt($credentials)) {
            return redirect('/dashboard');
        }

        // 3. Jika kedua-duanya gagal (Email/Password salah)
        return redirect('/')->with(['warning' => 'Login Gagal! Email atau Password Anda tidak terdaftar.']);
    }

    public function LogoutKaryawan()
    {
        if(Auth::guard('karyawan')->check()){
            Auth::guard('karyawan')->logout();
            return redirect('/')->with(['sukses' => 'Anda berhasil logout.']);
        }
    }

    public function LogoutAdmin()
    {
        if(Auth::guard('admin')->check()){
            Auth::guard('admin')->logout();
            return redirect('/')->with(['sukses' => 'Anda berhasil logout dari Portal Admin.']);
        }
    }
}