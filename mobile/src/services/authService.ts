import type { LoginData } from '../types/api';
import type { User } from '../types/user';
import { ApiError, apiRequest } from './apiClient';

export async function masuk(login: string, password: string): Promise<LoginData> {
  const res = await apiRequest<LoginData>('/login', { method: 'POST', body: { login, password }, auth: false });
  return res.data;
}

export async function keluar(): Promise<void> {
  await apiRequest<null>('/logout', { method: 'POST', abaikan401: true });
}

export async function profilSaya(): Promise<User> {
  return (await apiRequest<User>('/me')).data;
}

/** GET /me tanpa token harus dijawab 401 berformat API; jawaban lain berarti alamatnya salah. */
export async function ujiKoneksi(baseUrl: string): Promise<void> {
  try {
    await apiRequest('/me', { auth: false, baseUrl });
  } catch (e) {
    if (e instanceof ApiError && e.status === 401) return;
    if (e instanceof ApiError && e.status === 404) {
      throw new ApiError('Server terjangkau, tetapi API tidak ditemukan. Pastikan alamat diakhiri /api.', 404);
    }
    throw e;
  }
  throw new ApiError('Server merespons, tetapi bukan API yang diharapkan.', 200);
}
