import type { ApiGagal, ApiSukses } from '../types/api';
import { ambilApiUrl } from './settingsStorage';
import { ambilToken } from './tokenStorage';

const BATAS_WAKTU = 15_000;

const PESAN_JARINGAN = 'Tidak dapat terhubung ke server. Periksa alamat server dan koneksi.';
const PESAN_TIMEOUT = 'Server tidak merespons dalam 15 detik. Periksa alamat server dan koneksi.';

export class ApiError extends Error {
  constructor(
    message: string,
    /** Kode HTTP; 0 untuk galat jaringan atau timeout. */
    readonly status: number,
    readonly errors?: Record<string, string[]>,
  ) {
    super(message);
    this.name = 'ApiError';
  }
}

let onUnauthorized: (() => void) | null = null;

export function daftarkanOnUnauthorized(callback: (() => void) | null): void {
  onUnauthorized = callback;
}

interface Opsi {
  method?: 'GET' | 'POST';
  body?: object;
  /** false: tanpa token (login, uji koneksi). */
  auth?: boolean;
  /** Dipakai uji koneksi untuk alamat yang belum disimpan. */
  baseUrl?: string;
  /** true: 401 tidak memicu "sesi berakhir" (logout). */
  abaikan401?: boolean;
}

export async function apiRequest<T>(path: string, opsi: Opsi = {}): Promise<ApiSukses<T>> {
  const { method = 'GET', body, auth = true, abaikan401 = false } = opsi;
  const baseUrl = opsi.baseUrl ?? (await ambilApiUrl());
  const token = auth ? await ambilToken() : null;

  const headers: Record<string, string> = { Accept: 'application/json' };
  if (body) headers['Content-Type'] = 'application/json';
  if (token) headers.Authorization = `Bearer ${token}`;

  const pengendali = new AbortController();
  const pewaktu = setTimeout(() => pengendali.abort(), BATAS_WAKTU);
  let status: number;
  let teks: string;
  try {
    const res = await fetch(baseUrl + path, {
      method,
      headers,
      body: body ? JSON.stringify(body) : undefined,
      signal: pengendali.signal,
    });
    status = res.status;
    teks = await res.text();
  } catch {
    throw new ApiError(pengendali.signal.aborted ? PESAN_TIMEOUT : PESAN_JARINGAN, 0);
  } finally {
    clearTimeout(pewaktu);
  }

  let isi: ApiSukses<T> | ApiGagal | null = null;
  try {
    isi = JSON.parse(teks);
  } catch {
    // bukan JSON, ditangani di bawah
  }

  // Hanya bila token yang ditolak masih token aktif (respons lama tidak mengeluarkan sesi baru).
  if (status === 401 && token && !abaikan401 && token === (await ambilToken())) {
    onUnauthorized?.();
  }

  if (typeof isi?.success !== 'boolean') {
    throw new ApiError(`Respons server tidak dikenali (kode ${status}). Periksa alamat server.`, status);
  }
  if (!isi.success) {
    throw new ApiError(isi.message, status, isi.errors);
  }
  return isi;
}
