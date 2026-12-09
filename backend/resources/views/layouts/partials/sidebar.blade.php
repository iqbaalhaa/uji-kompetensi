@php
  $peran = auth()->user()->peran ?? null;   // 'admin' | 'developer' | 'operator'
@endphp

<!-- [ Sidebar ] -->
<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">
      <a href="{{ url('/dashboard') }}" class="b-brand text-primary">
        <img src="{{ asset('template/assets/images/logo-dark.svg') }}" class="img-fluid logo-lg" alt="logo">
      </a>
    </div>
    <div class="navbar-content">
      <ul class="pc-navbar">

        <li class="pc-item {{ request()->is('dashboard') ? 'active' : '' }}">
          <a href="{{ url('/dashboard') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Dashboard</span>
          </a>
        </li>

        <li class="pc-item pc-caption">
          <label>Permintaan</label>
          <i class="ti ti-clipboard-list"></i>
        </li>
        <li class="pc-item {{ (request()->is('permintaan') || request()->is('permintaan/*')) && !request()->is('permintaan/create') ? 'active' : '' }}">
          <a href="{{ url('/permintaan') }}" class="pc-link">
            <span class="pc-micon"><i class="ti ti-list-details"></i></span>
            <span class="pc-mtext">Daftar Permintaan</span>
          </a>
        </li>

        @if ($peran === 'operator')
          <li class="pc-item {{ request()->is('permintaan/create') ? 'active' : '' }}">
            <a href="{{ url('/permintaan/create') }}" class="pc-link">
              <span class="pc-micon"><i class="ti ti-file-plus"></i></span>
              <span class="pc-mtext">Ajukan Permintaan</span>
            </a>
          </li>
        @endif

        @if ($peran === 'admin')
          <li class="pc-item pc-caption">
            <label>Data Master</label>
            <i class="ti ti-database"></i>
          </li>
          <li class="pc-item {{ request()->is('pengguna*') ? 'active' : '' }}">
            <a href="{{ url('/pengguna') }}" class="pc-link">
              <span class="pc-micon"><i class="ti ti-users"></i></span>
              <span class="pc-mtext">Pengguna</span>
            </a>
          </li>
          <li class="pc-item {{ request()->is('perangkat-daerah*') ? 'active' : '' }}">
            <a href="{{ url('/perangkat-daerah') }}" class="pc-link">
              <span class="pc-micon"><i class="ti ti-building"></i></span>
              <span class="pc-mtext">Perangkat Daerah</span>
            </a>
          </li>
        @endif

      </ul>
    </div>
  </div>
</nav>