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
    .avatar-inisial {
        border-radius: 30%; 
        color: #0284c7; 
        font-weight: bold; 
        background-color: #e0f2fe;
    }
    
    /* Styling khusus untuk Kotak Pesan Alasan */
    .quote-box {
        background-color: #f8fafc;
        border-left: 4px solid #0284c7;
        border-radius: 0 12px 12px 0;
        padding: 1.5rem;
        text-align: left;
    }
</style>

<div class="page-wrapper">
    <!-- Header Halaman -->
    <div class="page-header d-print-none mt-4">
      <div class="container-xl">
        <div class="row g-2 align-items-center">
          <div class="col">
            <h2 class="page-title fs-2 fw-bold text-dark">
              Persetujuan Izin & Sakit
            </h2>
            <div class="text-muted mt-1" style="font-size: 0.9rem;">Kelola dan validasi pengajuan izin peserta magang.</div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="page-body">
      <div class="container-xl">
          
          <!-- Alert Notifikasi -->
          <?php $sukses = Session::get('success'); if ($sukses) { echo '<div class="alert alert-success alert-dismissible bg-white shadow-sm border-0 border-start border-success border-4"><div class="d-flex"><div><svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg></div><div>'.$sukses.'</div></div><a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a></div>'; } ?>

          <div class="col-12">
            <div class="card card-premium">
              <div class="card-body border-bottom py-3 d-flex justify-content-between align-items-center">
                 <div class="text-muted" style="font-size: 0.85rem;">
                     Menampilkan <span class="fw-bold text-dark">{{ $dataKaryawan->firstItem() ?? 0 }}-{{ $dataKaryawan->lastItem() ?? 0 }}</span> dari {{ $dataKaryawan->total() }} pengajuan perizinan
                 </div>
              </div>

              <!-- Area Tabel -->
              <div class="table-responsive" style="min-height: 350px;">
                <table class="table table-premium table-vcenter table-mobile-md table-nowrap mb-0" style="table-layout: fixed; width: 100%;">
                  <thead>
                    <tr>
                      <th style="width: 28%;">Detail Peserta</th>
                      <th style="width: 14%;">Tanggal</th>
                      <th class="text-center" style="width: 10%;">Tipe</th>
                      <th class="text-center" style="width: 14%;">Keterangan</th>
                      <th class="text-center" style="width: 12%;">Status</th>
                      <th class="text-center" style="width: 22%;">Aksi Validasi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($dataKaryawan as $item)
                    <tr>
                      <td data-label="Peserta">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-md avatar-inisial me-3 shadow-sm">
                                {{ substr($item->pegawai->nama_lengkap ?? 'U', 0, 2) }}
                            </div>
                            <div class="text-truncate">
                                <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.95rem;">{{$item->pegawai->nama_lengkap ?? 'Nama Tidak Ditemukan'}}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.8rem;">{{ $item->NIP }} • {{$item->pegawai->jabatan ?? '-'}}</div>
                            </div>
                        </div>
                      </td>
                      <td data-label="Tanggal">
                         <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ date('d M Y', strtotime($item->tgl_izin)) }}</div>
                      </td>
                      <td class="text-center" data-label="Tipe">
                         @if($item->status == 'Izin')
                             <span class="badge bg-warning-lt px-2" style="border-radius: 4px;">Izin</span>
                         @else
                             <span class="badge bg-red-lt px-2" style="border-radius: 4px;">Sakit</span>
                         @endif
                      </td>
                      <td class="text-center" data-label="Keterangan">
                         <!-- Tombol Cek Alasan Dipercantik -->
                         <button type="button" class="btn btn-sm btn-light border shadow-sm text-secondary" data-bs-toggle="modal" data-bs-target="#modal-ket-{{$item->id}}" style="border-radius: 6px; background-color: #f8fafc;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-message-circle-2 me-1 text-primary" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 20l1.3 -3.9a9 8 0 1 1 3.4 2.9l-4.7 1" /></svg>
                            Lihat Alasan
                         </button>
                      </td>
                      
                      <!-- KOLOM STATUS -->
                      <td class="text-center" data-label="Status">
                         @if($item->status_approved == 'Sudah Tervalidasi')
                            <span class="badge bg-success-lt px-3 py-1" style="border-radius: 6px;">Disetujui</span>
                         @elseif(str_contains($item->status_approved, 'Ditolak'))
                            <span class="badge bg-danger-lt px-3 py-1" style="border-radius: 6px;">Ditolak</span>
                         @else
                            <span class="badge bg-warning-lt px-3 py-1" style="border-radius: 6px;">Menunggu</span>
                         @endif
                      </td>

                      <!-- KOLOM AKSI (TOMBOL LEBIH PREMIUM) -->
                      <td class="text-center" data-label="Aksi">
                         @if(empty($item->status_approved) || $item->status_approved == 'Belum Tervalidasi')
                            <div class="d-flex gap-2 justify-content-center">
                                <!-- Tombol Setuju (Kini memanggil Modal Konfirmasi) -->
                                <button type="button" class="btn btn-sm btn-success shadow-sm d-flex align-items-center gap-1 px-3" data-bs-toggle="modal" data-bs-target="#modal-setuju-{{$item->id}}" style="border-radius: 6px;" title="Setujui Izin">
                                   <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check m-0" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                                   Setuju
                                </button>
                                
                                <!-- Tombol Tolak (Buka Modal Tolak) -->
                                <button type="button" class="btn btn-sm btn-outline-danger shadow-sm d-flex align-items-center gap-1 px-3" data-bs-toggle="modal" data-bs-target="#modal-tolak-{{$item->id}}" style="border-radius: 6px; background-color: #fff;" title="Tolak Izin">
                                   <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-x m-0" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
                                   Tolak
                                </button>
                            </div>
                         @else
                            <div class="text-muted" style="font-size: 0.85rem;">
                               <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check {{ str_contains($item->status_approved, 'Ditolak') ? 'text-danger' : 'text-success' }}" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg> Tervalidasi
                            </div>
                         @endif
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="6" class="text-center py-5">
                        <div class="text-muted">
                           <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clipboard-check" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="#cbd5e1" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M9 14l2 2l4 -4" /></svg>
                           <h4 class="mt-3 mb-1 fw-medium text-secondary">Belum Ada Pengajuan</h4>
                           <p class="text-muted" style="font-size: 0.85rem;">Saat ini tidak ada peserta yang mengajukan izin/sakit.</p>
                        </div>
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              
              <!-- Footer Card (Pagination) -->
              <div class="card-footer bg-white border-top-0 d-flex justify-content-end py-3">
                 {{ $dataKaryawan->links('pagination::bootstrap-4') }}
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>


