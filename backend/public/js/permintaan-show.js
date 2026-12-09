/**
 * Aksi AJAX di halaman detail permintaan.
 * - Form modal [data-aksi-ajax] dan tombol [data-aksi-langsung] dikirim lewat kirimJson() (app.js).
 * - Setelah berhasil, isi #area-detail diganti dengan versi terbaru hasil fetch + DOMParser (tanpa reload penuh).
 * Validasi di sini hanya untuk kenyamanan; keputusan akhir tetap di server.
 */
(() => {
  'use strict';

  const area = document.getElementById('area-detail');
  const areaPesan = document.getElementById('area-pesan');
  if (!area || !areaPesan) return;

  const PESAN_JARINGAN = 'Tidak dapat terhubung ke server. Periksa koneksi Anda lalu coba lagi.';

  function tampilkanPesan(teks, jenis = 'success') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${jenis} alert-dismissible fade show`;
    alert.setAttribute('role', jenis === 'success' ? 'status' : 'alert');
    alert.textContent = teks;
    const tutup = document.createElement('button');
    tutup.type = 'button';
    tutup.className = 'btn-close';
    tutup.setAttribute('data-bs-dismiss', 'alert');
    tutup.setAttribute('aria-label', 'Tutup');
    alert.append(tutup);
    areaPesan.replaceChildren(alert);
    areaPesan.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  /** Pesan untuk respons gagal selain 422 (atau null = galat jaringan). */
  function pesanGalat(hasil) {
    if (!hasil) return PESAN_JARINGAN;
    switch (hasil.status) {
      case 401: return 'Sesi Anda telah berakhir. Silakan masuk kembali.';
      case 403: return hasil.data?.message || 'Anda tidak berhak melakukan tindakan ini.';
      case 404: return 'Data permintaan tidak ditemukan. Mungkin sudah dihapus.';
      case 419: return 'Sesi berakhir, muat ulang halaman.';
      default: return hasil.data?.message || 'Terjadi kesalahan pada server. Silakan coba lagi.';
    }
  }

  async function kirim(url, body) {
    try {
      return await kirimJson(url, 'POST', body);
    } catch (e) {
      return null; // galat jaringan
    }
  }

  async function perbaruiDetail() {
    try {
      const res = await fetch(window.location.href, { headers: { Accept: 'text/html' }, credentials: 'same-origin' });
      if (!res.ok) throw new Error(String(res.status));
      const dok = new DOMParser().parseFromString(await res.text(), 'text/html');
      const baru = dok.getElementById('area-detail');
      if (!baru) throw new Error('area-detail tidak ditemukan');
      area.replaceChildren(...baru.childNodes);
    } catch (e) {
      tampilkanPesan('Aksi berhasil, tetapi tampilan gagal diperbarui. Silakan muat ulang halaman.', 'warning');
    }
  }

  function setSibuk(tombol, sibuk) {
    if (!tombol) return;
    if (sibuk) {
      tombol.dataset.teksAsli = tombol.innerHTML;
      tombol.disabled = true;
      tombol.textContent = 'Memproses...';
    } else {
      tombol.disabled = false;
      if (tombol.dataset.teksAsli) tombol.innerHTML = tombol.dataset.teksAsli;
    }
  }

  // ---------- Galat di dalam modal ----------
  const fieldTerlihat = (form, nama) =>
    form.querySelector(`[name="${CSS.escape(nama)}"]:not([type="hidden"])`);

  function bersihkanGalat(form) {
    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback').forEach((el) => { el.textContent = ''; });
    const umum = form.querySelector('[data-galat-umum]');
    umum.textContent = '';
    umum.classList.add('d-none');
  }

  function galatField(form, nama, pesan) {
    const el = fieldTerlihat(form, nama);
    if (!el) return false;
    el.classList.add('is-invalid');
    const umpan = el.nextElementSibling?.classList.contains('invalid-feedback') ? el.nextElementSibling : null;
    if (umpan) umpan.textContent = pesan;
    return true;
  }

  function galatUmum(form, pesan) {
    const umum = form.querySelector('[data-galat-umum]');
    umum.textContent = pesan;
    umum.classList.remove('d-none');
  }

  // ---------- Form modal (Tolak, Setujui, Catatan progres, Selesaikan) ----------
  document.addEventListener('submit', async (e) => {
    const form = e.target.closest('form[data-aksi-ajax]');
    if (!form) return;
    e.preventDefault();
    bersihkanGalat(form);

    let valid = true;
    form.querySelectorAll('[data-wajib]').forEach((el) => {
      if (!el.value.trim()) {
        galatField(form, el.name, el.dataset.wajib);
        valid = false;
      }
    });
    if (!valid) {
      form.querySelector('.is-invalid')?.focus();
      return;
    }

    const tombol = form.querySelector('[type="submit"]');
    setSibuk(tombol, true);
    const body = Object.fromEntries(new FormData(form));
    const hasil = await kirim(form.dataset.url, body);
    setSibuk(tombol, false);

    if (hasil?.ok) {
      bootstrap.Modal.getInstance(form.closest('.modal'))?.hide();
      form.reset();
      tampilkanPesan(hasil.data?.pesan || 'Berhasil disimpan.');
      await perbaruiDetail();
      return;
    }

    if (hasil?.status === 422 && hasil.data?.errors) {
      Object.entries(hasil.data.errors).forEach(([nama, daftar]) => {
        // Galat tanpa field yang terlihat (mis. 'status' untuk perpindahan tidak sah) tampil di atas form.
        if (!galatField(form, nama, daftar[0])) galatUmum(form, daftar[0]);
      });
      return;
    }

    galatUmum(form, pesanGalat(hasil));
  });

  // ---------- Tombol langsung (Verifikasi, Mulai Dikerjakan) ----------
  document.addEventListener('click', async (e) => {
    const tombol = e.target.closest('[data-aksi-langsung]');
    if (!tombol || !area.contains(tombol)) return;
    if (tombol.dataset.konfirmasi && !window.confirm(tombol.dataset.konfirmasi)) return;

    setSibuk(tombol, true);
    const hasil = await kirim(area.dataset.urlStatus, { status: tombol.dataset.aksiLangsung });
    setSibuk(tombol, false);

    if (hasil?.ok) {
      tampilkanPesan(hasil.data?.pesan || 'Status berhasil diubah.');
      await perbaruiDetail();
    } else if (hasil?.status === 422) {
      const galat = hasil.data?.errors ? Object.values(hasil.data.errors)[0][0] : hasil.data?.message;
      tampilkanPesan(galat || 'Data tidak valid.', 'danger');
    } else {
      tampilkanPesan(pesanGalat(hasil), 'danger');
    }
  });

  // ---------- Konfirmasi hapus (form biasa, bukan AJAX) ----------
  document.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-konfirmasi]');
    if (form && !window.confirm(form.dataset.konfirmasi)) e.preventDefault();
  });

  // Bersihkan galat saat modal dibuka ulang.
  document.addEventListener('show.bs.modal', (e) => {
    const form = e.target.querySelector('form[data-aksi-ajax]');
    if (form) bersihkanGalat(form);
  });
})();
