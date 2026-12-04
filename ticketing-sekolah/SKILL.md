# SKILL.md - Panduan Teknis Frontend (Laravel Blade + Tailwind CDN + Vanilla JS)

## 1. Tech Stack Wajib (JANGAN UBAH STACK)
- **Framework:** Laravel 13 (Laravel Blade Server-Side Rendering)
- **CSS:** Tailwind CSS via CDN (`https://cdn.tailwindcss.com`)
- **JavaScript:** Vanilla JavaScript murni (DILARANG menggunakan React, Vue, atau bundler Vite/NPM tambahan kecuali diminta)
- **Library Terpasang:**
  - `Three.js (0.160.0)` untuk maskot 3D interaktif di `/`
  - `ApexCharts` & `Chart.js` khusus untuk `/dashboard` dan `/statistik`
  - `Font Awesome 6.5.1` untuk seluruh ikon UI
  - `Google Fonts` (`Outfit`, `Plus Jakarta Sans`, `JetBrains Mono`)

## 2. Library Animasi Tambahan (Wajib via CDN dengan `defer`)
Tambahkan script CDN berikut pada layout Landing Page (`/`):
- **GSAP + ScrollTrigger:** Untuk animasi masuk elemen yang halus dan terukur (`prefers-reduced-motion` wajib dihormati).
- **Lenis Smooth Scroll:** Untuk pengalaman *scroll* halaman yang mulus, dengan `data-lenis-prevent` + `overscroll-contain` pada komponen scrollable seperti Floating Web Chatbot agar scroll percakapan tidak menggerakkan latar belakang halaman.

## 3. Aturan Implementasi Kode & Kualitas
1. **Tailwind Config Inline:** Daftarkan font (`Outfit`, `Plus Jakarta Sans`, `JetBrains Mono`) dan palet warna institusi (`navy`, `royal`, `surface`, serta aksen 4 divisi `sapras`, `bk`, `kesiswaan`, `keamanan`) di dalam `<script> tailwind.config = { ... } </script>` tepat setelah CDN Tailwind.
2. **Konsistensi Tema Terang Formal (`DESIGN.md`):** Halaman publik (`/`) dan panel admin (`/dashboard`, `/tiket`, `/warga`, `/statistik`, `/login`) wajib selaras menggunakan latar putih/slate terang, teks `#0F172A`/`#475569`, serta kontras minimal WCAG AA (`>= 4.5:1` teks normal, `>= 3:1` teks besar dan batas komponen).
3. **CSS 3D Flip Manual:** Karena Tailwind CDN tidak memiliki utilitas 3D lengkap, tulis class berikut di `<style>`:
   - `.perspective-1000 { perspective: 1200px; }`
   - `.preserve-3d { transform-style: preserve-3d; }`
   - `.backface-hidden { backface-visibility: hidden; -webkit-backface-visibility: hidden; }`
   - `.rotate-y-180 { transform: rotateY(180deg); }`
4. **Performa & Aksesibilitas Three.js:**
   - Canvas Three.js di Hero Section wajib responsif (`resize` listener) dan `pixelRatio` dibatasi maksimal `Math.min(window.devicePixelRatio, 2)`.
   - Pertahankan geometri maskot Chibi Hoodie Robot (hood terbuka, visor gelap, mata kapsul, kaki terpasang rapi) serta tombol **Jeda/Putar** untuk mematuhi aksesibilitas gerak (`prefers-reduced-motion`).
5. **Isolasi Scroll & Keamanan Web Chatbot:**
   - Panel chat (`#web-chatbot-panel` & `#web-chatbot-messages`) wajib menggunakan `data-lenis-prevent`, `min-h-0`, `overscroll-contain`, dan `stopPropagation()` pada event `wheel`/`touchmove`.
   - Render teks pesan pengguna memakai `textContent` (jangan raw `innerHTML`) dan kirim ke endpoint relatif `route('web_chat', [], false)` dengan header `X-CSRF-TOKEN`.
6. **Struktur Blade & Integritas Backend:** Pastikan seluruh route Laravel (`route('home')`, `route('lacak_tiket')`, `route('lacak_tiket.feedback')`, `route('web_chat')`, `route('login')`), perlindungan privasi (`Konten Dilindungi Privasi`), serta test suite `HelpdeskMultiDivisiTest` tetap lolos 100%.
7. **Responsivitas & Kebersihan Copy:** Pastikan tidak ada *horizontal overflow* (`overflow-x-hidden`), ukuran target sentuh minimal `44px`, seluruh kontrol dapat dioperasikan via keyboard (`Tab`, `Enter`, `Space`, `Escape`), dan bebas dari *em dash* (`—`) maupun emoji dekoratif.