{{-- AREA KUMPULAN MODAL --}}
@foreach ($dataKaryawan as $item)

<!-- 1. Modal Cek Keterangan Izin (Tampilan Premium) -->
<div class="modal modal-blur fade" id="modal-ket-{{$item->id}}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.15);">
      <div class="modal-header border-bottom px-4 py-3 bg-light">
        <div>
            <h5 class="modal-title mb-0 fs-3 fw-bold text-dark">Detail Keterangan</h5>
            <div class="text-muted mt-1" style="font-size: 0.85rem;">Pengajuan oleh {{ $item->pegawai->nama_lengkap ?? 'Peserta' }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
          <!-- Info Badges -->
          <div class="d-flex align-items-center mb-3 gap-2">
              <span class="badge {{ $item->status == 'Izin' ? 'bg-warning-lt' : 'bg-red-lt' }} px-3 py-2 fs-6" style="border-radius: 6px;">Tipe: {{ $item->status }}</span>
              <span class="text-muted" style="font-size: 0.9rem;">
                 <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1 text-secondary" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /></svg>
                 Tanggal: {{ date('d M Y', strtotime($item->tgl_izin)) }}
              </span>
          </div>
          <!-- Quote Box Alasan -->
          <div class="quote-box">
             <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary mb-2 opacity-50" width="32" height="32" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 11h-4a1 1 0 0 1 -1 -1v-3a1 1 0 0 1 1 -1h3a1 1 0 0 1 1 1v6c0 2.667 -1.333 4.333 -4 5" /><path d="M19 11h-4a1 1 0 0 1 -1 -1v-3a1 1 0 0 1 1 -1h3a1 1 0 0 1 1 1v6c0 2.667 -1.333 4.333 -4 5" /></svg>
             <p class="text-dark fs-4 mb-0" style="line-height: 1.6;">{{ $item->keterangan ?? 'Tidak ada keterangan yang disertakan.' }}</p>
          </div>
          
          <!-- Jika Ditolak, tampilkan alasan penolakan admin di bawahnya -->
          @if(str_contains($item->status_approved, 'Ditolak'))
          <div class="mt-4 pt-3 border-top">
              <span class="text-danger fw-bold d-block mb-1" style="font-size: 0.85rem;">ALASAN DITOLAK:</span>
              <p class="text-muted m-0" style="font-size: 0.9rem;"><i>{{ str_replace('Ditolak: ', '', $item->status_approved) }}</i></p>
          </div>
          @endif
      </div>
      <div class="modal-footer bg-light border-top-0 py-3" style="border-radius: 0 0 12px 12px;">
         <button type="button" class="btn btn-secondary w-100 fw-medium" data-bs-dismiss="modal" style="border-radius: 6px;">Tutup Detail</button>
      </div>
    </div>
  </div>
</div>

<!-- 2. Modal Konfirmasi SETUJU Izin (Agar tidak salah pencet) -->
<div class="modal modal-blur fade" id="modal-setuju-{{$item->id}}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-success"></div>
      <form action="/perizinanKaryawan/{{$item->id}}" method="POST">
        @csrf
        <input type="hidden" name="status_approved" value="Sudah Tervalidasi">
        <div class="modal-body text-center py-5">
          <div class="mb-4">
              <span class="avatar avatar-xl bg-success-lt rounded-circle">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
              </span>
          </div>
          <h3 class="fw-bold text-dark">Setujui Pengajuan?</h3>
          <div class="text-muted">Anda akan menyetujui izin <b>{{$item->pegawai->nama_lengkap ?? 'peserta ini'}}</b> untuk tanggal {{ date('d M Y', strtotime($item->tgl_izin)) }}.</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100 fw-medium" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</a></div>
              <div class="col"><button type="submit" class="btn btn-success w-100 fw-medium" style="border-radius: 6px;">Ya, Setujui</button></div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 3. Modal Form TOLAK Izin (Lebih Mewah) -->
<div class="modal modal-blur fade" id="modal-tolak-{{$item->id}}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.15);">
      <div class="modal-header bg-danger-lt border-bottom-0 px-4 py-3">
        <h5 class="modal-title fw-bold text-danger">Tolak Pengajuan Izin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/perizinanKaryawan/{{$item->id}}" method="POST">
        @csrf
        <input type="hidden" name="status_approved" value="Ditolak">
        <div class="modal-body p-4">
          <!-- Ringkasan Info Peserta di Dalam Modal -->
          <div class="alert bg-white border shadow-sm mb-4" style="border-radius: 8px;">
             <div class="d-flex align-items-center">
                 <div class="avatar avatar-sm bg-danger-lt me-3">{{ substr($item->pegawai->nama_lengkap ?? 'U', 0, 2) }}</div>
                 <div>
                     <div class="fw-bold fs-5 text-dark">{{$item->pegawai->nama_lengkap ?? 'Peserta'}}</div>
                     <div class="text-muted" style="font-size: 0.8rem;">Tanggal Izin: {{ date('d M Y', strtotime($item->tgl_izin)) }}</div>
                 </div>
             </div>
          </div>
          
          <label class="form-label fw-semibold text-dark">Alasan Penolakan <span class="text-danger">*</span></label>
          <div class="text-muted mb-2" style="font-size: 0.85rem;">Berikan alasan logis mengapa pengajuan ini ditolak. Peserta akan melihat pesan ini.</div>
          <textarea name="alasan_tolak" class="form-control" rows="3" placeholder="Ketik alasan penolakan di sini..." required style="border-radius: 8px;"></textarea>
        </div>
        
        <div class="modal-footer bg-light border-top-0 py-3" style="border-radius: 0 0 12px 12px;">
          <a href="#" class="btn btn-link link-secondary fw-medium" data-bs-dismiss="modal">Batal</a>
          <button type="submit" class="btn btn-danger fw-medium px-4" style="border-radius: 6px;">Tolak Pengajuan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach

@include('admin.layouts.footer')
@include('admin.layouts.script')
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>