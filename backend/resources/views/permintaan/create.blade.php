@extends('layouts.app')

@section('title', 'Ajukan Permintaan')
@section('breadcrumb')
  <a href="{{ route('permintaan.index') }}">Permintaan</a>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      @include('permintaan._form', ['action' => route('permintaan.store'), 'method' => 'POST'])
    </div>
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('js/permintaan-form.js') }}"></script>
@endpush
