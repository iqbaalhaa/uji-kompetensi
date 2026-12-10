# ERD

Diturunkan dari migration di `backend/database/migrations/`. Seluruh relasi memakai foreign key.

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

Tabel `personal_access_tokens` (Sanctum), `sessions`, `cache`, dan `jobs` adalah bawaan framework.
