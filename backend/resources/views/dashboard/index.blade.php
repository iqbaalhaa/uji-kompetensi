@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-1">Selamat datang, {{ auth()->user()->nama }}</h5>
          <p class="text-muted mb-0">
            Peran: <span class="text-capitalize">{{ auth()->user()->peran }}</span>
            &middot; {{ auth()->user()->perangkatDaerah->nama ?? '-' }}
          </p>
        </div>
      </div>
    </div>
  </div>
@endsection
