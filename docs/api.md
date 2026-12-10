# REST API

Base URL: `http://127.0.0.1:8000`. Autentikasi memakai token Sanctum (`Authorization: Bearer <token>`), berlaku 7 hari.
Koleksi Postman: [postman_collection.json](postman_collection.json).

## Endpoint

| Metode | Path | Auth | Hak akses | Keterangan |
|---|---|---|---|---|
| POST | `/api/login` | tidak | semua | Maks. 5 percobaan gagal per menit per login + IP |
| POST | `/api/logout` | ya | semua | Mencabut token yang sedang dipakai |
| GET | `/api/me` | ya | semua | Data pengguna yang login |
| GET | `/api/permintaan` | ya | admin: semua; developer: tugasnya; operator: perangkat daerahnya | Query: `status`, `page`, `per_page` (1-100, default 10) |
| GET | `/api/permintaan/{id}` | ya | sama seperti daftar | Detail, lampiran, dan riwayat |
| POST | `/api/permintaan` | ya | operator | `judul`, `jenis`, `deskripsi`, `target_tanggal` (opsional), `lampiran` (opsional, multipart, PDF/JPG/PNG maks. 2 MB) |
| POST | `/api/permintaan/{id}/status` | ya | admin / developer yang ditugaskan | `status` dan isian sesuai tujuan |

Nilai `status`: `diajukan`, `diverifikasi`, `ditolak`, `disetujui`, `dikerjakan`, `selesai`.
Nilai `jenis`: `aplikasi_baru`, `pengembangan_fitur`, `perbaikan_bug`.

## Contoh curl

Contoh memakai sintaks bash.

```bash
# Login (field "login" menerima username atau email)
curl -X POST http://127.0.0.1:8000/api/login -H "Accept: application/json" \
  -d "login=operator.dinas" --data-urlencode "password=<kata-sandi>"

TOKEN="<token dari respons login>"

# Profil
curl http://127.0.0.1:8000/api/me -H "Authorization: Bearer $TOKEN"

# Daftar
curl "http://127.0.0.1:8000/api/permintaan?status=selesai&page=1&per_page=5" -H "Authorization: Bearer $TOKEN"

# Detail
curl http://127.0.0.1:8000/api/permintaan/1 -H "Authorization: Bearer $TOKEN"

# Ajukan (operator)
curl -X POST http://127.0.0.1:8000/api/permintaan -H "Authorization: Bearer $TOKEN" \
  -d "judul=Aplikasi Buku Tamu" -d "jenis=aplikasi_baru" -d "deskripsi=Pencatatan tamu kantor."

# Ubah status (token admin)
curl -X POST http://127.0.0.1:8000/api/permintaan/1/status -H "Authorization: Bearer $TOKEN" \
  -d "status=diverifikasi"

# Logout
curl -X POST http://127.0.0.1:8000/api/logout -H "Authorization: Bearer $TOKEN"
```

Isian tambahan ubah status: `ditolak` wajib `alasan_penolakan`; `disetujui` wajib `prioritas` (`rendah`, `sedang`, `tinggi`) dan `developer_id`; `selesai` wajib `catatan`.

## Format respons

```json
{ "success": true, "message": "...", "data": {}, "meta": { "page": 1, "per_page": 10, "total": 18 } }
```

`meta` hanya ada pada daftar.

```json
{ "success": false, "message": "...", "errors": { "login": ["Username atau email wajib diisi."] } }
```

`errors` hanya ada pada 422. Waktu memakai ISO 8601 dengan offset `+07:00`.

## Kode HTTP

| Kode | Arti |
|---|---|
| 200 | Berhasil |
| 201 | Permintaan dibuat |
| 401 | Token tidak ada, tidak valid, atau kedaluwarsa; atau login salah |
| 403 | Tidak berhak mengakses data atau melakukan tindakan |
| 404 | Data atau alamat tidak ditemukan |
| 405 | Metode HTTP tidak didukung |
| 422 | Validasi gagal atau perpindahan status tidak sah |
| 429 | Terlalu banyak percobaan |
| 500 | Kesalahan server (tanpa detail internal) |
