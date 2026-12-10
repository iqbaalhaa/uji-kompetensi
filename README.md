# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Perangkat daerah mengajukan permintaan pengembangan aplikasi, admin memverifikasi dan menyetujui, developer mengerjakan sampai selesai.

Peserta: **Muhd Iqbal Hanafi**

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.2+, Laravel 12 (12.76), Sanctum 4 |
| Database | MySQL |
| Web | HTML5, CSS3, JavaScript, Bootstrap 5 (template Mantis), simple-datatables |
| Mobile | React Native 0.88, Expo SDK 58, TypeScript |

| Folder | Isi |
|---|---|
| `backend/` | Aplikasi web dan REST API (Laravel 12, MySQL, Sanctum, template Mantis) |
| `mobile/` | Aplikasi Android (React Native, Expo, TypeScript) |
| `docs/` | Dokumentasi API, koleksi Postman, pernyataan penggunaan AI |

## Kebutuhan

PHP 8.2+, Composer, MySQL.

## Instalasi

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL kosong bernama `uji_kompetensi`. `.env.example` sudah berisi pengaturan MySQL dan zona waktu Asia/Jakarta; sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `backend/.env` bila berbeda.

Isi tabel dan data uji, lalu jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Aset template sudah disertakan, tidak perlu `npm build`.

## Akun uji

Data fiktif dari seeder (6 perangkat daerah, 5 akun, 18 permintaan). Hanya untuk pengujian.

| Username | Kata sandi | Peran | Perangkat daerah |
|---|---|---|---|
| `admin` | `Admin#2026` | admin | Diskominfo |
| `dev1` | `Dev#2026` | developer | Diskominfo |
| `dev2` | `Dev#2026` | developer | Diskominfo |
| `operator.dinas` | `Operator#2026` | operator | Dinas Contoh A |
| `operator.kecamatan` | `Operator#2026` | operator | Kecamatan Contoh B |

## Fitur dan hak akses

| Fitur | Admin | Developer | Operator |
|---|---|---|---|
| Dashboard | semua data, plus rekap perangkat daerah dan prioritas | tugasnya | perangkat daerahnya |
| Lihat permintaan | semua | yang ditugaskan | milik perangkat daerahnya |
| Ajukan permintaan | - | - | ya |
| Ubah dan hapus permintaan | - | - | miliknya, selama berstatus diajukan |
| Ubah status | verifikasi, tolak, setujui | kerjakan, selesaikan, catat progres | - |
| Data pengguna dan perangkat daerah | ya | - | - |

## Alur status

```mermaid
stateDiagram-v2
    [*] --> diajukan : operator
    diajukan --> diverifikasi : admin
    diajukan --> ditolak : admin (alasan wajib)
    diverifikasi --> disetujui : admin (prioritas dan developer)
    disetujui --> dikerjakan : developer
    dikerjakan --> selesai : developer (catatan wajib)
```

Setiap perubahan tercatat di riwayat status, yang tidak dapat diubah atau dihapus lewat aplikasi.

## ERD

Juga tersedia di [docs/erd.md](docs/erd.md). Tangkapan layar ada di [docs/screenshots/](docs/screenshots/).

```mermaid
erDiagram
    perangkat_daerah |o--o{ users : memiliki
    perangkat_daerah ||--o{ permintaan : mengajukan
    users ||--o{ permintaan : "pemohon"
    users |o--o{ permintaan : "developer"
    permintaan ||--o{ riwayat_status : memiliki
    users ||--o{ riwayat_status : melakukan
    permintaan ||--o{ lampiran : memiliki

    perangkat_daerah {
        bigint id PK
        string nama
        string kode UK
        enum jenis
    }
    users {
        bigint id PK
        string nama
        string username UK
        string email UK
        string password
        enum peran
        bigint perangkat_daerah_id FK
    }
    permintaan {
        bigint id PK
        string nomor UK
        string judul
        enum jenis
        text deskripsi
        date target_tanggal
        enum prioritas
        enum status
        text alasan_penolakan
        bigint perangkat_daerah_id FK
        bigint pemohon_id FK
        bigint developer_id FK
    }
    riwayat_status {
        bigint id PK
        bigint permintaan_id FK
        string status_dari
        string status_ke
        bigint user_id FK
        text catatan
        timestamp waktu
    }
    lampiran {
        bigint id PK
        bigint permintaan_id FK
        string nama_file
        string path
        int ukuran
        string tipe
    }
```

## REST API

Autentikasi token Sanctum (Bearer), berlaku 7 hari.

| Metode | Path | Auth | Keterangan |
|---|---|---|---|
| POST | `/api/login` | tidak | Mengembalikan token |
| POST | `/api/logout` | ya | Mencabut token aktif |
| GET | `/api/me` | ya | Profil pengguna |
| GET | `/api/permintaan` | ya | Query opsional `status`, `page`, `per_page` |
| GET | `/api/permintaan/{id}` | ya | Detail dengan riwayat |
| POST | `/api/permintaan` | ya | Ajukan (operator), tambahan |
| POST | `/api/permintaan/{id}/status` | ya | Ubah status (admin/developer), tambahan |

- Rincian dan contoh curl: [docs/api.md](docs/api.md)
- Koleksi Postman: [docs/postman_collection.json](docs/postman_collection.json)

## Aplikasi mobile

Petunjuk ada di [mobile/README.md](mobile/README.md). Jalankan backend dengan `php artisan serve --host=0.0.0.0 --port=8000` agar bisa dijangkau ponsel.

**Mengubah alamat server (`BASE_URL`) tanpa build ulang:** buka **Pengaturan server** di layar masuk (atau **Menu > Pengaturan**), isi alamat, tekan **Uji koneksi**, lalu **Simpan**. Emulator: `http://10.0.2.2:8000/api`. Ponsel asli: `http://IP-laptop:8000/api` pada jaringan yang sama.

Di Windows, build APK lokal dari folder yang dalam dapat gagal karena batas path 260 karakter; gunakan folder berpath pendek.

## Log kejujuran

**Berjalan** (diuji dengan skrip otomatis dan Edge headless di server lokal):

- Login sesi, pembatasan hak akses per peran dan per perangkat daerah, penolakan manipulasi ID.
- Ajukan, ubah, hapus permintaan, unggah lampiran, perpindahan status beserta riwayatnya.
- Daftar permintaan dengan cari, urut, paginasi, dan filter status (fetch tanpa muat ulang).
- Dashboard, data pengguna, dan data perangkat daerah; tampilan 360 px.
- Lima endpoint wajib dan dua endpoint tambahan.
- Instalasi dari clone bersih (Windows) dan alur penuh pengajuan operator sampai diselesaikan developer.

**Belum atau gagal:**

- APK belum berhasil dibangun di laptop (unduhan terputus, batas path Windows, RAM 8 GB tidak cukup).
- Aplikasi mobile belum dijalankan di emulator atau ponsel; hanya lapisan layanan API yang diuji.
- Instalasi di lingkungan penilai (Linux/Docker) belum diuji.

## Penggunaan AI

Lihat [docs/pernyataan-ai.md](docs/pernyataan-ai.md).
