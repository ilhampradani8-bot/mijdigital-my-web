# MIJ Digital ENT — Official Website

Website resmi **MIJ Digital ENT** (https://mijdigital.my) — Solusi pembuatan website profesional, personal branding, corporate profile, dan sistem perniagaan di Malaysia.

---

## 🚀 Panduan Produksi & Auto-Deployment FTP

Proyek ini telah dikonfigurasi untuk auto-deploy otomatis ke hosting cPanel melalui **GitHub Actions**.

### 1. Kredensial FTP Terpasang (GitHub Secrets)
Akun FTP berikut sudah terpasang secara aman di menu **Settings ➔ Secrets and variables ➔ Actions** repository GitHub:
- `FTP_SERVER`: `maverick.gbnetwork.my`
- `FTP_USERNAME`: `id_rsa@mijdigital.my`
- `FTP_PASSWORD`: *(Tersimpan aman di Secrets)*

### 2. Workflow Otomatis (`.github/workflows/deploy.yml`)
Setiap kali Anda melakukan `git push origin main`, workflow GitHub Actions akan otomatis mensinkronkan perubahan file ke direktori `/public_html/` di cPanel hosting:
```yaml
name: Deploy Website to cPanel FTP

on:
  push:
    branches:
      - main

jobs:
  web-deploy:
    name: Sync to cPanel public_html
    runs-on: ubuntu-latest
    steps:
      - name: 🚚 Checkout Code
        uses: actions/checkout@v4
        with:
          fetch-depth: 2

      - name: 📂 Sync files via FTP
        uses: SamKirkland/FTP-Deploy-Action@v4.3.5
        with:
          server: ${{ secrets.FTP_SERVER }}
          username: ${{ secrets.FTP_USERNAME }}
          password: ${{ secrets.FTP_PASSWORD }}
          server-dir: public_html/
          exclude: |
            **/.git*
            **/.git*/**
            README.md
```

---

## 🛠️ Struktur File & Cara Edit Website

| File / Folder | Fungsi Utama |
| :--- | :--- |
| `index.php` | Halaman utama (Dark Hero Real-Time Three.js 3D Glassmorphism-to-Laptop `850vh` dengan 9 layer kaca, starburst flare, kabut fBM 6-octave, ambient cursor glow, tipografi hollow/solid `Avalon` + `AvalonSolid` mengikuti kursor, tombol pojok kiri/kanan, & belahan miring `/` — dilanjutkan Reviews, Marquee, Portfolio, 3D Services, Tools Akuntansi, Concerns, Design Difference VS, Pricing, The Leader & Core Engineering Squad, Audit Promo, Our Client, Articles, FAQ, Contact, Verified Channels) |
| `contact.php` | Halaman Contact (`/contact`) berisi saluran langsung, alamat operasi, Google Business Profile, dan daftar lengkap saluran media sosial |
| `tools/` | Folder khusus 6 *client-side* tools (`bank-cleaner.php`, `reconcile.php`, `marketplace-cleaner.php`, `einvoice-validator.php`, `pdf-splitter.php`, `kira.php` / `/kira`), hub `index.php`, `DESIGN.md`, `assets/`, dan `_partials/` |
| `portfolio.php` | Halaman katalog portofolio proyek klien (slider hero, marquee, material cards) |
| `services.php` | Halaman rincian layanan (Personal Branding, Corporate Branding, Business System) + section Tools Akuntansi |
| `pricing.php` | Halaman paket harga website |
| `audit.php` | Halaman checker gratis SEO, GEO & AEO (dengan explainer WebP & analisis live) |
| `faq.php` | Halaman Tanya Jawab (FAQ) |
| `articles.php` & `article.php` | Halaman daftar artikel SEO (`/articles`) & mode baca koran (`/articles/<slug>`) dengan rendering tabel terstruktur JSON (`table`), fallback Markdown pipe table, inline bold, serta Schema `BlogPosting` & `FAQPage` |
| `includes/article-slider.php`, `includes/article-cards-grid.php` & `includes/social-channels.php` | Komponen UI Top 3 *Trending SEO & Tech Insights* (dengan tanggal publikasi `published_at`), grid kartu artikel, dan daftar saluran media sosial resmi (`render_social_channels`) |
| `3d-project/` & `3D_WEBSITE_PLAN.md` | Rencana & catatan side-project 3D Interactive Website MIJ Digital (aset frame lama sudah dibersihkan) |
| `articles.json` | Database flat-file artikel SEO yang diisi otomatis oleh mesin AI di `marketing-mij` |
| `header.php` | Navigasi atas (Desktop dropdown & Mobile Makisu 3D), dukungan `$headerLogo` / `$headerLogoClass` dinamis (`mij-logo-dark.webp` untuk Dark Hero Home), Meta SEO/GEO, Schema JSON-LD (`Organization`, `LocalBusiness`, `WebSite`, `FAQPage`), Favicon (`?v=2`), multi-bahasa `ENG`/`BM` |
| `footer.php` | Bagian bawah website, kontak, copyright, dan wordmark penuh `Mij Digital` auto-fit SVG berbasis font `TypoGraphica` |
| `data.json` | Database flat-file untuk daftar portofolio (termasuk status hide/show) & harga paket |
| `lang.json` | Kamus multi-bahasa (Bahasa Melayu `BM` & English `ENG`) |
| `admin.php` | Panel admin untuk upload, hide/show, dan kelola portofolio tanpa coding |
| `assets/` & `ornamen-3d/` | Aset gambar terkompresi (`.webp` / `.avif`), `fonts/` (`Avalon.ttf`, `AvalonSolid.ttf`, `AvalonSquare.ttf`, `TypoGraphica_demo.otf`, `Anallop.ttf`, `PenaHitam.otf`), `kalkulator-3d-nobg.webp`, & animasi WebP |
| `uploads/` | Direktori penyimpanan gambar screenshot portofolio & chunked upload (`upload-zip.php`) |
| `robots.txt` | Aturan crawling untuk Googlebot, Bingbot, dan AI search crawlers (`OAI-SearchBot`, `Claude-SearchBot`, dll.) |
| `llms.txt` & `llms-full.txt` | Ringkasan entitas, layanan, 6 tools, dan artikel resmi untuk AI assistants / LLM crawlers (GEO) |
| `sitemap.xml` | Peta situs XML resmi untuk mesin pencari (termasuk `/contact`, `/tools/*`, `/kira`, dan artikel) |
| `.well-known/security.txt` | Informasi kontak keamanan sesuai standar RFC 9116 |

---

## 📝 Alur Pengembangan (Git Workflow)

1. **Edit file** di local / workspace.
2. **Commit & Push ke GitHub**:
   ```bash
   git add -A
   git commit -m "update: perbaikan konten dan tampilan"
   git push origin main
   ```
3. GitHub Actions akan otomatis mengunggah perubahan ke cPanel dalam waktu ~15-30 detik.

---

## 🔍 Catatan SEO, Google Indexing & Mesin Artikel Otonom
- Pastikan kode verifikasi Google Search Console diisi pada `<meta name="google-site-verification" content="...">` di `header.php`.
- Halaman portofolio harus menyajikan data HTML langsung dari server (`data.json`) agar crawler Googlebot tidak membaca halaman sebagai "kosong".
- **Pemisahan Tugas `web-mij` vs `marketing-mij`**:
  - `web-mij` **hanya bertugas menampilkan** artikel (`articles.php`, `article.php`, `articles.json`, `uploads/articles/`).
  - Mesin generator AI SEO 24/7 (`seoArticleWorker.js`) berada di repositori privat **`/root/marketing-mij`** (`marketing-mij-seo-articles.service`), yang setiap hari pada jam optimal MYT menulis 1 artikel SEO bahasa Inggris (terkunci ke tahun aktif `currentYear` dan skema JSON `"table"` terstruktur untuk tabel perbandingan) + cover Pixabay, memperbarui `articles.json`, `sitemap.xml`, dan `llms.txt` di `/root/web-mij`, menyinkronkan link ke bank konten `marketing-mij`, lalu menjalankan `git push origin main` agar otomatis ter-deploy ke cPanel.

