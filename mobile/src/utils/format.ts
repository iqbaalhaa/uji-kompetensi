/** "diajukan" -> "Diajukan", "aplikasi_baru" -> "Aplikasi baru". */
export function label(nilai: string): string {
  const teks = nilai.replace(/_/g, ' ');
  return teks.charAt(0).toUpperCase() + teks.slice(1);
}

const dua = (n: number) => String(n).padStart(2, '0');

/** ISO 8601 -> "dd-MM-yyyy HH:mm WIB". WIB selalu UTC+7 (tanpa DST), tidak bergantung zona ponsel. */
export function formatWaktu(iso: string): string {
  const d = new Date(new Date(iso).getTime() + 7 * 60 * 60 * 1000);
  return `${dua(d.getUTCDate())}-${dua(d.getUTCMonth() + 1)}-${d.getUTCFullYear()} ${dua(d.getUTCHours())}:${dua(d.getUTCMinutes())} WIB`;
}

/** "yyyy-MM-dd" -> "dd-MM-yyyy". */
export function formatTanggal(tanggal: string | null): string {
  return tanggal ? tanggal.split('-').reverse().join('-') : '-';
}

export function formatUkuran(byte: number): string {
  if (byte < 1024) return `${byte} B`;
  if (byte < 1024 * 1024) return `${Math.round(byte / 1024)} KB`;
  return `${(byte / 1024 / 1024).toFixed(1)} MB`;
}
