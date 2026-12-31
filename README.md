# Tugas 1 & 2 Pemrograman Web Service

Nama : Muhammad Aji Haekal Ukasah
NIM  : 24010110077

## Perhitungan nomor provinsi
Dua digit terakhir NIM = 77
77 mod 38 = 1, nomor provinsi = 1 + 1 = 2 (Sumatera Utara)

## Endpoint City
| Method | URL | Keterangan |
|---|---|---|
| GET | /api/cities | Daftar kabupaten atau kota | bisa
| GET | /api/provinces/3/cities | Daftar kota di satu provinsi (Sumatera Utara) |
| GET | /api/cities/1 | Detail kota 1 beserta province |
| POST | /api/cities | Tambah kota |
| PUT/PATCH | /api/cities/1 | Ubah kota |
| DELETE | /api/cities/{city} | Hapus kota (409 jika punya kecamatan) |

## Endpoint District
| Method | URL | Keterangan |
|---|---|---|
| GET | /api/districts | Daftar kecamatan |
| GET | /api/cities/1/districts | Daftar kecamatan di satu kota |
| GET | /api/districts/1 | Detail kecamatan beserta city |
| POST | /api/districts | Tambah kecamatan |
| PUT/PATCH | /api/districts/1 | Ubah kecamatan |
| DELETE | /api/districts/1 | Hapus kecamatan |








## Tugas 3: JWT dan Hak Akses

### Tabel hak akses
| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST/PUT/PATCH/DELETE /api/provinces | 401 | 403 | 403 | boleh |
| POST/PUT/PATCH/DELETE /api/cities dan /api/districts | 401 | 403 | boleh | boleh |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | boleh |

### Contoh restore berhasil (200)
POST /api/cities/6/restore (token admin)
{ "data": { "id": 6, "province_id": 1, "code": "99.99", "name": "Kota Uji", ... } }

### Contoh restore ditolak (409)
POST /api/cities/7/restore (token admin, provinsi masih terhapus)
{ "message": "Province is deleted." }







## Tugas 4 – Audit Log, Dokumentasi, dan Test

### Contoh baris audit log (city.updated)

```json
{"message":"city.created","context":{"user_id":null,"id":1,"changes":{"province_id":{"old":null,"new":1},"code":{"old":null,"new":"1201"},"name":{"old":null,"new":"Kabupaten Tapanuli Tengah"}}},"level":200,"level_name":"INFO","channel":"testing","datetime":"2026-12-31T06:24:04.056223+00:00","extra":{}}

```
### Hasil php artisan test
![test hijau](docs/test-hijau.png)