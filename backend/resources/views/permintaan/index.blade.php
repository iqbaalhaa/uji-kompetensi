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
        @can('create', App\Models\Permintaan::class)
          <a href="{{ route('permintaan.create') }}" class="btn btn-primary btn-sm">
            <i class="ti ti-file-plus"></i> Ajukan Permintaan
          </a>
        @endcan
      </div>
    </div>
    <div class="card-body">
      <div id="pesan-tabel" class="text-center text-muted" role="status"></div>
      <div id="wadah-tabel"></div>
    </div>
  </div>

  <template id="cetakan-tabel">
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
  </template>

  @include('layouts.partials.tabel')
@endsection

@push('scripts')
  <script>
    (() => {
      const URL_DATA = @json(route('permintaan.data'));
      const WARNA_STATUS = { diajukan: 'secondary', diverifikasi: 'info', ditolak: 'danger', disetujui: 'primary', dikerjakan: 'warning', selesai: 'success' };
      const WARNA_PRIORITAS = { rendah: 'success', sedang: 'warning', tinggi: 'danger' };

      const wadah = document.getElementById('wadah-tabel');
      const areaPesan = document.getElementById('pesan-tabel');
      const cetakan = document.getElementById('cetakan-tabel');
      const filter = document.getElementById('filter-status');
      let tabelAktif = null;

      // Semua isi sel memakai textContent/append, sehingga data dari pengguna tidak dieksekusi sebagai HTML.
      const sel = (isi) => { const td = document.createElement('td'); td.append(isi ?? '-'); return td; };
      const badge = (teks, warna) => {
        if (!teks) return '-';
        const span = document.createElement('span');
        span.className = 'badge text-bg-' + (warna || 'secondary');
        span.textContent = teks.charAt(0).toUpperCase() + teks.slice(1);
        return span;
      };

      function tampilkan(data) {
        const tabel = cetakan.content.firstElementChild.cloneNode(true);
        tabel.tBodies[0].append(...data.map(r => {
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
        tabelAktif?.destroy();
        wadah.replaceChildren(tabel);
        tabelAktif = window.buatTabel(tabel);
      }

      async function muat() {
        areaPesan.textContent = 'Memuat data...';
        try {
          const url = filter.value ? URL_DATA + '?status=' + encodeURIComponent(filter.value) : URL_DATA;
          const res = await fetch(url, { headers: { Accept: 'application/json' } });
          if (!res.ok) throw new Error(res.status);
          tampilkan((await res.json()).data);
          areaPesan.textContent = '';
        } catch (e) {
          wadah.replaceChildren();
          areaPesan.textContent = 'Gagal memuat data. Silakan muat ulang halaman.';
        }
      }

      filter.addEventListener('change', muat);
      muat();
    })();
  </script>
@endpush
