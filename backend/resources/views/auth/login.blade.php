<!DOCTYPE html>
<html lang="id">
<head>
  <title>Masuk | Sistem Permintaan Aplikasi</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="author" content="Diskominfo Lampung Utara">

  <link rel="icon" href="{{ asset('template/assets/images/favicon.svg') }}" type="image/x-icon">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
  <link rel="stylesheet" href="{{ asset('template/assets/fonts/tabler-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/fonts/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/fonts/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/fonts/material.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/css/style.css') }}" id="main-style-link">
  <link rel="stylesheet" href="{{ asset('template/assets/css/style-preset.css') }}">
</head>

<body>
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>

  <div class="auth-main">
    <div class="auth-wrapper v3">
      <div class="auth-form">
        <div class="auth-header">
        </div>

        <div class="card my-5">
          <div class="card-body">
            <div class="mb-4">
              <h3 class="mb-1"><b>Masuk</b></h3>
              <p class="text-muted mb-0">Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah</p>
            </div>

            @if (session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->has('login'))
              <div class="alert alert-danger" role="alert">{{ $errors->first('login') }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}" novalidate>
              @csrf

              <div class="form-group mb-3">
                <label class="form-label" for="login">Username atau Email</label>
                <input type="text" id="login" name="login"
                       class="form-control @error('login') is-invalid @enderror"
                       value="{{ old('login') }}" placeholder="Username atau email"
                       autocomplete="username" autofocus required>
              </div>

              <div class="form-group mb-3">
                <label class="form-label" for="password">Kata Sandi</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Kata sandi" autocomplete="current-password" required>
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary">Masuk</button>
              </div>
            </form>
          </div>
        </div>

        <div class="auth-footer row">
          <div class="col my-1">
            <p class="m-0">Diskominfo Kabupaten Lampung Utara &copy; {{ date('Y') }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('template/assets/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('template/assets/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('template/assets/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('template/assets/js/fonts/custom-font.js') }}"></script>
  <script src="{{ asset('template/assets/js/pcoded.js') }}"></script>
  <script src="{{ asset('template/assets/js/plugins/feather.min.js') }}"></script>
  <script>
    layout_change('light');
    change_box_container('false');
    layout_rtl_change('false');
    preset_change('preset-1');
    font_change('Public-Sans');
  </script>
</body>
</html>