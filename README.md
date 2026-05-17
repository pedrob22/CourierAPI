# Courier API Laravel 8

Project ini dibuat dengan Laravel 8 agar tetap kompatibel dengan PHP 7.4 dan cocok untuk environment XAMPP.

## Fitur

- CRUD API untuk master data courier/kurir
- Pagination pada endpoint index
- Sorting default berdasarkan nama courier
- Sorting override berdasarkan tanggal didaftarkan
- Pencarian multi-keyword seperti `budi agung` yang tetap bisa match `Budiono Hadi Agung`
- Filter multi-level seperti `?level=2,3`
- Feature test untuk index, show, store, update, dan destroy

## Struktur Data Courier

Tabel `couriers` memiliki kolom:

- `id`
- `code` unik
- `name`
- `level` dengan rentang 1-5
- `phone`
- `email` nullable dan unik
- `vehicle_type` nullable
- `plate_number` nullable
- `address` nullable
- `registered_at`
- `is_active`
- `notes` nullable
- `created_at`
- `updated_at`

## Setup

1. Pastikan Apache dan MySQL di XAMPP sudah menyala.
2. Buat database utama:

```sql
CREATE DATABASE courier_api;
```

3. Salin environment bila diperlukan:

```bash
copy .env.example .env
php artisan key:generate
```

4. Jalankan migrasi:

```bash
php artisan migrate
```

5. Jalankan server:

```bash
php artisan serve
```

## Testing

Project ini diset memakai MySQL XAMPP terpisah untuk testing:

- database test: `courier_api_test`
- user: `root`
- password: kosong

Pastikan MySQL XAMPP aktif sebelum menjalankan test.

Jalankan test dengan:

```bash
php artisan test
```

## Endpoint API

Base URL: `/api/couriers`

### Index

Contoh:

```http
GET /api/couriers
GET /api/couriers?per_page=10
GET /api/couriers?sort=registered_at
GET /api/couriers?search=budi+agung
GET /api/couriers?level=2,3
```

Query parameter:

- `per_page` default `15`
- `sort` nilai yang didukung: `name`, `registered_at`
- `search` untuk pencarian multi-keyword
- `level` untuk filter level multi-value, dipisah koma

### Show

```http
GET /api/couriers/{id}
```

### Store

```http
POST /api/couriers
Content-Type: application/json
```

Contoh payload:

```json
{
  "code": "CR001",
  "name": "Budi Agung",
  "level": 3,
  "phone": "08123456789",
  "email": "budi@example.com",
  "vehicle_type": "Motorcycle",
  "plate_number": "B 1234 XYZ",
  "address": "Jakarta",
  "registered_at": "2024-05-20",
  "is_active": true,
  "notes": "Kurir area barat"
}
```

### Update

```http
PUT /api/couriers/{id}
Content-Type: application/json
```

Gunakan payload yang sama seperti endpoint store.

### Destroy

```http
DELETE /api/couriers/{id}
```

## Catatan Github

Saya bisa menyiapkan repository lokal dan commit. Untuk langkah upload ke repository public Github, dibutuhkan akses akun Github yang aktif di mesin ini atau kredensial dari user.
