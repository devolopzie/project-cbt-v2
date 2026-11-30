# SKILL.md — Panduan Teknis Frontend (Laravel Blade + Tailwind CDN + Vanilla JS)

## 1. Tech Stack Wajib (JANGAN UBAH STACK)
- **Framework:** Laravel 13 (Laravel Blade Server-Side Rendering)
- **CSS:** Tailwind CSS via CDN (`https://cdn.tailwindcss.com`)
- **JavaScript:** Vanilla JavaScript murni (DILARANG menggunakan React, Vue, atau bundler Vite/NPM tambahan kecuali diminta)
- **Library Terpasang:**
  - `Three.js (0.160.0)` — untuk maskot 3D interaktif di `/`
  - `ApexCharts` & `Chart.js` — khusus untuk `/dashboard` dan `/statistik`
  - `Font Awesome 6.5.1` — untuk seluruh ikon UI
  - `Google Fonts` — `Outfit`, `Plus Jakarta Sans`, `JetBrains Mono`

## 2. Library Animasi Tambahan (Wajib via CDN)
Tambahkan script CDN berikut pada layout Landing Page (`/`):
- **GSAP + ScrollTrigger:** Untuk animasi masuk elemen, *parallax* halus, dan transisi antar-section.
- **Lenis Smooth Scroll:** Untuk pengalaman *scroll* yang halus.
- **Swiper.js (Opsional):** Jika dibutuhkan untuk *carousel* mobile pada kartu divisi.

## 3. Aturan Implementasi Kode
1. **Tailwind Config Inline:** Daftarkan font (`Outfit`, `Plus Jakarta Sans`, `JetBrains Mono`) dan warna kustom di dalam `<script> tailwind.config = { ... } </script>` tepat setelah CDN Tailwind.
2. **CSS 3D Flip Manual:** Karena Tailwind CDN tidak memiliki utilitas 3D lengkap, tulis class berikut di dalam tag `<style>`:
   - `.perspective-1000 { perspective: 1000px; }`
   - `.preserve-3d { transform-style: preserve-3d; }`
   - `.backface-hidden { backface-visibility: hidden; }`
   - `.rotate-y-180 { transform: rotateY(180deg); }`
3. **Performa Three.js:** Pastikan canvas Three.js di Hero Section memiliki ukuran responsif (`resize` listener) dan `pixelRatio` dibatasi maksimal `Math.min(window.devicePixelRatio, 2)` agar tidak berat saat digabung dengan animasi GSAP.
4. **Struktur Blade:** Pisahkan komponen jika rapi (misal `resources/views/components/`), namun pastikan semua rute Laravel (`route(...)`, `@csrf`, dll.) yang sudah ada tidak rusak.
5. **Responsivitas:** Pastikan semua section (terutama Split Layout dan 3D Flip Cards) tetap rapi di layar mobile (stack vertikal) dan tidak menyebabkan *horizontal overflow* (`overflow-x-hidden` pada `body`).
