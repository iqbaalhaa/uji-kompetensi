@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
      <h5 class="mb-0">Daftar Pengguna</h5>
      <a href="{{ route('pengguna.create') }}" class="btn btn-primary btn-sm"><i class="ti ti-plus"></i> Tambah Pengguna</a>
    </div>
    <div class="card-body">
      <table class="table table-hover align-middle mb-0" data-tabel>
        <thead>
          <tr><th>Nama</th><th>Username</th><th>Email</th><th>Peran</th><th>Perangkat Daerah</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @foreach ($daftar as $u)
            <tr>
              <td>{{ $u->nama }}</td>
              <td>{{ $u->username }}</td>
              <td>{{ $u->email ?? '-' }}</td>
              <td>{{ ucfirst($u->peran) }}</td>
              <td>{{ $u->perangkatDaerah->nama ?? '-' }}</td>
              <td class="text-nowrap">
                <a href="{{ route('pengguna.edit', $u) }}" class="btn btn-sm btn-light-primary">Ubah</a>
                @unless ($u->is(auth()->user()))
                  <form method="POST" action="{{ route('pengguna.destroy', $u) }}" class="d-inline"
                        data-konfirmasi="Hapus pengguna {{ $u->username }}?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-light-danger">Hapus</button>
                  </form>
                @endunless
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @include('layouts.partials.tabel')
@endsection
