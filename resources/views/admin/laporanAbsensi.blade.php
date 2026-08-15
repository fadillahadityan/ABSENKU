@include('admin.layouts.header')

<!-- Tambahkan Library Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .card-premium {
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border-radius: 12px;
        transition: transform 0.2s ease-in-out;
    }
    .card-premium:hover {
        transform: translateY(-5px);
    }
    .form-select, .form-control {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        padding: 0.6rem 1rem;
    }
    .form-select:focus, .form-control:focus {
        background-color: #ffffff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    .btn-cetak {
        border-radius: 8px;
        padding: 0.6rem 1rem;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Modifikasi Select2 agar stylenya menyatu dengan form Tabler modern */
    .select2-container .select2-selection--single {
        height: 42px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background-color: #f8fafc !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 42px !important;
        color: #1e293b !important;
        padding-left: 1rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 10px;
    }
    .select2-search__field {
        border-radius: 6px !important;
        border: 1px solid #cbd5e1 !important;
    }
    .select2-results__option--highlighted {
        background-color: #3b82f6 !important;
    }
</style>

<div class="page-wrapper">
    <!-- Header Halaman -->
    <div class="page-header d-print-none mt-4 mb-4">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title fs-2 fw-bold text-dark">
                        Pusat Cetak Laporan
                    </h2>
                    <div class="text-muted mt-1" style="font-size: 0.9rem;">
                        Pilih jenis laporan kehadiran yang ingin Anda unduh atau cetak (PDF).
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="row row-cards">
                
                <!-- KOTAK 1: CETAK LAPORAN INDIVIDU -->
                <div class="col-md-6 mb-4">
                    <div class="card card-premium h-100 bg-white">
                        <div class="card-header border-bottom py-3 d-flex align-items-center bg-transparent">
                            <span class="avatar bg-primary-lt text-primary rounded me-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4" /><path d="M15 19l2 2l4 -4" /></svg>
                            </span>
                            <h3 class="card-title fw-bold text-dark m-0">Laporan Individu</h3>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('cetak.laporan') }}" method="POST" target="_blank">
                                @csrf
                                <div class="mb-4">
                                    <label class="form-label text-muted fw-semibold">Pilih Peserta Magang</label>
                                    <!-- ID khusus ditambahkan di sini untuk memanggil Library Select2 -->
                                    <select name="nip" id="searchable-dropdown" class="form-select" required>
                                        <option value="" disabled selected>-- Ketik untuk mencari NIP / Nama --</option>
                                        @foreach($karyawan as $k)
                                            <option value="{{ $k->NIP }}">{{ $k->NIP }} - {{ $k->nama_lengkap }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="row">
                                    <div class="col-6 mb-4">
                                        <label class="form-label text-muted fw-semibold">Bulan</label>
                                        <select name="bulan" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Bulan --</option>
                                            @foreach($namaBulan as $key => $bulan)
                                                @if($key > 0)
                                                    <option value="{{ str_pad($key, 2, '0', STR_PAD_LEFT) }}">{{ $bulan }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6 mb-4">
                                        <label class="form-label text-muted fw-semibold">Tahun</label>
                                        <select name="tahun" class="form-select" required>
                                            @for($y = date('Y'); $y >= 2023; $y--)
                                                <option value="{{ $y }}">{{ $y }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 btn-cetak mt-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-printer me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" /><path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" /><path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" /></svg>
                                    Cetak Dokumen PDF
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- KOTAK 2: CETAK REKAPITULASI KESELURUHAN -->
                <div class="col-md-6 mb-4">
                    <div class="card card-premium h-100 bg-white">
                        <div class="card-header border-bottom py-3 d-flex align-items-center bg-transparent">
                            <span class="avatar bg-success-lt text-success rounded me-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-table" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 5a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-14z" /><path d="M3 10h18" /><path d="M10 3v18" /></svg>
                            </span>
                            <h3 class="card-title fw-bold text-dark m-0">Rekapitulasi Bulanan</h3>
                        </div>
                        <div class="card-body p-4">
                            <div class="alert alert-info bg-light border-0 text-muted mb-4" style="border-radius: 8px; font-size: 0.85rem;">
                                Menghasilkan tabel rekapitulasi 31 hari dalam format kertas <b>Landscape</b> untuk memantau performa absensi seluruh peserta sekaligus.
                            </div>

                            <form action="{{ route('cetak.rekapan') }}" method="POST" target="_blank">
                                @csrf
                                <div class="row mt-2">
                                    <div class="col-6 mb-4">
                                        <label class="form-label text-muted fw-semibold">Pilih Bulan</label>
                                        <select name="bulan" class="form-select" required>
                                            <option value="" disabled selected>-- Pilih Bulan --</option>
                                            @foreach($namaBulan as $key => $bulan)
                                                @if($key > 0)
                                                    <option value="{{ str_pad($key, 2, '0', STR_PAD_LEFT) }}">{{ $bulan }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6 mb-4">
                                        <label class="form-label text-muted fw-semibold">Pilih Tahun</label>
                                        <select name="tahun" class="form-select" required>
                                            @for($y = date('Y'); $y >= 2023; $y--)
                                                <option value="{{ $y }}">{{ $y }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success w-100 btn-cetak mt-2" style="margin-top: 15px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-report me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697" /><path d="M18 14v4h4" /><path d="M18 11v-4a2 2 0 0 0 -2 -2h-2" /><path d="M8 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M8 11h4" /><path d="M8 15h3" /></svg>
                                    Cetak Rekap Keseluruhan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@include('admin.layouts.footer')
@include('admin.layouts.script')
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>

<!-- Mengimpor JQuery & Library Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Menerapkan fitur Searchable pada Dropdown Pilih Peserta
        $('#searchable-dropdown').select2({
            placeholder: "-- Ketik NIP atau Nama Peserta --",
            allowClear: true,
            width: '100%'
        });
    });
</script>
</body>
</html>