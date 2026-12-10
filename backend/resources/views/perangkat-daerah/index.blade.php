@extends('layouts.app')

@section('title', 'Perangkat Daerah')

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
      <h5 class="mb-0">Daftar Perangkat Daerah</h5>
      <a href="{{ route('perangkat-daerah.create') }}" class="btn btn-primary btn-sm"><i class="ti ti-plus"></i> Tambah</a>
    </div>
    <div class="card-body">
      <table class="table table-hover align-middle mb-0" data-tabel>
        <thead>
          <tr><th>Nama</th><th>Kode</th><th>Jenis</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach ($daftar as $pd)
            <tr>
              <td>{{ $pd->nama }}</td>
              <td>{{ $pd->kode }}</td>
              <td>{{ ucfirst($pd->jenis) }}</td>
              <td class="text-nowrap">
                <a href="{{ route('perangkat-daerah.edit', $pd) }}" class="btn btn-sm btn-light-primary">Ubah</a>
                <form method="POST" action="{{ route('perangkat-daerah.destroy', $pd) }}" class="d-inline"
                      data-konfirmasi="Hapus perangkat daerah {{ $pd->nama }}?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-light-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @include('layouts.partials.tabel')
@endsection
