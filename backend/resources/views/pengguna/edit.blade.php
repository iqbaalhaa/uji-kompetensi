@extends('layouts.app')

@section('title', 'Ubah Pengguna')
@section('breadcrumb')
  <a href="{{ route('pengguna.index') }}">Pengguna</a>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      @include('pengguna._form', ['action' => route('pengguna.update', $pengguna), 'method' => 'PUT'])
    </div>
  </div>
@endsection
