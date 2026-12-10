import { createContext, type ReactNode, useCallback, useContext, useEffect, useMemo, useReducer } from 'react';
import { daftarkanOnUnauthorized } from '../services/apiClient';
import { keluar, masuk, profilSaya } from '../services/authService';
import { ambilSesi, hapusSesi, simpanSesi } from '../services/tokenStorage';
import type { User } from '../types/user';

type State =
  | { status: 'loading'; user: null; pesan: null }
  | { status: 'signedIn'; user: User; pesan: null }
  | { status: 'signedOut'; user: null; pesan: string | null };

type Aksi = { type: 'masuk'; user: User } | { type: 'keluar'; pesan?: string };

function reducer(_: State, aksi: Aksi): State {
  return aksi.type === 'masuk'
    ? { status: 'signedIn', user: aksi.user, pesan: null }
    : { status: 'signedOut', user: null, pesan: aksi.pesan ?? null };
}

type Nilai = State & {
  login: (login: string, password: string) => Promise<void>;
  logout: () => Promise<void>;
};

const AuthContext = createContext<Nilai | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [state, dispatch] = useReducer(reducer, { status: 'loading', user: null, pesan: null });

  useEffect(() => {
    daftarkanOnUnauthorized(() => {
      hapusSesi().finally(() => dispatch({ type: 'keluar', pesan: 'Sesi berakhir, silakan masuk kembali' }));
    });
    // Pulihkan sesi tanpa menunggu jaringan, lalu periksa token di latar belakang (401 ditangani di atas).
    ambilSesi().then((sesi) => {
      if (!sesi) return dispatch({ type: 'keluar' });
      dispatch({ type: 'masuk', user: sesi.user });
      profilSaya().catch(() => {});
    });
    return () => daftarkanOnUnauthorized(null);
  }, []);

  const login = useCallback(async (nama: string, password: string) => {
    const { token, user } = await masuk(nama, password);
    await simpanSesi(token, user);
    dispatch({ type: 'masuk', user });
  }, []);

  const logout = useCallback(async () => {
    try {
      await keluar();
    } catch {
      // Gagal jaringan: tetap keluar di perangkat.
    }
    await hapusSesi();
    dispatch({ type: 'keluar' });
  }, []);

  const nilai = useMemo(() => ({ ...state, login, logout }), [state, login, logout]);

  return <AuthContext.Provider value={nilai}>{children}</AuthContext.Provider>;
}

export function useAuth(): Nilai {
  const nilai = useContext(AuthContext);
  if (!nilai) throw new Error('useAuth harus dipakai di dalam AuthProvider');
  return nilai;
}
