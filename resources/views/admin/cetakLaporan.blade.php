<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Kehadiran - BPS Jakarta Selatan</title>
    
    <style>
        /* Konfigurasi Kertas A4 & Font */
        @page { 
            size: A4; 
            margin: 10mm 15mm; 
        }
        body {
            background: #e2e8f0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        
        /* Kotak Kertas (Tampilan Web) */
        .document-paper {
            background: #fff;
            width: 210mm;
            min-height: 297mm;
            margin: 30px auto;
            padding: 15mm;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            box-sizing: border-box;
        }

        /* Tabel Universal Anti-Berantakan */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* --- KOP SURAT --- */
        .kop-surat {
            border-bottom: 3px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .judul-instansi { font-size: 18px; font-weight: bold; margin: 0; color: #000; letter-spacing: 0.5px; }
        .judul-kota { font-size: 15px; font-weight: bold; margin: 3px 0; color: #000; }
        .judul-inggris { font-size: 11px; font-style: italic; color: #475569; margin: 0 0 5px 0; }
        .teks-alamat { font-size: 10px; margin: 2px 0; color: #000; }

        /* --- KARTU INFO PESERTA --- */
        .info-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 10px;
        }

        /* --- TABEL DATA --- */
        .table-data {
            margin-bottom: 25px;
        }
        .table-data th, .table-data td {
            border: 1px solid #94a3b8;
            padding: 6px 5px;
            vertical-align: middle;
        }
        .table-data th {
            background-color: #0b5b91 !important; 
            color: #ffffff !important;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
        }
        .table-data tr:nth-child(even) td {
            background-color: #f1f5f9 !important;
            -webkit-print-color-adjust: exact;
        }

        /* --- STATUS BADGE --- */
        .status-text { font-weight: bold; font-size: 10px; text-transform: uppercase; }
        .text-tepat { color: #16a34a; }
        .text-telat { color: #dc2626; }

        /* --- REKAPITULASI --- */
        .rekap-box th {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
            font-size: 10px;
            padding: 8px;
            border: 1px solid #94a3b8;
            -webkit-print-color-adjust: exact;
        }
        .rekap-box td {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            border: 1px solid #94a3b8;
        }

        /* Mode Cetak */
        @media print {
            body { background: #fff; }
            .document-paper { margin: 0; padding: 0; box-shadow: none; width: 100%; }
            .table-data tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

    @php
        // FUNGSI UNTUK MERAPIKAN FORMAT TITIK KOORDINAT (Maks 5 Angka di belakang koma)
        function formatKordinat($koordinat) {
            if (empty($koordinat) || $koordinat == '-') return '-';
            
            $titik = explode(',', $koordinat);
            if (count($titik) >= 2) {
                // Konversi string jadi Float lalu batasi dengan number_format
                $lat = number_format((float)trim($titik[0]), 5, '.', '');
                $lng = number_format((float)trim($titik[1]), 5, '.', '');
                return $lat . ', ' . $lng;
            }
            return $koordinat;
        }
    @endphp

    <div class="document-paper">
        
        <!-- KOP SURAT -->
        <table class="kop-surat">
            <tr>
                <td style="width: 18%; text-align: left; vertical-align: middle;">
                    <img src="{{ asset('assets/img/logo-bps.png') }}" 
                         onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/2/28/Logo_Badan_Pusat_Statistik_%28BPS%29_Indonesia.svg';" 
                         alt="Logo BPS" 
                         style="height: 75px; width: auto;">
                </td>
                
                <td style="width: 64%; text-align: center; vertical-align: middle;">
                    <h3 class="judul-instansi">BADAN PUSAT STATISTIK</h3>
                    <h4 class="judul-kota">KOTA JAKARTA SELATAN</h4>
                    <p class="judul-inggris">(Statistics of Jakarta Selatan Municipality)</p>
                    <p class="teks-alamat">Jl. Tanjung Barat Raya No.65 Pejaten Timur Pasar Minggu, Jakarta Selatan</p>
                    <p class="teks-alamat">Telp (021) 27872810 &nbsp;|&nbsp; Faks (021) 27872812 &nbsp;|&nbsp; Email: bps3171@bps.go.id</p>
                </td>

                <td style="width: 18%; text-align: right; vertical-align: middle;">
                    <img src="{{ asset('assets/img/Logo_BerAKHLAK.png') }}" 
                         onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/BerAKHLAK.png/800px-BerAKHLAK.png';" 
                         alt="Logo BerAKHLAK" 
                         style="height: 45px; width: auto;">
                </td>
            </tr>
        </table>

        <div style="text-align: center; margin-bottom: 20px;">
            <h4 style="font-weight: bold; text-decoration: underline; margin: 0; font-size: 14px; letter-spacing: 1px;">LAPORAN KEHADIRAN PESERTA MAGANG</h4>
        </div>

        <table style="margin-bottom: 25px;">
            <tr>
                <td style="width: 48%;" class="info-box">
                    <div style="font-size: 9px; color: #64748b; font-weight: bold; text-transform: uppercase;">Informasi Peserta</div>
                    <div style="font-size: 14px; font-weight: bold; color: #0f172a; margin-top: 4px;">{{ $karyawan->nama_lengkap ?? '-' }}</div>
                    <div style="font-size: 11px; color: #475569; margin-top: 2px;">NIP/NIM: {{ $karyawan->NIP ?? '-' }}</div>
                    <div style="font-size: 11px; color: #475569;">Posisi: {{ $karyawan->jabatan ?? '-' }}</div>
                </td>
                <td style="width: 4%;"></td> 
                <td style="width: 48%;" class="info-box">
                    <div style="font-size: 9px; color: #64748b; font-weight: bold; text-transform: uppercase;">Detail Laporan</div>
                    <table style="margin-top: 6px; font-size: 11px;">
                        <tr>
                            <td style="color: #475569; padding-bottom: 3px;">Jenis Dokumen</td>
                            <td style="text-align: right; font-weight: bold;">Rekap Kehadiran</td>
                        </tr>
                        <tr>
                            <td style="color: #475569;">Tanggal Cetak</td>
                            <td style="text-align: right; font-weight: bold;">{{ date('d F Y') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- TABEL 1: RINCIAN ABSENSI -->
        <div style="font-weight: bold; font-size: 12px; margin-bottom: 6px; color: #0f172a;">A. Rincian Jam Kehadiran</div>
        <table class="table-data">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 14%;">Tanggal</th>
                    <th style="width: 12%;">Masuk</th>
                    <th style="width: 25%;">Titik Koordinat Masuk</th>
                    <th style="width: 12%;">Pulang</th>
                    <th style="width: 25%;">Titik Koordinat Pulang</th>
                    <th style="width: 8%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($absen as $n)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td style="text-align: center;">{{ date("d-m-Y", strtotime($n->tgl_absen)) }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $n->jam_in ?? '-' }}</td>
                    
                    <!-- FORMAT KOORDINAT MASUK -->
                    <td style="text-align: center; font-size: 9px; color: #475569;">
                        {{ formatKordinat($n->lokasi_masuk ?? '-') }}
                    </td>
                    
                    <td style="text-align: center; font-weight: bold;">{{ $n->jam_out ?? '-' }}</td>
                    
                    <!-- FORMAT KOORDINAT PULANG -->
                    <td style="text-align: center; font-size: 9px; color: #475569;">
                        {{ formatKordinat($n->lokasi_keluar ?? '-') }}
                    </td>
                    
                    <td style="text-align: center;">
                        @if($n->status == 'Tepat Waktu')
                            <span class="status-text text-tepat">Tepat</span>
                        @elseif($n->status == 'Terlambat')
                            <span class="status-text text-telat">Telat</span>
                        @else
                            <span class="status-text">{{ $n->status }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 15px; color: #64748b;">Tidak ada rekam kehadiran pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- TABEL 2: RINCIAN IZIN / SAKIT -->
        @if (isset($cekIzin) && $cekIzin > 0)
        <div style="font-weight: bold; font-size: 12px; margin-top: 20px; margin-bottom: 6px; color: #0f172a;">B. Rincian Izin & Sakit</div>
        <table class="table-data">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 15%;">Status</th>
                    <th style="width: 65%;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataPerizinan as $d)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ date("d-m-Y", strtotime($d->tgl_izin)) }}</td>
                    <td style="text-align: center; font-weight: bold; color: {{ $d->status == 'Izin' ? '#ca8a04' : '#dc2626' }};">{{ $d->status }}</td>
                    <td>{{ $d->keterangan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <!-- REKAPITULASI TOTAL -->
        <div style="font-weight: bold; font-size: 12px; margin-top: 20px; margin-bottom: 6px; color: #0f172a;">C. Ringkasan Kehadiran Bulanan</div>
        <table class="rekap-box">
            <thead>
                <tr>
                    <th style="width: 20%;">TOTAL HADIR</th>
                    <th style="width: 20%;">TEPAT WAKTU</th>
                    <th style="width: 20%;">TERLAMBAT</th>
                    <th style="width: 20%;">TOTAL IZIN</th>
                    <th style="width: 20%;">TOTAL SAKIT</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="color: #0ea5e9;">{{ $hadir ?? 0 }} Hari</td>
                    <td style="color: #16a34a;">{{ $jumlahOntime ?? 0 }} Hari</td>
                    <td style="color: #dc2626;">{{ $jumlahTelat ?? 0 }} Hari</td>
                    <td style="color: #ca8a04;">{{ $jumlahIzin ?? 0 }} Hari</td>
                    <td style="color: #dc2626;">{{ $jumlahSakit ?? 0 }} Hari</td>
                </tr>
            </tbody>
        </table>

        <!-- AREA TANDA TANGAN -->
        <div class="signature-area" style="float: right; text-align: center; margin-top: 40px; margin-right: 20px;">
            <div class="signature-box">
                <p style="margin-bottom: 5px;">Jakarta, {{ date('d F Y') }}</p>
                <p style="margin-bottom: 60px;">Mengetahui,</p>
                <p style="font-weight: bold; border-bottom: 1px solid #000; display: inline-block; min-width: 200px; padding-bottom: 2px;">&nbsp;</p>
                <p style="margin-top: 3px; color: #475569; font-size: 11px;">Pembimbing / HRD Instansi</p>
            </div>
            <div style="clear: both;"></div>
        </div>

    </div>

</body>
</html>