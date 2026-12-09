@extends('layouts.app')

@section('title', 'Daftar Permintaan')

@section('content')
  <div class="card">
    <div class="card-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
      <h5 class="mb-0">Daftar Permintaan</h5>
      <div class="d-flex flex-wrap gap-2">
        <select id="filter-status" class="form-select form-select-sm w-auto" aria-label="Filter status">
          <option value="">Semua status</option>
          @foreach ($daftarStatus as $status)
            <option value="{{ $status }}">{{ ucfirst($status) }}</option>
          @endforeach
        </select>
        <input type="search" id="cari" class="form-control form-control-sm w-auto"
               placeholder="Cari nomor, judul, perangkat daerah" aria-label="Cari permintaan">
        @can('create', App\Models\Permintaan::class)
          <a href="{{ route('permintaan.create') }}" class="btn btn-primary btn-sm">
            <i class="ti ti-file-plus"></i> Ajukan Permintaan
          </a>
        @endcan
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="tabel-permintaan">
          <thead>
            <tr>
              <th>Nomor</th>
              <th>Judul</th>
              <th>Perangkat Daerah</th>
              <th>Prioritas</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  {{-- shortcut: tabel dirender dengan fetch vanilla karena jQuery belum ada di proyek; ganti ke DataTables bila public/vendor sudah tersedia. --}}
  <script>
    (() => {
      const URL_DATA = @json(route('permintaan.data'));
      const WARNA_STATUS = { diajukan: 'secondary', diverifikasi: 'info', ditolak: 'danger', disetujui: 'primary', dikerjakan: 'warning', selesai: 'success' };
      const WARNA_PRIORITAS = { rendah: 'success', sedang: 'warning', tinggi: 'danger' };

      const tbody = document.querySelector('#tabel-permintaan tbody');
      const filter = document.getElementById('filter-status');
      const cari = document.getElementById('cari');
      let semua = [];

      // Semua isi sel memakai textContent/append, sehingga data dari pengguna tidak dieksekusi sebagai HTML.
      const sel = (isi) => { const td = document.createElement('td'); td.append(isi ?? '-'); return td; };
      const badge = (teks, warna) => {
        if (!teks) return '-';
        const span = document.createElement('span');
        span.className = 'badge text-bg-' + (warna || 'secondary');
        span.textContent = teks.charAt(0).toUpperCase() + teks.slice(1);
        return span;
      };
      const pesan = (teks, kelas = 'text-muted') => {
        const td = document.createElement('td');
        td.colSpan = 6;
        td.className = 'text-center ' + kelas;
        td.textContent = teks;
        const tr = document.createElement('tr');
        tr.append(td);
        tbody.replaceChildren(tr);
      };

      function tampilkan() {
        const q = cari.value.trim().toLowerCase();
        const baris = q
          ? semua.filter(r => [r.nomor, r.judul, r.perangkat_daerah].join(' ').toLowerCase().includes(q))
          : semua;
        if (!baris.length) return pesan('Tidak ada data.');

        tbody.replaceChildren(...baris.map(r => {
          const detail = document.createElement('a');
          detail.href = r.url_detail;
          detail.className = 'btn btn-sm btn-light-primary';
          detail.textContent = 'Detail';
          const tr = document.createElement('tr');
          tr.append(
            sel(r.nomor), sel(r.judul), sel(r.perangkat_daerah),
            sel(badge(r.prioritas, WARNA_PRIORITAS[r.prioritas])),
            sel(badge(r.status, WARNA_STATUS[r.status])),
            sel(detail),
          );
          return tr;
        }));
      }

      async function muat() {
        pesan('Memuat data...');
        try {
          const url = filter.value ? URL_DATA + '?status=' + encodeURIComponent(filter.value) : URL_DATA;
          const res = await fetch(url, { headers: { Accept: 'application/json' } });
          if (!res.ok) throw new Error(res.status);
          semua = (await res.json()).data;
          tampilkan();
        } catch (e) {
          pesan('Gagal memuat data. Silakan muat ulang halaman.', 'text-danger');
        }
      }

      filter.addEventListener('change', muat);
      cari.addEventListener('input', tampilkan);
      muat();
    })();
  </script>
@endpush
