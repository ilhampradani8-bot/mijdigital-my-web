# MIJ Digital — 3D Interactive Website Architecture (`3d-project/`)

Dokumentasi ini menjelaskan struktur, aset, dan arsitektur produksi untuk **3D Website** milik **MIJ Digital ENT** yang aktif di **`https://3d.mijdigital.my/`** (direktori `3d-project/` di repositori `web-mij`).

---

## 📁 Struktur Direktori `3d-project/`

```text
web-mij/
├── 3d-project/
│   ├── index.html                  # Struktur halaman, SEO canonical (3d.mijdigital.my), & story typography
│   ├── style.css                   # Styling anti-slop (tanpa card/blur), 1500vh scroll track, frame counter
│   ├── app.js                      # Lenis + GSAP ScrollTrigger + ImageBitmap 100% preload + frame choreography
│   ├── HonestModernica.otf         # Font display resmi MIJ Digital
│   ├── mij-logo.webp               # Logo navbar & preloader
│   ├── favicon.svg                 # Favicon subdomain
│   └── frames/
│       └── fpv-city-hd/            # 360 frame WebP Full HD (00001.webp – 00360.webp, 1920×1080, ~31 MB)
├── uploads/
│   └── porto_3d_mijdigital.webp    # Thumbnail portfolio 3D Website Dev
├── data.json                       # Entri portfolio "MIJ Digital 3D Interactive" (3D Website Dev)
├── index.php                       # Section baru #3d-website-dev di halaman Home
└── 3D_WEBSITE_PLAN.md              # Dokumen arsitektur 3D Website ini
```

---

## 🎞️ Aset Visual & Pipeline Optimasi

- **Sequence Utama (`fpv-city-hd`)**:
  - **Lokasi**: `3d-project/frames/fpv-city-hd/`
  - **Sumber**: Diekstrak langsung dari video `.mp4` `1920×1080` @ 24fps menggunakan `ffmpeg` (`libwebp -quality 82`).
  - **Jumlah Frame**: `360` file WebP berurutan (`00001.webp` s/d `00360.webp`, total ~31 MB).
  - **Preloading & Decoding**: `app.js` mengunci scroll hingga **100% dari 360 frame** selesai di-fetch (20 paralel) dan di-decode off-main-thread menjadi `ImageBitmap`, sehingga tidak terjadi *stutter* atau frame macet saat scroll.

---

## 🚀 Arsitektur & Koreografi Scroll

1. **Engine Scroll**:
   - **Lenis** (`lerp: 0.09`, `wheelMultiplier: 0.75`) + **GSAP ScrollTrigger** (`scrub: true`) di atas track `1500vh` untuk perjalanan sinematik yang panjang dan responsif.
   - `<canvas>` memakai `devicePixelRatio` maksimal `2` dengan `imageSmoothingQuality = 'high'`.
2. **Tipografi Editorial Anti-Slop (Tanpa Card)**:
   - Memakai `HonestModernica.otf`, `Plus Jakarta Sans`, dan `JetBrains Mono` dengan teks langsung di atas scene 3D (tanpa card/glassmorphism).
   - **Frame `001–052`**: Teks pembuka di kiri, bergeser keluar ke kiri saat masuk lubang server (`36–52`).
   - **Frame `075–188`**: 2 section di kiri & kanan saat memasuki frame laut, otomatis bergeser keluar saat mencapai server pertama kanan (`168–188`).
   - **Frame `302–340`**: Teks transisi saat view membuka pintu.
   - **Frame `340–360`**: Teks CTA final di tengah layar (*"BINA WEBSITE ANDA HARI INI."*) dengan tautan ke `mijdigital.my/pricing.php`, `/audit.php`, dan WhatsApp.
3. **Frame Counter**:
   - Indikator `001 / 360` di pojok kanan bawah untuk memudahkan penyesuaian timing per frame.

---

## 🌐 Deployment & Subdomain

- **Subdomain Produksi**: `https://3d.mijdigital.my/` (cPanel *Document Root*: `public_html/3d-project`).
- **Auto-Deploy**: Setiap push ke branch `main` otomatis disinkronkan oleh `.github/workflows/deploy.yml` ke `public_html/` di cPanel.
- **Integrasi Portfolio & Home**: Terdaftar di `data.json` (kategori `3D Website Dev`) dan ditampilkan di section `#3d-website-dev` pada `index.php`.

---

## 🌐 Referensi Pipeline Real-Time 3D WebGL (Studi Kasus: `mont-fort.com`)

Berbeda dari pendekatan *pre-rendered frame sequence* (`.webp`), website kelas enterprise seperti `mont-fort.com` merender poligon 3D dan shader secara *real-time* di GPU browser sehingga gambar selalu tajam di resolusi apa pun tanpa *motion blur* video:

1. **Framework & Transisi Halaman**:
   - **Astro + Vite** dengan **View Transitions (`ClientRouter` + `data-astro-transition-persist`)** agar `<canvas>` WebGL, header, custom cursor, dan ambient audio tetap persisten tanpa reload penuh saat berpindah rute.
2. **Engine 3D & Aset Modular**:
   - **Three.js** di `<canvas>` *full-screen*.
   - Model 3D dipecah per *chapter*/halaman dalam format `.glb` terkompresi menggunakan **`GLTFLoader` + `DRACOLoader`** (geometri) + **`KTX2Loader`** (tekstur GPU).
3. **Baked Lightmap + EXR Environment Map (Kunci 60 FPS)**:
   - Pencahayaan dan bayangan tidak dihitung *real-time* secara berat di browser, melainkan di-*bake* dari **Blender** menjadi tekstur `.webp` (*lightmap*) + file `.exr` (*environment map*) untuk pantulan realistis.
4. **Custom GLSL Shaders (`ShaderMaterial`)**:
   - Efek dinamis (air laut via *normal map*, salju, rumput, kabut/awan via *Perlin noise*) ditulis memakai *vertex* & *fragment shader* ringan.
5. **Koreografi Scroll & Interaksi**:
   - **Lenis** (*smooth scroll*) + **GSAP ScrollTrigger** untuk menggerakkan kamera 3D mengikuti posisi scroll, plus **3D Raycasting** untuk interaksi hover/klik pada objek 3D.

