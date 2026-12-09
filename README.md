# UTS Pemrograman Web: Biodata Tim

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3.3-7952B3?logo=bootstrap&logoColor=white)

Aplikasi web berbasis Laravel untuk mengelola biodata anggota tim pada proyek UTS Pemrograman Web. Pengguna dapat melihat daftar anggota tim, menambah data baru, mengubah informasi maupun foto profil, serta menghapus biodata.

## Fitur

- Menampilkan daftar biodata anggota tim dalam tampilan kartu responsif (1 kolom di layar kecil, 3 kolom di layar desktop)
- Menambah, mengubah, dan menghapus data anggota tim (`nama`, `nim`, `peran`, `deskripsi`, dan `foto`)
- Unggah foto profil berformat `JPG`, `JPEG`, `PNG`, atau `WEBP` dengan batas ukuran maksimal 2 MB
- Foto lama pada storage otomatis dihapus ketika foto diperbarui atau data biodata dihapus
- Validasi input di server beserta pesan kesalahan per kolom dan penyimpanan nilai lama (`old`) saat validasi gagal
- Notifikasi status berhasil yang dapat ditutup pada halaman utama

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.3+, Laravel Framework 13 |
| Database | SQLite (default) atau MySQL / MariaDB |
| Frontend | Blade Template, Bootstrap 5.3.3 (CDN) |

## Menjalankan Project

### Prasyarat

- PHP `^8.3`
- Composer
- SQLite (bawaan PHP) atau MySQL / MariaDB

### Langkah Instalasi

1. Clone repository ini:

   ```bash
   git clone https://github.com/azkiyailhusna/uts_pemrograman_web_service.git
   cd uts_pemrograman_web_service
   ```

2. Install dependensi PHP:

   ```bash
   composer install
   ```

3. Salin file konfigurasi `.env` dan buat application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Siapkan database:
   - Jika menggunakan **SQLite** (konfigurasi default di `.env.example`):

     ```bash
     touch database/database.sqlite
     ```

   - Jika menggunakan **MySQL / MariaDB**, sesuaikan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada file `.env`.

5. Jalankan migrasi dan seeder data awal tim:

   ```bash
   php artisan migrate --seed
   ```

6. Buat symbolic link agar foto yang diunggah ke `storage/app/public` dapat diakses publik:

   ```bash
   php artisan storage:link
   ```

7. Jalankan server pengembangan lokal:

   ```bash
   php artisan serve
   ```

8. Buka <http://localhost:8000> di browser.

## Struktur Folder Utama

```text
.
├── app/
│   ├── Http/Controllers/
│   │   └── BiodataController.php   # Logika CRUD dan manajemen unggah foto
│   └── Models/
│       └── Biodata.php             # Model Eloquent untuk tabel biodatas
├── database/
│   ├── migrations/
│   │   └── 2026_11_25_075353_create_biodatas_table.php
│   └── seeders/
│       └── DatabaseSeeder.php      # Data awal anggota tim
├── public/
│   └── images/                     # Foto profil bawaan seeder
├── resources/views/
│   ├── components/
│   │   └── layout.blade.php        # Kerangka halaman (navbar, alert, footer)
│   └── biodatas/
│       ├── create.blade.php        # Form tambah biodata
│       ├── edit.blade.php          # Form edit biodata
│       └── index.blade.php         # Halaman utama daftar biodata
└── routes/
    └── web.php                     # Definisi route aplikasi
```

## Struktur Tabel `biodatas`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | BIGINT UNSIGNED | Primary key (auto increment) |
| `nama` | VARCHAR(255) | Nama lengkap anggota tim |
| `nim` | VARCHAR(255) | Nomor Induk Mahasiswa |
| `peran` | VARCHAR(255) | Peran dalam tim (`master` / `pegawai`) |
| `deskripsi` | TEXT | Deskripsi tugas anggota |
| `foto` | VARCHAR(255) (nullable) | Path foto profil (`images/...` atau `foto-biodata/...`) |
| `created_at` | TIMESTAMP | Waktu data dibuat |
| `updated_at` | TIMESTAMP | Waktu data diperbarui |

## Daftar Route

| Method | URI | Nama Route | Fungsi |
|---|---|---|---|
| `GET` | `/` | `home` | Menampilkan halaman utama daftar biodata |
| `GET` | `/biodatas` | `biodatas.index` | Menampilkan daftar biodata |
| `GET` | `/biodatas/create` | `biodatas.create` | Menampilkan form tambah biodata |
| `POST` | `/biodatas` | `biodatas.store` | Menyimpan biodata baru |
| `GET` | `/biodatas/{biodata}/edit` | `biodatas.edit` | Menampilkan form ubah biodata |
| `PUT` / `PATCH` | `/biodatas/{biodata}` | `biodatas.update` | Memperbarui data biodata |
| `DELETE` | `/biodatas/{biodata}` | `biodatas.destroy` | Menghapus data biodata |

## Tim

| Nama | NIM | Peran | Tugas |
|---|---|---|---|
| Idayatul Azkiyailhusna | 24010110183 | Master | Front-end |
| Ahmad Rasidi | 24010110166 | Pegawai | Back-end |
