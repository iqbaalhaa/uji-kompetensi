import type { Meta } from '../types/api';
import type { PermintaanDetail, PermintaanRingkas, Status } from '../types/permintaan';
import { apiRequest } from './apiClient';

export const PER_HALAMAN = 10;

export async function daftarPermintaan(page: number, status: Status | null): Promise<{ data: PermintaanRingkas[]; meta: Meta }> {
  const query = `page=${page}&per_page=${PER_HALAMAN}${status ? `&status=${status}` : ''}`;
  const res = await apiRequest<PermintaanRingkas[]>(`/permintaan?${query}`);
  return { data: res.data, meta: res.meta! };
}

export async function detailPermintaan(id: number): Promise<PermintaanDetail> {
  return (await apiRequest<PermintaanDetail>(`/permintaan/${id}`)).data;
}
