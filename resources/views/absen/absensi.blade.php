@extends('layouts.absen')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="/dashboard" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Live Absensi GPS</div>
    <div class="right"></div>
</div>
@endsection

<style>
    /* Menggunakan CSS Bawaan Asli Agar Proporsional dan Muat 1 Layar */
    .webcam,
    .webcam video{
        display : inline-block;
        width : 100% !important;
        margin : auto;
        height : auto !important;
        border-radius : 15px;
    }
    #map { 
        height: 180px; 
        border-radius: 15px;
        margin-bottom: 20px;
    }
</style>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

@section('content')
<div class="row" style="margin-top:70px">
    <div class="col">
        <input type="hidden" id="lokasi">
        <div class="webcam"></div>
    </div>
</div>
<div class="row">
    <div class="col">
        @if ($cek > 0)
            <button id="takeabsen" style="margin-top: 10px" class="btn btn-danger btn-block">
                <ion-icon name="camera-outline"></ion-icon>
                Absen pulang
            </button>    
        @else
            <button id="takeabsen" style="margin-top: 10px" class="btn btn-primary btn-block">
                <ion-icon name="camera-outline"></ion-icon>
                Absen masuk
            </button>   
        @endif
    </div>
</div>

<div class="row mt-2">
    <div class="col">
        <div id="map"></div>
    </div>
</div>
@endsection

@push('webscript')
<script>
    Webcam.set({
        height : 480,
        width : 640,
        image_format : 'jpeg',
        jpeg_quality : 80
    });

    Webcam.attach('.webcam');

    var lokasi = document.getElementById('lokasi');
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(successCallback, errorsCallback);
    }

    function successCallback(position){
        lokasi.value = position.coords.latitude+","+position.coords.longitude;
        var map = L.map('map').setView([position.coords.latitude, position.coords.longitude], 15);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        var marker = L.marker([position.coords.latitude, position.coords.longitude]).addTo(map);
        var circle = L.circle([-6.1829160597050175, 106.84289979071363], {
            color: 'red',
            fillColor: '#f03',
            fillOpacity: 0.5,
            radius: 100
        }).addTo(map);
    }

    function getCurrentTimeFormatted() {
        const currentTime = new Date();
        const hours = currentTime.getHours().toString().padStart(2, '0');
        const minutes = currentTime.getMinutes().toString().padStart(2, '0');
        const seconds = currentTime.getSeconds().toString().padStart(2, '0');
        return `${hours}:${minutes}:${seconds}`;
    }

    const formattedTime = getCurrentTimeFormatted();

    function errorsCallback(){
        Swal.fire({
            icon: 'error',
            title: 'GPS Tidak Ditemukan!',
            text: 'Gagal mengambil lokasi GPS. Pastikan izin lokasi (Location) aktif di browser Anda!',
            confirmButtonColor: '#e11d48'
        });
    }

    $('#takeabsen').click(function(e){
        // Mencegah double klik
        var originalBtn = $(this).html();
        $(this).html('<ion-icon name="sync-outline" class="spin"></ion-icon> Memproses...');
        $(this).prop('disabled', true);

        Webcam.snap(function(uri) {
            image = uri;
        });
        var lokasi = $('#lokasi').val();
        
        $.ajax({
            type : 'POST',
            url : '/absen/saveAbsen/',
            data : {
                _token: "{{ csrf_token() }}",
                image: image,
                lokasi: lokasi,
                formattedTime: formattedTime
            },
            cache: false,
            success: function(response){
                if(response.success){
                    // MENGAMBIL PESAN PINTAR DARI CONTROLLER (Keterlambatan/Lama Kerja)
                    var message = response.message || 'Absen Berhasil!'; 
                    
                    Swal.fire({
                        title: 'Notifikasi',
                        html: message.replace(/\n/g, '<br>'), 
                        icon: 'success',
                        confirmButtonColor: '#10b981',
                        confirmButtonText: 'Ok'
                    }).then((result) => {
                        location.href = '/dashboard';
                    });

                    setTimeout(function(){
                        location.href = '/dashboard';
                    }, 4000);
                }
            },
            error: function(xhr) {
                // Kembalikan tombol seperti semula jika gagal
                $('#takeabsen').html(originalBtn);
                $('#takeabsen').prop('disabled', false);

                var res = xhr.responseJSON;
                var errorMsg = 'Terjadi kesalahan sistem. Silahkan coba lagi.';
                
                if (res && res.error) {
                    errorMsg = res.error; 
                }

                Swal.fire({
                    title: 'Absen Ditolak!',
                    html: errorMsg.replace(/\n/g, '<br>'), 
                    icon: 'error',
                    confirmButtonColor: '#e11d48',
                    confirmButtonText: 'Ok Mengerti'
                });
            }
        });
    });
</script>
@endpush