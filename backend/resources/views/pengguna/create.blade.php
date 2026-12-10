@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('breadcrumb')
  <a href="{{ route('pengguna.index') }}">Pengguna</a>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      @include('pengguna._form', ['action' => route('pengguna.store'), 'method' => 'POST'])
    </div>
  </div>
@endsection
