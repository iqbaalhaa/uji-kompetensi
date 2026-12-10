{{-- Parameter: $action, $method ('POST' atau 'PUT'), $pd (opsional). --}}
@php $pd = $pd ?? null; @endphp

<form method="POST" action="{{ $action }}" novalidate>
  @csrf
  @if ($method === 'PUT')
    @method('PUT')
  @endif

  @foreach (['nama' => ['Nama', 150], 'kode' => ['Kode', 30]] as $field => [$judul, $maks])
    <div class="mb-3">
      <label class="form-label" for="{{ $field }}">{{ $judul }} <span class="text-danger">*</span></label>
      <input type="text" id="{{ $field }}" name="{{ $field }}" maxlength="{{ $maks }}"
             class="form-control @error($field) is-invalid @enderror" value="{{ old($field, $pd?->$field) }}">
      @error($field)
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>
  @endforeach

  <div class="mb-4">
    <label class="form-label" for="jenis">Jenis <span class="text-danger">*</span></label>
    <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror">
      <option value="">Pilih jenis</option>
      @foreach (App\Models\PerangkatDaerah::JENIS as $jenis)
        <option value="{{ $jenis }}" @selected(old('jenis', $pd?->jenis) === $jenis)>{{ ucfirst($jenis) }}</option>
      @endforeach
    </select>
    @error('jenis')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="d-flex flex-wrap gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('perangkat-daerah.index') }}" class="btn btn-outline-secondary">Batal</a>
  </div>
</form>
