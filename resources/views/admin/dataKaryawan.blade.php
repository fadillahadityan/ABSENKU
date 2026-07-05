@include('admin.layouts.header')
<div class="page-wrapper">
    <div class="page-header d-print-none">
      <div class="container-xl">
        <div class="row g-2 align-items-center">
          <div class="col">
            <h2 class="page-title">
              Data Peserta Magang
            </h2>
          </div>
          <div class="col-auto ms-auto d-print-none">
            <div class="btn-list">
              <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-report">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                Tambah Peserta Magang
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="page-body">
      <div class="container-xl">
          <?php
          $sukses = Session::get('success');
          if ($sukses) { echo '<div class="alert alert-success">' . $sukses . '</div>'; }
          $sukses = Session::get('edit');
          if ($sukses) { echo '<div class="alert alert-info">' . $sukses . '</div>'; }
          $sukses = Session::get('delete');
          if ($sukses) { echo '<div class="alert alert-danger">' . $sukses . '</div>'; }
          ?>
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <form action="/dataKaryawan" method="GET">
                  <div class="row me-auto">
                    <div class="col-4">
                      <div class="form-group">
                        <input type="text" name="nama_karyawan" placeholder="Cari Nama Peserta..." class="form-control" value="{{ request('nama_karyawan') }}">
                      </div>
                    </div>
                    <div class="col-2">
                      <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-search" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h1.5" /><path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M20.2 20.2l1.8 1.8" /></svg> Cari Peserta
                        </button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
              <div class="table-responsive">
                <table class="table table-vcenter table-mobile-md card-table">
                  <thead>
                    <tr>
                      <th>Nama Peserta Lengkap</th>
                      <th>Jabatan & No. Induk</th>
                      <th>Detail Info</th>
                      <th>Keterangan</th>
                      <th class="w-1">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($dataKaryawan as $karyawan )
                    <tr>
                      <td data-label="Name" >
                        <div class="d-flex py-1 align-items-center">
                            @if(!empty(Auth::guard('admin')->user()->foto))
                            @php
                                $path = Storage::url('uploads/karyawan/' .Auth::guard('admin')->user()->foto);
                            @endphp
                            <img src="{{url($path)}}" alt="avatar" class="avatar me-2">
                            @else
                            <img src="{{asset('assets/img/sample/avatar/avatar1.jpg')}}" alt="avatar" class="avatar me-2">
                            @endif
                          <div class="flex-fill">
                            <div class="font-weight-medium">{{$karyawan->nama_lengkap}}</div>
                            <div class="text-muted"><a href="#" class="text-reset">{{$karyawan->nama}}</a></div>
                          </div>
                        </div>
                      </td>
                      <td data-label="Title" >
                        <div>{{$karyawan->jabatan}}</div>
                        <div class="text-muted">{{$karyawan->NIP}}</div>
                      </td>
                      <td class="text-muted">
                        <div>{{$karyawan->jenis_kelamin ?? '-'}}</div>
                        <div style="font-size: 11px;">{{$karyawan->no_hp ?? '-'}}</div>
                      </td>
                      <td class="text-muted" data-label="Role" >
                        <span class="badge bg-green-lt">Aktif</span>
                      </td>
                      <td>
                        <div class="btn-list flex-nowrap">
                          <a href="#" data-bs-toggle="modal" data-bs-target="#modal-edit{{$karyawan->NIP}}" class="btn btn-sm btn-info">Edit</a>
                          <a href="#" data-bs-toggle="modal" data-bs-target="#modal-danger{{$karyawan->NIP}}" class="btn btn-sm btn-danger">Delete</a>
                        </div>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

