@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
  <div class="card">
    <div class="card-body">
      <h5 class="mb-1 text-break">Selamat datang, {{ auth()->user()->nama }}</h5>
      <p class="text-muted mb-0">
        Peran: <span class="text-capitalize">{{ auth()->user()->peran }}</span>
        &middot; {{ auth()->user()->perangkatDaerah->nama ?? '-' }}
        &middot; Total permintaan: <strong id="total-permintaan">{{ $perStatus->sum() }}</strong>
      </p>
    </div>
  </div>

  <div class="row g-3 mb-3">
    @foreach ($perStatus as $namaStatus => $banyak)
      <div class="col-6 col-md-4 col-xl-2">
        <div class="card h-100 mb-0">
          <div class="card-body">
            <h3 class="mb-2" data-status="{{ $namaStatus }}">{{ $banyak }}</h3>
            @include('permintaan._badge', ['status' => $namaStatus])
          </div>
        </div>
      </div>
    @endforeach
  </div>

  @isset($perPerangkatDaerah)
    <div class="row">
      <div class="col-lg-7">
        <div class="card">
          <div class="card-header"><h5 class="mb-0">Per Perangkat Daerah</h5></div>
          <div class="card-body">
            @php $total = max(1, $perStatus->sum()); @endphp
            @forelse ($perPerangkatDaerah as $pd)
              <div class="mb-3">
                <div class="d-flex justify-content-between gap-2">
                  <span class="text-break">{{ $pd->nama }}</span>
                  <strong>{{ $pd->permintaan_count }}</strong>
                </div>
                <div class="progress" style="height: 8px" role="progressbar" aria-label="{{ $pd->nama }}"
                     aria-valuenow="{{ $pd->permintaan_count }}" aria-valuemin="0" aria-valuemax="{{ $total }}">
                  <div class="progress-bar" style="width: {{ $pd->permintaan_count / $total * 100 }}%"></div>
                </div>
              </div>
            @empty
              <p class="text-muted mb-0">Belum ada perangkat daerah.</p>
            @endforelse
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card">
          <div class="card-header"><h5 class="mb-0">Per Prioritas</h5></div>
          <div class="card-body">
            <table class="table mb-0">
              <thead><tr><th>Prioritas</th><th class="text-end">Jumlah</th></tr></thead>
              <tbody>
                @foreach ($perPrioritas as $namaPrioritas => $banyak)
                  <tr><td>{{ $namaPrioritas }}</td><td class="text-end">{{ $banyak }}</td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  @endisset

  <div class="card">
    <div class="card-header"><h5 class="mb-0">5 Permintaan Terbaru</h5></div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Nomor</th><th>Judul</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            @forelse ($terbaru as $p)
              <tr>
                <td class="text-nowrap">{{ $p->nomor }}</td>
                <td>{{ $p->judul }}</td>
                <td>@include('permintaan._badge', ['status' => $p->status])</td>
                <td><a href="{{ route('permintaan.show', $p) }}" class="btn btn-sm btn-light-primary">Detail</a></td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted">Belum ada permintaan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
