@extends('layouts.absen')

@section('content')
<style>
    /* ===================================================
       FINAL PIXEL-PERFECT DASHBOARD UI (SMOOTH TABS)
       =================================================== */
    body {
        background-color: #f4f7f6 !important;
        font-family: 'Inter', sans-serif !important;
    }
    
    #appCapsule {
        padding-top: 0 !important; 
    }
    
    /* 1. HEADER UTAMA */
    .hero-header {
        background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%) !important;
        padding: 35px 20px 90px 20px !important;
        border-bottom-left-radius: 35px !important;
        border-bottom-right-radius: 35px !important;
        color: white !important;
        position: relative !important;
        z-index: 1 !important;
    }

    .hero-profile {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        width: 100% !important;
    }

    .hero-user {
        display: flex !important;
        align-items: center !important;
        gap: 15px !important;
    }

    .hero-avatar-default {
        width: 65px !important;
        height: 65px !important;
        min-width: 65px !important;
        min-height: 65px !important;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, 0.25) !important;
        border: 3px solid rgba(255, 255, 255, 0.7) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    }

    .hero-avatar-default ion-icon {
        font-size: 34px !important;
        color: #ffffff !important;
    }

    .hero-text {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
    }

    .hero-text h2 {
        margin: 0 0 4px 0 !important;
        font-size: 21px !important;
        font-weight: 800 !important;
        color: #ffffff !important;
        line-height: 1.1 !important;
    }

    .hero-role {
        font-size: 13px !important;
        background: rgba(255, 255, 255, 0.2) !important;
        padding: 5px 14px !important;
        border-radius: 20px !important;
        display: inline-flex !important;
        align-items: center !important;
        font-weight: 600 !important;
        color: #ffffff !important;
        width: fit-content !important;
        letter-spacing: 0.3px !important;
    }

    .btn-logout-hero {
        color: white !important;
        background: rgba(255, 255, 255, 0.2) !important;
        border-radius: 14px !important;
        width: 48px !important;
        height: 48px !important;
        min-width: 48px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
    }
    
    .btn-logout-hero ion-icon {
        font-size: 24px !important;
    }

    /* 2. KONTEN UTAMA */
    .content-box {
        padding: 0 16px !important;
        margin-top: -50px !important;
        position: relative !important;
        z-index: 10 !important;
        padding-bottom: 90px !important;
    }

    /* 3. BANNER PENGINGAT */
    .alert-card {
        background: #fffbeb !important; 
        border-radius: 16px !important;
        padding: 18px !important;
        display: flex !important;
        align-items: center !important;
        gap: 16px !important;
        box-shadow: 0 8px 24px rgba(245, 158, 11, 0.15) !important; 
        margin-bottom: 24px !important;
        border: 1px solid #fcd34d !important;
        border-left: 6px solid #f59e0b !important;
    }

    .alert-card ion-icon {
        font-size: 38px !important;
        color: #d97706 !important;
        flex-shrink: 0 !important;
    }

    .alert-title {
        font-weight: 900 !important;
        font-size: 15px !important;
        color: #92400e !important; 
        margin-bottom: 3px !important;
    }

    .alert-desc {
        font-size: 13px !important;
        color: #b45309 !important;
        font-weight: 600 !important;
        line-height: 1.4 !important;
    }

    /* 4. SECTION KARTU ABSENSI */
    .section-head {
        font-size: 16px !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        margin-bottom: 14px !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
    }
    
    .section-head ion-icon {
        font-size: 22px !important;
    }

    .grid-2 {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 12px !important;
        margin-bottom: 20px !important;
    }

    .absen-card {
        background: #ffffff !important;
        border-radius: 16px !important;
        padding: 18px 10px !important; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.03) !important;
        border: 1px solid #e2e8f0 !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important; 
        justify-content: center !important; 
        gap: 12px !important;
        text-align: center !important; 
    }

    .absen-icon {
        width: 50px !important;
        height: 50px !important;
        border-radius: 14px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 26px !important;
    }

    .bg-masuk { background: #dcfce7 !important; color: #10b981 !important; }
    .bg-pulang { background: #ffe4e6 !important; color: #e11d48 !important; }

    .absen-text {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
    }

    .absen-text h4 {
        margin: 0 0 6px 0 !important;
        font-size: 13px !important;
        color: #64748b !important;
        font-weight: 700 !important;
    }

    .absen-text span {
        font-size: 22px !important;
        font-weight: 900 !important;
        color: #0f172a !important;
    }

    /* 5. REKAP BULANAN */
    .rekap-card {
        background: #ffffff !important;
        border-radius: 18px !important;
        padding: 18px !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03) !important;
        border: 1px solid #e2e8f0 !important;
        margin-bottom: 20px !important;
    }

    .grid-4 {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 8px !important;
        margin-top: 14px !important;
    }

    .stat-item {
        background: #f8fafc !important;
        border-radius: 12px !important;
        padding: 12px 6px !important;
        border: 1px solid #e2e8f0 !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        position: relative !important;
    }

    .stat-badge {
        position: absolute !important;
        top: -8px !important;
        right: -6px !important;
        background: #ef4444 !important;
        color: white !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        min-width: 24px !important;
        height: 24px !important;
        padding: 0 6px !important;
        border-radius: 20px !important;
        border: 3px solid #ffffff !important;
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.4) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        z-index: 5 !important;
    }

    .stat-icon { font-size: 26px !important; margin-bottom: 6px !important; display: block !important; }
    .stat-label { font-size: 12px !important; font-weight: 700 !important; color: #475569 !important; }

    /* 6. TAB HISTORY */
    .ios-tabs {
        background: #e2e8f0 !important;
        border-radius: 14px !important;
        padding: 4px !important;
        display: flex !important;
        margin-bottom: 16px !important;
    }
    
    .ios-tabs .nav-item { flex: 1 !important; text-align: center !important; list-style: none !important; }
    
    .ios-tabs .nav-link {
        display: block !important;
        padding: 10px 0 !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        color: #64748b !important;
        border-radius: 10px !important;
        text-decoration: none !important;
        cursor: pointer !important;
    }

    .ios-tabs .nav-link.active {
        background: #ffffff !important;
        color: #2563eb !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05) !important;
    }

    /* 7. LIST HISTORY */
    .hist-item {
        background: #ffffff !important;
        border-radius: 16px !important;
        padding: 14px !important;
        margin-bottom: 12px !important;
        display: flex !important;
        align-items: center !important;
        gap: 14px !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02) !important;
        border: 1px solid #e2e8f0 !important;
    }

    .hist-ico {
        width: 44px !important;
        height: 44px !important;
        min-width: 44px !important;
        border-radius: 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 22px !important;
        color: white !important;
    }
    
    .ico-in { background: #3b82f6 !important; }
    .ico-out { background: #f43f5e !important; }
    .ico-cal { background: #8b5cf6 !important; }

    .hist-text h5 { margin: 0 0 4px 0 !important; font-size: 14px !important; font-weight: 800 !important; color: #0f172a !important; }
    .hist-text p { margin: 0 !important; font-size: 12px !important; color: #64748b !important; font-weight: 500 !important; }

    /* 8. KOSONG STATE */
    .state-null {
        text-align: center !important;
        padding: 35px 15px !important;
        background: #ffffff !important;
        border-radius: 16px !important;
        border: 2px dashed #cbd5e1 !important;
    }
    .state-null ion-icon {
        font-size: 48px !important;
        color: #94a3b8 !important;
        margin-bottom: 10px !important;
    }
    .state-title { font-weight: 800 !important; color: #334155 !important; font-size: 15px !important; margin-bottom: 4px !important; }
    .state-desc { font-size: 12px !important; color: #64748b !important; }
    
    /* PERBAIKAN ANIMASI TAB SUPER SMOOTH */
    .custom-tab-pane {
        display: none !important; /* Tersembunyi secara mutlak */
    }
    
    .custom-tab-pane.active {
        display: block !important;
        animation: smoothFadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards !important;
    }

    @keyframes smoothFadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div id="appCapsule">

    <!-- HEADER -->
    <div class="hero-header">
        <div class="hero-profile">
            <div class="hero-user">
                <div class="hero-avatar-default">
                    <ion-icon name="person"></ion-icon>
                </div>
                <div class="hero-text">
                    <h2 id="user-name">Hi, {{ explode(' ', trim($karyawan->nama_lengkap))[0] }}!</h2>
                    <div class="hero-role">
                        {{ $karyawan->jabatan }}
                    </div>
                </div>
            </div>
            <a href="/LogoutKaryawan" class="btn-logout-hero" title="Logout">
                <ion-icon name="log-out-outline"></ion-icon>
            </a>
        </div>
    </div>

    <!-- KONTEN -->
    <div class="content-box">
        
        <!-- BANNER -->
        <div class="alert-card">
            <ion-icon name="notifications"></ion-icon>
            <div>
                <div class="alert-title">Pengingat Absensi</div>
                <div class="alert-desc">Pastikan absen pagi dilakukan sebelum pukul 09:00 WIB.</div>
            </div>
        </div>

        <!-- ABSEN HARI INI -->
        <div class="section-head">
            <ion-icon name="calendar-clear" style="color: #2563eb;"></ion-icon> 
            <span>Aktivitas Hari Ini ({{ date('d M Y') }})</span>
        </div>
        
        <div class="grid-2">
            <div class="absen-card">
                <div class="absen-icon bg-masuk">
                    <ion-icon name="log-in"></ion-icon>
                </div>
                <div class="absen-text">
                    <h4>Jam Masuk</h4>
                    <span>{{ $presensiToday != null ? $presensiToday->jam_in : '--:--' }}</span>
                </div>
            </div>
            <div class="absen-card">
                <div class="absen-icon bg-pulang">
                    <ion-icon name="log-out"></ion-icon>
                </div>
                <div class="absen-text">
                    <h4>Jam Pulang</h4>
                    <span>{{ $presensiToday != null && $presensiToday->jam_out != null ? $presensiToday->jam_out : '--:--' }}</span>
                </div>
            </div>
        </div>

        <!-- REKAP -->
        <div class="rekap-card">
            <div class="section-head" style="margin-bottom: 0 !important;">
                <ion-icon name="pie-chart" style="color: #8b5cf6;"></ion-icon> 
                <span>Rekap {{ $namaBulan[$bulanini] }} {{ $tahunini }}</span>
            </div>
            <div class="grid-4">
                <div class="stat-item">
                    <div class="stat-badge">{{ $rekapPresensi->jml_hadir }}</div>
                    <ion-icon name="checkmark-circle" class="stat-icon" style="color: #10b981;"></ion-icon>
                    <div class="stat-label">Hadir</div>
                </div>
                <div class="stat-item">
                    <div class="stat-badge">{{ $rekapIzin->jmlhIzin }}</div>
                    <ion-icon name="document-text" class="stat-icon" style="color: #3b82f6;"></ion-icon>
                    <div class="stat-label">Izin</div>
                </div>
                <div class="stat-item">
                    <div class="stat-badge">{{ $rekapIzin->jmlhSakit }}</div>
                    <ion-icon name="medkit" class="stat-icon" style="color: #f59e0b;"></ion-icon>
                    <div class="stat-label">Sakit</div>
                </div>
                <div class="stat-item">
                    <div class="stat-badge">{{ $telat->jml_telat }}</div>
                    <ion-icon name="timer" class="stat-icon" style="color: #e11d48;"></ion-icon>
                    <div class="stat-label">Telat</div>
                </div>
            </div>
        </div>

        <!-- TAB MENU -->
        <ul class="ios-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active custom-tab-btn" data-target="#tab-hari">Riwayat Hari Ini</a>
            </li>
            <li class="nav-item">
                <a class="nav-link custom-tab-btn" data-target="#tab-bulan">Bulan Ini</a>
            </li>
        </ul>

        <div class="tab-content">
            <!-- PANE 1 -->
            <div class="tab-pane custom-tab-pane active" id="tab-hari">
                @if ($historyKedatanganHarian != NULL || $historyKepulanganHarian != NULL)
                    @if ($historyKedatanganHarian != NULL)
                        @foreach ($historyKedatanganHarian as $datang)
                        <div class="hist-item">
                            <div class="hist-ico ico-in">
                                <ion-icon name="scan"></ion-icon>
                            </div>
                            <div class="hist-text">
                                <h5>Berhasil Absen Masuk</h5>
                                <p>{{ $datang->tgl_absen }} &bull; Pukul {{ $datang->jam_in }}</p>
                            </div>
                        </div>
                        @endforeach 
                    @endif

                    @if ($historyKepulanganHarian != NULL)
                        @foreach ($historyKepulanganHarian as $pulang)
                        <div class="hist-item">
                            <div class="hist-ico ico-out">
                                <ion-icon name="exit"></ion-icon>
                            </div>
                            <div class="hist-text">
                                <h5>Berhasil Absen Pulang</h5>
                                <p>{{ $pulang->tgl_absen }} &bull; Pukul {{ $pulang->jam_out }}</p>
                            </div>
                        </div>
                        @endforeach 
                    @endif
                @else
                    <div class="state-null">
                        <ion-icon name="time"></ion-icon>
                        <div class="state-title">Belum Ada Aktivitas</div>
                        <div class="state-desc">Anda belum melakukan absensi hari ini.</div>
                    </div>
                @endif
            </div>

            <!-- PANE 2 -->
            <div class="tab-pane custom-tab-pane" id="tab-bulan">
                @if ($historyBulaiIni != NULL && count($historyBulaiIni) > 0)
                    @foreach ($historyBulaiIni as $bulan)
                    <div class="hist-item">
                        <div class="hist-ico ico-cal">
                            <ion-icon name="calendar"></ion-icon>
                        </div>
                        <div class="hist-text">
                            <h5>Absensi {{ date('d M Y', strtotime($bulan->tgl_absen)) }}</h5>
                            <p>Masuk: <b>{{ $bulan->jam_in }}</b> &nbsp;&bull;&nbsp; Pulang: <b>{{ $bulan->jam_out ?? '--:--' }}</b></p>
                        </div>
                    </div>
                    @endforeach 
                @else
                    <div class="state-null">
                        <ion-icon name="folder-open"></ion-icon>
                        <div class="state-title">Data Kosong</div>
                        <div class="state-desc">Tidak ada riwayat absensi di bulan ini.</div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

<!-- SCRIPT PENGENDALI TAB ANTI-LONCAT -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const tabBtns = document.querySelectorAll('.custom-tab-btn');
    const tabPanes = document.querySelectorAll('.custom-tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault(); // MENCEGAH SCROLL/LONCATAN BAWAAN BROWSER

            // Matikan semua tab
            tabBtns.forEach(t => t.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));

            // Nyalakan tab yang diklik
            this.classList.add('active');
            
            // Tampilkan panel yang dituju dengan animasi keyframes
            const targetId = this.getAttribute('data-target');
            const targetPane = document.querySelector(targetId);
            
            if(targetPane) {
                targetPane.classList.add('active');
            }
        });
    });
});
</script>
@endsection