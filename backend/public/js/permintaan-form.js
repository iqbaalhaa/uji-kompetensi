/**
 * Validasi client-side form ajukan/ubah permintaan. Hanya kenyamanan; validasi sebenarnya di server.
 */
(() => {
  'use strict';

  const form = document.getElementById('form-permintaan');
  if (!form) return;

  const MAKS_BYTE = 2 * 1024 * 1024;
  const EKSTENSI = ['pdf', 'jpg', 'jpeg', 'png'];

  function setGalat(el, pesan) {
    el.classList.toggle('is-invalid', Boolean(pesan));
    let umpan = el.parentElement.querySelector('.invalid-feedback');
    if (!umpan && pesan) {
      umpan = document.createElement('div');
      umpan.className = 'invalid-feedback';
      el.after(umpan);
    }
    if (umpan) umpan.textContent = pesan;
    return !pesan;
  }

  function periksa(el) {
    const nilai = el.value.trim();
    switch (el.name) {
      case 'judul':
        return setGalat(el, !nilai ? 'Judul wajib diisi.' : nilai.length > 200 ? 'Judul maksimal 200 karakter.' : '');
      case 'jenis':
        return setGalat(el, !nilai ? 'Jenis permintaan wajib dipilih.' : '');
      case 'deskripsi':
        return setGalat(el, !nilai ? 'Deskripsi wajib diisi.' : nilai.length > 5000 ? 'Deskripsi maksimal 5000 karakter.' : '');
      case 'target_tanggal':
        // Format YYYY-MM-DD bisa dibandingkan sebagai string.
        return setGalat(el, nilai && el.min && nilai < el.min ? 'Target tanggal tidak boleh sebelum hari ini.' : '');
      case 'lampiran': {
        const berkas = el.files[0];
        if (!berkas) return setGalat(el, '');
        const ekstensi = berkas.name.includes('.') ? berkas.name.split('.').pop().toLowerCase() : '';
        if (!EKSTENSI.includes(ekstensi)) return setGalat(el, 'Lampiran harus berformat PDF, JPG, JPEG, atau PNG.');
        return setGalat(el, berkas.size > MAKS_BYTE ? 'Ukuran lampiran maksimal 2 MB.' : '');
      }
      default:
        return true;
    }
  }

  form.addEventListener('submit', (e) => {
    const hasil = Array.from(form.elements).filter((el) => el.name).map(periksa);
    if (hasil.includes(false)) {
      e.preventDefault();
      form.querySelector('.is-invalid')?.focus();
      return;
    }
    // Cegah klik ganda selama form dikirim.
    form.querySelector('[type="submit"]').disabled = true;
  });

  // Beri tahu lebih awal saat berkas dipilih.
  form.addEventListener('change', (e) => {
    if (e.target.name === 'lampiran') periksa(e.target);
  });
})();
