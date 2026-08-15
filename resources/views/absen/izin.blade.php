@extends('layouts.absen')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="/dashboard" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Data Izin & Sakit</div>
    <div class="right"></div>
</div>
@endsection

@section('content')
<style>
    /* ===================================================
       MODERN CARD UI UNTUK MOBILE ABSENSI
       =================================================== */
    body {
        background-color: #f8fafc; /* Latar belakang abu-abu sangat muda agar card menonjol */
    }
    
    .izin-container {
        padding: 16px;
        padding-top: 80px;
        padding-bottom: 90px;
    }

    .izin-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        border: 1px solid #f1f5f9;
        transition: transform 0.2s;
    }

    .izin-card:active {
        transform: scale(0.98);
    }

    /* Bagian Atas (Tanggal & Badge) - Dijamin Sejajar! */
    .izin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px dashed #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 12px;
    }

    .izin-date {
        font-weight: 700;
        color: #1e293b;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Badge Custom Seragam */
    .izin-badge {
        padding: 6px 14px;
        border-radius: 50rem;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        text-align: center;
        min-width: 90px; /* Lebar minimum agar semua badge terlihat proporsional */
    }
    
    /* Warna Pastel Premium */
    .badge-waiting { background-color: #fef9c3; color: #b45309; }
    .badge-approved { background-color: #dcfce7; color: #15803d; }
    .badge-rejected { background-color: #ffe4e6; color: #e11d48; }
    .badge-unknown { background-color: #f1f5f9; color: #475569; }

    /* Bagian Tengah (Teks) */
    .izin-body {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .izin-type {
        font-size: 12px;
        font-weight: 700;
        color: #3b82f6; /* Warna aksen biru */
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .izin-desc {
        font-size: 14px;
        color: #64748b;
        line-height: 1.5;
        margin: 0;
    }

    /* Tombol Cek Alasan Custom */
    .btn-alasan {
        margin-top: 12px;
        background-color: #fff1f2;
        color: #e11d48;
        border: 1px solid #fda4af;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        text-decoration: none;
        transition: background 0.2s;
    }

    .btn-alasan:active {
        background-color: #ffe4e6;
    }

    /* Empty State / Kosong */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #ffffff;
        border-radius: 16px;
        border: 1px dashed #cbd5e1;
    }
</style>

<div class="izin-container">
    
    <!-- Area Notifikasi -->
    @if(Session::get('success'))
        <div class="alert alert-success" style="border-radius: 12px; font-size: 13px; font-weight: 500;">
            <ion-icon name="checkmark-circle" style="vertical-align: middle; font-size: 16px; margin-right: 4px;"></ion-icon>
            {{ Session::get('success') }}
        </div>
    @endif
    @if(Session::get('error'))
        <div class="alert alert-danger" style="border-radius: 12px; font-size: 13px; font-weight: 500;">
            <ion-icon name="warning" style="vertical-align: middle; font-size: 16px; margin-right: 4px;"></ion-icon>
            {{ Session::get('error') }}
        </div>
    @endif

    <!-- Area Daftar Izin -->
    @if (count($izin) > 0)
        @foreach ($izin as $dataIzin)
            <div class="izin-card">
                
                <!-- HEADER: Tanggal Kiri, Badge Kanan (Pasti Sejajar) -->
                <div class="izin-header">
                    <div class="izin-date">
                        <ion-icon name="calendar-outline" style="color: #94a3b8; font-size: 16px;"></ion-icon>
                        {{ date("d M Y", strtotime($dataIzin->tgl_izin)) }}
                    </div>
                    
                    @if (empty($dataIzin->status_approved) || $dataIzin->status_approved == 'Belum Tervalidasi')
                        <div class="izin-badge badge-waiting">Menunggu</div>
                    @elseif ($dataIzin->status_approved == 'Sudah Tervalidasi')
                        <div class="izin-badge badge-approved">Disetujui</div>
                    @elseif (strpos($dataIzin->status_approved, 'Ditolak') === 0)
                        <div class="izin-badge badge-rejected">Ditolak</div>
                    @else
                        <div class="izin-badge badge-unknown">{{ $dataIzin->status_approved }}</div>
                    @endif
                </div>

                <!-- BODY: Tipe & Keterangan -->
                <div class="izin-body">
                    <div class="izin-type">
                        @if(strtolower($dataIzin->status) == 'sakit')
                            <ion-icon name="medkit" style="vertical-align: text-bottom; margin-right: 2px;"></ion-icon> 
                        @else
                            <ion-icon name="document-text" style="vertical-align: text-bottom; margin-right: 2px;"></ion-icon> 
                        @endif
                        Pengajuan {{ $dataIzin->status }}
                    </div>
                    <p class="izin-desc">{{ $dataIzin->keterangan }}</p>
                </div>

                <!-- FOOTER: Tombol Alasan (Muncul di Bawah Teks Jika Ditolak) -->
                @if(strpos($dataIzin->status_approved, 'Ditolak') === 0)
                    @php
                        $alasan = trim(str_replace('Ditolak:', '', $dataIzin->status_approved));
                        $alasan_teks = $alasan ?: 'Tidak ada keterangan dari Admin.';
                    @endphp
                    <a href="javascript:void(0)" class="btn-alasan" onclick="lihatAlasan('{{ htmlspecialchars($alasan_teks, ENT_QUOTES) }}')">
                        <ion-icon name="information-circle"></ion-icon> Baca Alasan Penolakan
                    </a>
                @endif

            </div>
        @endforeach
    @else
        <!-- Tampilan Saat Belum Ada Izin -->
        <div class="empty-state">
            <ion-icon name="folder-open-outline" style="font-size: 64px; color: #cbd5e1; margin-bottom: 10px;"></ion-icon>
            <h4 style="color: #475569; font-weight: 700; margin-bottom: 4px;">Data Kosong</h4>
            <p style="color: #94a3b8; font-size: 13px; margin: 0;">Anda belum pernah mengajukan Izin atau Sakit.</p>
        </div>
    @endif

</div>

<!-- Tombol Tambah Mengambang -->
<div class="fab-button bottom-right" style="margin-bottom:70px">
    <a href="/absen/formizin" class="fab">
        <ion-icon name="add-outline"></ion-icon>
    </a>
</div>

<!-- Library SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function lihatAlasan(alasan) {
        Swal.fire({
            title: 'Izin Ditolak',
            html: '<p style="color: #64748b; font-size: 15px;">Alasan Admin:</p><strong style="color: #e11d48; font-size: 16px;">"' + alasan + '"</strong>',
            icon: 'error',
            confirmButtonColor: '#e11d48',
            confirmButtonText: 'Kembali',
            shape: 'border-radius: 12px;'
        });
    }
</script>
@endsection