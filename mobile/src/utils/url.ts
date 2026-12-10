/** Mengembalikan URL yang dirapikan (tanpa garis miring di akhir), atau null bila bukan URL http(s). */
export function rapikanUrl(masukan: string): string | null {
  const url = masukan.trim().replace(/\/+$/, '');
  return /^https?:\/\/[^\s/?#@]+(\/[^\s?#]*)?$/i.test(url) ? url : null;
}
