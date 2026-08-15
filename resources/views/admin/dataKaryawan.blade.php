@include('admin.layouts.header')
<style>
    /* Custom Styling untuk Tampilan Premium */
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
    .search-modern .input-icon-addon {
        color: #94a3b8;
    }
    .search-modern input {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding-left: 2.5rem;
        background-color: #f8fafc;
    }
    .search-modern input:focus {
        background-color: #fff;
        border-color: #cbd5e1;
        box-shadow: 0 0 0 3px rgba(24, 119, 242, 0.1);
    }
    .btn-action-modern {
        color: #94a3b8;
        background: transparent;
        border: none;
        transition: all 0.2s;
    }
    .btn-action-modern:hover.edit { color: #0284c7; background: #e0f2fe; }
    .btn-action-modern:hover.delete { color: #e11d48; background: #ffe4e6; }
</style>

<div class="page-wrapper">
    <!-- Header Halaman -->
    <div class="page-header d-print-none mt-4">
      <div class="container-xl">
        <div class="row g-2 align-items-center">
          <div class="col">
            <h2 class="page-title fs-2 fw-bold text-dark">
              Data Peserta Magang
            </h2>
            <div class="text-muted mt-1" style="font-size: 0.9rem;">Kelola informasi, jabatan, dan kredensial peserta magang Anda di sini.</div>
          </div>
          <div class="col-auto ms-auto d-print-none">
            <div class="btn-list">
              <a href="#" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modal-report" style="border-radius: 8px; font-weight: 500;">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                Tambah Peserta
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="page-body">
      <div class="container-xl">
          <!-- Alert Notifikasi -->
          <?php $sukses = Session::get('success'); if ($sukses) { echo '<div class="alert alert-success alert-dismissible bg-white shadow-sm border-0 border-start border-success border-4"><div class="d-flex"><div><svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg></div><div>'.$sukses.'</div></div><a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a></div>'; } ?>
          <?php $edit = Session::get('edit'); if ($edit) { echo '<div class="alert alert-info alert-dismissible bg-white shadow-sm border-0 border-start border-info border-4"><div class="d-flex"><div><svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon text-info" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 9v4" /><path d="M12 16v.01" /></svg></div><div>'.$edit.'</div></div><a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a></div>'; } ?>
          <?php $delete = Session::get('delete'); if ($delete) { echo '<div class="alert alert-danger alert-dismissible bg-white shadow-sm border-0 border-start border-danger border-4"><div class="d-flex"><div><svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 9v2m0 4v.01" /></svg></div><div>'.$delete.'</div></div><a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a></div>'; } ?>

          <div class="col-12">
            <div class="card card-premium">
              <!-- Header Card (Toolbar & Pencarian) -->
              <div class="card-body border-bottom py-3">
                <form action="/dataKaryawan" method="GET">
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted" style="font-size: 0.85rem;">
                      Menampilkan <span class="fw-bold text-dark">{{ $dataKaryawan->firstItem() ?? 0 }}-{{ $dataKaryawan->lastItem() ?? 0 }}</span> dari {{ $dataKaryawan->total() }} peserta
                    </div>
                    <div class="search-modern w-100" style="max-width: 300px;">
                      <div class="input-icon">
                        <span class="input-icon-addon">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
                        </span>
                        <input type="text" name="nama_karyawan" class="form-control" placeholder="Cari nama peserta..." value="{{ request('nama_karyawan') }}">
                      </div>
                    </div>
                  </div>
                </form>
              </div>

              <!-- Area Tabel -->
              <div class="table-responsive" style="min-height: 400px;">
                <table class="table table-premium table-vcenter table-mobile-md table-nowrap mb-0">
                  <thead>
                    <tr>
                      <th class="w-1">Profil</th>
                      <th>Detail Peserta</th>
                      <th>No. Induk & Jabatan</th>
                      <th>Kontak</th>
                      <th>Status</th>
                      <th class="text-center w-1">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($dataKaryawan as $karyawan)
                    <tr>
                      <td>
                        @if(!empty(Auth::guard('admin')->user()->foto))
                          @php $path = Storage::url('uploads/karyawan/' .Auth::guard('admin')->user()->foto); @endphp
                          <img src="{{url($path)}}" alt="avatar" class="avatar avatar-md" style="border-radius: 30%;">
                        @else
                          <div class="avatar avatar-md bg-primary-lt" style="border-radius: 30%; color: #0284c7; font-weight: bold;">
                            {{ substr($karyawan->nama_lengkap, 0, 2) }}
                          </div>
                        @endif
                      </td>
                      <td data-label="Name">
                        <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">{{$karyawan->nama_lengkap}}</div>
                        <div class="text-muted mt-1" style="font-size: 0.8rem;">{{$karyawan->email ?? 'Belum ada email'}}</div>
                      </td>
                      <td data-label="Title">
                        <div class="text-dark fw-medium" style="font-size: 0.9rem;">{{$karyawan->NIP}}</div>
                        <div class="text-muted mt-1" style="font-size: 0.8rem;">{{$karyawan->jabatan}}</div>
                      </td>
                      <td class="text-muted">
                        <div style="font-size: 0.9rem;">{{$karyawan->no_hp ?? '-'}}</div>
                        <div class="text-muted mt-1" style="font-size: 0.8rem;">{{$karyawan->jenis_kelamin ?? '-'}}</div>
                      </td>
                      <td data-label="Role">
                        <span class="badge bg-green-lt" style="padding: 0.4em 0.8em; border-radius: 6px; font-weight: 600;">Aktif</span>
                      </td>
                      <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                          <button type="button" data-bs-toggle="modal" data-bs-target="#modal-edit{{$karyawan->NIP}}" class="btn btn-icon btn-action-modern edit" title="Edit Data">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-pencil" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4" /><path d="M13.5 6.5l4 4" /></svg>
                          </button>
                          <button type="button" data-bs-toggle="modal" data-bs-target="#modal-danger{{$karyawan->NIP}}" class="btn btn-icon btn-action-modern delete" title="Hapus Data">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                          </button>
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="6" class="text-center py-5">
                        <div class="text-muted">
                           <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="#cbd5e1" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
                           <h4 class="mt-3 mb-1 fw-medium text-secondary">Belum Ada Data Peserta</h4>
                           <p class="text-muted" style="font-size: 0.85rem;">Silakan tambahkan peserta magang baru untuk memulai.</p>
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

{{-- Modal Edit data --}}
@foreach ($dataKaryawan as $karyawan )
<div class="modal modal-blur fade" id="modal-edit{{$karyawan->NIP}}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold text-dark">Edit Peserta Magang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/editKaryawan/{{$karyawan->NIP}}" method="POST">
        @csrf
      <div class="modal-body p-4">
        <div class="row">
          <div class="col-lg-6 mb-3">
            <label class="form-label text-muted fw-semibold">Nomor Induk Peserta (NIPM)</label>
            <input name="NIP" value="{{ $karyawan->NIP }}" class="form-control bg-light" readonly>
          </div>
          <div class="col-lg-6 mb-3">
            <label class="form-label text-muted fw-semibold">Nama Lengkap</label>
            <input name="nama" value="{{ $karyawan->nama_lengkap }}" type="text" class="form-control" required>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-6 mb-3">
            <label class="form-label text-muted fw-semibold">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select" required>
              <option value="Laki-laki" {{ ($karyawan->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
              <option value="Perempuan" {{ ($karyawan->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
          </div>
          <div class="col-lg-6 mb-3">
            <label class="form-label text-muted fw-semibold">Jabatan</label>
            <select name="jabatan" class="form-select" required>
              <option value="Admin/Mentor" {{ $karyawan->jabatan == 'Admin/Mentor' ? 'selected' : '' }}>Admin/Mentor</option>
              <option value="Peserta Magang" {{ $karyawan->jabatan == 'Peserta Magang' ? 'selected' : '' }}>Peserta Magang</option>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label text-muted fw-semibold">Nomor Telepon / HP</label>
          <input value="{{$karyawan->no_hp ?? ''}}" name="no_hp" type="number" class="form-control" required>
        </div>
        <div class="mb-0">
           <label class="form-label text-muted fw-semibold">Alamat Domisili</label>
           <textarea name="alamat" class="form-control" rows="2">{{$karyawan->alamat ?? ''}}</textarea>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <a href="#" class="btn btn-link link-secondary fw-medium" data-bs-dismiss="modal">Batal</a>
        <button type="submit" class="btn btn-primary fw-medium" style="border-radius: 6px;">Simpan Perubahan</button>
      </div>
    </form>
    </div>
  </div>
</div>
@endforeach

{{-- Modal Hapus Data --}}
@foreach ($dataKaryawan as $karyawan )
<div class="modal modal-blur fade" id="modal-danger{{$karyawan->NIP}}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-danger"></div>
      <form action="/deleteKaryawan/{{$karyawan->NIP}}" method="POST">
        @csrf
      <div class="modal-body text-center py-5">
        <div class="mb-4">
            <span class="avatar avatar-xl bg-danger-lt rounded-circle">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 9v2m0 4v.01" /></svg>
            </span>
        </div>
        <h3 class="fw-bold text-dark">Hapus Peserta?</h3>
        <div class="text-muted">Tindakan ini akan menghapus data <b>{{$karyawan->nama_lengkap}}</b> secara permanen. Anda tidak dapat mengembalikannya.</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col"><a href="#" class="btn w-100 fw-medium" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</a></div>
            <div class="col"><button type="submit" class="btn btn-danger w-100 fw-medium" style="border-radius: 6px;">Ya, Hapus</button></div>
          </div>
        </div>
      </div>
    </div>
  </form>
  </div>
</div>
@endforeach

{{-- Modal Tambah Data Peserta Baru --}}
<div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
      <div class="modal-header text-dark border-bottom">
        <h5 class="modal-title fw-bold">Daftarkan Peserta Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/addKaryawan" method="POST">
        @csrf
      <div class="modal-body p-4">
        @if ($errors->any())
              <div class="alert alert-danger alert-dismissible bg-white shadow-sm border-0 border-start border-danger border-4" role="alert">
                  <div class="d-flex">
                    <div>
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 9v2m0 4v.01" /></svg>
                    </div>
                    <div>
                      <h4 class="alert-title text-dark">Terdapat Kesalahan!</h4>
                      <ul class="mb-0 text-muted">
                          @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                          @endforeach
                      </ul>
                    </div>
                  </div>
              </div>
        @endif
        
        <div class="row">
          <div class="col-lg-6 mb-3">
  <label class="form-label text-muted fw-semibold">No. Induk (Dibuat Otomatis)</label>
  <input type="text" class="form-control" value="Format: 3174xx" readonly style="background-color: #f1f5f9; font-weight: bold; color: #64748b; border: 1px dashed #cbd5e1;">
</div>
          <div class="col-lg-6 mb-3">
            <label class="form-label text-muted fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
            <input name="nama" value="{{ old('nama') }}" type="text" class="form-control" placeholder="Nama Lengkap" required>
          </div>
        </div>
        
        <div class="row">
          <div class="col-lg-6 mb-3">
            <label class="form-label text-muted fw-semibold">Alamat Email <span class="text-danger">*</span></label>
            <input value="{{old('email')}}" name="email" type="email" placeholder="contoh@gmail.com" class="form-control" required>
          </div>
          <div class="col-lg-6 mb-3">
            <label class="form-label text-muted fw-semibold">Nomor Telpon / HP <span class="text-danger">*</span></label>
            <input value="{{old('no_hp')}}" name="no_hp" type="number" placeholder="081234..." class="form-control" required>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6 mb-3">
            <label class="form-label text-muted fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
            <select name="jenis_kelamin" class="form-select" required>
              <option value="" disabled selected>Pilih Gender</option>
              <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
              <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
          </div>
          <div class="col-lg-6 mb-3">
            <label class="form-label text-muted fw-semibold">Jabatan <span class="text-danger">*</span></label>
            <select name="jabatan" class="form-select" required>
              <option value="" disabled selected>Pilih Jabatan</option>
              <option value="Admin/Mentor" {{ old('jabatan') == 'Admin/Mentor' ? 'selected' : '' }}>Admin/Mentor</option>
              <option value="Peserta Magang" {{ old('jabatan') == 'Peserta Magang' ? 'selected' : '' }}>Peserta Magang</option>
            </select>
          </div>
        </div>

        <div class="mb-3">
           <label class="form-label text-muted fw-semibold">Alamat Domisili</label>
           <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap peserta">{{ old('alamat') }}</textarea>
        </div>
        
        <div class="d-flex align-items-start p-3 mt-2" style="background-color: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
           <div class="text-primary me-3 mt-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-key" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0z" /><path d="M15 9h.01" /></svg>
           </div>
           <div>
             <div class="fw-bold text-dark" style="font-size: 0.9rem; letter-spacing: 0.2px;">Kredensial Sistem</div>
             <div class="text-muted mt-1" style="font-size: 0.85rem; line-height: 1.6;">
               Sandi bawaan untuk akun baru ini adalah <code class="fw-bold text-primary bg-white border px-2 py-1 rounded shadow-sm mx-1" style="font-size: 0.85rem;">portal</code><br>
               Mohon arahkan peserta untuk segera memperbarui sandi mereka setelah berhasil masuk.
             </div>
           </div>
        </div>

        <input name="password" value="portal" type="hidden">
      </div>
      <div class="modal-footer bg-light border-top-0">
        <a href="#" class="btn btn-link link-secondary fw-medium" data-bs-dismiss="modal">Batal</a>
        <button type="submit" class="btn btn-primary fw-medium" style="border-radius: 6px;">Simpan Data Peserta</button>
      </div>
    </form>
    </div>
  </div>
</div>

@include('admin.layouts.footer')
@include('admin.layouts.script')
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>

<script>
  @if ($errors->any())
      document.addEventListener('DOMContentLoaded', function () {
          var myModal = new bootstrap.Modal(document.getElementById('modal-report'), {
              keyboard: false
          });
          myModal.show();
      });
  @endif
</script>
</body>
</html>