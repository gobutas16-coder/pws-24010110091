# PWS Tugas 1 & 2: REST API Wilayah (City dan District)

- Nama: Danu Aditya Atmaka
- NIM: 24010110091
- Kelas: B1 ILKOM

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM = 91
91 mod 38 = 15
Nomor provinsi = 15 + 1 = 16 → **Banten** (kode 36)

## Endpoint City

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/cities | Daftar kota (paginasi 10, urut code) |
| GET | /api/provinces/{province}/cities | Daftar kota di satu provinsi |
| GET | /api/cities/{city} | Detail kota beserta province |
| POST | /api/cities | Tambah kota |
| PUT/PATCH | /api/cities/{city} | Ubah kota |
| DELETE | /api/cities/{city} | Hapus kota (409 jika masih punya kecamatan) |

## Endpoint District

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/districts | Daftar kecamatan (paginasi 10, urut code) |
| GET | /api/cities/{city}/districts | Daftar kecamatan di satu kota |
| GET | /api/districts/{district} | Detail kecamatan beserta city |
| POST | /api/districts | Tambah kecamatan |
| PUT/PATCH | /api/districts/{district} | Ubah kecamatan |
| DELETE | /api/districts/{district} | Hapus kecamatan |

## Cara Menjalankan

composer install
cp .env.example .env
php artisan key:generate
(atur DB di .env, database: webservice-laravel)
php artisan migrate:fresh --seed
php artisan serve