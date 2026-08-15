@extends('layouts.absen')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="/dashboard" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">E-Form Dokumentasi Magang</div>
    <div class="right"></div>
</div>
@endsection

@section('content')
<style>
    /* ===================================================
       MODERN FORM UI UNTUK DOKUMENTASI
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

    /* Modifikasi Input Modern */
    .custom-input {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        padding: 10px 16px !important;
        font-size: 14px;
        color: #1e293b;
        transition: all 0.2s ease-in-out;
        width: 100%;
        line-height: normal;
    }

    .custom-input:focus {
        background-color: #ffffff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        outline: none;
    }

    textarea.custom-input {
        resize: none;
        height: auto !important;
        padding: 14px 16px !important;
    }

    /* Kotak Upload Foto Estetik */
    .upload-box {
        border: 2px dashed #94a3b8;
        background-color: #f8fafc;
        border-radius: 12px;
        padding: 24px 16px;
        text-align: center;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .upload-box:hover {
        border-color: #3b82f6;
        background-color: #eff6ff;
    }

    .upload-box.has-file {
        border-style: solid;
        border-color: #10b981;
        background-color: #ecfdf5;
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
        margin-top: 20px;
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
            <ion-icon name="camera" style="font-size: 48px; color: #3b82f6; margin-bottom: 8px;"></ion-icon>
            <h3 style="margin: 0; font-weight: 700; color: #1e293b;">Laporan Kegiatan</h3>
            <p style="margin: 0; font-size: 12px; color: #64748b; margin-top: 4px;">Tuliskan aktivitas harian Anda sebagai bukti kehadiran.</p>
        </div>

        <form action="/absen/save-dokumentasi" method="POST" enctype="multipart/form-data" id="formDokumentasi">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Tanggal Pelaporan</label>
                <!-- Dibuat readonly agar tidak bisa diedit dengan gaya disabled yang elegan -->
                <input type="text" class="form-control custom-input" value="{{ date('d F Y') }}" readonly style="background-color: #e2e8f0; color: #64748b; font-weight: 600;">
            </div>

            <div class="mb-4">
                <label class="form-label">Rincian Kegiatan Harian <span class="text-danger">*</span></label>
                <textarea name="kegiatan" id="kegiatan" rows="5" class="form-control custom-input" placeholder="Ceritakan detail tugas magang yang Anda kerjakan hari ini..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Lampiran Foto Bukti <span class="text-danger">*</span></label>
                <div class="upload-box" id="uploadArea" onclick="document.getElementById('file-dokumentasi').click()">
                    <input type="file" name="foto" id="file-dokumentasi" accept=".png, .jpg, .jpeg" style="display: none;">
                    
                    <ion-icon name="cloud-upload-outline" id="upload-icon" style="font-size: 40px; color: #3b82f6; margin-bottom: 8px;"></ion-icon>
                    
                    <h5 id="file-indicator" style="margin: 0; font-weight: 600; color: #475569;">Ketuk untuk memilih foto</h5>
                    <p id="file-hint" style="margin: 0; font-size: 11px; color: #94a3b8; margin-top: 4px;">Maksimal 2MB (JPG, JPEG, PNG)</p>
                </div>
            </div>

            <button type="submit" class="btn-submit" id="btnKirim">
                <ion-icon name="paper-plane-outline" style="font-size: 18px;"></ion-icon>
                Kirim Laporan
            </button>
        </form>
    </div>
</div>

<!-- Library SweetAlert2 & JQuery -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // 1. Script Interaktif Upload File
    document.getElementById('file-dokumentasi').addEventListener('change', function() {
        var uploadArea = document.getElementById('uploadArea');
        var fileIndicator = document.getElementById('file-indicator');
        var uploadIcon = document.getElementById('upload-icon');
        var fileHint = document.getElementById('file-hint');
        
        if (this.files && this.files[0]) {
            var fileName = this.files[0].name;
            var fileSize = (this.files[0].size / (1024 * 1024)).toFixed(2); // Ukuran dalam MB
            
            // Validasi ukuran langsung di sisi klien
            if(fileSize > 2) {
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran Terlalu Besar!',
                    text: 'Ukuran foto maksimal adalah 2MB.',
                    confirmButtonColor: '#e11d48'
                });
                this.value = ''; // Reset input
                return;
            }
            
            // Ubah gaya kotak menjadi hijau sukses
            uploadArea.classList.add('has-file');
            uploadIcon.setAttribute('name', 'checkmark-circle');
            uploadIcon.style.color = '#10b981';
            fileIndicator.innerText = fileName;
            fileIndicator.style.color = '#047857';
            fileHint.innerText = 'Ukuran: ' + fileSize + ' MB';
        } else {
            // Kembali ke gaya awal jika dibatalkan
            uploadArea.classList.remove('has-file');
            uploadIcon.setAttribute('name', 'cloud-upload-outline');
            uploadIcon.style.color = '#3b82f6';
            fileIndicator.innerText = 'Ketuk untuk memilih foto';
            fileIndicator.style.color = '#475569';
            fileHint.innerText = 'Maksimal 2MB (JPG, JPEG, PNG)';
        }
    });

    // 2. Validasi Submit dengan SweetAlert
    $(document).ready(function() {
        $('#formDokumentasi').submit(function(e){
            var kegiatan = $('#kegiatan').val();
            var foto = $('#file-dokumentasi').val();
            
            if (kegiatan.trim() === ""){
                e.preventDefault(); 
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Ceritakan sedikit tentang kegiatan Anda hari ini di kolom rincian.',
                    confirmButtonColor: '#3b82f6'
                });
                return false;
            } else if(foto === ""){
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Foto Wajib Diisi!',
                    text: 'Silakan lampirkan minimal 1 foto bukti kegiatan magang Anda hari ini.',
                    confirmButtonColor: '#3b82f6'
                });
                return false;
            }
            
            // Efek Loading saat dikirim
            $('#btnKirim').html('<ion-icon name="sync-outline" class="spin"></ion-icon> Mengunggah Laporan...');
            $('#btnKirim').css('opacity', '0.7');
            $('#btnKirim').prop('disabled', true);
        });

        // Menampilkan notifikasi sukses/gagal dari controller
        @if(Session::has('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ Session::get('success') }}",
                confirmButtonColor: '#10b981'
            });
        @endif
        
        @if(Session::has('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan!',
                text: "{{ Session::get('error') }}",
                confirmButtonColor: '#e11d48'
            });
        @endif
    });
</script>
@endsection