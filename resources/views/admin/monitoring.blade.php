@include('admin.layouts.header')
<style>
    /* Custom Styling Premium */
    .table-premium thead th {
        background: transparent;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #6c7a91;
        font-weight: 600;
        border-bottom: 2px solid #f1f5f9;
        padding-top: 1rem;
        padding-bottom: 1rem;
        vertical-align: middle;
    }
    .table-premium tbody td {
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        padding-top: 1rem;
        padding-bottom: 1rem;
    }
    .card-premium {
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        border-radius: 12px;
    }
    .search-modern input {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
    }
    .search-modern input:focus {
        background-color: #fff;
        border-color: #cbd5e1;
        box-shadow: 0 0 0 3px rgba(24, 119, 242, 0.1);
    }
    .avatar-inisial {
        border-radius: 30%; 
        color: #0284c7; 
        font-weight: bold; 
        background-color: #e0f2fe;
    }
</style>

<div class="page-wrapper">
    <!-- Header Halaman -->
    <div class="page-header d-print-none mt-4">
      <div class="container-xl">
        <div class="row g-2 align-items-center">
          <div class="col">
            <h2 class="page-title fs-2 fw-bold text-dark">
              Monitoring Absensi Harian
            </h2>
            <div class="text-muted mt-1" style="font-size: 0.9rem;">Pantau kehadiran dan lokasi peserta magang secara real-time.</div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="page-body">
      <div class="container-xl">
          <div class="col-12">
            <div class="card card-premium">
              
              <!-- Header Card (Pencarian Tanggal) -->
              <div class="card-body border-bottom py-3">
                <form action="/monitoring/absen" method="GET">
                  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="text-muted" style="font-size: 0.85rem;">
                      Data kehadiran per tanggal: <strong class="text-dark">{{ date('d F Y', strtotime($tanggal)) }}</strong>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <a href="/monitoring/absen" class="btn btn-icon btn-outline-secondary" style="border-radius: 8px;" title="Reset ke Hari Ini">
                           <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-refresh" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" /><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" /></svg>
                        </a>
                        <div class="search-modern w-100" style="max-width: 200px;">
                          <div class="input-icon">
                            <span class="input-icon-addon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M11 15h1" /><path d="M12 15v3" /></svg>
                            </span>
                            <input type="date" name="search" id="tanggal" value="{{ $tanggal }}" class="form-control">
                          </div>
                        </div>
                        <button type="submit" class="btn btn-primary shadow-sm" style="border-radius: 8px;">Cari</button>
                    </div>
                  </div>
                </form>
              </div>

              <!-- Area Tabel (Pengaturan Lebar Presisi) -->
              <div class="table-responsive" style="min-height: 400px;">
                <table class="table table-premium table-vcenter table-mobile-md table-nowrap mb-0" style="table-layout: fixed; width: 100%;">
                  <thead>
                    <tr>
                      <th class="text-center" style="width: 5%;">No</th>
                      <th style="width: 30%;">Detail Peserta</th>
                      <th class="text-center" style="width: 15%;">Absen Masuk</th>
                      <th class="text-center" style="width: 15%;">Absen Pulang</th>
                      <th class="text-center" style="width: 15%;">Status</th>
                      <th class="text-center" style="width: 20%;">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($presensi as $key => $item)
                    <tr>
                      <td class="text-center text-muted">{{ $key + 1 }}</td>
                      <td data-label="Peserta">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-md avatar-inisial me-3">
                                {{ substr($item->nama_lengkap, 0, 2) }}
                            </div>
                            <div class="text-truncate">
                                <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.95rem;">{{$item->nama_lengkap}}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.8rem;">{{ $item->NIP ?? $item->nip }} • {{$item->jabatan}}</div>
                            </div>
                        </div>
                      </td>
                      <td class="text-center" data-label="Masuk">
                        <div class="fw-bold text-success" style="font-size: 0.95rem;">{{ $item->jam_in ?? '--:--' }}</div>
                      </td>
                      <td class="text-center" data-label="Pulang">
                         <div class="fw-bold text-danger" style="font-size: 0.95rem;">{{ $item->jam_out ?? '--:--' }}</div>
                      </td>
                      <td class="text-center" data-label="Status">
                         @if ($item->status == 'Tepat Waktu')
                            <span class="badge bg-green-lt px-2 py-1" style="border-radius: 6px;">Tepat Waktu</span>
                         @elseif ($item->status == 'Terlambat')
                            <span class="badge bg-red-lt px-2 py-1" style="border-radius: 6px;">Terlambat</span>
                         @else
                            <span class="badge bg-secondary-lt px-2 py-1" style="border-radius: 6px;">{{ $item->status ?? '-' }}</span>
                         @endif
                      </td>
                      <td class="text-center">
                          <!-- Tombol Detail yang Diperbesar & Ditambah Ikon -->
                          <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modal-large{{$item->id}}" style="border-radius: 8px; font-weight: 500; padding: 0.4rem 1rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye me-2" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>
                            Lihat Detail
                          </button>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="6" class="text-center py-5">
                        <div class="text-muted">
                           <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-x" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="#cbd5e1" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M10 16l4 4" /><path d="M14 16l-4 4" /></svg>
                           <h4 class="mt-3 mb-1 fw-medium text-secondary">Belum Ada Absensi</h4>
                           <p class="text-muted" style="font-size: 0.85rem;">Tidak ada rekam kehadiran pada tanggal ini.</p>
                        </div>
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


