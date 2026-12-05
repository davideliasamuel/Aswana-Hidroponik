# Modul Anggota 2 — Meja Tanam & Budidaya

Modul ini menangani dua tabel utama:

- `planting_tables` — master meja tanam (kode meja, kapasitas lubang, keterangan).
- `table_plantings` — siklus tanam per meja (nama tanaman, jumlah tanam, tanggal tanam, estimasi panen, status).

## Fitur

### Web (Blade)

| Fitur | Route | View |
|---|---|---|
| Daftar meja + sisa lubang | `GET /tables` | `resources/views/tables/index.blade.php` |
| Tambah meja | `GET /tables/create`, `POST /tables` | `resources/views/tables/create.blade.php` |
| Edit kode/kapasitas meja | `GET /tables/{id}/edit`, `PUT /tables/{id}` | `resources/views/tables/edit.blade.php` |
| Hapus meja | `DELETE /tables/{id}` | — |
| Catat tanam & panen | `GET /plantings`, `POST /plantings`, `POST /plantings/{id}/harvest` | `resources/views/plantings/index.blade.php` |

### REST API (GET Only, Bearer Token Sanctum)

| Endpoint | Keterangan |
|---|---|
| `GET /api/planting-tables` | Semua meja + `total_ditanam` & `sisa_lubang` |
| `GET /api/planting-tables/{id}` | Detail meja + daftar siklus tanam |
| `GET /api/table-plantings` | Semua catatan tanam |

## Aturan validasi

1. **Kapasitas lubang** — total `jumlah_tanam` berstatus `aktif` pada satu meja tidak boleh melebihi `kapasitas_lubang`.
2. **Edit kapasitas** — kapasitas baru tidak boleh lebih kecil dari jumlah tanaman aktif.
3. **Hapus meja** — ditolak jika masih ada tanaman aktif; panen atau hapus catatan tanam terlebih dahulu.
4. **Siklus tanam** — status awal `aktif`; tombol **Catat Panen** mengubah status menjadi `panen` dan mengisi `tanggal_panen`.
5. **Validasi tanggal** — `tanggal_panen` tidak boleh sebelum `tanggal_tanam`.

## Akun demo

Jalankan `php artisan migrate --seed`, lalu login:

- Owner: `Owner Aswana` / `password`
- Pekerja: `Pekerja Kebun` / `password`

## Menjalankan

```bash
composer install
copy .env.example .env
php artisan key:generate
# pastikan database aswana_hidroponik sudah dibuat di MySQL
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Pengujian

```bash
php artisan test --filter=PlantingModuleTest
```

Test mencakup CRUD meja, pencatatan tanam & panen, validasi kapasitas, larangan hapus meja aktif, dan API `sisa_lubang`.
