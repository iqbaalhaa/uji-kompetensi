import * as SecureStore from 'expo-secure-store';
import type { User } from '../types/user';

const KUNCI_TOKEN = 'token';
const KUNCI_USER = 'user';

export function ambilToken(): Promise<string | null> {
  return SecureStore.getItemAsync(KUNCI_TOKEN);
}

/** Sesi tersimpan; null bila tidak ada atau penyimpanan aman tidak bisa dibaca. */
export async function ambilSesi(): Promise<{ token: string; user: User } | null> {
  try {
    const [token, user] = await Promise.all([ambilToken(), SecureStore.getItemAsync(KUNCI_USER)]);
    return token && user ? { token, user: JSON.parse(user) as User } : null;
  } catch {
    return null;
  }
}

export async function simpanSesi(token: string, user: User): Promise<void> {
  await SecureStore.setItemAsync(KUNCI_TOKEN, token);
  await SecureStore.setItemAsync(KUNCI_USER, JSON.stringify(user));
}

export async function hapusSesi(): Promise<void> {
  await SecureStore.deleteItemAsync(KUNCI_TOKEN);
  await SecureStore.deleteItemAsync(KUNCI_USER);
}
