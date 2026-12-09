# Pernyataan Penggunaan AI

Nama peserta: Muhd Iqbal Hanafi
Alat AI yang dipakai: Claude Code (Anthropic)

Perkiraan proporsi bantuan AI: sekitar 85% dari kode dan dokumen dalam proyek ini
dihasilkan atau dirancang dengan bantuan AI. Sekitar 15% saya kerjakan sendiri,
yaitu penyesuaian konfigurasi lingkungan, pemasangan aset template, pengujian
manual per peran, perbaikan kesalahan, dan keputusan arsitektur.
Angka ini adalah perkiraan jujur saya, bukan hasil pengukuran.

## Ringkasan cara kerja

- Saya menentukan pilihan teknologi: Laravel 12, MySQL, template Mantis (Bootstrap 5),
  jQuery 3.7.1, DataTables 1.13.8, dan struktur folder repositori.
- Saya meminta AI membuat rancangan dan kode, lalu membaca, menjalankan, menguji,
  dan menyesuaikannya sebelum di-commit.
- Untuk pekerjaan yang lebih besar, AI chat membantu menyusun perintah (prompt)
  yang kemudian dijalankan di Claude Code.
- Saya memahami seluruh kode yang saya serahkan dan sanggup menjelaskan serta
  mengubahnya tanpa bantuan AI pada sesi praktik.

## Rincian per bagian

| Bagian / berkas                                                         | Bentuk bantuan AI                                                                                                            | Cara saya memverifikasi                                                                                                              |
| ----------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------ |
| Struktur folder repositori dan `.gitignore`                             | AI mengusulkan struktur sesuai Bagian 6.2 dokumen tugas beserta perintah pembuatannya                                        | Saya menjalankan perintahnya sendiri, memeriksa hasil folder, dan memastikan `.env` tidak ter-commit                                 |
| Instalasi Laravel 12 dan Sanctum, konfigurasi `.env`                    | AI memberi langkah instalasi dan pengaturan (MySQL, zona waktu Asia/Jakarta, locale id)                                      | Saya menjalankan `php artisan serve` dan memastikan aplikasi berjalan dengan konfigurasi yang benar                                  |
| Pemasangan aset template Mantis di `public/template/assets`             | AI menjelaskan perbedaan `src` dan `dist` serta membantu memperbaiki path                                                    | Saya menyalin berkas sendiri, memeriksa keberadaan `style.css` dan aset lain, dan mengecek tab Network di DevTools tanpa 404         |
| `resources/views/layouts/app.blade.php`, partial `sidebar` dan `topbar` | AI mengonversi markup template (sintaks gulp `@@include`) menjadi Blade, memisahkan partial, dan menyesuaikan menu per peran | Saya membandingkan dengan template asli, menguji tampilan di beberapa lebar layar termasuk 360 px, dan menguji menu untuk tiga peran |
| jQuery, DataTables lokal, `public/js/app.js`                            | AI menulis pengaturan global (token CSRF untuk AJAX, bahasa Indonesia untuk DataTables, helper fetch)                        | Saya menguji tabel (cari, urut, paginasi) dan memastikan permintaan AJAX membawa token CSRF                                          |
| Migration (5 tabel) dan relasi                                          | AI menulis migration berikut foreign key dan indeks                                                                          | Saya membaca tiap migration, menjalankan `php artisan migrate:fresh --seed` berulang, dan memeriksa struktur tabel di phpMyAdmin     |
| Seeder (perangkat daerah, 5 akun uji, 18 permintaan dengan riwayat)     | AI menulis seeder dan data fiktif                                                                                            | Saya memeriksa jumlah dan sebaran status lewat tinker, memastikan riwayat konsisten dengan status, dan mencoba login kelima akun     |
| `AuthController`, `login.blade.php`, route login                        | AI mengubah template login menjadi form Blade dengan CSRF, rate limiter, regenerasi sesi                                     | Saya menguji login dengan username dan email, password salah, field kosong, dan logout                                               |
| Middleware `CekPeran`, `PermintaanPolicy`                               | AI menulis middleware dan policy                                                                                             | Saya menguji akses lintas peran dan lintas perangkat daerah, termasuk mengganti ID di URL, dan memastikan hasilnya 403               |
| `PerpindahanStatus` (aturan status dan riwayat)                         | AI menulis service sesuai tabel 3.2                                                                                          | Saya menguji lompat status, tolak tanpa alasan, peran salah, dan alur penuh lewat tinker                                             |
| Model dan `PermintaanController` (CRUD, lampiran)                       | AI menulis kode controller dan model                                                                                         | Saya menguji tambah, ubah, hapus, unggah file valid dan tidak valid (tipe dan ukuran), serta unduh lampiran                          |
| Prompt untuk Claude Code                                                | AI chat menyusun prompt per tahap                                                                                            | Saya membaca hasil kerja Claude Code, menjalankan ulang pengujian sendiri, dan melakukan commit sendiri                              |
| View permintaan (create, edit, show), aksi AJAX ubah status             | [ISI SAAT SELESAI]                                                                                                           | [ISI SAAT SELESAI]                                                                                                                   |
| Dashboard                                                               | [ISI SAAT SELESAI]                                                                                                           | [ISI SAAT SELESAI]                                                                                                                   |
| Data master pengguna dan perangkat daerah                               | [ISI SAAT SELESAI]                                                                                                           | [ISI SAAT SELESAI]                                                                                                                   |
| REST API (5 endpoint, Sanctum)                                          | [ISI SAAT SELESAI]                                                                                                           | [ISI SAAT SELESAI]                                                                                                                   |
| Aplikasi mobile dan APK                                                 | [ISI SAAT SELESAI]                                                                                                           | [ISI SAAT SELESAI]                                                                                                                   |
| README, ERD, koleksi Postman                                            | [ISI SAAT SELESAI]                                                                                                           | [ISI SAAT SELESAI]                                                                                                                   |

## Yang saya kerjakan sendiri

- Memilih framework, template, dan struktur proyek.
- Mengatur lingkungan lokal (WAMP, database, `.env`) dan memperbaiki masalah path aset.
- Menjalankan, menguji, dan memperbaiki kode hasil bantuan AI.
- Melakukan seluruh commit dan menjaga riwayat Git.
- Menyusun dokumentasi akhir dan memeriksa instalasi dari clone baru.

## Data yang tidak dikirim ke AI

Saya tidak mengirim data pribadi, data pemerintah asli, kata sandi asli, atau isi
berkas `.env` ke layanan AI. Seluruh data uji bersifat fiktif.

Saya menyatakan memahami seluruh kode yang saya serahkan dan
sanggup menjelaskan serta mengubahnya tanpa bantuan AI.

Tanggal: 10 Desember 2026 nama: Muhd Iqbal Hanafi
