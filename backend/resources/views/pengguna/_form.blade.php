{{-- Parameter: $action, $method ('POST' atau 'PUT'), $daftarPeran, $daftarPd, $pengguna (opsional). --}}
@php $u = $pengguna ?? null; @endphp

<form method="POST" action="{{ $action }}" novalidate>
  @csrf
  @if ($method === 'PUT')
    @method('PUT')
  @endif

  @foreach (['nama' => ['Nama', 'text', 150], 'username' => ['Username', 'text', 60], 'email' => ['Email', 'email', 150]] as $field => [$judul, $tipe, $maks])
    <div class="mb-3">
      <label class="form-label" for="{{ $field }}">{{ $judul }} @if ($field !== 'email')<span class="text-danger">*</span>@endif</label>
      <input type="{{ $tipe }}" id="{{ $field }}" name="{{ $field }}" maxlength="{{ $maks }}" autocomplete="off"
             class="form-control @error($field) is-invalid @enderror" value="{{ old($field, $u?->$field) }}">
      @error($field)
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>
  @endforeach

  <div class="mb-3">
    <label class="form-label" for="password">Kata Sandi @unless ($u)<span class="text-danger">*</span>@endunless</label>
    <input type="password" id="password" name="password" maxlength="72" autocomplete="new-password"
           class="form-control @error('password') is-invalid @enderror" aria-describedby="password-bantuan">
    @error('password')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div id="password-bantuan" class="form-text">
      Minimal 8 karakter dengan huruf besar, angka, dan simbol.{{ $u ? ' Kosongkan bila tidak diubah.' : '' }}
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label" for="peran">Peran <span class="text-danger">*</span></label>
    <select id="peran" name="peran" class="form-select @error('peran') is-invalid @enderror">
      <option value="">Pilih peran</option>
      @foreach ($daftarPeran as $peran)
        <option value="{{ $peran }}" @selected(old('peran', $u?->peran) === $peran)>{{ ucfirst($peran) }}</option>
      @endforeach
    </select>
    @error('peran')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-4">
    <label class="form-label" for="perangkat_daerah_id">Perangkat Daerah</label>
    <select id="perangkat_daerah_id" name="perangkat_daerah_id" class="form-select @error('perangkat_daerah_id') is-invalid @enderror">
      <option value="">Tidak ada</option>
      @foreach ($daftarPd as $pd)
        <option value="{{ $pd->id }}" @selected((string) old('perangkat_daerah_id', $u?->perangkat_daerah_id) === (string) $pd->id)>{{ $pd->nama }}</option>
      @endforeach
    </select>
    @error('perangkat_daerah_id')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Wajib untuk peran operator.</div>
  </div>

  <div class="d-flex flex-wrap gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Batal</a>
  </div>
</form>
