@extends('layouts.app')

@section('title', 'Detail Permintaan')
@section('breadcrumb')
  <a href="{{ route('permintaan.index') }}">Permintaan</a>
@endsection

@php
  $pengguna = auth()->user();
  $bolehUbahStatus = $pengguna->can('ubahStatus', $permintaan);
  $adalahAdmin = $pengguna->peran === 'admin';
  $adalahDeveloper = $pengguna->peran === 'developer';
  $ukuranBerkas = fn (int $byte) => match (true) {
      $byte < 1024 => $byte.' B',
      $byte < 1048576 => number_format($byte / 1024, 1, ',', '.').' KB',
      default => number_format($byte / 1048576, 2, ',', '.').' MB',
  };
@endphp

@section('content')
  <div id="area-pesan" aria-live="polite"></div>

  {{-- Isi elemen ini diganti lewat fetch + DOMParser setelah aksi AJAX berhasil. --}}
  <div id="area-detail"
       data-url-status="{{ route('permintaan.status', $permintaan) }}"
       data-url-catatan="{{ route('permintaan.catatan', $permintaan) }}">
    <div class="row">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <h5 class="mb-0 text-break">{{ $permintaan->nomor }}</h5>
            <span id="badge-status">@include('permintaan._badge', ['status' => $permintaan->status])</span>
          </div>
          <div class="card-body">
            <dl class="row mb-0">
              <dt class="col-sm-4">Judul</dt>
              <dd class="col-sm-8 text-break">{{ $permintaan->judul }}</dd>

              <dt class="col-sm-4">Jenis</dt>
              <dd class="col-sm-8">{{ ucfirst(str_replace('_', ' ', $permintaan->jenis)) }}</dd>

              <dt class="col-sm-4">Deskripsi</dt>
              {{-- white-space: pre-line mempertahankan baris baru tanpa keluaran mentah; isi tetap di-escape. --}}
              <dd class="col-sm-8 text-break" style="white-space: pre-line">{{ $permintaan->deskripsi }}</dd>

              <dt class="col-sm-4">Perangkat Daerah</dt>
              <dd class="col-sm-8">{{ $permintaan->perangkatDaerah->nama }}</dd>

              <dt class="col-sm-4">Pemohon</dt>
              <dd class="col-sm-8">{{ $permintaan->pemohon->nama }}</dd>

              <dt class="col-sm-4">Developer</dt>
              <dd class="col-sm-8">{{ $permintaan->developer?->nama ?? '-' }}</dd>

              <dt class="col-sm-4">Prioritas</dt>
              <dd class="col-sm-8">@include('permintaan._badge', ['prioritas' => $permintaan->prioritas])</dd>

              <dt class="col-sm-4">Status</dt>
              <dd class="col-sm-8">@include('permintaan._badge', ['status' => $permintaan->status])</dd>

              <dt class="col-sm-4">Target Tanggal</dt>
              <dd class="col-sm-8">{{ $permintaan->target_tanggal?->format('d-m-Y') ?? '-' }}</dd>

              <dt class="col-sm-4">Tanggal Dibuat</dt>
              <dd class="col-sm-8">{{ $permintaan->created_at->format('d-m-Y H:i') }} WIB</dd>

              @if ($permintaan->alasan_penolakan)
                <dt class="col-sm-4">Alasan Penolakan</dt>
                <dd class="col-sm-8 text-break text-danger" style="white-space: pre-line">{{ $permintaan->alasan_penolakan }}</dd>
              @endif
            </dl>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card">
          <div class="card-header"><h5 class="mb-0">Aksi</h5></div>
          <div class="card-body d-flex flex-wrap gap-2">
            @php $adaAksi = false; @endphp

            @can('update', $permintaan)
              @php $adaAksi = true; @endphp
              <a href="{{ route('permintaan.edit', $permintaan) }}" class="btn btn-outline-primary">
                <i class="ti ti-edit"></i> Ubah
              </a>
              <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}"
                    data-konfirmasi="Hapus permintaan {{ $permintaan->nomor }}? Tindakan ini tidak dapat dibatalkan.">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="ti ti-trash"></i> Hapus</button>
              </form>
            @endcan

            @if ($bolehUbahStatus && $adalahAdmin && $permintaan->status === 'diajukan')
              @php $adaAksi = true; @endphp
              <button type="button" class="btn btn-info" data-aksi-langsung="diverifikasi"
                      data-konfirmasi="Verifikasi permintaan ini?">
                <i class="ti ti-checks"></i> Verifikasi
              </button>
              <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modal-tolak">
                <i class="ti ti-x"></i> Tolak
              </button>
            @elseif ($bolehUbahStatus && $adalahAdmin && $permintaan->status === 'diverifikasi')
              @php $adaAksi = true; @endphp
              <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-setujui">
                <i class="ti ti-circle-check"></i> Setujui
              </button>
            @elseif ($bolehUbahStatus && $adalahDeveloper && $permintaan->status === 'disetujui')
              @php $adaAksi = true; @endphp
              <button type="button" class="btn btn-warning" data-aksi-langsung="dikerjakan"
                      data-konfirmasi="Mulai mengerjakan permintaan ini?">
                <i class="ti ti-player-play"></i> Mulai Dikerjakan
              </button>
            @elseif ($bolehUbahStatus && $adalahDeveloper && $permintaan->status === 'dikerjakan')
              @php $adaAksi = true; @endphp
              <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-progres">
                <i class="ti ti-notes"></i> Tambah Catatan Progres
              </button>
              <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal-selesai">
                <i class="ti ti-flag"></i> Selesaikan
              </button>
            @endif

            @unless ($adaAksi)
              <p class="text-muted mb-0">Tidak ada aksi yang tersedia untuk Anda pada status ini.</p>
            @endunless
          </div>
        </div>

        <div class="card">
          <div class="card-header"><h5 class="mb-0">Lampiran</h5></div>
          <div class="card-body">
            @forelse ($permintaan->lampiran as $berkas)
              <div class="d-flex align-items-start gap-2 {{ $loop->last ? '' : 'mb-2' }}">
                <i class="ti ti-paperclip mt-1"></i>
                <div class="text-break">
                  <a href="{{ route('lampiran.unduh', $berkas) }}">{{ $berkas->nama_file }}</a>
                  <div class="small text-muted">{{ $ukuranBerkas($berkas->ukuran) }}</div>
                </div>
              </div>
            @empty
              <p class="text-muted mb-0">Tidak ada lampiran.</p>
            @endforelse
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h5 class="mb-0">Riwayat Status</h5></div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead>
              <tr>
                <th class="text-nowrap">Waktu</th>
                <th>Dari</th>
                <th>Ke</th>
                <th>Oleh</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($permintaan->riwayat as $r)
                <tr>
                  <td class="text-nowrap">{{ $r->waktu->format('d-m-Y H:i') }} WIB</td>
                  <td>
                    @if ($r->status_dari === null)
                      <span class="text-muted">Pengajuan awal</span>
                    @else
                      @include('permintaan._badge', ['status' => $r->status_dari])
                    @endif
                  </td>
                  <td>
                    @if ($r->status_dari === $r->status_ke)
                      <span class="badge text-bg-light border">Catatan progres</span>
                    @else
                      @include('permintaan._badge', ['status' => $r->status_ke])
                    @endif
                  </td>
                  <td class="text-nowrap">
                    {{ $r->user->nama }}
                    <div class="small text-muted text-capitalize">{{ $r->user->peran }}</div>
                  </td>
                  <td class="text-break" style="min-width: 12rem; white-space: pre-line">{{ $r->catatan ?? '-' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  {{-- Modal dirender per peran (bukan per status) di luar #area-detail, agar tetap ada setelah status berubah lewat AJAX. --}}
  @if ($bolehUbahStatus && $adalahAdmin)
    <div class="modal fade" id="modal-tolak" tabindex="-1" aria-labelledby="judul-modal-tolak" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" data-aksi-ajax data-url="{{ route('permintaan.status', $permintaan) }}" novalidate>
          <input type="hidden" name="status" value="ditolak">
          <div class="modal-header">
            <h5 class="modal-title" id="judul-modal-tolak">Tolak Permintaan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-danger d-none" data-galat-umum role="alert"></div>
            <label class="form-label" for="alasan_penolakan">Alasan Penolakan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" rows="4" maxlength="5000"
                      required data-wajib="Alasan penolakan wajib diisi."></textarea>
            <div class="invalid-feedback"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Tolak</button>
          </div>
        </form>
      </div>
    </div>

    <div class="modal fade" id="modal-setujui" tabindex="-1" aria-labelledby="judul-modal-setujui" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" data-aksi-ajax data-url="{{ route('permintaan.status', $permintaan) }}" novalidate>
          <input type="hidden" name="status" value="disetujui">
          <div class="modal-header">
            <h5 class="modal-title" id="judul-modal-setujui">Setujui Permintaan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-danger d-none" data-galat-umum role="alert"></div>
            <div class="mb-3">
              <label class="form-label" for="prioritas">Prioritas <span class="text-danger">*</span></label>
              <select class="form-select" id="prioritas" name="prioritas" required data-wajib="Prioritas wajib dipilih.">
                <option value="">Pilih prioritas</option>
                @foreach (\App\Models\Permintaan::PRIORITAS as $pilihan)
                  <option value="{{ $pilihan }}">{{ ucfirst($pilihan) }}</option>
                @endforeach
              </select>
              <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="developer_id">Developer <span class="text-danger">*</span></label>
              <select class="form-select" id="developer_id" name="developer_id" required data-wajib="Developer wajib dipilih.">
                <option value="">Pilih developer</option>
                @foreach ($developers as $dev)
                  <option value="{{ $dev->id }}">{{ $dev->nama }}</option>
                @endforeach
              </select>
              <div class="invalid-feedback"></div>
            </div>
            <label class="form-label" for="catatan_setujui">Catatan</label>
            <textarea class="form-control" id="catatan_setujui" name="catatan" rows="3" maxlength="5000"></textarea>
            <div class="invalid-feedback"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Setujui</button>
          </div>
        </form>
      </div>
    </div>
  @endif

  @if ($bolehUbahStatus && $adalahDeveloper)
    <div class="modal fade" id="modal-progres" tabindex="-1" aria-labelledby="judul-modal-progres" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" data-aksi-ajax data-url="{{ route('permintaan.catatan', $permintaan) }}" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="judul-modal-progres">Tambah Catatan Progres</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-danger d-none" data-galat-umum role="alert"></div>
            <label class="form-label" for="catatan_progres">Catatan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="catatan_progres" name="catatan" rows="4" maxlength="5000"
                      required data-wajib="Catatan progres wajib diisi."></textarea>
            <div class="invalid-feedback"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Catatan</button>
          </div>
        </form>
      </div>
    </div>

    <div class="modal fade" id="modal-selesai" tabindex="-1" aria-labelledby="judul-modal-selesai" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" data-aksi-ajax data-url="{{ route('permintaan.status', $permintaan) }}" novalidate>
          <input type="hidden" name="status" value="selesai">
          <div class="modal-header">
            <h5 class="modal-title" id="judul-modal-selesai">Selesaikan Permintaan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-danger d-none" data-galat-umum role="alert"></div>
            <label class="form-label" for="catatan_selesai">Catatan Penyelesaian <span class="text-danger">*</span></label>
            <textarea class="form-control" id="catatan_selesai" name="catatan" rows="4" maxlength="5000"
                      required data-wajib="Catatan penyelesaian wajib diisi."></textarea>
            <div class="invalid-feedback"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">Selesaikan</button>
          </div>
        </form>
      </div>
    </div>
  @endif
@endsection

@push('scripts')
  <script src="{{ asset('js/permintaan-show.js') }}"></script>
@endpush
