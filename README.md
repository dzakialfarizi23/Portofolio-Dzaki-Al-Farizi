# Latihan 4a: Setup Laravel & Konfigurasi Database MySQL

| | |
|---|---|
| **Nama** | Muhamad Dzaki Al Farizi |
| **NPM** | 24312200 |
| **Kelas** | IF 24cx |
| **Mata Kuliah** | Pemrograman Web 2 |
| **Branch** | `Lat-4a_SetupLaravel` |
| **Database** | `portofolio_web` (MySQL) |

Proyek Laravel yang terhubung ke database MySQL. Halaman welcome dimodifikasi dengan kartu identitas yang menampilkan
versi Laravel dan nama database aktif (dibaca langsung dari koneksi, bukan teks statis).

## Screenshot

Halaman welcome + kartu identitas + nama database terhubung:

![Halaman welcome](docs/screenshots/welcome.png)

## Pilihan Versi

| Komponen | Versi | Alasan pemilihan |
|---|---|---|
| **PHP** | 8.2.4 | Versi ini sudah terpasang bersama XAMPP di laptop saya, stabil, dan kompatibel dengan seluruh paket yang dipakai Laravel, sehingga saya tidak perlu memasang ulang. |
| **Laravel** | 11.57.2 | Laravel 11 memakai struktur slim skeleton yang lebih ramping (konfigurasi pusat di bootstrap/app.php) dan mengikuti standar industri saat ini, sementara konsep MVC, Migration, dan Eloquent sama dengan versi 10. |

## Struktur Folder Penting

| Folder / File | Fungsi |
|---|---|
| `app/` | Otak aplikasi: `Models/` (M di MVC) dan `Http/Controllers/` (C di MVC) |
| `bootstrap/` | `app.php` sebagai pusat konfigurasi aplikasi dan middleware pada Laravel 11; `cache/` untuk cache framework |
| `config/` | Berkas konfigurasi aplikasi, mis. `database.php` dan `app.php`, yang membaca nilai dari `.env` |
| `database/` | `migrations/` (skrip pembuatan tabel), `seeders/` (data awal), `factories/` (data dummy) |
| `public/` | Root web server; `index.php` adalah pintu masuk semua request dan tempat aset yang boleh diakses langsung |
| `resources/` | `views/` berisi template Blade (V di MVC), serta CSS/JS mentah |
| `routes/` | `web.php` untuk rute halaman web dan `console.php` untuk perintah Artisan; `api.php` ditambahkan nanti lewat `php artisan install:api` |
| `storage/` | Log aplikasi, cache, sesi, dan file unggahan |
| `vendor/` | Paket pihak ketiga hasil Composer (tidak diunggah ke Git) |
| `.env` | Konfigurasi lingkungan (kredensial database dll.) yang **tidak** diunggah ke GitHub; templatenya adalah `.env.example` |

## Perintah Artisan yang Akan Digunakan

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Menjalankan server pengembangan lokal di `http://127.0.0.1:8000` |
| `php artisan migrate` | Membuat tabel di database berdasarkan file migration |
| `php artisan migrate:status` | Melihat status setiap migration (Ran atau Pending) |
| `php artisan migrate:fresh` | Menghapus semua tabel lalu menjalankan migration dari awal |
| `php artisan make:model NamaModel` | Membuat file Model baru |
| `php artisan make:controller NamaController` | Membuat file Controller baru |
| `php artisan make:migration nama_migration` | Membuat file Migration baru |
| `php artisan make:seeder NamaSeeder` | Membuat file Seeder baru |
| `php artisan db:seed` | Menjalankan seeder untuk mengisi data awal |
| `php artisan route:list` | Menampilkan daftar semua rute yang terdaftar |
| `php artisan config:clear` | Membersihkan cache konfigurasi setelah `.env` diubah |

## Konfigurasi Database

Bagian database pada `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portofolio_web
DB_USERNAME=root
DB_PASSWORD=
```

File `.env` tidak diunggah ke GitHub (sudah ada di `.gitignore`); gunakan `.env.example` sebagai acuan.

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
# buat database portofolio_web di MySQL, lalu:
php artisan migrate
php artisan serve
```

Buka http://127.0.0.1:8000.
