@extends('layouts.absen')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="/dashboard" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Edit Profil</div>
    <div class="right"></div>
</div>
@endsection

@section('content')
<style>
    /* ===================================================
       COMPACT & MODERN FORM UI
       =================================================== */
    body {
        background-color: #f8fafc;
    }
    
    .form-container {
        padding: 12px;
        padding-top: 65px;
        padding-bottom: 80px; 
    }

    .form-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        border: 1px solid #f1f5f9;
    }

    .form-label {
        font-weight: 600;
        color: #475569;
        font-size: 12px;
        margin-bottom: 4px;
        display: block;
    }

    .custom-input {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        padding: 8px 12px !important;
        font-size: 13px;
        color: #1e293b;
        transition: all 0.2s ease-in-out;
        width: 100%;
        height: 40px !important; 
        line-height: normal;
    }

    .custom-input:focus {
        background-color: #ffffff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        outline: none;
    }

    .custom-input:disabled {
        background-color: #e2e8f0;
        color: #94a3b8;
        cursor: not-allowed;
    }

    .upload-box {
        border: 1.5px dashed #94a3b8;
        background-color: #f8fafc;
        border-radius: 10px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        transition: all 0.2s ease;
        cursor: pointer;
        margin-bottom: 12px;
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

    .btn-submit {
        background-color: #3b82f6;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-size: 14px;
        font-weight: 700;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 6px;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2);
        transition: all 0.2s;
    }

    .btn-submit:active {
        transform: scale(0.98);
        box-shadow: 0 2px 5px rgba(59, 130, 246, 0.2);
    }
    
    .mb-custom { margin-bottom: 12px; }
</style>

<div class="form-container">
    <div class="form-card">
        
        <div class="text-center mb-3">
            <ion-icon name="person-circle-outline" style="font-size: 36px; color: #3b82f6; margin-bottom: 2px;"></ion-icon>
            <h4 style="margin: 0; font-weight: 700; color: #1e293b; font-size: 16px;">Pengaturan Akun</h4>
            <p style="margin: 0; font-size: 11px; color: #64748b;">Perbarui data diri dan profil Anda.</p>
        </div>

        <form action="/absen/updateProfil" method="POST" enctype="multipart/form-data" id="formUpdateProfil">
            @csrf
            
            <label class="form-label">Foto Profil Baru</label>
            <div class="upload-box" id="uploadArea" onclick="document.getElementById('file-foto').click()">
                <input type="file" name="foto" id="file-foto" accept=".png, .jpg, .jpeg" style="display: none;">
                
                <ion-icon name="cloud-upload-outline" id="upload-icon" style="font-size: 28px; color: #3b82f6; margin-right: 12px;"></ion-icon>
                
                <div style="text-align: left;">
                    <h6 id="file-indicator" style="margin: 0; font-weight: 600; color: #475569; font-size: 13px;">Ketuk untuk pilih foto</h6>
                    <p id="file-hint" style="margin: 0; font-size: 10px; color: #94a3b8; margin-top: 2px;">Opsional. Maks 2MB (JPG/PNG)</p>
                </div>
            </div>

            <div class="mb-custom">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control custom-input" name="nama_lengkap" value="{{ $karyawan->nama_lengkap }}" required>
            </div>

            <div class="mb-custom">
                <label class="form-label">Nomor HP Aktif <span class="text-danger">*</span></label>
                <input type="number" class="form-control custom-input" name="no_hp" value="{{ $karyawan->no_hp ?? '' }}" required>
            </div>

            <div class="mb-custom">
                <label class="form-label">Jabatan (Akses Baca Saja)</label>
                <input type="text" class="form-control custom-input" value="{{ $karyawan->jabatan }}" disabled>
            </div>

            <div class="mb-custom">
                <label class="form-label">Password Baru</label>
                <input type="password" class="form-control custom-input" name="password" placeholder="Biarkan kosong jika tidak diganti">
            </div>

            <button type="submit" class="btn-submit" id="btnSimpan">
                <ion-icon name="save-outline" style="font-size: 16px;"></ion-icon>
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<!-- Library SweetAlert2 & JQuery -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    document.getElementById('file-foto').addEventListener('change', function() {
        var uploadArea = document.getElementById('uploadArea');
        var fileIndicator = document.getElementById('file-indicator');
        var uploadIcon = document.getElementById('upload-icon');
        var fileHint = document.getElementById('file-hint');
        
        if (this.files && this.files[0]) {
            var fileName = this.files[0].name;
            var fileSize = (this.files[0].size / (1024 * 1024)).toFixed(2);
            
            if(fileSize > 2) {
                Swal.fire({
                    icon: 'error',
                    title: 'Foto Kebesaran!',
                    text: 'Maksimal ukuran foto adalah 2MB.',
                    confirmButtonColor: '#e11d48',
                    shape: 'border-radius: 12px;'
                });
                this.value = '';
                return;
            }
            
            uploadArea.classList.add('has-file');
            uploadIcon.setAttribute('name', 'checkmark-circle');
            uploadIcon.style.color = '#10b981';
            
            if(fileName.length > 25) {
                fileName = fileName.substring(0, 25) + '...';
            }
            
            fileIndicator.innerText = fileName;
            fileIndicator.style.color = '#047857';
            fileHint.innerText = 'Siap Diunggah (' + fileSize + ' MB)';
        } else {
            uploadArea.classList.remove('has-file');
            uploadIcon.setAttribute('name', 'cloud-upload-outline');
            uploadIcon.style.color = '#3b82f6';
            fileIndicator.innerText = 'Ketuk untuk pilih foto';
            fileIndicator.style.color = '#475569';
            fileHint.innerText = 'Opsional. Maks 2MB (JPG/PNG)';
        }
    });

    $(document).ready(function() {
        $('#formUpdateProfil').submit(function(){
            $('#btnSimpan').html('<ion-icon name="sync-outline" class="spin"></ion-icon> Menyimpan...');
            $('#btnSimpan').css('opacity', '0.7');
            $('#btnSimpan').prop('disabled', true);
        });

        // Menggunakan json_encode agar pesan ditangani dengan sangat aman oleh JavaScript
        @if(Session::has('success'))
            Swal.fire({
                icon: 'success',
                title: 'Tersimpan!',
                html: {!! json_encode(Session::get('success')) !!},
                confirmButtonColor: '#10b981',
                shape: 'border-radius: 12px;'
            });
        @endif
        
        @if(Session::has('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                html: {!! json_encode(Session::get('error')) !!},
                confirmButtonColor: '#e11d48',
                shape: 'border-radius: 12px;'
            });
        @endif
    });
</script>
@endsection