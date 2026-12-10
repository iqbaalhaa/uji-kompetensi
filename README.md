# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Perangkat daerah mengajukan permintaan pengembangan aplikasi, admin memverifikasi dan menyetujui, developer mengerjakan sampai selesai.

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

Buat database MySQL kosong (misalnya `uji_kompetensi`), lalu sesuaikan `backend/.env`:

```dotenv
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uji_kompetensi
DB_USERNAME=root
DB_PASSWORD=
```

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

Autentikasi token Sanctum, berlaku 7 hari. Endpoint: `login`, `logout`, `me`, daftar dan detail permintaan, ajukan permintaan, dan ubah status.

- Rincian dan contoh curl: [docs/api.md](docs/api.md)
- Koleksi Postman: [docs/postman_collection.json](docs/postman_collection.json)

## Aplikasi mobile

Petunjuk ada di [mobile/README.md](mobile/README.md). Jalankan backend dengan `php artisan serve --host=0.0.0.0 --port=8000` agar bisa dijangkau ponsel.

**Status:** kode sudah ada, tetapi **APK belum berhasil dibangun** dan aplikasi belum dijalankan di emulator atau ponsel. Di Windows, build lokal dari folder yang dalam dapat gagal karena batas path 260 karakter; gunakan folder berpath pendek.

## Penggunaan AI

Lihat [docs/pernyataan-ai.md](docs/pernyataan-ai.md).
