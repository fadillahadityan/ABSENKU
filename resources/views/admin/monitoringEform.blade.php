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
    
    /* Styling khusus untuk Kotak Pesan Alasan / Kegiatan */
    .quote-box {
        background-color: #f8fafc;
        border-left: 4px solid #0284c7;
        border-radius: 0 12px 12px 0;
        padding: 1.5rem;
        text-align: left;
    }

    /* Styling Pagination Laravel x Bootstrap */
    .pagination {
        margin-bottom: 0;
    }
    .page-item.active .page-link {
        background-color: #0284c7;
        border-color: #0284c7;
        color: white;
    }
</style>

<div class="page-wrapper">
    <!-- Header Halaman -->
    <div class="page-header d-print-none mt-4">
      <div class="container-xl">
        <div class="row g-2 align-items-center">
          <div class="col">
            <h2 class="page-title fs-2 fw-bold text-dark">
              Monitoring E-Form Dokumentasi
            </h2>
            <div class="text-muted mt-1" style="font-size: 0.9rem;">Kelola dan pantau laporan kegiatan harian peserta magang.</div>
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

              <!-- Area Tabel (Tinggi fix dipertahankan) -->
              <div class="table-responsive" style="min-height: 420px;">
                <table class="table table-premium table-vcenter table-mobile-md table-nowrap mb-0" style="table-layout: fixed; width: 100%;">
                  <thead>
                    <tr>
                      <th style="width: 35%;">Detail Peserta</th>
                      <th style="width: 20%;">Tanggal Laporan</th>
                      <th class="text-center" style="width: 25%;">Rincian Kegiatan</th>
                      <th class="text-center" style="width: 20%;">Lampiran Bukti</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($dataEform as $index => $eform)
                    <tr>
                      <td data-label="Peserta">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-md avatar-inisial me-3 shadow-sm">
                                {{ strtoupper(substr($eform->nama_lengkap ?? 'U', 0, 2)) }}
                            </div>
                            <div class="text-truncate">
                                <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.95rem;">{{ $eform->nama_lengkap ?? 'Nama Tidak Ditemukan' }}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.8rem;">{{ $eform->NIP ?? $eform->nip ?? '-' }} • {{ $eform->jabatan ?? 'Peserta Magang' }}</div>
                            </div>
                        </div>
                      </td>
                      
                      <td data-label="Tanggal">
                         <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ date('d M Y', strtotime($eform->created_at ?? $eform->tgl_dokumentasi ?? now())) }}</div>
                         <div class="text-muted" style="font-size: 0.8rem;">Pukul: {{ date('H:i', strtotime($eform->created_at ?? $eform->tgl_dokumentasi ?? now())) }} WIB</div>
                      </td>
                      
                      <td class="text-center" data-label="Keterangan">
                         <button type="button" class="btn btn-sm btn-light border shadow-sm text-secondary" data-bs-toggle="modal" data-bs-target="#modal-kegiatan-{{ $eform->id ?? $index }}" style="border-radius: 6px; background-color: #f8fafc;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-clipboard-text me-1 text-primary" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M9 12h6" /><path d="M9 16h6" /></svg>
                            Lihat Kegiatan
                         </button>
                      </td>
                      
                      <td class="text-center" data-label="Lampiran">
                         @php
                             $namaFile = $eform->foto ?? $eform->file_dokumen ?? null;
                         @endphp
                         
                         @if(!empty($namaFile))
                            <a href="{{ asset('uploads/dokumentasi/' . $namaFile) }}" target="_blank" class="btn btn-sm btn-primary shadow-sm px-3" style="border-radius: 6px;" title="Buka Dokumen">
                              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-photo m-0 me-1" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 8h.01" /><path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z" /><path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5" /><path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3" /></svg>
                              Lihat Foto
                            </a>
                         @else
                            <span class="badge bg-secondary-lt px-3 py-1" style="border-radius: 6px;">Tidak ada file</span>
                         @endif
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="4" class="text-center py-5">
                        <div class="text-muted">
                           <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-file-x" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="#cbd5e1" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M14 3v4a1 1 0 0 0 1 1h4"></path><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"></path><path d="M10 12l4 4m0 -4l-4 4"></path></svg>
                           <h4 class="mt-3 mb-1 fw-medium text-secondary">Belum Ada Laporan</h4>
                           <p class="text-muted" style="font-size: 0.85rem;">Saat ini belum ada data e-form dokumentasi yang disubmit.</p>
                        </div>
                      </td>
                    </tr>
                    @endforelse

                    {{-- LOGIKA BARIS BAYANGAN (GHOST ROWS) --}}
                    {{-- Berfungsi untuk mengisi kekosongan tabel jika datanya kurang dari 5 --}}
                    @if(count($dataEform) > 0 && count($dataEform) < 5)
                        @for($i = count($dataEform); $i < 5; $i++)
                        <tr>
                            <td style="height: 75px;">&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        @endfor
                    @endif

                  </tbody>
                </table>
              </div>
              
              <!-- Footer Card (Area Pagination) -->
              <div class="card-footer bg-white border-top-0 d-flex align-items-center py-3">
                 <p class="m-0 text-muted" style="font-size: 0.85rem;">
                     Menampilkan <span class="fw-bold text-dark">{{ method_exists($dataEform, 'firstItem') ? ($dataEform->firstItem() ?? 0) : 1 }}</span> 
                     sampai <span class="fw-bold text-dark">{{ method_exists($dataEform, 'lastItem') ? ($dataEform->lastItem() ?? 0) : count($dataEform) }}</span> 
                     dari <span class="fw-bold text-dark">{{ method_exists($dataEform, 'total') ? $dataEform->total() : count($dataEform) }}</span> laporan kegiatan
                 </p>
                 <div class="ms-auto">
                    @if(method_exists($dataEform, 'links'))
                        <!-- MENGGUNAKAN BOOTSTRAP 4 AGAR TIDAK ERROR -->
                        {{ $dataEform->links('pagination::bootstrap-4') }}
                    @endif
                 </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>


