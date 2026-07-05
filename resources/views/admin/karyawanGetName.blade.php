@include('admin.layouts.header')
<div class="page-wrapper">
    <div class="page-header d-print-none">
      <div class="container-xl">
        <div class="row g-2 align-items-center">
          <div class="col">
            <h2 class="page-title">
              Data Karyawan
            </h2>
          </div>
          <div class="col-auto ms-auto d-print-none">
            <div class="btn-list">
              <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-report">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                Tambah Karyawan
              </a>
              <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="Create new report">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="page-body">
      <div class="container-xl">
          {{-- Notifikasi add karyawan berhasil --}}
          <?php
          $sukses = Session::get('success');
          if ($sukses) {
              echo '<div class="alert alert-success">' . $sukses . '</div>';
          }
          ?>
           <?php
           $sukses = Session::get('edit');
           if ($sukses) {
               echo '<div class="alert alert-info">' . $sukses . '</div>';
           }
           ?>
            <?php
            $sukses = Session::get('delete');
            if ($sukses) {
                echo '<div class="alert alert-danger">' . $sukses . '</div>';
            }
            ?>
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <form action="/dataKaryawan" method="GET">
                  <div class="row me-auto">
                    <div class="col-4">
                      <div class="form-group">
                        <input type="text" name="nama_karyawan" id="nama_karyawan" placeholder="Nama Karyawan" class="form-control" value="{{ request('nama_karyawan') }}">
                      </div>
                    </div>
                    <div class="col-2">
                      <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-search" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h1.5" /><path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M20.2 20.2l1.8 1.8" /></svg> Cari Karyawan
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
                      <th>Nama Karyawan</th>
                      <th>Jabatan & Nip</th>
                      <th>Keterangan</th>
                      <th class="w-1">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($dataKaryawan ?? $karyawan as $karyawan)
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
                            <div class="text-muted"><span class="text-reset">{{$karyawan->nama ?? 'Karyawan'}}</span></div>
                          </div>
                        </div>
                      </td>
                      <td data-label="Title" >
                        <div>{{$karyawan->jabatan}}</div>
                        <div class="text-muted">{{$karyawan->NIP}}</div>
                      </td>
                      <td class="text-muted" data-label="Role" >
                        <span class="badge bg-green-lt">Aktif</span>
                      </td>
                      <td>
                        <div class="btn-list flex-nowrap">
                          <button type="button" data-bs-toggle="modal" data-bs-target="#modal-edit{{$karyawan->NIP}}" class="btn btn-sm btn-info">
                            Edit
                          </button>
                          <button type="button" data-bs-toggle="modal" data-bs-target="#modal-danger{{$karyawan->NIP}}" class="btn btn-sm btn-danger">
                            Delete
                          </button>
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
@foreach ($dataKaryawan ?? $karyawan as $karyawan)
<div class="modal modal-blur fade" id="modal-edit{{$karyawan->NIP}}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Data Karyawan</h5>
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
          <label class="form-label">Nomor Induk Pegawai</label>
          <input name="NIP" value="{{ $karyawan->NIP }}" class="form-control" placeholder="S1321006" readonly>
          <small class="ms-1 mt-2 text-muted">
            Nomor Induk Pegawai tidak dapat di edit.
          </small>
        </div>
        <div class="mb-3">
          <label class="form-label">Nama Lengkap</label>
          <input name="nama" value="{{ $karyawan->nama_lengkap }}" type="text" class="form-control" placeholder="Nama Lengkap">
        </div>
        <div class="row">
          <div class="col-lg-8">
            <div class="mb-3">
              <label class="form-label">Nomor Telepon / HP</label>
              <input value="{{ $karyawan->no_hp ?? '' }}" name="no_hp" type="number" class="form-control" autocomplete="off" placeholder="Contoh: 08123456789">
            </div>
          </div>
          <div class="col-lg-4">
            <div class="mb-3">
              <label class="form-label">Jabatan</label>
              <select name="jabatan" class="form-select">
                <option value="Admin/Mentor" {{ $karyawan->jabatan == 'Admin/Mentor' ? 'selected' : '' }}>Admin/Mentor</option>
                <option value="Peserta Magang" {{ $karyawan->jabatan == 'Peserta Magang' ? 'selected' : '' }}>Peserta Magang</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-12">
            <div class="mb-3">
              <label class="form-label">Status Integrasi</label>
              <input value="Terintegrasi Database Terpusat" type="text" class="form-control" readonly>
            </div>
          </div>
        </div>
        <small class="text-muted">
          Password akun karyawan akan secara otomatis menjadi "portal".
          Hanya karyawan yang bersangkutan yang dapat melakukan perubahan kata sandi.
        </small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-info ms-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
          Edit Data Karyawan
        </button>
      </div>
    </form>
    </div>
  </div>
</div>
@endforeach


{{-- Modal Hapus Data Karyawan --}}
@foreach ($dataKaryawan ?? $karyawan as $karyawan)
<div class="modal modal-blur fade" id="modal-danger{{$karyawan->NIP}}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-danger"></div>
      <form action="/deleteKaryawan/{{$karyawan->NIP}}" method="POST">
        @csrf
      <div class="modal-body text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z" /><path d="M12 9v4" /><path d="M12 17h.01" /></svg>
        <h3>Apakah Anda Yakin?</h3>
        <div class="text-muted">Tindakan ini akan menghapus data karyawan atas nama <b>{{$karyawan->nama_lengkap}}</b>, penghapusan data ini akan bersifat permanen.</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">Cancel</a></div>
            <div class="col"><button type="submit" class="btn btn-danger w-100">Ya, Saya Yakin</button></div>
          </div>
        </div>
      </div>
    </div>
  </form>
  </div>
</div>
@endforeach


{{-- Modal Tambah Karyawan --}}
<div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Karyawan Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/addKaryawan" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">NIP</label>
            <input type="number" class="form-control" name="NIP" placeholder="Masukkan NIP" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama Lengkap" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jabatan</label>
            <select name="jabatan" class="form-select" required>
                <option value="" disabled selected>Pilih Jabatan</option>
                <option value="Admin/Mentor">Admin/Mentor</option>
                <option value="Peserta Magang">Peserta Magang</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" placeholder="Masukkan Email">
          </div>
          <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="number" class="form-control" name="no_hp" placeholder="Contoh: 08123456789">
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" placeholder="Masukkan Password Akun" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Data</button>
        </div>
      </form>
    </div>
  </div>
</div>

@include('admin.layouts.footer')
@include('admin.layouts.script')