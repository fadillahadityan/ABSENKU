@include('admin.layouts.header')
<div class="page-wrapper">
    <div class="page-header d-print-none">
      <div class="container-xl">
        <div class="row g-2 align-items-center">
          <div class="col">
            <h2 class="page-title">Monitoring E-Form Dokumentasi</h2>
          </div>
        </div>
      </div>
    </div>
    
    <div class="page-body">
      <div class="container-xl">
        <div class="card shadow-sm">
          <div class="table-responsive">
            <table class="table table-vcenter card-table table-striped">
              <thead>
                <tr>
                  <th>Nama Karyawan</th>
                  <th>NIP & Jabatan</th>
                  <th>Tanggal Form</th>
                  <th>Keterangan / Kegiatan</th>
                  <th class="w-1">Aksi Dokumen</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($dataEform as $eform)
                <tr>
                  <td>
                    <div class="font-weight-medium">{{ $eform->nama_lengkap }}</div>
                  </td>
                  <td class="text-muted">
                    {{ $eform->NIP ?? $eform->nip }} <br> {{ $eform->jabatan }}
                  </td>
                  <td>{{ date('d-m-Y H:i', strtotime($eform->created_at ?? now())) }}</td>
                  <td class="text-muted">{{ $eform->keterangan ?? 'Tidak ada keterangan' }}</td>
                  <td>
                    @php
                        // Menentukan nama file (mengambil dari file_dokumen atau foto)
                        $namaFile = $eform->file_dokumen ?? $eform->foto;
                    @endphp
                    
                    @if(!empty($namaFile))
                       <a href="{{ asset('storage/uploads/eform/' . $namaFile) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                         Lihat Dokumen
                       </a>
                    @else
                       <span class="badge bg-secondary text-white">Tidak ada lampiran</span>
                    @endif
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">Belum ada data E-Form yang masuk.</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
</div>

@include('admin.layouts.footer')
@include('admin.layouts.script')
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
</body>
</html>