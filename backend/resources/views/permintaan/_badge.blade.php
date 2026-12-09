{{-- Pemakaian: @include('permintaan._badge', ['status' => ...]) atau ['prioritas' => ...] (prioritas boleh null). --}}
@php
  $untukPrioritas = array_key_exists('prioritas', get_defined_vars());
  $nilaiBadge = $untukPrioritas ? $prioritas : ($status ?? null);
  $warnaBadge = ($untukPrioritas
      ? ['rendah' => 'success', 'sedang' => 'warning', 'tinggi' => 'danger']
      : ['diajukan' => 'secondary', 'diverifikasi' => 'info', 'ditolak' => 'danger', 'disetujui' => 'primary', 'dikerjakan' => 'warning', 'selesai' => 'success']
  )[$nilaiBadge] ?? 'secondary';
@endphp
@if ($nilaiBadge)
  <span class="badge text-bg-{{ $warnaBadge }}">{{ ucfirst($nilaiBadge) }}</span>
@else
  -
@endif
