# MIJ Digital — 3D Interactive Website Architecture (`3d-project/`)

Dokumentasi ini menjelaskan struktur, aset, dan rancangan teknis untuk **side-project 3D Website** baru milik **MIJ Digital ENT** di dalam repositori `web-mij` (`/root/web-mij/3d-project/`).

---

## 📁 Struktur Direktori `3d-project/`

```text
web-mij/
├── 3d-project/
│   ├── frames/
│   │   └── fpv-city-journey/      # 360 frame JPG berurutan (00001.jpg – 00360.jpg)
│   └── ...                        # Halaman & script 3D web (Canvas / ScrollTrigger / Three.js)
├── 3D_WEBSITE_PLAN.md             # Dokumen arsitektur 3D Website ini
└── README.md                      # Dokumentasi utama website MIJ Digital
```

---

## 🎞️ Aset Visual Terpasang

- **Sequence Utama (`fpv-city-journey`)**:
  - **Lokasi**: `3d-project/frames/fpv-city-journey/`
  - **Sumber**: `_MConverter.eu_FPV_drone_camera_city_journey_2374a49e_1080p (1).zip`
  - **Jumlah Frame**: `360` file JPG berurutan (`00001.jpg` s/d `00360.jpg`, resolusi `1920x1080`, total ~18 MB).
  - **Penggunaan**: *Scroll-driven* `<canvas>` frame-by-frame animation (kamera FPV drone menyusuri kota saat pengguna melakukan scroll) yang ringan, halus 60fps, dan tidak membebani GPU seperti video autoplay 4K.

---

## 🚀 Konsep & Target Fitur 3D Web Baru

1. **Scroll-Driven FPV City Journey (`<canvas>` Sequence)**
   - Preload bertahap (*progressive preloading*: 30 frame awal instan, sisanya di background) agar *First Contentful Paint* tetap cepat dan skor Core Web Vitals terjaga.
   - Sinkronisasi `window.scrollY` (atau GSAP `ScrollTrigger`) ke indeks frame `1..360`.
2. **Overlay Narasi & Interaktivitas**
   - Teks editorial, showcase layanan (`Personal Branding`, `Corporate Web`, `Business Systems`), serta tombol CTA menuju `/audit`, `/pricing`, dan WhatsApp muncul secara sinematik di titik-titik scroll tertentu (*scroll milestones*).
3. **SEO, GEO & AEO Compliance**
   - Tetap menggunakan meta tag, canonical URL, dan Schema JSON-LD standar `mijdigital.my` agar halaman 3D tetap terindeks penuh oleh Googlebot & AI Search.
4. **Deployment**
   - Berada di bawah `/root/web-mij/3d-project/` sehingga otomatis ikut tersinkron ke `public_html/3d-project/` di cPanel melalui GitHub Actions (`.github/workflows/deploy.yml`) saat di-push ke `main`.
