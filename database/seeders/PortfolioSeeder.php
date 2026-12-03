<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Aman dijalankan berulang:  php artisan db:seed --class=PortfolioSeeder
 * (tabel dikosongkan dulu, sehingga data tidak dobel dan slug unik tidak bentrok).
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel (matikan pengecekan FK sementara karena ada tabel pivot)
        Schema::disableForeignKeyConstraints();
        DB::table('project_skill')->truncate();
        Project::truncate();
        Skill::truncate();
        Profile::truncate();
        Experience::truncate();
        Certificate::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Data Profil Mahasiswa
        Profile::create([
            'full_name' => 'Muhamad Dzaki Al Farizi',
            'headline' => 'Informatics Student | Aspiring Full-Stack Developer',
            'bio' => 'Mahasiswa Informatika Universitas Teknokrat Indonesia yang percaya bahwa kreativitas dan kode bisa berjalan berdampingan untuk menghasilkan solusi yang bermakna. Saat ini mendalami Laravel dan Tailwind CSS untuk membangun aplikasi web yang rapi dan responsif.',
            'photo_url' => 'images/profile.jpg',
            'cv_url' => null, // TODO: isi setelah file CV tersedia, mis. 'cv/CV-Dzaki-Al-Farizi.pdf'
            'email' => 'dzakialfarizii3@gmail.com',
            'phone' => '+62 897-011-0236',
            'location' => 'Natar, Lampung Selatan, Indonesia',
            'github_url' => 'https://github.com/dzakialfarizi23',
            'linkedin_url' => 'https://www.linkedin.com/in/muhamad-dzaki-al-farizi-1bb873303',
            'instagram_url' => null,
        ]);

        // 2. Data Skills (12 skill, 4 kategori). Sesuaikan level dengan kemampuan sebenarnya.
        $skills = [];
        foreach ([
            ['HTML5', 'Frontend', 'Advanced', 'html5'],
            ['CSS3', 'Frontend', 'Advanced', 'css3'],
            ['Tailwind CSS', 'Frontend', 'Intermediate', 'tailwindcss'],
            ['JavaScript', 'Frontend', 'Intermediate', 'javascript'],
            ['PHP', 'Backend', 'Intermediate', 'php'],
            ['Laravel', 'Backend', 'Intermediate', 'laravel'],
            ['MySQL', 'Database', 'Intermediate', 'mysql'],
            ['Git', 'Tools', 'Intermediate', 'git'],
            ['GitHub', 'Tools', 'Intermediate', 'github'],
            ['VS Code', 'Tools', 'Advanced', 'visualstudiocode'],
            ['Figma', 'Tools', 'Intermediate', 'figma'],
            ['Postman', 'Tools', 'Beginner', 'postman'],
        ] as [$name, $category, $level, $icon]) {
            $skills[$name] = Skill::create([
                'name' => $name,
                'category' => $category,
                'level' => $level,
                'icon' => $icon,
            ]);
        }

        // 3. Data Projects (10 proyek) + hubungkan dengan Skills lewat tabel pivot
        $gh = 'https://github.com/dzakialfarizi23/';   // TODO: pastikan nama repo sesuai akun GitHub
        $pages = 'https://dzakialfarizi23.github.io/';
        $note = ' Dibangun dengan HTML, CSS, dan JavaScript sebagai proyek latihan/pribadi dan dipublikasikan lewat GitHub Pages.';

        $projects = [
            ['Wisata Explorer', 'Website informasi destinasi wisata interaktif dengan tampilan yang menarik dan informatif.', 'wisata/', 'wisata'],
            ['Personal Profile', 'Halaman profil personal yang menampilkan identitas dan karya secara ringkas dan elegan.', 'dzakialfarizi23/', 'dzakialfarizi23'],
            ['Data Admin Panel', 'Dashboard administrasi data dengan tampilan terstruktur untuk manajemen informasi yang efisien.', 'data-admin-/', 'data-admin-'],
            ['Lost Key Game', 'Mini game berbasis web dengan alur cerita kunci yang hilang, pengalaman interaktif yang seru.', 'game-LostKeyy/', 'game-LostKeyy'],
            ['Tambang Project', 'Website bertema pertambangan dengan informasi dan tampilan yang relevan dengan industri.', 'tambang/', 'tambang'],
            ['ASA Web', 'Platform web dengan konsep harapan dan aspirasi, dirancang dengan desain yang menginspirasi.', 'asa/', 'asa'],
            ['Mie Ayam DeDe', 'Website UMKM kuliner mie ayam dengan menu digital, profil usaha, dan informasi kontak.', 'MieAyamDeDe/', 'MieAyamDeDe'],
            ['Contoh Project', 'Proyek demonstrasi dan latihan teknik web development dengan berbagai komponen UI.', 'contoh/', 'contoh'],
            ['Axiom8 Pembelajaran', 'Platform e-learning Axiom8 untuk mendukung proses pembelajaran digital yang interaktif.', 'axiom8-pembelajaran-/', 'axiom8-pembelajaran-'],
            ['Dzaki Hub', 'Hub personal berisi koleksi karya, tautan, dan kreasi digital dalam satu halaman.', 'dzaki/', 'dzaki'],
        ];

        foreach ($projects as $i => [$title, $summary, $pagePath, $repo]) {
            $project = Project::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'summary' => $summary,
                'description' => $summary.$note,
                'thumbnail_url' => 'https://placehold.co/640x360?text='.urlencode($title),
                'demo_url' => $pages.$pagePath,
                'github_url' => $gh.$repo,
                'is_featured' => $i < 3, // 3 proyek pertama ditandai unggulan
            ]);

            // sync() agar relasi tidak terduplikasi bila seeder diulang
            $project->skills()->sync([
                $skills['HTML5']->id,
                $skills['CSS3']->id,
                $skills['JavaScript']->id,
            ]);
        }

        // 4. Data Experiences (Pendidikan & Organisasi)
        // Catatan: hanya data dengan tanggal mulai yang jelas. Bulan pada 2 entri pertama diperkirakan (TODO: koreksi).
        Experience::create([
            'title' => 'Mahasiswa S1 Informatika',
            'organization' => 'Universitas Teknokrat Indonesia',
            'type' => 'Pendidikan',
            'start_date' => '2024-09-01',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Mempelajari pemrograman web, basis data, dan rekayasa perangkat lunak.',
        ]);

        Experience::create([
            'title' => 'Anggota Divisi Humas (Eksternal & Sponsorship)',
            'organization' => 'Himpunan Mahasiswa Informatika',
            'type' => 'Organisasi',
            'start_date' => '2024-01-01',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Menjalin hubungan eksternal, mengelola sponsorship kegiatan, dan mewakili himpunan di acara eksternal.',
        ]);

        Experience::create([
            'title' => 'Anggota',
            'organization' => 'Anak Muda Pesisir Selatan (AMPS)',
            'type' => 'Organisasi',
            'start_date' => '2024-12-01',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Mendukung program organisasi, melaksanakan proyek, dan menghadiri rapat serta acara organisasi.',
        ]);

        Experience::create([
            'title' => 'Anggota',
            'organization' => 'Ikatan Pemuda Pemudi Sulit Air (IPPSA)',
            'type' => 'Organisasi',
            'start_date' => '2019-08-01',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Aktif berpartisipasi dalam kegiatan, menyampaikan ide, dan berkolaborasi untuk mencapai tujuan bersama.',
        ]);

        // TODO (opsional): tambahkan pengalaman magang/kerja bila tanggal mulainya diketahui, contoh:
        // Experience::create([
        //     'title' => 'Videografer, Editor & Pembuat Konten',
        //     'organization' => 'Radio Andalas',
        //     'type' => 'Magang',
        //     'start_date' => 'YYYY-MM-DD',
        //     'end_date' => 'YYYY-MM-DD',
        //     'is_current' => false,
        //     'description' => 'Merekam dan mengedit video liputan.',
        // ]);

        // 5. Data Certificates
        // TODO: ganti dengan sertifikat asli milikmu (data di bawah hanya contoh).
        Certificate::create([
            'title' => '[Contoh] Belajar Dasar Pemrograman Web',
            'issuer' => 'Dicoding Indonesia',
            'issued_date' => '2025-03-15',
            'credential_url' => null,
            'description' => 'Data contoh. Ganti dengan sertifikat asli.',
        ]);

        Certificate::create([
            'title' => '[Contoh] Belajar Dasar Git dengan GitHub',
            'issuer' => 'Dicoding Indonesia',
            'issued_date' => '2025-02-10',
            'credential_url' => null,
            'description' => 'Data contoh. Ganti dengan sertifikat asli.',
        ]);

        Certificate::create([
            'title' => '[Contoh] Seminar Teknologi Informasi',
            'issuer' => 'Universitas Teknokrat Indonesia',
            'issued_date' => '2024-11-20',
            'credential_url' => null,
            'description' => 'Data contoh. Ganti dengan sertifikat asli.',
        ]);
    }
}
