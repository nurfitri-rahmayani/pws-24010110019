# REST API Wilayah (Province, City, District)

- **Nama**: Nur Fitri Rahmayani
- **NIM**: 24010110019

## Perhitungan Nomor Provinsi
- Rumus: `(2 digit terakhir NIM mod 38) + 1`
- Perhitungan: `(19 mod 38) + 1 = 20` → **Kalimantan Barat (Kode Kemendagri: 61)**

## Daftar Endpoint

### City
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/cities` | Daftar kota, paginasi 10 per halaman, urut `code` |
| GET | `/api/provinces/{province}/cities` | Daftar kota dalam satu provinsi |
| GET | `/api/cities/{city}` | Detail kota beserta data `province` |
| POST | `/api/cities` | Tambah kota |
| PUT / PATCH | `/api/cities/{city}` | Ubah kota (`PUT` wajib lengkap, `PATCH` sebagian) |
| DELETE | `/api/cities/{city}` | Soft delete kota (`409` jika masih punya kecamatan) |

### District
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/api/districts` | Daftar kecamatan, paginasi 10 per halaman, urut `code` |
| GET | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota |
| GET | `/api/districts/{district}` | Detail kecamatan beserta data `city` |
| POST | `/api/districts` | Tambah kecamatan |
| PUT / PATCH | `/api/districts/{district}` | Ubah kecamatan (`PUT` wajib lengkap, `PATCH` sebagian) |
| DELETE | `/api/districts/{district}` | Soft delete kecamatan |