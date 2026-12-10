// Jalankan: node --test test/*.test.mjs (Node 22.18+, tanpa library tambahan)
import assert from 'node:assert/strict';
import { test } from 'node:test';
import { formatTanggal, formatUkuran, formatWaktu, label } from '../src/utils/format.ts';
import { rapikanUrl } from '../src/utils/url.ts';

test('waktu selalu WIB, termasuk saat pindah hari', () => {
  assert.equal(formatWaktu('2026-12-09T09:15:00+07:00'), '09-12-2026 09:15 WIB');
  assert.equal(formatWaktu('2026-12-31T18:30:00+00:00'), '01-01-2027 01:30 WIB');
});

test('format lain', () => {
  assert.equal(formatTanggal('2027-03-01'), '01-03-2027');
  assert.equal(formatTanggal(null), '-');
  assert.equal(formatUkuran(2048), '2 KB');
  assert.equal(label('aplikasi_baru'), 'Aplikasi baru');
});

test('alamat server', () => {
  assert.equal(rapikanUrl('  http://192.168.1.10:8000/api// '), 'http://192.168.1.10:8000/api');
  assert.equal(rapikanUrl('https://contoh.go.id/api'), 'https://contoh.go.id/api');
  for (const salah of ['', '192.168.1.10:8000', 'ftp://x', 'http://', 'http://a b', 'http://x/api?a=1', 'http://user@host']) {
    assert.equal(rapikanUrl(salah), null, salah);
  }
});
