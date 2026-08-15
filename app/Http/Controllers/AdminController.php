<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\ModelKaryawan;
use App\Models\Absen;
use App\Models\ModelIzin;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard(){
        date_default_timezone_set('Asia/Jakarta');
        
        $date = date("Y-m-d");
        $bulan = date("m");
        $tahun = date("Y");
        
        $pegawai = DB::table('pegawai')->count();
        
        $absenDay = DB::table('absen')
        ->whereDate('tgl_absen', $date)
        ->count();

        $absenMonth = DB::table('absen')
        ->whereMonth('tgl_absen', $bulan)
        ->whereYear('tgl_absen', $tahun)
        ->count();

        $telat = "Terlambat";
        $telatDay = DB::table('absen')
        ->where('status', $telat)
        ->whereDate('tgl_absen', $date)
        ->count();
        
        $telatMonth = DB::table('absen')
        ->where('status', $telat)
        ->whereMonth('tgl_absen', $bulan)
        ->whereYear('tgl_absen', $tahun)
        ->count();

        $ontime = "Tepat Waktu";
        $ontimeDay = DB::table('absen')
        ->where('status', $ontime)
        ->whereDate('tgl_absen', $date)
        ->count();
        
        $ontimeMonth = DB::table('absen')
        ->where('status', $ontime)
        ->whereMonth('tgl_absen', $bulan)
        ->whereYear('tgl_absen', $tahun)
        ->count();

        $izin = "Izin";
        $pegawaiIzin = DB::table('perizinan')
        ->where('status', $izin)
        ->whereDate('tgl_izin', $date)
        ->count();
        
        $pegawaiIzinMonth = DB::table('perizinan')
        ->where('status', $izin)
        ->whereMonth('tgl_izin', $bulan)
        ->whereYear('tgl_izin', $tahun)
        ->count();

        $sakit = "Sakit";
        $pegawaiSakit = DB::table('perizinan')
        ->where('status', $sakit)
        ->whereDate('tgl_izin', $date)
        ->count();
        
        $pegawaiSakitMonth = DB::table('perizinan')
        ->where('status', $sakit)
        ->whereMonth('tgl_izin', $bulan)
        ->whereYear('tgl_izin', $tahun)
        ->count();

        $approval = "Sudah Tervalidasi";
        $approvalPerizinan = DB::table('perizinan')
        ->where('status_approved', $approval)
        ->whereDate('tgl_izin', $date)
        ->count();
        
        $approvalPerizinanMonth = DB::table('perizinan')
        ->where('status_approved', $approval)
        ->whereMonth('tgl_izin', $bulan)
        ->whereYear('tgl_izin', $tahun)
        ->count();

        $belumApproval = DB::table('perizinan')
        ->where(function($query) {
            $query->whereNull('status_approved')
                  ->orWhere('status_approved', 'Belum Tervalidasi');
        })
        ->whereDate('tgl_izin', $date)
        ->count();
        
        $belumApprovalMonth = DB::table('perizinan')
        ->where(function($query) {
            $query->whereNull('status_approved')
                  ->orWhere('status_approved', 'Belum Tervalidasi');
        })
        ->whereMonth('tgl_izin', $bulan)
        ->whereYear('tgl_izin', $tahun)
        ->count();

        $topFastAbsen = DB::table('absen')
        ->select('absen.*', 'nama_lengkap', 'jabatan', 'jam_in','foto_in','foto_out','jam_out')
        ->join('pegawai', 'absen.nip', '=', 'pegawai.NIP')
        ->whereDate('tgl_absen', $date)
        ->orderBy('jam_in')
        ->take(5)
        ->get();

        $cekAbsen = DB::table('absen')
        ->whereDate('tgl_absen', $date)
        ->count();

        return view ('admin.dashboard', compact('pegawai','date','absenDay', 'absenMonth', 'telatDay','telatMonth','ontimeDay','ontimeMonth','pegawaiIzin','pegawaiIzinMonth','pegawaiSakit','pegawaiSakitMonth','approvalPerizinan','approvalPerizinanMonth','belumApproval','belumApprovalMonth','topFastAbsen','cekAbsen'));
    }

    public function dataKaryawan(Request $request){
        $query = DB::table('pegawai')->orderBy('nama_lengkap');
        
        if(!empty($request->nama_karyawan)){
            $query->where('nama_lengkap', 'like', '%' . $request->nama_karyawan . '%');
        }
        
        $dataKaryawan = $query->paginate(5);
        $dataKaryawan->appends($request->all());
        
        return view('admin.dataKaryawan', compact('dataKaryawan'));
    }

    public function addKaryawan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'jabatan' => 'required',
            'no_hp' => 'required|unique:pegawai,no_hp',
            'email' => 'required|email|unique:pegawai,email',
            'password' => 'required',
        ], [
            'no_hp.unique' => 'GAGAL: Nomor HP sudah digunakan oleh peserta lain!',
            'email.unique' => 'GAGAL: Alamat Email sudah terdaftar!',
        ]);

        if ($validator->fails()) {
            return redirect('/dataKaryawan')
                ->withErrors($validator)
                ->withInput();
        }

        // ========================================================
        // MESIN PEMBUAT NIP BERURUTAN OTOMATIS (Prefix: 3174)
        // ========================================================
        $prefix = '3174';
        
        // Cari NIP terakhir di database yang berawalan 3174
        $lastPegawai = DB::table('pegawai')
            ->where('NIP', 'LIKE', $prefix . '%')
            ->orderBy('NIP', 'desc')
            ->first();

        if ($lastPegawai) {
            // Jika ketemu, ambil urutan di belakangnya lalu tambah 1
            $lastUrut = (int) substr($lastPegawai->NIP, strlen($prefix));
            $nextUrut = $lastUrut + 1;
            
            // Format ulang dengan tambahan angka 0 di depan
            $generateNip = $prefix . str_pad($nextUrut, 2, '0', STR_PAD_LEFT);
        } else {
            // Jika belum ada data sama sekali, mulai dari 317401
            $generateNip = $prefix . '01';
        }

        // SELALU MASUKKAN KE TABEL PEGAWAI
        DB::table('pegawai')->insert([
            'NIP' => $generateNip,
            'nama' => $request->input('nama'), 
            'nama_lengkap' => $request->input('nama'),
            'jabatan' => $request->input('jabatan'),
            'no_hp' => $request->input('no_hp'), 
            'email' => $request->input('email'),
            'jenis_kelamin' => $request->input('jenis_kelamin'),
            'alamat' => $request->input('alamat'),
            'password' => bcrypt($request->input('password')), 
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // JIKA DIA ADMIN/MENTOR, BUATKAN JUGA AKUN DI TABEL USERS (DASHBOARD ADMIN)
        if ($request->input('jabatan') == 'Admin/Mentor') {
            DB::table('users')->insert([
                'name' => $request->input('nama'),
                'nip' => $generateNip,
                'email' => $request->input('email'),
                'password' => bcrypt($request->input('password')),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect('/dataKaryawan')->with('success', 'Berhasil! Peserta ditambahkan dengan NIP: ' . $generateNip);
    }

    public function editKaryawan(Request $request, $nip)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'jabatan' => 'required',
            'no_hp' => 'required|unique:pegawai,no_hp,'.$nip.',NIP',
        ], [
            'no_hp.unique' => 'GAGAL UPDATE: Nomor HP tersebut sudah dipakai peserta lain!',
        ]);

        if ($validator->fails()) {
            return redirect('/dataKaryawan')
                ->withErrors($validator)
                ->withInput();
        }

        DB::table('pegawai')->where('NIP', $nip)->update([
            'nama_lengkap' => $request->input('nama'),
            'jabatan' => $request->input('jabatan'),
            'no_hp' => $request->input('no_hp'),
            'jenis_kelamin' => $request->input('jenis_kelamin'),
            'alamat' => $request->input('alamat'),
            'updated_at' => now(),
        ]);

        return redirect('/dataKaryawan')->with('edit', 'Data Peserta Magang berhasil diperbarui');
    }

    public function deleteKaryawan($nip)
    {
        DB::table('pegawai')->where('NIP', $nip)->delete();
        // Optional: Jika dia admin, hapus juga dari tabel users agar tidak bisa login admin lagi
        DB::table('users')->where('nip', $nip)->delete();
        
        return redirect('/dataKaryawan')->with('delete', 'Data Peserta Magang berhasil dihapus');
    }

    public function monitoringAbsen(Request $request)
    {
        $tanggal = $request->input('search', date('Y-m-d'));
        $presensi = DB::table('absen')
            ->select('absen.*', 'pegawai.nama_lengkap', 'pegawai.jabatan', 'pegawai.NIP')
            ->join('pegawai', 'absen.nip', '=', 'pegawai.NIP')
            ->where('tgl_absen', $tanggal) 
            ->orderBy('absen.jam_in', 'desc')
            ->get();
            
        return view('admin.monitoring', compact('presensi', 'tanggal'));
    }

    public function getMonitoring(Request $request)
    {
        if($request->has('search')){
            $presensi = DB::table('absen')
            ->select('absen.*', 'pegawai.nama_lengkap', 'pegawai.jabatan', 'absen.jam_in','absen.foto_in','absen.foto_out','absen.jam_out', 'pegawai.NIP')
            ->join('pegawai', 'absen.nip', '=', 'pegawai.NIP')
            ->where('tgl_absen', 'LIKE', '%' .$request->search. '%')
            ->get();
        }else{
            $presensi = "Silahkan Masukkan Tanggal Absensi yang Anda ingin lihat.";
        }
        return view('admin.getMonitoring', compact('presensi'));
    }

    public function monitoringPerizinan(Request $request){
        $dataKaryawan = ModelIzin::with('pegawai')->orderBy('id', 'desc')->paginate(5);
        $countData = DB::table('perizinan')->count();
        
        return view('admin.monitoringIzin', compact('dataKaryawan', 'countData'));
    }

    public function getNameKaryawan(Request $request)
    {
        if($request->has('nama_karyawan')){
            $dataKaryawan = DB::table('pegawai')
            ->where('nama_lengkap', 'LIKE', '%' .$request->nama_karyawan. '%')
            ->first();
        }else{
            $dataKaryawan = "Tidak Ditemukan.";
        }
        return view('admin.karyawanGetName', compact('dataKaryawan'));
    }

    public function perizinanKaryawan(Request $request, $id)
    {
        $izin = ModelIzin::where('id', $id)->first();

        if ($request->input('status_approved') == 'Ditolak') {
            $izin->status_approved = 'Ditolak: ' . $request->input('alasan_tolak');
        } else {
            $izin->status_approved = 'Sudah Tervalidasi';
        }
        
        $izin->update();
        
        return redirect('/monitoring/perizinan')->with('success', 'Data Perizinan berhasil divalidasi');
    }

    public function laporanAbsensi()
    {
        $karyawan = DB::table('pegawai')
            ->where('jabatan', 'Peserta Magang')
            ->orderBy('NIP', 'asc') 
            ->get();
            
        $namaBulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        
        return view('admin.laporanAbsensi', compact('namaBulan', 'karyawan')); 
    }

    public function cetakLaporan(Request $request)
    {
        $nip = $request->nip;
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $namaBulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        
        $karyawan = DB::table('pegawai')->where('NIP', $nip)->first();
        
        $absen = DB::table('absen')
        ->where('nip', $nip)
        ->whereRaw('MONTH(tgl_absen)="' . $bulan . '"')
        ->whereRaw('YEAR(tgl_absen)="' . $tahun . '"')
        ->get();
        
        $hadir = DB::table('absen')
                ->where('nip', $nip)
                ->whereRaw('MONTH(tgl_absen)="' . $bulan . '"')
                ->whereRaw('YEAR(tgl_absen)="' . $tahun . '"')
                ->count();
                
        $cekIzin = DB::table('perizinan')
        ->where('NIP', $nip)
        ->whereRaw('MONTH(tgl_izin)="' . $bulan . '"')
        ->whereRaw('YEAR(tgl_izin)="' . $tahun . '"')
        ->count();

        $statusIzin = "Izin";
        $izin = DB::table('perizinan')
            ->where('NIP', $nip)
            ->whereRaw('MONTH(tgl_izin)="' . $bulan . '"')
            ->whereRaw('YEAR(tgl_izin)="' . $tahun . '"')
            ->where('status', $statusIzin)
            ->get();
        $jumlahIzin = $izin->count();

        $statusSakit = "Sakit";
        $sakit = DB::table('perizinan')
        ->where('NIP', $nip)
        ->whereRaw('MONTH(tgl_izin)="' . $bulan . '"')
        ->whereRaw('YEAR(tgl_izin)="' . $tahun . '"')
        ->where('status', $statusSakit)
        ->get();
        $jumlahSakit = $sakit->count();

        $statusTelat = "Terlambat";
        $telat = DB::table('absen')->where('nip', $nip)
        ->whereRaw('MONTH(tgl_absen)="' . $bulan . '"')
        ->whereRaw('YEAR(tgl_absen)="' . $tahun . '"')
        ->where('status', $statusTelat)
        ->get();
        $jumlahTelat = $telat->count();

        $statusOntime = "Tepat Waktu";
        $ontime = DB::table('absen')->where('nip', $nip)
        ->whereRaw('MONTH(tgl_absen)="' . $bulan . '"')
        ->whereRaw('YEAR(tgl_absen)="' . $tahun . '"')
        ->where('status', $statusOntime)
        ->get();
        $jumlahOntime = $ontime->count();

        $dataPerizinan = DB::table('perizinan')
                ->where('NIP', $nip)
                ->whereRaw('MONTH(tgl_izin)="' . $bulan . '"')
                ->whereRaw('YEAR(tgl_izin)="' . $tahun . '"')
                ->get();
                
        return view('admin.cetakLaporan', compact('nip','bulan', 'karyawan', 'namaBulan','tahun','jumlahTelat', 'jumlahIzin', 'jumlahOntime', 'jumlahTelat', 'jumlahSakit','cekIzin', 'absen','hadir','dataPerizinan'));
    }

    public function cetakRekapan(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $namaBulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        
        $rekap = DB::table('absen')
            ->selectRaw('absen.nip as NIP, nama_lengkap,
                MAX(IF(DAY(tgl_absen) = 1, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_1`,
                MAX(IF(DAY(tgl_absen) = 2, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_2`,
                MAX(IF(DAY(tgl_absen) = 3, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_3`,
                MAX(IF(DAY(tgl_absen) = 4, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_4`,
                MAX(IF(DAY(tgl_absen) = 5, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_5`,
                MAX(IF(DAY(tgl_absen) = 6, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_6`,
                MAX(IF(DAY(tgl_absen) = 7, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_7`,
                MAX(IF(DAY(tgl_absen) = 8, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_8`,
                MAX(IF(DAY(tgl_absen) = 9, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_9`,
                MAX(IF(DAY(tgl_absen) = 10, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_10`,
                MAX(IF(DAY(tgl_absen) = 11, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_11`,
                MAX(IF(DAY(tgl_absen) = 12, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_12`,
                MAX(IF(DAY(tgl_absen) = 13, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_13`,
                MAX(IF(DAY(tgl_absen) = 14, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_14`,
                MAX(IF(DAY(tgl_absen) = 15, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_15`,
                MAX(IF(DAY(tgl_absen) = 16, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_16`,
                MAX(IF(DAY(tgl_absen) = 17, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_17`,
                MAX(IF(DAY(tgl_absen) = 18, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_18`,
                MAX(IF(DAY(tgl_absen) = 19, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_19`,
                MAX(IF(DAY(tgl_absen) = 20, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_20`,
                MAX(IF(DAY(tgl_absen) = 21, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_21`,
                MAX(IF(DAY(tgl_absen) = 22, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_22`,
                MAX(IF(DAY(tgl_absen) = 23, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_23`,
                MAX(IF(DAY(tgl_absen) = 24, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_24`,
                MAX(IF(DAY(tgl_absen) = 25, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_25`,
                MAX(IF(DAY(tgl_absen) = 26, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_26`,
                MAX(IF(DAY(tgl_absen) = 27, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_27`,
                MAX(IF(DAY(tgl_absen) = 28, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_28`,
                MAX(IF(DAY(tgl_absen) = 29, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_29`,
                MAX(IF(DAY(tgl_absen) = 30, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_30`,
                MAX(IF(DAY(tgl_absen) = 31, CONCAT(jam_in,"-", IFNULL(jam_out,"00:00:00")), NULL)) as `Tgl_31`')
            ->join('pegawai', 'absen.nip', '=', 'pegawai.NIP')
            ->whereRaw('MONTH(tgl_absen)="' . $bulan . '"')
            ->whereRaw('YEAR(tgl_absen)="' . $tahun . '"')
            ->groupByRaw('absen.nip,nama_lengkap')
            ->get();

        $Rekapizin = DB::table('perizinan')
            ->selectRaw('perizinan.NIP, nama_lengkap,
                        MAX(IF(DAY(tgl_izin) = 1, status, NULL)) as Tgl_1,
                        MAX(IF(DAY(tgl_izin) = 2, status, NULL)) as Tgl_2,
                        MAX(IF(DAY(tgl_izin) = 3, status, NULL)) as Tgl_3,
                        MAX(IF(DAY(tgl_izin) = 4, status, NULL)) as Tgl_4,
                        MAX(IF(DAY(tgl_izin) = 5, status, NULL)) as Tgl_5,
                        MAX(IF(DAY(tgl_izin) = 6, status, NULL)) as Tgl_6,
                        MAX(IF(DAY(tgl_izin) = 7, status, NULL)) as Tgl_7,
                        MAX(IF(DAY(tgl_izin) = 8, status, NULL)) as Tgl_8,
                        MAX(IF(DAY(tgl_izin) = 9, status, NULL)) as Tgl_9,
                        MAX(IF(DAY(tgl_izin) = 10, status, NULL)) as Tgl_10,
                        MAX(IF(DAY(tgl_izin) = 11, status, NULL)) as Tgl_11,
                        MAX(IF(DAY(tgl_izin) = 12, status, NULL)) as Tgl_12,
                        MAX(IF(DAY(tgl_izin) = 13, status, NULL)) as Tgl_13,
                        MAX(IF(DAY(tgl_izin) = 14, status, NULL)) as Tgl_14,
                        MAX(IF(DAY(tgl_izin) = 15, status, NULL)) as Tgl_15,
                        MAX(IF(DAY(tgl_izin) = 16, status, NULL)) as Tgl_16,
                        MAX(IF(DAY(tgl_izin) = 17, status, NULL)) as Tgl_17,
                        MAX(IF(DAY(tgl_izin) = 18, status, NULL)) as Tgl_18,
                        MAX(IF(DAY(tgl_izin) = 19, status, NULL)) as Tgl_19,
                        MAX(IF(DAY(tgl_izin) = 20, status, NULL)) as Tgl_20,
                        MAX(IF(DAY(tgl_izin) = 21, status, NULL)) as Tgl_21,
                        MAX(IF(DAY(tgl_izin) = 22, status, NULL)) as Tgl_22,
                        MAX(IF(DAY(tgl_izin) = 23, status, NULL)) as Tgl_23,
                        MAX(IF(DAY(tgl_izin) = 24, status, NULL)) as Tgl_24,
                        MAX(IF(DAY(tgl_izin) = 25, status, NULL)) as Tgl_25,
                        MAX(IF(DAY(tgl_izin) = 26, status, NULL)) as Tgl_26,
                        MAX(IF(DAY(tgl_izin) = 27, status, NULL)) as Tgl_27,
                        MAX(IF(DAY(tgl_izin) = 28, status, NULL)) as Tgl_28,
                        MAX(IF(DAY(tgl_izin) = 29, status, NULL)) as Tgl_29,
                        MAX(IF(DAY(tgl_izin) = 30, status, NULL)) as Tgl_30,
                        MAX(IF(DAY(tgl_izin) = 31, status, NULL)) as Tgl_31')
            ->join('pegawai', 'perizinan.NIP', '=', 'pegawai.NIP')
            ->whereMonth('tgl_izin', '=', $bulan)
            ->whereYear('tgl_izin', '=', $tahun)
            ->groupBy('perizinan.NIP', 'nama_lengkap')
            ->get();
            
        $statusTelat = "Terlambat";
        $pegawaiTerlambat = DB::table('absen')
            ->select('pegawai.NIP', 'pegawai.nama_lengkap', DB::raw('COUNT(*) as totalTelat'))
            ->join('pegawai', 'absen.nip', '=', 'pegawai.NIP')
            ->where('absen.status', $statusTelat)
            ->whereRaw('MONTH(tgl_absen)="' . $bulan . '"')
            ->groupBy('pegawai.NIP', 'pegawai.nama_lengkap')
            ->orderByDesc('totalTelat')
            ->first();
        $jumlahTelat = $pegawaiTerlambat ? $pegawaiTerlambat->totalTelat : 0;

        $statusIzin = "Izin";
        $pegawaiIzin = DB::table('perizinan')
            ->select('pegawai.NIP', 'pegawai.nama_lengkap', DB::raw('COUNT(*) as totalIzin'))
            ->join('pegawai', 'perizinan.NIP', '=', 'pegawai.NIP')
            ->where('perizinan.status', $statusIzin)
            ->whereRaw('MONTH(tgl_izin)="' . $bulan . '"')
            ->groupBy('pegawai.NIP', 'pegawai.nama_lengkap')
            ->orderByDesc('totalIzin')
            ->first();
        $jumlahIzin = $pegawaiIzin ? $pegawaiIzin->totalIzin : 0;

        $statusSakit = "Sakit";
        $pegawaiSakit = DB::table('perizinan')
            ->select('pegawai.NIP', 'pegawai.nama_lengkap', DB::raw('COUNT(*) as totalSakit'))
            ->join('pegawai', 'perizinan.NIP', '=', 'pegawai.NIP')
            ->where('perizinan.status', $statusSakit)
            ->whereRaw('MONTH(tgl_izin)="' . $bulan . '"')
            ->groupBy('pegawai.NIP', 'pegawai.nama_lengkap')
            ->orderByDesc('totalSakit')
            ->first();
        $jumlahSakit = $pegawaiSakit ? $pegawaiSakit->totalSakit : 0;

        return view('admin.cetakRekap', compact('bulan','namaBulan','tahun','rekap','jumlahTelat','pegawaiTerlambat','pegawaiIzin','pegawaiSakit','Rekapizin'));
    }

    public function monitoringEform(Request $request)
    {
        // MERUBAH GET() MENJADI PAGINATE(5) UNTUK TAMPILAN 5 PER HALAMAN
        $dataEform = DB::table('dokumentasi_harian')
             ->select('dokumentasi_harian.*', 'pegawai.nama_lengkap', 'pegawai.jabatan', 'pegawai.NIP')
            ->join('pegawai', 'dokumentasi_harian.nip', '=', 'pegawai.NIP')
            ->orderBy('dokumentasi_harian.id', 'desc') 
            ->paginate(5);
            
        return view('admin.monitoringEform', compact('dataEform'));
    }

    public function logoutAdmin()
    {
        Auth::guard('admin')->logout();
        return redirect('/')->with('sukses', 'Anda telah berhasil Logout dari Portal Admin.');
    }
}