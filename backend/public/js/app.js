/**
 * Skrip global aplikasi.
 *
 * kirimJson(url, method, body): kirim request JSON dengan token CSRF dari <meta name="csrf-token">.
 * Mengembalikan { ok, status, data } (data = isi JSON respons, atau null bila bukan JSON).
 * Melempar error hanya bila jaringan gagal (server tidak terjangkau).
 */
async function kirimJson(url, method = 'POST', body = null) {
  const res = await fetch(url, {
    method,
    credentials: 'same-origin',
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
    },
    body: body === null ? undefined : JSON.stringify(body),
  });

  let data = null;
  try {
    data = await res.json();
  } catch (e) {
    data = null;
  }

  return { ok: res.ok, status: res.status, data };
}

window.kirimJson = kirimJson;
