@extends('layouts.absen')

@section('content')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="/dashboard" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">E-Form Dokumentasi Magang</div>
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

                <form action="/absen/save-dokumentasi" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Tanggal Pelaporan</label>
                            <input type="text" class="form-control" value="{{ date('d-m-Y') }}" disabled>
                        </div>
                    </div>

                    <div class="form-group basic">
                        <div class="input-wrapper">
                            <label class="label">Rincian Kegiatan Harian</label>
                            <textarea name="kegiatan" rows="6" class="form-control" placeholder="Tuliskan detail pekerjaan atau tugas magang yang Anda lakukan hari ini..." required></textarea>
                        </div>
                    </div>

                    <div class="custom-file-upload mt-3" style="border: 2px dashed #1e74fd; padding: 25px; text-align: center; border-radius: 10px; background: #f8f9fa;">
                        <input type="file" name="foto" id="file-dokumentasi" accept=".png, .jpg, .jpeg" style="display: none;">
                        <label for="file-dokumentasi" style="cursor: pointer; display: block; margin-bottom: 0;">
                            <span>
                                <ion-icon name="camera-outline" style="font-size: 45px; color: #1e74fd;"></ion-icon>
                            </span>
                            <p class="mb-0 mt-1" id="file-indicator" style="font-weight: 600; color: #555; font-size: 0.9rem;">Upload Foto Bukti Kegiatan</p>
                            <small class="text-muted d-block">(Format: JPG, JPEG, PNG. Maks: 2MB)</small>
                        </label>
                    </div>

                    <div class="form-group basic mt-4">
                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-sm">Kirim Dokumentasi Harian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Script interaktif untuk mengubah teks panduan saat gambar berhasil dipilih anak magang
    document.getElementById('file-dokumentasi').addEventListener('change', function() {
        var statusNamaFile = this.files[0] ? this.files[0].name : "Upload Foto Bukti Kegiatan";
        document.getElementById('file-indicator').innerText = statusNamaFile;
        document.getElementById('file-indicator').style.color = "#28a745";
    });
</script>
@endsection