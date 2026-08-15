<?php 
namespace App\Http\Controllers; 

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Validator; 
use App\Models\Absen; 
use App\Models\ModelIzin; 
use App\Models\ModelKaryawan; 
use Illuminate\Support\Facades\Mail; 
use App\Mail\PemberitahuanIzin; 
use App\Mail\SavePerizinan; 
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Redirect; 

class AbsensiController extends Controller 
{
    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $miles = $miles * 60 * 1.1515;
        $kilometers = $miles * 1.609344;
        $meters = $kilometers * 1000;
        return $meters;
    }

    public function AbsensiKaryawan()
    {
        $today =  date("Y-m-d");
        $nip = Auth::guard('karyawan')->user()->NIP;
        $cek = DB::table('absen')->where('tgl_absen', $today)->where('nip', $nip)->count();
        
        return view ('absen.absensi', compact('cek'));
    }

    public function saveAbsen(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lokasi' => 'required',
            'image' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Data tidak valid'], 400);
        }

        $nip = Auth::guard('karyawan')->user()->NIP;
        $tgl_presensi = date("Y-m-d");
        $jam = $request->formattedTime;
        $lokasi = $request->lokasi;
        $image = $request->image;
        
        $image_parts = explode(";base64", $image);
        $image_base64 = base64_decode($image_parts[1]);
        $lokasi_user = explode(',', str_replace(' ', '', $lokasi));
        $lat_user = (float) $lokasi_user[0];
        $long_user = (float) $lokasi_user[1];
        
        // Titik Koordinat Kantor
        $lat_kantor = -6.182990975275302;   
        $long_kantor = 106.84291138362155; 
        $radius_diizinkan = 10000000; 

        $jarak_meter = $this->hitungJarak($lat_kantor, $long_kantor, $lat_user, $long_user);

        if ($jarak_meter > $radius_diizinkan) {
            return response()->json(['error' => 'Tidak dapat absen di luar radius kantor!'], 400);
        }
        
        // Menggunakan first() agar kita bisa mengambil data jam_in untuk dikalkulasi
        $cek = DB::table('absen')->where('tgl_absen', $tgl_presensi)->where('nip', $nip)->first();
        $jam_absen_sekarang = strtotime($jam);

        // ========================================================
        // 1. PROSES ABSEN PULANG
        // ========================================================
        if ($cek) {
            
            $jam_pulang_resmi = strtotime("17:00:00"); 
            
            // A. LOGIKA LARANGAN PULANG CEPAT (NOTIFIKASI SISA WAKTU)
            if ($jam_absen_sekarang < $jam_pulang_resmi) {
                
                $selisih_kurang = $jam_pulang_resmi - $jam_absen_sekarang;
                
                $j_kurang = floor($selisih_kurang / 3600);
                $m_kurang = floor(($selisih_kurang % 3600) / 60);
                $d_kurang = $selisih_kurang % 60;
                
                $teks_kurang = "";
                if($j_kurang > 0) $teks_kurang .= $j_kurang . " Jam ";
                if($m_kurang > 0 || $j_kurang > 0) $teks_kurang .= $m_kurang . " Menit ";
                $teks_kurang .= $d_kurang . " Detik";

                // Menembakkan Error JSON ke tampilan User
                return response()->json(['error' => "Belum waktunya pulang!\nSisa waktu Anda: " . $teks_kurang . " lagi (Pukul 17:00 WIB)."], 400);
            }

            // B. PROSES BERHASIL PULANG
            $fileNameOut = $nip . "-" . $tgl_presensi . "-out.png";
            $fileOut = public_path('foto-absensi/' . $fileNameOut);
            
            $data_pulang = [
                'jam_out' => $jam,
                'foto_out' => $fileNameOut,
                'lokasi_keluar' => $lokasi,
            ];

            $update = DB::table('absen')->where('id', $cek->id)->update($data_pulang);
            
            if ($update) {
                // Kalkulasi Total Bekerja Hari Ini untuk User
                $w_masuk = strtotime($cek->jam_in);
                $selisih_kerja = $jam_absen_sekarang - $w_masuk;
                $j_kerja = floor($selisih_kerja / 3600);
                $m_kerja = floor(($selisih_kerja % 3600) / 60);
                $teks_kerja = $j_kerja . " Jam " . $m_kerja . " Menit";

                file_put_contents($fileOut, $image_base64);
                return response()->json(['success' => true, 'type' => 'out', 'message' => "Absen Keluar Berhasil!\nAnda telah bekerja selama " . $teks_kerja . " hari ini. Hati-hati di jalan!"], 200);
            } else {
                return response()->json(['error' => 'Gagal update absen pulang'], 500);
            }

        // ========================================================
        // 2. PROSES ABSEN MASUK
        // ========================================================
        } else {
            $fileNameIn = $nip . "-" . $tgl_presensi . "-in.png";
            $fileIn = public_path('foto-absensi/' . $fileNameIn);
            
            $jam_pagi = strtotime("08:00:00");
            $pesan_notif = "Absen Masuk Berhasil!";
            
            // A. LOGIKA KALKULASI KETERLAMBATAN
            if ($jam_absen_sekarang > $jam_pagi) {
                $status = 'Terlambat';
                
                $selisih_telat = $jam_absen_sekarang - $jam_pagi;
                $j_telat = floor($selisih_telat / 3600);
                $m_telat = floor(($selisih_telat % 3600) / 60);
                $d_telat = $selisih_telat % 60;
                
                $teks_telat = "";
                if($j_telat > 0) $teks_telat .= $j_telat . " Jam ";
                if($m_telat > 0 || $j_telat > 0) $teks_telat .= $m_telat . " Menit ";
                $teks_telat .= $d_telat . " Detik";

                // Memasukkan Jam Menit Detik ke pesan sukses
                $pesan_notif = "Absen Masuk Berhasil!\nNamun Anda Terlambat " . $teks_telat . ".";
            } else {
                $status = 'Tepat Waktu';
                $pesan_notif = "Absen Masuk Berhasil!\nHebat, Anda datang Tepat Waktu hari ini.";
            }

            $data = [
                'nip' => $nip,
                'tgl_absen' => $tgl_presensi,
                'jam_in' => $jam,
                'foto_in' => $fileNameIn,
                'lokasi_masuk' => $lokasi, 
                'status' => $status, 
            ];

            $result = DB::table('absen')->insert($data);
            
            if ($result) {
                file_put_contents($fileIn, $image_base64);
                // Mengirim pesan notifikasi custom ke Frontend User
                return response()->json(['success' => true, 'message' => $pesan_notif], 200);
            } else {
                return response()->json(['error' => 'Gagal menyimpan data'], 500);
            }
        }
    }

    public function editProfil()
    {
        $nip = Auth::guard('karyawan')->user()->NIP;
        $karyawan = DB::table('pegawai')->where('NIP', $nip)->first();
        return view('absen.editProfil', compact('karyawan'));
    }

    public function updateProfil(Request $request)
    {
        $nip = Auth::guard('karyawan')->user()->NIP;
        $data = [];
        
        if (!empty($request->nama_lengkap)) {
            $data['nama_lengkap'] = $request->nama_lengkap;
        } elseif (!empty($request->nama)) {
            $data['nama_lengkap'] = $request->nama;
        }
        
        if (!empty($request->no_hp)) {
            $data['no_hp'] = $request->no_hp;
        }
        
        if ($request->hasFile('foto')) {
            $foto = $nip . "." . $request->file('foto')->getClientOriginalExtension();
            $request->file('foto')->move(public_path('uploads/karyawan'), $foto);
            $data['foto'] = $foto;
        }
        
        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }
        
        if (empty($data)) {
            return Redirect::back()->with(['error' => 'Tidak ada data yang diubah.']);
        }
        
        try {
            DB::table('pegawai')->where('NIP', $nip)->update($data);
            return Redirect::back()->with(['success' => 'Data Profil & Nomor HP Berhasil Diupdate!']);
        } catch (\Exception $e) {
            return Redirect::back()->with(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function formDokumentasi()
    {
        return view('absen.formDokumentasi');
    }

    public function saveDokumentasi(Request $request)
    {
        $nip = Auth::guard('karyawan')->user()->NIP;
        $tgl_sekarang = date('Y-m-d');
        
        $request->validate([
            'kegiatan' => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $data = [
            'nip' => $nip,
            'tgl_dokumentasi' => $tgl_sekarang,
            'kegiatan' => $request->kegiatan,
        ];
        
        if ($request->hasFile('foto')) {
            $nama_foto = "DOC-" . $nip . "-" . time() . "." . $request->file('foto')->getClientOriginalExtension();
            $request->file('foto')->move(public_path('uploads/dokumentasi'), $nama_foto);
            $data['foto'] = $nama_foto;
        }
        
        $save = DB::table('dokumentasi_harian')->insert($data);
        
        if ($save) {
            return redirect('/dashboard')->with(['success' => 'Dokumentasi kegiatan harian berhasil disimpan!']);
        } else {
            return Redirect::back()->with(['error' => 'Gagal menyimpan data dokumentasi harian.']);
        }
    }

    public function izin()
    {
        $nip = Auth::guard('karyawan')->user()->NIP;
        $izin = DB::table('perizinan')->where('NIP',$nip)->get();
        return view('absen.izin', compact('izin'));
    }

    public function formIzin()
    {
        return view('absen.formIzin');
    }

    public function saveIzin(Request $request)
    {
        $nip = Auth::guard('karyawan')->user()->NIP;
        
        $data = [
            'NIP' => $nip,
            'tgl_izin' => $request->tgl_izin,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'status_approved' => 'Belum Tervalidasi' 
        ];
        
        $save = DB::table('perizinan')->insert($data);
        
        if ($save) {
            return redirect('/absen/izin')->with(['success' => 'Data Berhasil Disimpan']);
        } else {
            return redirect('/absen/izin')->with(['error' => 'Data Gagal Disimpan']);
        }
    }
}