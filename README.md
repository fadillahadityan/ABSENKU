# 🚀 ABSENKU - BPS Kota Jakarta Selatan

**ABSENKU** adalah sistem manajemen absensi berbasis *geolocation* yang dikembangkan khusus untuk mempermudah pemantauan kehadiran serta pendataan peserta magang di lingkungan BPS Kota Jakarta Selatan.

## 🛠️ Fitur Utama
*   **Geolocation Presensi**: Pencatatan kehadiran yang tervalidasi lokasi (GPS).
*   **Manajemen Data Peserta**: Pendataan lengkap (NIPM, Nama, Jenis Kelamin, Email, Kontak, & Alamat).
*   **Approval Perizinan**: Validasi izin/sakit yang terintegrasi langsung ke laporan bulanan.
*   **Monitoring E-Form**: Dokumentasi kegiatan harian peserta magang.
*   **Laporan Otomatis**: Generate laporan absensi bulanan dan rekapan presensi dalam format cetak (PDF).
*   **Keamanan Data**: Sistem login admin yang aman dan terstruktur.

## 💻 Teknologi yang Digunakan
*   **Framework**: Laravel
*   **Database**: MySQL
*   **Frontend**: Tabler Dashboard UI
*   **Library**: DomPDF (untuk laporan)

## 📋 Struktur Tabel (Pegawai)
Sistem ini menggunakan tabel `pegawai` dengan kolom-kolom utama:
*   `NIP` (Nomor Induk Peserta Magang)
*   `nama_lengkap`
*   `jabatan`
*   `no_hp`
*   `email`
*   `jenis_kelamin`
*   `alamat`

## ⚙️ Instalasi
1. Clone repository ini:
   ```bash
   git clone [https://github.com/fadillahadityan/ABSENKU.git](https://github.com/fadillahadityan/ABSENKU.git)