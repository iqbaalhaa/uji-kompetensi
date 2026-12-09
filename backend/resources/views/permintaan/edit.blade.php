@extends('layouts.app')

@section('title', 'Ubah Permintaan')
@section('breadcrumb')
  <a href="{{ route('permintaan.index') }}">Permintaan</a>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
      <h5 class="mb-0">{{ $permintaan->nomor }}</h5>
    </div>
    <div class="card-body">
      @include('permintaan._form', ['action' => route('permintaan.update', $permintaan), 'method' => 'PUT'])
    </div>
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('js/permintaan-form.js') }}"></script>
@endpush
