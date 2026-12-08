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