{{-- Modal Edit data --}}
@foreach ($dataKaryawan as $karyawan )
<div class="modal modal-blur fade" id="modal-edit{{$karyawan->NIP}}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Data Peserta Magang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/editKaryawan/{{$karyawan->NIP}}" method="POST" enctype="multipart/form-data">
        @csrf
      <div class="modal-body">
        @if ($errors->any())
            <div class="alert alert-danger">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
            </div>
        @endif
        <div class="mb-3">
          <label class="form-label">Nomor Induk Peserta Magang (NIPM)</label>
          <input name="NIP" value="{{ $karyawan->NIP }}" class="form-control" readonly>
          <small class="ms-1 mt-2 text-muted">Nomor Induk tidak dapat di edit.</small>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input name="nama" value="{{ $karyawan->nama_lengkap }}" type="text" class="form-control" placeholder="Nama Lengkap">
        </div>
        <div class="row">
          <div class="col-lg-6">
            <div class="mb-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-select">
                <option value="Laki-laki" {{ ($karyawan->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ ($karyawan->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
              </select>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="mb-3">
              <label class="form-label">Jabatan</label>
              <select name="jabatan" class="form-select">
                <option value="Admin/Mentor" {{ $karyawan->jabatan == 'Admin/Mentor' ? 'selected' : '' }}>Admin/Mentor</option>
                <option value="Peserta Magang" {{ $karyawan->jabatan == 'Peserta Magang' ? 'selected' : '' }}>Peserta Magang</option>
              </select>
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Nomor Telepon / HP</label>
          <input value="{{$karyawan->no_hp ?? ''}}" name="no_hp" type="number" class="form-control" autocomplete="off" placeholder="Contoh: 08123456789">
        </div>
        <div class="mb-3">
           <label class="form-label">Alamat Domisili</label>
           <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap">{{$karyawan->alamat ?? ''}}</textarea>
        </div>
      </div>
      <div class="modal-body">
        <small class="text-muted">
          Password akun peserta akan secara otomatis menjadi "portal". Hanya peserta yang bersangkutan yang dapat melakukan perubahan kata sandi.
        </small>
      </div>
      <div class="modal-footer">
        <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</a>
        <button type="submit" class="btn btn-info ms-auto">
          Simpan Perubahan
        </button>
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
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-danger"></div>
      <form action="/deleteKaryawan/{{$karyawan->NIP}}" method="POST">
        @csrf
      <div class="modal-body text-center py-4">
        <h3>Apakah Anda Yakin?</h3>
        <div class="text-muted">Tindakan ini akan menghapus data peserta magang atas nama <b>{{$karyawan->nama_lengkap}}</b> secara permanen.</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">Cancel</a></div>
            <div class="col"><button type="submit" class="btn btn-danger w-100">Ya, Yakin</button></div>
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
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Data Peserta Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/addKaryawan" method="POST" enctype="multipart/form-data">
        @csrf
      <div class="modal-body">
        @if ($errors->any())
              <div class="alert alert-danger">
                  <ul>
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
        @endif
        
        <div class="mb-3">
          <label class="form-label">Nomor Induk Peserta Magang</label>
          <!-- Atribut name tetap NIP agar database tidak error -->
          <input name="NIP" value="{{ old('NIP') }}" type="number" class="form-control" placeholder="Contoh: 19221478" required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input name="nama" value="{{ old('nama') }}" type="text" class="form-control" placeholder="Masukkan Nama Lengkap" required>
        </div>
        
        <div class="row">
          <div class="col-lg-6">
            <div class="mb-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-select" required>
                <option value="" disabled selected>Pilih Gender</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="mb-3">
              <label class="form-label">Jabatan</label>
              <select name="jabatan" class="form-select" required>
                <option value="" disabled selected>Pilih Jabatan</option>
                <option value="Admin/Mentor">Admin/Mentor</option>
                <option value="Peserta Magang">Peserta Magang</option>
              </select>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-6">
            <div class="mb-3">
              <label class="form-label">Nomor Telpon / HP</label>
              <input value="{{old('no_hp')}}" name="no_hp" type="number" placeholder="Contoh: 08123456789" class="form-control" autocomplete="off" required>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="mb-3">
              <label class="form-label">Alamat Email</label>
              <input value="{{old('email')}}" name="email" type="email" placeholder="contoh@gmail.com" class="form-control" required>
            </div>
          </div>
        </div>

        <div class="mb-3">
           <label class="form-label">Alamat Domisili</label>
           <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap"></textarea>
        </div>
        
        <input name="password" value="portal" type="hidden" class="form-control">
      </div>
      
      <div class="modal-body">
        <small class="text-muted">
          Password akun peserta akan secara otomatis menjadi "portal".
        </small>
      </div>
      
      <div class="modal-footer">
        <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
          Cancel
        </a>
        <button type="submit" class="btn btn-primary ms-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
          Simpan Data
        </button>
      </div>
    </form>
    </div>
  </div>
</div>

@include('admin.layouts.script')
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>

<script>
  @if ($errors->any())
      document.addEventListener('DOMContentLoaded', function () {
          var modal = new bootstrap.Modal(document.getElementById('modal-report'));
          modal.show();
      });
  @endif
</script>
</body>
</html>