{{-- AREA KUMPULAN MODAL RINCIAN KEGIATAN --}}
@foreach ($dataEform as $index => $eform)
<div class="modal modal-blur fade" id="modal-kegiatan-{{ $eform->id ?? $index }}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.15);">
      <div class="modal-header border-bottom px-4 py-3 bg-light">
        <div>
            <h5 class="modal-title mb-0 fs-3 fw-bold text-dark">Detail Kegiatan</h5>
            <div class="text-muted mt-1" style="font-size: 0.85rem;">Dilaporkan oleh {{ $eform->nama_lengkap ?? 'Peserta' }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
          <!-- Info Badges -->
          <div class="d-flex align-items-center mb-3 gap-2">
              <span class="badge bg-blue-lt px-3 py-2 fs-6" style="border-radius: 6px;">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /></svg>
                  {{ date('d M Y', strtotime($eform->created_at ?? $eform->tgl_dokumentasi ?? now())) }}
              </span>
          </div>
          
          <!-- Quote Box Rincian Kegiatan -->
          <div class="quote-box">
             <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary mb-2 opacity-50" width="32" height="32" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M9 14h.01" /><path d="M9 17h.01" /><path d="M12 14l4 0" /><path d="M12 17l4 0" /></svg>
             <p class="text-dark fs-4 mb-0" style="line-height: 1.6;">{{ $eform->kegiatan ?? $eform->keterangan ?? 'Tidak ada rincian kegiatan yang dilaporkan.' }}</p>
          </div>
      </div>
      <div class="modal-footer bg-light border-top-0 py-3" style="border-radius: 0 0 12px 12px;">
         <button type="button" class="btn btn-secondary w-100 fw-medium" data-bs-dismiss="modal" style="border-radius: 6px;">Tutup Rincian</button>
      </div>
    </div>
  </div>
</div>
@endforeach

@include('admin.layouts.footer')
@include('admin.layouts.script')
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
</body>
</html>