{{-- Modal Detail Absensi Premium --}}
@if(is_iterable($presensi))
    @foreach ($presensi as $item)
    <div class="modal modal-blur fade" id="modal-large{{$item->id}}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                
                <div class="modal-header border-bottom px-4 py-3 bg-light">
                    <div>
                        <h5 class="modal-title mb-0 fs-3 fw-bold text-dark">Detail Kehadiran</h5>
                        <div class="text-muted mt-1" style="font-size: 0.85rem;">{{ $item->nama_lengkap }} • {{ date('d F Y', strtotime($item->tgl_absen ?? date('Y-m-d'))) }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        @if ($item->status == 'Tepat Waktu')
                            <span class="badge bg-success-lt px-3 py-2 fs-5 rounded-pill shadow-sm border border-success">Kehadiran: Tepat Waktu</span>
                        
                        @elseif ($item->status == 'Terlambat')
                            {{-- LOGIKA JAM, MENIT, DETIK UNTUK KETERLAMBATAN --}}
                            @php
                                $teks_telat = "0 Detik";
                                if (!empty($item->jam_in)) {
                                    $waktu_masuk = strtotime($item->jam_in);
                                    $waktu_batas = strtotime("08:00:00");
                                    
                                    if ($waktu_masuk > $waktu_batas) {
                                        $selisih = $waktu_masuk - $waktu_batas;
                                        
                                        $jam   = floor($selisih / 3600);
                                        $menit = floor(($selisih % 3600) / 60);
                                        $detik = $selisih % 60;
                                        
                                        $teks_telat = "";
                                        if($jam > 0) {
                                            $teks_telat .= $jam . " Jam ";
                                        }
                                        if($menit > 0 || $jam > 0) {
                                            $teks_telat .= $menit . " Menit ";
                                        }
                                        $teks_telat .= $detik . " Detik";
                                    }
                                }
                            @endphp
                            <span class="badge bg-danger-lt px-3 py-2 fs-5 rounded-pill shadow-sm border border-danger">Terlambat: {{ $teks_telat }}</span>
                        
                        @else
                            <span class="badge bg-secondary-lt px-3 py-2 fs-5 rounded-pill shadow-sm border">{{ $item->status ?? 'Tidak Diketahui' }}</span>
                        @endif
                    </div>

                    <div class="row g-4">
                        <!-- Kotak Absen Masuk -->
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm" style="border-radius: 10px; overflow: hidden; background-color: #f8fafc;">
                                <div class="card-header bg-success text-center py-2 border-0">
                                    <h3 class="card-title m-0 text-white fw-bold w-100 fs-4">ABSEN MASUK</h3>
                                </div>
                                <div class="bg-dark text-center" style="height: 200px; position: relative;">
                                    @if(!empty($item->foto_in))
                                        <img src="{{ asset('foto-absensi/' . $item->foto_in) }}" class="w-100 h-100" style="object-fit: cover;" alt="Foto Masuk" onerror="this.onerror=null;this.src='https://via.placeholder.com/400x200/e9ecef/6c757d?text=Gambar+Tidak+Tersedia';">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 w-100 text-white-50 bg-secondary">
                                            Belum Ada Foto Masuk
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body text-center p-3">
                                    <h2 class="fw-bold text-dark mb-1" style="font-size: 2rem;">{{$item->jam_in ?? '--:--'}}</h2>
                                    <p class="text-muted mb-3" style="font-size: 0.85rem;">Waktu Masuk</p>
                                    @if(!empty($item->lokasi_masuk))
                                        <a href="https://www.google.com/search?q={{$item->lokasi_masuk}}" target="_blank" class="btn btn-sm btn-success w-100 fw-medium" style="border-radius: 6px;">Lihat Peta Lokasi</a>
                                    @else
                                        <button class="btn btn-sm btn-secondary w-100 fw-medium" style="border-radius: 6px;" disabled>Lokasi Tidak Ditemukan</button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Kotak Absen Pulang -->
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm" style="border-radius: 10px; overflow: hidden; background-color: #f8fafc;">
                                <div class="card-header bg-danger text-center py-2 border-0">
                                    <h3 class="card-title m-0 text-white fw-bold w-100 fs-4">ABSEN PULANG</h3>
                                </div>
                                <div class="bg-dark text-center" style="height: 200px; position: relative;">
                                    @if(!empty($item->foto_out))
                                        <img src="{{ asset('foto-absensi/' . $item->foto_out) }}" class="w-100 h-100" style="object-fit: cover;" alt="Foto Pulang" onerror="this.onerror=null;this.src='https://via.placeholder.com/400x200/e9ecef/6c757d?text=Gambar+Tidak+Tersedia';">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 w-100 text-white-50 bg-secondary">
                                            Belum Ada Foto Pulang
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body text-center p-3">
                                    <h2 class="fw-bold text-dark mb-1" style="font-size: 2rem;">{{$item->jam_out ?? '--:--'}}</h2>
                                    <p class="text-muted mb-3" style="font-size: 0.85rem;">Waktu Pulang</p>
                                    @if(!empty($item->lokasi_keluar))
                                        <a href="https://www.google.com/search?q={{$item->lokasi_keluar}}" target="_blank" class="btn btn-sm btn-danger w-100 fw-medium" style="border-radius: 6px;">Lihat Peta Lokasi</a>
                                    @else
                                        <button class="btn btn-sm btn-secondary w-100 fw-medium" style="border-radius: 6px;" disabled>Lokasi Tidak Ditemukan</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- LOGIKA TOTAL JAM KERJA (DITINGKATKAN TANPA QUERY DATABASE) --}}
                    @php
                        $teks_total_kerja = "0 Menit";
                        if(!empty($item->jam_in) && !empty($item->jam_out)) {
                            $w_masuk = strtotime($item->jam_in);
                            $w_pulang = strtotime($item->jam_out);
                            $selisih_kerja = $w_pulang - $w_masuk;
                            
                            $j_kerja = floor($selisih_kerja / 3600);
                            $m_kerja = floor(($selisih_kerja % 3600) / 60);
                            $d_kerja = $selisih_kerja % 60;
                            
                            $teks_total_kerja = "";
                            if($j_kerja > 0) {
                                $teks_total_kerja .= $j_kerja . " Jam ";
                            }
                            if($m_kerja > 0 || $j_kerja > 0) {
                                $teks_total_kerja .= $m_kerja . " Menit ";
                            }
                            $teks_total_kerja .= $d_kerja . " Detik";
                        }
                    @endphp
                    
                    <div class="alert bg-primary-lt mt-4 mb-0 border-0 shadow-sm text-center py-3" style="border-radius: 8px;">
                        <div class="d-flex justify-content-center align-items-center">
                            <h4 class="alert-title m-0 text-primary">Peserta berada di tempat kerja selama <strong class="fs-4">{{ $teks_total_kerja }}</strong></h4>
                        </div>
                    </div>

                </div>
                
                <div class="modal-footer bg-light border-top-0 rounded-bottom-3 py-3">
                    <button type="button" class="btn btn-secondary px-4 fw-medium" data-bs-dismiss="modal" style="border-radius: 6px;">Tutup Detail</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@endif

@include('admin.layouts.footer')
@include('admin.layouts.script')
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>