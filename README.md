# Landing Page Portofolio: Vite + Tailwind CSS (Latihan 3 / FE-3)

| | |
|---|---|
| **Nama** | Muhamad Dzaki Al Farizi |
| **NPM** | `[ISI NPM]` |
| **Mata Kuliah** | Pemrograman Web 2 |
| **Branch** | `Lat-3_LandingPage` |
| **Stack** | HTML5 semantik, Tailwind CSS 3, Vite 6, JavaScript |

Landing page portofolio responsif (mobile, tablet, desktop) dengan mode gelap/terang.

## Screenshot

> Ganti dengan screenshot asli (simpan di `docs/screenshots/`).

| Desktop (1280px) | Mobile (375px) |
|---|---|
| `![desktop](docs/screenshots/desktop.png)` | `![mobile](docs/screenshots/mobile.png)` |

## Komponen

Navbar fixed dengan hamburger menu di mobile, Hero (foto bulat, headline, bio, Download CV, Lihat Proyek, ikon sosial),
Tentang Saya, Keahlian (12 skill dalam 4 kategori), Proyek (10 kartu: 1/2/3 kolom), Timeline Pendidikan, Pengalaman
Kerja dan Organisasi, Sertifikat, Formulir Kontak (4 field berlabel, validasi `required`), dan Footer.

## Cara menjalankan

Butuh Node.js versi 18 atau lebih baru.

```bash
npm install
npm run dev        # http://localhost:5173
npm run build      # hasil produksi di folder dist/
npm run preview    # pratinjau hasil build di http://localhost:4173
npm run format     # Prettier (termasuk pengurutan class Tailwind)
```

## Struktur

```
index.html            markup + class utility Tailwind
src/style.css         direktif Tailwind + token warna (mode terang/gelap)
src/main.js           hamburger menu, toggle tema, validasi form
tailwind.config.js    content, darkMode: 'class', warna, font, animasi
postcss.config.js     tailwindcss + autoprefixer
vite.config.js        konfigurasi Vite (base relatif)
public/               ikon SVG, gambar, dan file CV
```

## Catatan teknis

- **Utility-first:** gaya ditulis sebagai class di HTML. `@apply` tidak dipakai.
- **Warna konsisten:** `primary` dan `secondary` didefinisikan di `tailwind.config.js` dan dipakai pada tombol, border, heading, dan aksen. Nilainya berupa variabel CSS sehingga berganti otomatis saat mode gelap/terang.
- **Mobile-first:** breakpoint `sm:`, `md:`, `lg:` dipakai konsisten, tanpa media query manual untuk layout.
- **Micro-interaction:** hover kartu (`hover:-translate-y-2 hover:shadow-xl transition-all duration-300`), efek tekan tombol, dan animasi masuk hero (dinonaktifkan untuk pengguna `prefers-reduced-motion`).
- **Aksesibilitas:** tag semantik, `alt` pada semua gambar, `label` pada semua input, tautan "Lewati ke konten", dan atribut ARIA pada hamburger.
- **Form kontak:** baru divalidasi di sisi klien; pengiriman ke server dikerjakan pada milestone API.
