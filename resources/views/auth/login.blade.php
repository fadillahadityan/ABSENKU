<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>Login Absensi BPS</title>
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
  <body class="d-flex flex-column">

<div class="page page-center">
    <div class="container container-normal py-4">
      <div class="row align-items-center g-4">
        <div class="col-lg">
          <div class="container-tight">
            <div class="text-center mb-4">
              <a href="." class="navbar-brand navbar-brand-autodark">
  <img src="{{ asset('assets/img/logo-bps.png') }}" height="70" alt="Logo BPS">
</a>
            </div>
            <div class="card card-md">
              <div class="card-body">
                <h2 class="h2 text-center mb-4">Absensi Karyawan BPS</h2>
                <?php
                    $gagalLogin = Session::get('warning');
                    if ($gagalLogin) {
                        echo '<div class="alert alert-danger">' . $gagalLogin . '</div>';
                    }
                ?>
                <form action="/LoginKaryawan" method="post">
                    @csrf
                  <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="number" name="NIP" id="NIP" placeholder="Nomor Induk Karyawan" class="form-control" autocomplete="off">
                  </div>
                  <div class="mb-2">
                    <label class="form-label">
                      Password
                    </label>
                    <div class="input-group input-group-flat">
                      <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="off">
                      <span class="input-group-text">
                        <a href="#" class="link-secondary" title="Show password" data-bs-toggle="tooltip">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>
                        </a>
                      </span>
                    </div>
                  </div>
                  <div class="mb-2">
                  </div>
                  <div class="form-footer">
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                  </div>
                </form>

                <div class="text-center text-muted mt-3">
                  Anda seorang Admin? <a href="/portal" class="font-weight-bold text-primary">Login Admin Di Sini</a>
                </div>

              </div>
            </div>
          </div>
        </div>
        <div class="col-lg d-none d-lg-block">
          <img src="{{asset('demo')}}/./static/illustrations/undraw_secure_login_pdn4.svg" height="300" class="d-block mx-auto" alt="">
        </div>
      </div>
    </div>
  </div>

  @include('admin.layouts.script')
  </body>
</html>