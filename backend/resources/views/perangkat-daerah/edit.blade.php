@extends('layouts.app')

@section('title', 'Ubah Perangkat Daerah')
@section('breadcrumb')
  <a href="{{ route('perangkat-daerah.index') }}">Perangkat Daerah</a>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      @include('perangkat-daerah._form', ['action' => route('perangkat-daerah.update', $pd), 'method' => 'PUT'])
    </div>
  </div>
@endsection
