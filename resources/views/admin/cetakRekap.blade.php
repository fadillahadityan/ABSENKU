<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Bulanan Absensi - BPS Jakarta Selatan</title>
    
    <style>
        /* Konfigurasi Kertas A4 Landscape (Mendatar) */
        @page { 
            size: A4 landscape; 
            margin: 10mm 15mm; 
        }
        body {
            background: #e2e8f0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }
        
        /* Kotak Kertas (Tampilan Web) */
        .document-paper {
            background: #fff;
            width: 297mm;
            min-height: 210mm;
            margin: 20px auto;
            padding: 12mm 15mm;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            box-sizing: border-box;
        }

        /* --- KOP SURAT (Dirapatkan ke tengah agar tidak terlalu jauh) --- */
        .kop-surat-wrapper {
            width: 85%; /* Menarik logo kiri & kanan agar lebih dekat ke tengah */
            margin: 0 auto;
            border-bottom: 3px solid #0f172a;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .kop-surat-table { width: 100%; border-collapse: collapse; }
        .judul-instansi { font-size: 18px; font-weight: bold; margin: 0; color: #000; letter-spacing: 0.5px; }
        .judul-kota { font-size: 15px; font-weight: bold; margin: 3px 0; color: #000; }
        .judul-inggris { font-size: 11px; font-style: italic; color: #475569; margin: 0 0 5px 0; }
        .teks-alamat { font-size: 10px; margin: 2px 0; color: #000; }

        /* --- TABEL DATA 31 KOLOM (Dikompres agar padat) --- */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            table-layout: fixed; 
        }
        .table-data th, .table-data td {
            border: 1px solid #94a3b8;
            padding: 3px 1px; /* Jarak padding dikurangi drastis */
            text-align: center;
            vertical-align: middle;
            font-size: 8px; /* Ukuran font pas untuk 31 kolom */
            word-wrap: break-word;
        }
        .table-data th {
            background-color: #0b5b91 !important; 
            color: #ffffff !important;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
        }
        .table-data tr:nth-child(even) td {
            background-color: #f8fafc !important;
            -webkit-print-color-adjust: exact;
        }
        .td-nama {
            text-align: left !important;
            padding-left: 4px !important;
            font-weight: bold;
            font-size: 8px !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* --- REKAPITULASI BAWAH --- */
        .rekap-box { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .rekap-box th {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
            font-size: 9px;
            padding: 6px;
            border: 1px solid #94a3b8;
            -webkit-print-color-adjust: exact;
        }
        .rekap-box td {
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            padding: 6px;
            border: 1px solid #94a3b8;
            color: #dc2626;
        }

        /* Mode Cetak */
        @media print {
            body { background: #fff; }
            .document-paper { margin: 0; padding: 0; box-shadow: none; width: 100%; }
        }
    </style>
</head>
<body>

    @php
        $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $bulanTeks = $namaBulan[(int)$bulan] ?? '';
    @endphp

    <div class="document-paper">
        
        <!-- KOP SURAT BPS JAKSEL (Lebar 85% agar proporsional) -->
        <div class="kop-surat-wrapper">
            <table class="kop-surat-table">
                <tr>
                    <td style="width: 15%; text-align: left; vertical-align: middle;">
                        <img src="{{ asset('assets/img/logo-bps.png') }}" onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/2/28/Logo_Badan_Pusat_Statistik_%28BPS%29_Indonesia.svg';" alt="Logo BPS" style="height: 65px; width: auto;">
                    </td>
                    <td style="width: 70%; text-align: center; vertical-align: middle;">
                        <h3 class="judul-instansi">BADAN PUSAT STATISTIK</h3>
                        <h4 class="judul-kota">KOTA JAKARTA SELATAN</h4>
                        <p class="judul-inggris">(Statistics of Jakarta Selatan Municipality)</p>
                        <p class="teks-alamat">Jl. Tanjung Barat Raya No.65 Pejaten Timur Pasar Minggu, Jakarta Selatan</p>
                        <p class="teks-alamat">Telp (021) 27872810 &nbsp;|&nbsp; Faks (021) 27872812 &nbsp;|&nbsp; Email: bps3171@bps.go.id</p>
                    </td>
                    <td style="width: 15%; text-align: right; vertical-align: middle;">
                        <img src="{{ asset('assets/img/Logo_BerAKHLAK.png') }}" onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/BerAKHLAK.png/800px-BerAKHLAK.png';" alt="Logo BerAKHLAK" style="height: 40px; width: auto;">
                    </td>
                </tr>
            </table>
        </div>

        <!-- JUDUL DOKUMEN -->
        <div style="text-align: center; margin-bottom: 12px;">
            <h4 style="font-weight: bold; text-decoration: underline; margin: 0; font-size: 13px; letter-spacing: 0.5px;">REKAPITULASI KEHADIRAN SELURUH PESERTA MAGANG</h4>
            <p style="margin-top: 3px; font-weight: bold; font-size: 10px; color: #475569;">PERIODE: {{ strtoupper($bulanTeks) }} {{ $tahun }}</p>
        </div>

        <!-- TABEL 1: REKAP ABSENSI -->
        <div style="font-weight: bold; font-size: 10px; margin-bottom: 4px; color: #0f172a;">A. Rekam Jejak Kehadiran (Tanggal 1 - 31)</div>
        <table class="table-data">
            <thead>
                <tr>
                    <th style="width: 5%;">NIP</th>
                    <th style="width: 13%;">Nama Peserta</th>
                    @for($i=1; $i<=31; $i++)
                        <th style="width: 2.64%;">{{ $i }}</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @forelse ($rekap as $absen)
                <tr>
                    <td style="font-size: 8px;">{{ $absen->NIP }}</td>
                    <td class="td-nama">{{ $absen->nama_lengkap ?? '-' }}</td>
                    
                    <!-- Loop Otomatis 31 Hari -->
                    @for($i=1; $i<=31; $i++)
                        @php 
                            $prop = 'Tgl_'.$i; 
                            $propLower = 'tgl_'.$i;
                            $val = $absen->$prop ?? $absen->$propLower ?? '-';
                            
                            // SIHIR FORMAT JAM: Membuang detik dan menata atas-bawah
                            if($val == '0' || $val == null) { 
                                $val = '-'; 
                            } else if (strpos($val, ':') !== false) {
                                // Contoh: "07:50:00-17:05:00" atau "07:50:00 - 17:05:00"
                                $val = str_replace(':00-', '<br>', $val); // Hapus detik masuk
                                $val = str_replace(':00 - ', '<br>', $val); // Hapus detik masuk (jika ada spasi)
                                $val = str_replace(':00', '', $val); // Hapus sisa detik (pulang)
                                $val = str_replace([' - ', '-'], '<br>', $val); // Jaga-jaga jika formatnya beda
                            }
                        @endphp
                        
                        <!-- Line-height dirapatkan agar teks jam tidak melar -->
                        <td style="line-height: 1.1; font-weight: 600; color: #1e293b;">{!! $val !!}</td>
                    @endfor
                </tr>
                @empty
                <tr>
                    <td colspan="33" style="text-align: center; padding: 15px; font-size: 10px; color: #64748b;">Belum ada rekap data kehadiran pada bulan ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- TABEL 2: REKAP IZIN/SAKIT -->
        <div style="font-weight: bold; font-size: 10px; margin-bottom: 4px; color: #0f172a; margin-top: 15px;">B. Rekam Jejak Izin & Sakit (S = Sakit, I = Izin)</div>
        <table class="table-data">
            <thead>
                <tr>
                    <th style="width: 5%;">NIP</th>
                    <th style="width: 13%;">Nama Peserta</th>
                    @for($i=1; $i<=31; $i++)
                        <th style="width: 2.64%;">{{ $i }}</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @forelse ($Rekapizin as $izin)
                <tr>
                    <td style="font-size: 8px;">{{ $izin->NIP ?? '-' }}</td>
                    <td class="td-nama">{{ $izin->nama_lengkap ?? '-' }}</td>
                    
                    @for($i=1; $i<=31; $i++)
                        @php 
                            $prop = 'Tgl_'.$i; 
                            $propLower = 'tgl_'.$i;
                            $val = $izin->$prop ?? $izin->$propLower ?? '-';
                            
                            $color = '#1e293b';
                            if(strtolower($val) == 'sakit') { $val = 'S'; $color = '#dc2626'; } 
                            elseif(strtolower($val) == 'izin') { $val = 'I'; $color = '#ca8a04'; } 
                            elseif($val == '0') { $val = '-'; }
                        @endphp
                        <td style="color: {{ $color }}; font-weight: {{ $val != '-' ? 'bold' : 'normal' }};">{{ $val }}</td>
                    @endfor
                </tr>
                @empty
                <tr>
                    <td colspan="33" style="text-align: center; padding: 15px; font-size: 10px; color: #64748b;">Belum ada rekap data perizinan/sakit pada bulan ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- TABEL 3: ANALITIK KARYAWAN -->
        <div style="font-weight: bold; font-size: 10px; margin-top: 15px; margin-bottom: 4px; color: #0f172a;">C. Hasil Evaluasi Perilaku Absensi</div>
        <table class="rekap-box">
            <thead>
                <tr>
                    <th style="width: 33.33%;">PESERTA PALING SERING TERLAMBAT</th>
                    <th style="width: 33.33%;">PESERTA PALING SERING IZIN</th>
                    <th style="width: 33.33%;">PESERTA PALING SERING SAKIT</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $pegawaiTerlambat->nama_lengkap ?? 'Tidak Ada' }}</td>
                    <td>{{ $pegawaiIzin->nama_lengkap ?? 'Tidak Ada' }}</td>
                    <td>{{ $pegawaiSakit->nama_lengkap ?? 'Tidak Ada' }}</td>
                </tr>
            </tbody>
        </table>

        <!-- AREA TANDA TANGAN -->
        <div style="margin-top: 15px; width: 100%;">
            <div style="float: right; width: 230px; text-align: center; font-size: 10px;">
                <p style="margin: 0;">Jakarta, {{ date('d F Y') }}</p>
                <p style="margin: 0 0 50px 0;">Mengetahui,</p>
                <p style="font-weight: bold; border-bottom: 1px solid #000; margin: 0; display: inline-block; min-width: 160px;">&nbsp;</p>
                <p style="margin: 3px 0 0 0; color: #475569;">Kepala Instansi / Pembimbing</p>
            </div>
            <!-- Catatan Kaki Kiri -->
            <div style="float: left; width: 400px; font-size: 8px; color: #64748b; margin-top: 30px;">
                <p style="margin: 0; font-weight: bold;">Catatan Penting:</p>
                <p style="margin: 1px 0;">* Dokumen ini merupakan hasil cetak sah dari Sistem Absensi PT. Portal Indonesia Perkasa / BPS Jaksel.</p>
                <p style="margin: 1px 0;">* Harap simpan dokumen ini sebagai bukti rekapitulasi akhir bulan yang berjalan.</p>
            </div>
            <div style="clear: both;"></div>
        </div>

    </div>

    <!-- Script Otomatis Print -->
    <script type="text/javascript">
        window.onload = function() { window.print(); }
    </script>
</body>
</html>