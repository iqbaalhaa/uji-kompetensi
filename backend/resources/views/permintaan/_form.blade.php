{{--
  Parameter: $action (URL), $method ('POST' atau 'PUT'), $daftarJenis, $permintaan (opsional, untuk edit).
  novalidate: pengecekan dilakukan permintaan-form.js agar pesannya seragam dengan pesan server.
--}}
@php $p = $permintaan ?? null; @endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="form-permintaan" novalidate>
  @csrf
  @if ($method === 'PUT')
    @method('PUT')
  @endif

  <div class="mb-3">
    <label class="form-label" for="judul">Judul <span class="text-danger">*</span></label>
    <input type="text" id="judul" name="judul" maxlength="200" required
           class="form-control @error('judul') is-invalid @enderror"
           value="{{ old('judul', $p?->judul) }}">
    @error('judul')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label class="form-label" for="jenis">Jenis Permintaan <span class="text-danger">*</span></label>
    <select id="jenis" name="jenis" required class="form-select @error('jenis') is-invalid @enderror">
      <option value="">Pilih jenis permintaan</option>
      @foreach ($daftarJenis as $jenis)
        <option value="{{ $jenis }}" @selected(old('jenis', $p?->jenis) === $jenis)>{{ ucfirst(str_replace('_', ' ', $jenis)) }}</option>
      @endforeach
    </select>
    @error('jenis')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label class="form-label" for="deskripsi">Deskripsi <span class="text-danger">*</span></label>
    <textarea id="deskripsi" name="deskripsi" rows="6" maxlength="5000" required
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $p?->deskripsi) }}</textarea>
    @error('deskripsi')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label class="form-label" for="target_tanggal">Target Tanggal</label>
    <input type="date" id="target_tanggal" name="target_tanggal" min="{{ now()->toDateString() }}"
           class="form-control @error('target_tanggal') is-invalid @enderror"
           value="{{ old('target_tanggal', $p?->target_tanggal?->format('Y-m-d')) }}">
    @error('target_tanggal')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-4">
    <label class="form-label" for="lampiran">Lampiran</label>
    <input type="file" id="lampiran" name="lampiran" accept=".pdf,.jpg,.jpeg,.png"
           class="form-control @error('lampiran') is-invalid @enderror" aria-describedby="lampiran-bantuan">
    @error('lampiran')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div id="lampiran-bantuan" class="form-text">Format PDF, JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.</div>

    @if ($p && $p->lampiran->isNotEmpty())
      <div class="mt-2 small">
        Lampiran saat ini:
        @foreach ($p->lampiran as $berkas)
          <a href="{{ route('lampiran.unduh', $berkas) }}" class="text-break">{{ $berkas->nama_file }}</a>
        @endforeach
        <div class="text-muted">Mengunggah berkas baru akan menggantikan lampiran yang lama.</div>
      </div>
    @endif
  </div>

  <div class="d-flex flex-wrap gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ $p ? route('permintaan.show', $p) : route('permintaan.index') }}" class="btn btn-outline-secondary">Batal</a>
  </div>
</form>
