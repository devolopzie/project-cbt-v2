# DESIGN.md — Sistem Pelaporan Sekolah Universal

## 1. Konsep Visual & Estetika
Platform ini menggabungkan dua pengalaman visual yang saling melengkapi:
- **Landing Page (`/`):** Gaya *dark immersive storytelling* (terinspirasi dari referensi visual sinematik/Kamui). Menggunakan latar gelap mendalam, tipografi besar yang tegas, transisi *scroll* halus, elemen 3D interaktif (Three.js), dan kartu 3D *flip* untuk menampilkan divisi laporan.
- **Form Laporan & Dashboard (`/dashboard`, `/statistik`, `/lapor`):** Bersih, fungsional, dan nyaman dibaca. Menggunakan *soft purple tones*, *rounded metric cards*, grafik modern, dan *status badge* yang ringkas.

## 2. Palet Warna (Color System)
### Mode Gelap (Landing Page)
- **Background Utama:** `#09090B` (Deep Obsidian)
- **Background Sekunder / Card:** `#12121A` dengan border tipis `rgba(255, 255, 255, 0.08)`
- **Aksen Utama (Soft Purple / Glow):** `#8B5CF6` dan `#A78BFA`
- **Teks Utama:** `#FAFAFA`
- **Teks Sekunder:** `#A1A1AA`
- **CTA Button Utama:** Putih solid `#FFFFFF` dengan teks `#09090B` (kontras tinggi) + *hover glow* ungu lembut.

### Warna Aksen 4 Divisi (Untuk Kartu 3D & Badge)
1. **Sapras (Sarana & Prasarana):** Amber/Orange (`#F59E0B`)
2. **BK (Bimbingan Konseling):** Soft Purple/Indigo (`#8B5CF6`)
3. **Kesiswaan:** Emerald/Teal (`#10B981`)
4. **Keamanan:** Rose/Red (`#F43F5E`)

## 3. Tipografi
- **Heading / Display:** `Outfit` (Bold/ExtraBold, tracking rapat `-0.02em`)
- **Body / UI Copy:** `Plus Jakarta Sans` (Regular/Medium, line-height nyaman `1.6`)
- **Kode Tiket / ID Laporan / Statistik:** `JetBrains Mono`

## 4. Struktur Halaman Landing Page (`/`)
1. **Navbar Floating (Glassmorphism):** Logo di kiri, menu singkat di tengah (Alur, Divisi, Lacak Laporan), tombol "Masuk" / "Lapor Sekarang" di kanan.
2. **Hero Section (100vh):**
   - Latar gelap dengan *radial purple glow* halus di belakang.
   - Integrasi **Three.js (maskot 3D interaktif)** sebagai pusat visual.
   - Headline besar (Outfit) + subheadline singkat tentang keamanan & kecepatan pelaporan.
   - Tombol CTA utama putih solid: **"Buat Laporan"** + tombol sekunder **"Lacak Status"**.
3. **Section Alur & Privasi (Split Layout):**
   - Kiri: Penjelasan singkat 3 langkah (Tulis -> Verifikasi -> Tindak Lanjut) & jaminan privasi/anonim.
   - Kanan: Visual ilustrasi/card interaktif yang muncul dengan animasi *scroll reveal* (GSAP).
4. **Section Divisi Laporan (3D Flip Card Carousel):**
   - 4 Kartu interaktif untuk **Sapras, BK, Kesiswaan, Keamanan**.
   - **Sisi Depan:** Ikon Font Awesome besar, nama divisi, warna aksen khas, dan kalimat singkat.
   - **Sisi Belakang (saat diklik/hover):** Contoh kasus yang bisa dilaporkan + tombol langsung ke form kategori tersebut.
5. **Section Highlight Fitur (Lacak Status & Mode Anonim):**
   - Layout berbingkai modern menampilkan *preview* kartu pelacakan tiket (memakai font `JetBrains Mono` untuk nomor tiket) dan penjelasan fitur anonim.
6. **Footer Minimalis:** Link cepat, kontak darurat sekolah, dan copyright.
