<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>Portal Login - BPS Jakarta Selatan</title>
    <!-- CSS files -->
    <link href="{{asset('demo')}}/./dist/css/tabler.min.css?1684106062" rel="stylesheet"/>
    <link href="{{asset('demo')}}/./dist/css/tabler-flags.min.css?1684106062" rel="stylesheet"/>
    <link href="{{asset('demo')}}/./dist/css/tabler-payments.min.css?1684106062" rel="stylesheet"/>
    <link href="{{asset('demo')}}/./dist/css/tabler-vendors.min.css?1684106062" rel="stylesheet"/>
    <link href="{{asset('demo')}}/./dist/css/demo.min.css?1684106062" rel="stylesheet"/>
    <style>
      @import url('https://rsms.me/inter/inter.css');
      :root {
        --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
      }
      body {
        font-feature-settings: "cv03", "cv04", "cv11";
      }
    </style>
  </head>
  <body class="d-flex flex-column bg-white">

  <div class="page page-center">
    <div class="container container-normal py-4">
      <div class="row align-items-center g-4">
        
        <!-- BAGIAN KIRI: FORM LOGIN -->
        <div class="col-lg">
          <div class="container-tight">
            <div class="text-center mb-4">
              <a href="." class="navbar-brand navbar-brand-autodark">
                 <!-- Logo BPS -->
                 <img src="{{ asset('assets/img/logo-bps.png') }}" height="70" alt="Logo BPS">
              </a>
            </div>
            
            <div class="card card-md shadow-sm" style="border-radius: 12px; border: 1px solid #e2e8f0;">
              <div class="card-body">
                <h2 class="h2 text-center mb-4 fw-bold text-dark">Portal Absensi Terpadu</h2>
                <div class="text-center text-muted mb-4" style="font-size: 0.85rem;">
                   Silakan login menggunakan Email terdaftar untuk mengakses panel Karyawan maupun Admin BPS Jakarta Selatan.
                </div>

                <!-- Notifikasi Error/Sukses -->
                <?php
                    $warning = Session::get('warning');
                    $sukses = Session::get('sukses');
                    if ($warning) {
                        echo '<div class="alert alert-danger" style="border-radius: 8px;">' . $warning . '</div>';
                    }
                    if ($sukses) {
                        echo '<div class="alert alert-success" style="border-radius: 8px;">' . $sukses . '</div>';
                    }
                ?>

                <!-- ACTION DIARAHKAN KE SATU JALUR: /prosesLogin -->
                <form action="/prosesLogin" method="post" autocomplete="off">
                  @csrf
                  <div class="mb-3">
                    <label class="form-label fw-medium text-dark">Alamat Email</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" autocomplete="off" required style="border-radius: 8px;">
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-medium text-dark">Password</label>
                    <div class="input-group input-group-flat" style="border-radius: 8px;">
                      <input type="password" name="password" class="form-control" placeholder="Masukkan password" autocomplete="off" required style="border-radius: 8px 0 0 8px;">
                      <span class="input-group-text" style="border-radius: 0 8px 8px 0;">
                        <a href="#" class="link-secondary" title="Show password" data-bs-toggle="tooltip">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>
                        </a>
                      </span>
                    </div>
                  </div>
                  
                  <div class="form-footer mt-4">
                    <button type="submit" class="btn btn-primary w-100 fw-bold" style="border-radius: 8px; padding: 0.6rem;">Sign In</button>
                  </div>
                </form>

              </div>
            </div>
          </div>
        </div>

        <!-- BAGIAN KANAN: ILUSTRASI -->
        <div class="col-lg d-none d-lg-block">
          <img src="{{asset('demo')}}/./static/illustrations/undraw_secure_login_pdn4.svg" height="300" class="d-block mx-auto" alt="">
        </div>

      </div>
    </div>
  </div>

  <script src="{{asset('demo')}}/./dist/js/tabler.min.js?1684106062" defer></script>
  </body>
</html>