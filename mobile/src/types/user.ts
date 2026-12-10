export type Peran = 'admin' | 'developer' | 'operator';

export interface User {
  id: number;
  nama: string;
  username: string;
  email: string;
  peran: Peran;
  perangkat_daerah: { id: number; nama: string; kode: string } | null;
}
