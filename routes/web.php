<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// RUTE GERBANG LOGIN TERPADU (SSO)
// ==========================================
Route::middleware(['guest:karyawan', 'guest:admin'])->group(function () {
    
    // Halaman Utama Login
    Route::get('/', function () {
        return view('auth.login'); 
    })->name('login');

    // Proses Pengecekan Login (Mendeteksi Admin / Karyawan)
    Route::post('/prosesLogin', [AuthController::class, 'prosesLogin']);
    
    // Redirect /portal ke halaman login utama agar tidak ada halaman ganda
    Route::get('/portal', function () {
        return redirect('/');
    });
    
});


// ==========================================
// RUTE KARYAWAN (Hanya diakses jika login sebagai Karyawan)
// ==========================================
Route::middleware(['auth:karyawan'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('karyawan.dashboard');
    Route::get('/absen/dokumentasi', [AbsensiController::class, 'formDokumentasi']);
    Route::post('/absen/save-dokumentasi', [AbsensiController::class, 'saveDokumentasi']);

    // Halaman Calendar Karyawan
    Route::get('/calendar', [DashboardController::class, 'calendar'])->name('karyawan.calendar');

    Route::get('/LogoutKaryawan', [AuthController::class, 'LogoutKaryawan']);

    // Absensi karyawan
    Route::get('/absen/absensi', [AbsensiController::class, 'AbsensiKaryawan']);
    Route::post('/absen/saveAbsen', [AbsensiController::class, 'saveAbsen']);

    // Edit Profile Karyawan
    Route::get('/editProfile', [AbsensiController::class, 'editProfil'])->name('editProfile');
    Route::post('/absen/{NIP}/updateProfil', [AbsensiController::class, 'updateProfil']);
    Route::post('/absen/updateProfil', [AbsensiController::class, 'updateProfil']);

    // Izin Karyawan
    Route::get('/absen/izin', [AbsensiController::class, 'izin']);
    Route::get('/absen/formizin', [AbsensiController::class, 'formIzin']);
    Route::post('/absen/saveIzin', [AbsensiController::class, 'saveIzin']);
});


// ==========================================
// RUTE ADMIN (Hanya diakses jika login sebagai Admin)
// ==========================================
Route::middleware(['auth:admin'])->group(function () {

    Route::get('/dashboardAdmin', [AdminController::class, 'dashboard']);
    Route::get('/monitoring/eform', [AdminController::class, 'monitoringEform']);

    Route::get('/dataKaryawan', [AdminController::class, 'dataKaryawan']);
    Route::post('/getNamaKaryawan', [AdminController::class, 'getNameKaryawan']);

    Route::get('/portal/logoutAdmin', [AdminController::class, 'logoutAdmin']);

    Route::post('/addKaryawan', [AdminController::class, 'addKaryawan']);
    Route::post('/editKaryawan/{NIP}', [AdminController::class, 'editKaryawan']);
    Route::post('/deleteKaryawan/{NIP}', [AdminController::class, 'deleteKaryawan']);

    // Monitoring Absen
    Route::get('/monitoring/absen', [AdminController::class, 'monitoringAbsen']);
    // Route::post('/getMonitoring/absen', [AdminController::class, 'getMonitoring']); // Sudah dimatikan karena pakai GET

    Route::get('/monitoring/perizinan', [AdminController::class, 'monitoringPerizinan']);
    Route::post('/perizinanKaryawan/{id}', [AdminController::class, 'perizinanKaryawan']);

    // =========================================================================
    // FITUR LAPORAN ABSENSI
    // =========================================================================
    
    // Ubah rute ini agar URL /laporan/absensi bisa digunakan
    Route::get('/laporan/absensi', [AdminController::class, 'laporanAbsensi']);
    
    // Rute untuk fungsi tombol cetak PDF/Excel
    Route::post('/portal/cetak/laporan', [AdminController::class, 'cetakLaporan'])->name('cetak.laporan');
    Route::post('/portal/cetak/rekapan', [AdminController::class, 'cetakRekapan'])->name('cetak.rekapan');
});