@extends('layouts.absen')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="/absen/izin" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Pengajuan Izin / Sakit</div>
    <div class="right"></div>
</div>
@endsection

@section('content')
<style>
    /* ===================================================
       MODERN FORM UI UNTUK MOBILE
       =================================================== */
    body {
        background-color: #f8fafc;
    }
    
    .form-container {
        padding: 16px;
        padding-top: 80px;
        padding-bottom: 90px;
    }

    .form-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        border: 1px solid #f1f5f9;
    }

    .form-label {
        font-weight: 600;
        color: #475569;
        font-size: 13px;
        margin-bottom: 8px;
        display: block;
    }

    /* Modifikasi Input Modern - DIPERBAIKI AGAR TIDAK TERPOTONG */
    .custom-input {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        padding: 10px 16px !important; /* Sedikit dikurangi agar teks pas di tengah */
        font-size: 14px;
        color: #1e293b;
        transition: all 0.2s ease-in-out;
        width: 100%;
        height: 48px !important; /* PAKSA TINGGI KOTAK AGAR LEGA */
        line-height: normal; /* Kembalikan jarak baris ke normal */
    }

    .custom-input:focus {
        background-color: #ffffff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        outline: none;
    }

    select.custom-input {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 16px;
    }

    textarea.custom-input {
        resize: none;
        height: auto !important; /* Khusus textarea biarkan tinggi otomatis mengikuti tulisan */
        padding: 14px 16px !important;
    }

    /* Tombol Submit Premium */
    .btn-submit {
        background-color: #3b82f6;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-size: 15px;
        font-weight: 700;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 10px;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2);
        transition: all 0.2s;
    }

    .btn-submit:active {
        transform: scale(0.98);
        box-shadow: 0 2px 5px rgba(59, 130, 246, 0.2);
    }
</style>

<div class="form-container">
    <div class="form-card">
        
        <div class="text-center mb-4">
            <ion-icon name="document-text" style="font-size: 48px; color: #3b82f6; margin-bottom: 8px;"></ion-icon>
            <h3 style="margin: 0; font-weight: 700; color: #1e293b;">Formulir Pengajuan</h3>
            <p style="margin: 0; font-size: 12px; color: #64748b; margin-top: 4px;">Lengkapi data di bawah ini dengan benar.</p>
        </div>

        <form action="/absen/saveIzin" method="POST" id="formIzin">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Tanggal Pengajuan <span class="text-danger">*</span></label>
                <input type="date" name="tgl_izin" id="tgl_izin" class="form-control custom-input">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Pengajuan <span class="text-danger">*</span></label>
                <select name="status" id="status" class="form-control custom-input">
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <option value="Izin">Izin (Keperluan Pribadi/Lainnya)</option>
                    <option value="Sakit">Sakit (Memerlukan Istirahat)</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Keterangan / Alasan Lengkap <span class="text-danger">*</span></label>
                <textarea name="keterangan" id="keterangan" rows="4" class="form-control custom-input" placeholder="Jelaskan alasan Anda secara detail di sini..."></textarea>
            </div>

            <button type="submit" class="btn-submit" id="submit">
                <ion-icon name="paper-plane-outline" style="font-size: 18px;"></ion-icon>
                Kirim Pengajuan
            </button>
        </form>
    </div>
</div>

<!-- Library SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#formIzin').submit(function(e){
            var tgl_izin = $('#tgl_izin').val();
            var status = $('#status').val();
            var keterangan = $('#keterangan').val(); 
            
            // Menggunakan SweetAlert alih-alih Alert biasa
            if (tgl_izin == ""){
                e.preventDefault(); // Mencegah form terkirim
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Silakan pilih Tanggal Pengajuan terlebih dahulu!',
                    confirmButtonColor: '#3b82f6',
                    shape: 'border-radius: 12px;'
                });
                return false;
            } else if(status == null || status == ""){
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Silakan pilih Kategori (Izin / Sakit)!',
                    confirmButtonColor: '#3b82f6',
                    shape: 'border-radius: 12px;'
                });
                return false;
            } else if(keterangan == ""){
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Keterangan atau alasan tidak boleh kosong!',
                    confirmButtonColor: '#3b82f6',
                    shape: 'border-radius: 12px;'
                });
                return false;
            }
            
            // Jika sukses, ubah tombol menjadi loading state agar user tidak klik 2x
            $('#submit').html('<ion-icon name="sync-outline" class="spin"></ion-icon> Mengirim...');
            $('#submit').css('opacity', '0.7');
            $('#submit').prop('disabled', true);
        });
    });
</script>
@endsection