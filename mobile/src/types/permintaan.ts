import type { Peran } from './user';

export const DAFTAR_STATUS = ['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'] as const;

export type Status = (typeof DAFTAR_STATUS)[number];
export type Jenis = 'aplikasi_baru' | 'pengembangan_fitur' | 'perbaikan_bug';
export type Prioritas = 'rendah' | 'sedang' | 'tinggi';

export interface PermintaanRingkas {
  id: number;
  nomor: string;
  judul: string;
  jenis: Jenis;
  status: Status;
  prioritas: Prioritas | null;
  perangkat_daerah: string;
  target_tanggal: string | null;
  updated_at: string;
}

export interface Lampiran {
  id: number;
  nama_file: string;
  ukuran: number;
  tipe: string;
}

export interface Riwayat {
  id: number;
  status_dari: Status | null;
  status_ke: Status;
  oleh: { id: number; nama: string; peran: Peran };
  catatan: string | null;
  waktu: string;
}

export interface PermintaanDetail extends PermintaanRingkas {
  deskripsi: string;
  alasan_penolakan: string | null;
  pemohon: { id: number; nama: string };
  developer: { id: number; nama: string } | null;
  created_at: string;
  lampiran: Lampiran[];
  riwayat: Riwayat[];
}
