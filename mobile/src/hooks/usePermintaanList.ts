import { useCallback, useEffect, useRef, useState } from 'react';
import { daftarPermintaan, PER_HALAMAN } from '../services/permintaanService';
import type { PermintaanRingkas, Status } from '../types/permintaan';

type Mode = 'awal' | 'segar' | 'lanjut';

interface State {
  items: PermintaanRingkas[];
  page: number;
  total: number;
  memuat: Mode | null;
  galat: { pesan: string; page: number } | null;
}

const AWAL: State = { items: [], page: 0, total: 0, memuat: 'awal', galat: null };

export function usePermintaanList() {
  const [status, setStatus] = useState<Status | null>(null);
  const [state, setState] = useState<State>(AWAL);
  const urutan = useRef(0); // respons dari permintaan yang sudah usang diabaikan
  const sibuk = useRef(false); // onEndReached bisa terpanggil berkali-kali

  const muat = useCallback(
    async (page: number, mode: Mode) => {
      const id = ++urutan.current;
      sibuk.current = true;
      setState((s) => (mode === 'awal' ? AWAL : { ...s, memuat: mode, galat: null }));
      try {
        const { data, meta } = await daftarPermintaan(page, status);
        if (id !== urutan.current) return;
        setState((s) => {
          // Data baru di server bisa menggeser halaman, jadi id yang sudah ada dibuang.
          const lama = page === 1 ? [] : s.items;
          const ada = new Set(lama.map((i) => i.id));
          return {
            items: [...lama, ...data.filter((i) => !ada.has(i.id))],
            page: meta.page,
            total: meta.total,
            memuat: null,
            galat: null,
          };
        });
      } catch (e) {
        if (id !== urutan.current) return;
        setState((s) => ({ ...s, memuat: null, galat: { pesan: (e as Error).message, page } }));
      } finally {
        if (id === urutan.current) sibuk.current = false;
      }
    },
    [status],
  );

  useEffect(() => {
    muat(1, 'awal');
  }, [muat]);

  const segarkan = useCallback(() => muat(1, 'segar'), [muat]);

  const muatLagi = () => {
    if (!sibuk.current && !state.galat && state.page > 0 && state.page * PER_HALAMAN < state.total) {
      muat(state.page + 1, 'lanjut');
    }
  };

  const cobaLagi = () => {
    const page = state.galat?.page ?? 1;
    muat(page, page > 1 ? 'lanjut' : state.items.length ? 'segar' : 'awal');
  };

  return { ...state, status, setStatus, segarkan, muatLagi, cobaLagi };
}
