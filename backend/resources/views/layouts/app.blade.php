<!DOCTYPE html>
<html lang="id">
<head>
  <title>@yield('title', 'Beranda') | Sistem Permintaan Aplikasi</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="author" content="Diskominfo Lampung Utara">

  <link rel="icon" href="{{ asset('template/assets/images/favicon.svg') }}" type="image/x-icon">

  <!-- Font & ikon -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
  <link rel="stylesheet" href="{{ asset('template/assets/fonts/tabler-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/fonts/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/fonts/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/fonts/material.css') }}">

  <!-- CSS template Mantis -->
  <link rel="stylesheet" href="{{ asset('template/assets/css/style.css') }}" id="main-style-link">
  <link rel="stylesheet" href="{{ asset('template/assets/css/style-preset.css') }}">

  @stack('styles')
</head>

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">

  <!-- [ Pre-loader ] -->
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>

  @include('layouts.partials.sidebar')
  @include('layouts.partials.topbar')

  <!-- [ Konten utama ] -->
  <div class="pc-container">
    <div class="pc-content">

      <!-- Breadcrumb -->
      <div class="page-header">
        <div class="page-block">
          <div class="row align-items-center">
            <div class="col-md-12">
              <div class="page-header-title">
                <h5 class="m-b-10">@yield('title', 'Beranda')</h5>
              </div>
              <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Beranda</a></li>
                @hasSection('breadcrumb')
                  <li class="breadcrumb-item">@yield('breadcrumb')</li>
                @endif
                <li class="breadcrumb-item" aria-current="page">@yield('title', 'Beranda')</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Pesan flash -->
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif
      @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif

      @yield('content')

    </div>
  </div>

  <!-- [ Footer ] -->
  <footer class="pc-footer">
    <div class="footer-wrapper container-fluid">
      <div class="row">
        <div class="col-sm my-1">
          <p class="m-0">Diskominfo Kabupaten Lampung Utara &copy; {{ date('Y') }} &middot; Template Mantis oleh CodedThemes</p>
        </div>
      </div>
    </div>
  </footer>

  <!-- JS wajib template -->
  <script src="{{ asset('template/assets/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('template/assets/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('template/assets/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('template/assets/js/fonts/custom-font.js') }}"></script>
  <script src="{{ asset('template/assets/js/pcoded.js') }}"></script>
  <script src="{{ asset('template/assets/js/plugins/feather.min.js') }}"></script>
  <script src="{{ asset('js/app.js') }}"></script>

  <script>
    // layout_change() sengaja tidak dipanggil: ia menimpa src logo dengan path relatif yang salah.
    change_box_container('false');
    layout_rtl_change('false');
    preset_change('preset-1');
    font_change('Public-Sans');
  </script>

  @stack('scripts')
</body>
</html>