# Pernyataan Penggunaan AI

Nama peserta: Muhd Iqbal Hanafi
Alat AI yang dipakai: Claude Code (Anthropic) dan AI chat untuk menyusun prompt

Perkiraan proporsi bantuan AI: sekitar 80% dari kode dan dokumen dalam proyek ini
dihasilkan atau dirancang dengan bantuan AI. Sekitar 20% saya kerjakan sendiri,
yaitu penyesuaian konfigurasi lingkungan, pemasangan aset template, pengujian
manual per peran, perbaikan kesalahan, dan keputusan arsitektur.
Angka ini adalah perkiraan jujur saya, bukan hasil pengukuran.

## Alasan penggunaan AI

Waktu saya untuk mengerjakan seluruh kode secara manual sangat terbatas, karena:

1. Saya sedang berada di luar kota, yaitu di Kabupaten Empat Lawang, bersama tim
   Depati Digital untuk mengerjakan proyek dengan Dinas Kominfo Empat Lawang.
2. Pada 10 Desember 2026, setelah sesi Pelatihan Talenta Digital ASN di Empat Lawang
   pukul 17.00, saya langsung berangkat ke Palembang.

## Keterbatasan: APK belum dibangun dan belum diuji

Saya belum menguji APK sendiri karena APK belum berhasil dibangun. RAM laptop saya
(8 GB) tidak cukup untuk proses build, dan proses terakhir dihentikan karena memori
hampir habis. Percobaan sebelumnya juga terhambat koneksi yang terputus saat
mengunduh Android NDK dan batas panjang path di Windows. Aplikasi mobile juga belum
dijalankan di emulator atau ponsel.

## Ringkasan cara kerja

- Saya menentukan pilihan teknologi: Laravel 12, MySQL, Sanctum, template Mantis
  (Bootstrap 5), React Native (Expo, TypeScript), dan struktur folder repositori.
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
| Tabel dan `public/js/app.js`                                            | AI menulis helper fetch bertoken CSRF, serta tabel permintaan dan data master (fetch dan simple-datatables, tanpa jQuery) | Diuji AI: cari, urut, paginasi, dan filter di Edge headless. Verifikasi manual saya: belum dilakukan karena keterbatasan waktu.                                                  |
| Migration (5 tabel) dan relasi                                          | AI menulis migration berikut foreign key dan indeks                                                                          | Saya membaca tiap migration, menjalankan `php artisan migrate:fresh --seed` berulang, dan memeriksa struktur tabel di phpMyAdmin     |
| Seeder (perangkat daerah, 5 akun uji, 18 permintaan dengan riwayat)     | AI menulis seeder dan data fiktif                                                                                            | Saya memeriksa jumlah dan sebaran status lewat tinker, memastikan riwayat konsisten dengan status, dan mencoba login kelima akun     |
| `AuthController`, `login.blade.php`, route login                        | AI mengubah template login menjadi form Blade dengan CSRF, rate limiter, regenerasi sesi                                     | Saya menguji login dengan username dan email, password salah, field kosong, dan logout                                               |
| Middleware `CekPeran`, `PermintaanPolicy`                               | AI menulis middleware dan policy                                                                                             | Saya menguji akses lintas peran dan lintas perangkat daerah, termasuk mengganti ID di URL, dan memastikan hasilnya 403               |
| `PerpindahanStatus` (aturan status dan riwayat)                         | AI menulis service sesuai tabel 3.2                                                                                          | Saya menguji lompat status, tolak tanpa alasan, peran salah, dan alur penuh lewat tinker                                             |
| Model dan `PermintaanController` (CRUD, lampiran)                       | AI menulis kode controller dan model                                                                                         | Saya menguji tambah, ubah, hapus, unggah file valid dan tidak valid (tipe dan ukuran), serta unduh lampiran                          |
| Prompt untuk Claude Code                                                | AI chat menyusun prompt per tahap                                                                                            | Saya membaca hasil kerja Claude Code, menjalankan ulang pengujian sendiri, dan melakukan commit (kecuali commit terakhir)                              |
| View permintaan (create, edit, show), aksi AJAX ubah status             | AI menulis view Blade dan skrip AJAX                                                                                         | Diuji AI lewat HTTP: detail, tambah, ubah, dan penolakan 403. Verifikasi manual saya: belum dilakukan karena keterbatasan waktu.                                      |
| Dashboard                                                               | AI menulis controller dan view                                                                                               | Diuji AI: angka per peran cocok dengan data seeder, tampilan 360 px, console bersih. Verifikasi manual saya: belum dilakukan karena keterbatasan waktu.               |
| Data master pengguna dan perangkat daerah                               | AI menulis controller, validasi, route, dan view                                                                             | Diuji AI: CRUD, hak akses 403, penolakan hapus data terpakai, tampilan 360 px. Verifikasi manual saya: belum dilakukan karena keterbatasan waktu.                     |
| REST API (5 endpoint wajib dan 2 tambahan, Sanctum)                     | AI menulis route, controller, format respons, dan penanganan galat                                                           | Diuji AI dengan skrip HTTP: autentikasi, hak akses, paginasi, format JSON, galat. Verifikasi manual saya: belum dilakukan karena keterbatasan waktu.                  |
| Aplikasi mobile (APK belum berhasil dibangun)                           | AI menulis kode aplikasi dan konfigurasi build                                                                               | Diuji AI: pemeriksaan tipe, expo-doctor, dan lapisan layanan ke API; belum dijalankan di perangkat. Verifikasi manual saya: belum dilakukan karena keterbatasan waktu. |
| `docs/api.md`, koleksi Postman, `mobile/README.md`                      | AI menulis dokumen, README utama, ERD, contoh respons, dan membuat tangkapan layar web                                                    | Contoh respons diambil AI dari server lokal. Verifikasi manual saya: belum dilakukan karena keterbatasan waktu.                                                       |

## Yang saya kerjakan sendiri

- Memilih framework, template, dan struktur proyek.
- Mengatur lingkungan lokal (WAMP, database, `.env`) dan memperbaiki masalah path aset.
- Menjalankan, menguji, dan memperbaiki kode hasil bantuan AI.
- Menjaga riwayat Git. Commit terakhir (perapian tabel, dokumentasi, dan tangkapan layar)
  dibuat dan di-push oleh Claude Code atas permintaan saya.

## Data yang tidak dikirim ke AI

Saya tidak mengirim data pribadi, data pemerintah asli, atau kata sandi asli ke layanan
AI. Claude Code berjalan di laptop saya dan sempat membaca beberapa baris pengaturan
non-rahasia di `.env` (lingkungan, zona waktu, jenis dan nama database), tanpa kata sandi
atau kunci aplikasi. Seluruh data uji bersifat fiktif.

Saya menyatakan memahami seluruh kode yang saya serahkan dan
sanggup menjelaskan serta mengubahnya tanpa bantuan AI.

Tanggal: 10 Desember 2026 nama: Muhd Iqbal Hanafi
