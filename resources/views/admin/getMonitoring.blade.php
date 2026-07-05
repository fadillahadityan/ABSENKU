@include('admin.layouts.header')

<div class="page-wrapper">
    <div class="page-header d-print-none">
      <div class="container-xl">
        <div class="row g-2 align-items-center">
          <div class="col">
            <h2 class="page-title">
              Monitoring Absensi Karyawan
            </h2>
          </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-11">
                                <div class="input-icon mb-3">
                                    <form action="/getMonitoring/absen" method="POST">
                                        @csrf
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-event" width="28" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" /><path d="M16 3l0 4" /><path d="M8 3l0 4" /><path d="M4 11l16 0" /><path d="M8 15h2v2h-2z" /></svg>
                                        </span>
                                        <input type="date" name="search" id="tanggal" value="" class="form-control" placeholder="Tanggal Absensi">
                                    
                                </div>
                            </div>
                            <div class="col-1">
                                <div class="input-group">
                                    <button type="submit" class="btn btn-outline-info">
                                       Cari
                                    </button>
                                </div>
                            </div>
                        </form>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr class="text-center">
                                            <th>NO</th>
                                            <th>NIP</th>
                                            <th>Nama Karyawan</th>
                                            <th>Jabatan</th>
                                            <th>Jam Masuk</th>
                                            <th>Lokasi Masuk</th>
                                            <th>Jam Pulang</th>
                                            <th>Lokasi Pulang</th>
                                            <th>Detail</th>
                                        </tr>
                                    </thead>

                                    <tbody id="loadpresensi" class="text-center">
                                            @forelse ($presensi as $item)
                                            <tr>
                                                <td>{{ $item->id }}</td>
                                                <td>{{ $item->NIP ?? $item->nip }}</td>
                                                <td>{{ $item->nama_lengkap }}</td>
                                                <td>{{ $item->jabatan}}</td>
                                                <td>{{ $item->jam_in}}</td>
                                                <td>{{ $item->lokasi_masuk ?? '-'}}</td>
                                                <td>{{ $item->jam_out}}</td>
                                                <td>{{ $item->lokasi_keluar ?? '-'}}</td>
                                                <td>  
                                                  <a href="#" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modal-large{{$item->id}}">
                                                    Selengkapnya
                                                  </a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted py-3">Data tidak ditemukan.</td>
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
    </div>
</div>


{{-- Modal Detail dengan Path Foto Langsung ke Public --}}
@if(is_iterable($presensi))
    @foreach ($presensi as $item)
    <div class="modal modal-blur fade" id="modal-large{{$item->id}}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg rounded-3">
                
                <div class="modal-header bg-primary text-white" style="border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                    <h5 class="modal-title mb-0 fs-3 fw-bold">
                        Detail Absensi: {{ $item->nama_lengkap }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body bg-light p-3">
                    <div class="text-center mb-3">
                        @if ($item->status == 'Tepat Waktu')
                            <span class="badge bg-success px-3 py-2 fs-5 rounded-pill shadow-sm">Kehadiran: Tepat Waktu</span>
                        @elseif ($item->status == 'Terlambat')
                            <span class="badge bg-danger px-3 py-2 fs-5 rounded-pill shadow-sm">Terlambat: {{$item->keterlambatan ?? 0}} Menit</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 fs-5 rounded-pill shadow-sm">Status: {{ $item->status ?? 'Tidak Diketahui' }}</span>
                        @endif
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm overflow-hidden">
                                <div class="card-header bg-success-lt text-center py-2 border-0">
                                    <h3 class="card-title m-0 text-success fw-bold w-100 fs-4">ABSEN MASUK</h3>
                                </div>
                                <div class="bg-dark text-center" style="height: 180px; overflow: hidden; position: relative;">
                                    @if(!empty($item->foto_in))
                                        <img src="{{ asset('foto-absensi/' . $item->foto_in) }}" class="w-100 h-100" style="object-fit: cover;" alt="Foto Masuk" onerror="this.onerror=null;this.src='https://via.placeholder.com/400x180/e9ecef/6c757d?text=Gambar+Tidak+Tersedia';">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 w-100 text-white-50 bg-secondary">
                                            Belum Ada Foto Masuk
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body text-center p-2">
                                    <h2 class="fw-bold text-dark mb-0">{{$item->jam_in ?? '--:--:--'}}</h2>
                                    <p class="text-muted mb-2" style="font-size: 0.85rem;">Waktu Masuk</p>
                                    @if(!empty($item->lokasi_masuk))
                                        <a href="https://www.google.com/search?q={{$item->lokasi_masuk}}" target="_blank" class="btn btn-sm btn-outline-success w-100 rounded-pill">Buka Peta Lokasi</a>
                                    @else
                                        <button class="btn btn-sm btn-secondary w-100 rounded-pill" disabled>Lokasi Kosong</button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm overflow-hidden">
                                <div class="card-header bg-danger-lt text-center py-2 border-0">
                                    <h3 class="card-title m-0 text-danger fw-bold w-100 fs-4">ABSEN PULANG</h3>
                                </div>
                                <div class="bg-dark text-center" style="height: 180px; overflow: hidden; position: relative;">
                                    @if(!empty($item->foto_out))
                                        <img src="{{ asset('foto-absensi/' . $item->foto_out) }}" class="w-100 h-100" style="object-fit: cover;" alt="Foto Pulang" onerror="this.onerror=null;this.src='https://via.placeholder.com/400x180/e9ecef/6c757d?text=Gambar+Tidak+Tersedia';">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 w-100 text-white-50 bg-secondary">
                                            Belum Ada Foto Pulang
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body text-center p-2">
                                    <h2 class="fw-bold text-dark mb-0">{{$item->jam_out ?? '--:--:--'}}</h2>
                                    <p class="text-muted mb-2" style="font-size: 0.85rem;">Waktu Pulang</p>
                                    @if(!empty($item->lokasi_keluar))
                                        <a href="https://www.google.com/search?q={{$item->lokasi_keluar}}" target="_blank" class="btn btn-sm btn-outline-danger w-100 rounded-pill">Buka Peta Lokasi</a>
                                    @else
                                        <button class="btn btn-sm btn-secondary w-100 rounded-pill" disabled>Lokasi Kosong</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @php
                        $totalJam = 0;
                        if(!empty($item->jam_in) && !empty($item->jam_out)) {
                            $totalJam = DB::table('absen')->where('id', $item->id)
                                        ->sum(DB::raw('TIME_TO_SEC(TIMEDIFF(jam_out, jam_in)) / 60'));
                        }
                    @endphp
                    
                    <div class="alert alert-info mt-3 mb-0 border-0 shadow-sm text-center py-2">
                        <div class="d-flex justify-content-center align-items-center">
                            <h4 class="alert-title m-0">Karyawan berada di tempat kerja selama <strong>{{ number_format($totalJam) }} Menit</strong></h4>
                        </div>
                    </div>

                </div>
                
                <div class="modal-footer bg-white border-top-0 rounded-bottom-3 py-2">
                    <button type="button" class="btn btn-primary w-100 rounded-pill" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@endif

<style>
  #map { height: 180px; }
  #mapPulang { height: 180px; }
</style>

@include('admin.layouts.footer')
@include('admin.layouts.script')
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>