@extends('layouts.absen')

@section('content')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="/dashboard" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Edit Profil</div>
    <div class="right"></div>
</div>
<div id="appCapsule" style="margin-top: 56px;">
    <div class="section mt-2">
        <div class="card">
            <div class="card-body">
                @if(Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ Session::get('success') }}
                    </div>
                @endif
                @if(Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ Session::get('error') }}
                    </div>
                @endif

                <form action="/absen/updateProfil" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="custom-file-upload mt-2" style="border: 2px dashed #1e74fd; padding: 25px; text-align: center; border-radius: 10px; background: #f8f9fa;">
                        <input type="file" name="foto" id="file-foto" accept=".png, .jpg, .jpeg" style="display: none;">
                        <label for="file-foto" style="cursor: pointer; display: block; margin-bottom: 0;">
                            <span>
                                <ion-icon name="camera-outline" style="font-size: 45px; color: #1e74fd;"></ion-icon>
                            </span>
                            <p class="mb-0 mt-1" id="file-indicator" style="font-weight: 600; color: #555; font-size: 0.9rem;">Tap untuk ganti Foto Profil</p>
                            <small class="text-muted d-block">(Format: JPG, JPEG, PNG. Maks: 2MB)</small>
                        </label>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_lengkap" value="{{ $karyawan->nama_lengkap }}" required>
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Nomor HP</label>
                            <input type="number" class="form-control" name="no_hp" value="{{ $karyawan->no_hp ?? '' }}" placeholder="Masukkan Nomor HP Aktif" required>
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Jabatan</label>
                            <input type="text" class="form-control" value="{{ $karyawan->jabatan }}" style="background-color: #e9ecef; color: #6c757d; cursor: not-allowed;" disabled>
                            <small class="text-muted d-block mt-1">Jabatan hanya dapat diubah melalui Admin</small>
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Password Baru (Opsional)</label>
                            <input type="password" class="form-control" name="password" placeholder="Isi hanya jika ingin ganti password">
                        </div>
                    </div>

                    <div class="form-group basic mt-4">
                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-sm">Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('file-foto').addEventListener('change', function() {
        var statusNamaFile = this.files[0] ? this.files[0].name : "Tap untuk ganti Foto Profil";
        document.getElementById('file-indicator').innerText = statusNamaFile;
        document.getElementById('file-indicator').style.color = "#28a745";
    });
</script>
@endsection