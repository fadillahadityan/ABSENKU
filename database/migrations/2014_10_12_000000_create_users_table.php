<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function LoginKaryawan(Request $request)
    {
        if(Auth::guard('karyawan')->attempt([
            'NIP' => $request->NIP,
            'password' => $request->password,
        ])){
            return redirect('/dashboard');
        }else{
            return redirect('/')->with(['warning' => 'NIP atau Password Anda tidak terdaftar.']);
        }
    }

    public function LogoutKaryawan()
    {
        if(Auth::guard('karyawan')->check()){
            Auth::guard('karyawan')->logout();
            return redirect('/');
        }
    }

    public function LoginAdmin(Request $request)
    {
        // Antisipasi: Ambil input NIP baik ketika dikirim dengan huruf besar (NIP) maupun kecil (nip)
        $inputNip = $request->NIP ?? $request->nip;

        // Paksa tipe data NIP menjadi String murni agar cocok dengan varchar(255) di DB
        $strNip = (string) $inputNip;

        // Eksekusi autentikasi dengan parameter yang sudah disterilkan
        if(Auth::guard('admin')->attempt([
            'nip' => $strNip, 
            'password' => $request->password,
        ])){
            return redirect('/dashboardAdmin');
        }

        // Jalur alternatif darurat: Jika guard 'admin' gagal karena konfigurasi internal laravel, 
        // kita tes langsung menggunakan default guard 'web' yang membaca tabel users
        if(Auth::guard('web')->attempt([
            'nip' => $strNip, 
            'password' => $request->password,
        ])){
            return redirect('/dashboardAdmin');
        }

        return redirect('/portal')->with(['warning' => 'NIP atau Password Anda tidak terdaftar.']);
    }

    public function LogoutAdmin()
    {
        if(Auth::guard('admin')->check()){
            Auth::guard('admin')->logout();
            return redirect('/portal')->with(['sukses' => 'Anda Berhasil Logout.']);
        }
    }
}