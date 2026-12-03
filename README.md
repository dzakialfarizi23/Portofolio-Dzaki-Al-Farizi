# Latihan 4b: Desain Database, Migration, Eloquent Model & Seeder

| | |
|---|---|
| **Nama** | Muhamad Dzaki Al Farizi |
| **NPM** | 24312200 |
| **Kelas** | IF 24cx |
| **Mata Kuliah** | Pemrograman Web 2 |
| **Branch** | `Lat-4b_DatabaseModel` |
| **Lingkungan** | PHP 8.2.4, Laravel 11.57.2, MySQL (database `portofolio_web`) |

Proyek ini merancang skema database portofolio (7 tabel), membuat model Eloquent berelasi many-to-many, dan mengisi
data portofolio otomatis lewat seeder.

## ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    PROJECTS ||--o{ PROJECT_SKILL : "memiliki"
    SKILLS ||--o{ PROJECT_SKILL : "dipakai di"

    PROFILES {
        bigint id PK
        string full_name
        string headline
        text bio
        string photo_url
        string cv_url
        string email
        string phone
        string location
        string github_url
        string linkedin_url
        string instagram_url
    }
    SKILLS {
        bigint id PK
        string name
        enum category "Frontend, Backend, Database, Tools"
        enum level "Beginner, Intermediate, Advanced"
        string icon
    }
    PROJECTS {
        bigint id PK
        string title
        string slug UK
        string summary
        text description
        string thumbnail_url
        string demo_url
        string github_url
        boolean is_featured
    }
    PROJECT_SKILL {
        bigint id PK
        bigint project_id FK
        bigint skill_id FK
    }
    EXPERIENCES {
        bigint id PK
        string title
        string organization
        enum type "Pendidikan, Organisasi, Magang, Kerja"
        date start_date
        date end_date
        boolean is_current
        text description
    }
    CERTIFICATES {
        bigint id PK
        string title
        string issuer
        date issued_date
        string credential_url
        text description
    }
    MESSAGES {
        bigint id PK
        string sender_name
        string sender_email
        string subject
        text body
        boolean is_read
    }
```

## Ringkasan Tabel

| Tabel | Fungsi | Catatan |
|---|---|---|
| `profiles` | Biodata dan tautan sosial media pemilik portofolio | 1 baris |
| `skills` | Daftar keahlian | `category` dan `level` bertipe enum |
| `projects` | Karya / proyek | `slug` bersifat unik |
| `project_skill` | Tabel pivot proyek dan skill (many-to-many) | FK `project_id` dan `skill_id` dengan `ON DELETE CASCADE`, serta indeks unik gabungan |
| `experiences` | Timeline pendidikan dan organisasi | `end_date` boleh kosong jika masih aktif |
| `certificates` | Sertifikat dan penghargaan | |
| `messages` | Pesan dari formulir kontak | `is_read` default `false` |

## Relasi Eloquent

| Model | Method | Jenis relasi |
|---|---|---|
| `Project` | `skills()` | `belongsToMany(Skill::class, 'project_skill')`: 1 proyek memakai banyak skill |
| `Skill` | `projects()` | `belongsToMany(Project::class, 'project_skill')`: 1 skill dipakai banyak proyek |

Tabel pivot bernama `project_skill` (gabungan nama kedua model secara alfabetis dalam bentuk tunggal), dibuat **setelah**
tabel induk `projects` dan `skills` agar foreign key tidak error.

## Proteksi Mass Assignment

- `Profile`, `Skill`, `Project`, `Experience`, `Certificate` memakai `$guarded = ['id']` (tabel master yang diisi lewat seeder).
- `Message` memakai **`$fillable`** (`sender_name`, `sender_email`, `subject`, `body`) karena menerima input langsung dari
  pengunjung. Kolom `is_read` tidak bisa disisipkan dari luar.

## Screenshot

**Database di phpMyAdmin** (struktur tabel dan isi data):

![Database](docs/screenshots/database.png)

**Pengujian relasi di Artisan Tinker** (Project ke Skills dan Skill ke Projects):

![Tinker](docs/screenshots/tinker.png)

## Hasil Audit Data

Perintah `php artisan migrate:fresh --seed` menghasilkan:

| Tabel | Jumlah | Syarat |
|---|---|---|
| profiles | 1 | 1 atau lebih |
| skills | 12 | 6 atau lebih |
| projects | 10 | 3 atau lebih |
| project_skill | 30 | 6 atau lebih |
| experiences | 4 | 2 atau lebih |
| certificates | 3 | 1 atau lebih |

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
# pastikan MySQL menyala dan DB_DATABASE=portofolio_web di .env
php artisan migrate:fresh --seed
```

Uji relasi:

```bash
php artisan tinker
>>> App\Models\Project::with('skills')->first()->skills->pluck('name');
>>> App\Models\Skill::first()->projects->pluck('title');
```

File `.env` tidak diunggah ke GitHub (ada di `.gitignore`); gunakan `.env.example` sebagai acuan.
