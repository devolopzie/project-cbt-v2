# DESIGN.md - Sistem Pelaporan Sekolah Universal (Helpdesk.AI)

Dial: ENERGY 2 / RHYTHM 3 / MOTION 2

## 1. Konsep Visual & Estetika (Formal & Modern)
Platform ini mengusung gaya **Clean Institutional Light (Formalitas Modern)** yang seragam antara halaman publik (`/`) dan panel admin (`/dashboard`, `/statistik`, `/login`):
- **Kesan Resmi & Terpercaya:** Latar putih bersih (`#FFFFFF`) diselingi bidang abu-abu sangat lembut (`#F8FAFC`), garis pemisah tipis (`#E2E8F0`), tipografi tegas Navy Gelap (`#0F172A`), dan tata letak editorial yang terstruktur untuk warga sekolah, guru, serta penguji.
- **Sentuhan Modern & Interaktif:** Tetap mempertahankan **Maskot 3D interaktif (Three.js)** di Hero Section, **4 Kartu Divisi 3D Flip** yang berkarakter, serta **Floating Web Chatbot Widget** bertema terang dengan konfirmasi foto 2-tahap.
- **Informasi Formal Lengkap:** Dilengkapi section **Tentang Sistem (About)** yang memuat profil singkat, tujuan, tata kelola privasi, cakupan layanan resmi SMK Wikrama Bogor, serta statistik publik riil dari database.

## 2. Palet Warna (Color System - Light Institutional)
- **Background Utama:** `#FFFFFF` (Pure White)
- **Background Sekunder / Surface:** `#F8FAFC` (Slate 50) & `#F1F5F9` (Slate 100)
- **Garis Pemisah / Border:** `#E2E8F0` (Slate 200)
- **Teks Utama (Heading & Body):** `#0F172A` (Deep Navy / Slate 900)
- **Teks Sekunder:** `#475569` (Slate 600, kontras WCAG AA > 7:1 di atas putih)
- **Warna Utama Institusi (Primary Brand):** `#1E3A8A` (Deep Institutional Navy) & `#1D4ED8` (Royal Blue untuk aksi utama & hover)
- **CTA Button Utama:** `#1E3A8A` / `#1D4ED8` dengan teks `#FFFFFF` (kontras tinggi > 8:1).

### Warna Aksen 4 Divisi (Kartu 3D Flip & Badge - Mode Terang)
1. **Sapras (Sarana & Prasarana):** Amber (`#B45309` teks / `#F59E0B` aksen / `#FFFBEB` tint)
2. **BK (Bimbingan Konseling):** Indigo (`#4338CA` teks / `#6366F1` aksen / `#EEF2FF` tint)
3. **Kesiswaan:** Emerald (`#047857` teks / `#10B981` aksen / `#ECFDF5` tint)
4. **Keamanan:** Rose (`#BE123C` teks / `#F43F5E` aksen / `#FFF1F2` tint)

## 3. Tipografi
- **Heading / Display:** `Outfit` (Bold/ExtraBold, tracking rapat `-0.025em`)
- **Body / UI Copy:** `Plus Jakarta Sans` (Regular/Medium/SemiBold, line-height `1.65`)
- **Kode Tiket / ID Laporan / Statistik:** `JetBrains Mono`

## 4. Struktur Halaman Landing Page (`/`)
1. **Navbar Formal Bersih (`sticky`/`fixed` putih `bg-white/90 backdrop-blur-md border-b border-slate-200`):** Logo Helpdesk.AI + sub-identitas SMK Wikrama Bogor di kiri, navigasi tengah (`Tentang`, `Divisi`, `Alur`, `Lacak Tiket`), tombol `Masuk` dan CTA `Lapor Sekarang` di kanan + menu mobile responsif.
2. **Hero Section (Split 2 Kolom Seimbang - Formal & Modern):**
   - Kiri: Identitas resmi sekolah, headline tegas (`Outfit`), deskripsi ringkas manfaat portal, tombol CTA utama **"Lapor via Chat Bot"** (membuka Floating Web Chatbot) + tombol sekunder **"Lacak Status Tiket"** & tautan Telegram `@lapwik_bot`.
   - Kanan: **Maskot 3D Three.js** di atas panggung lingkaran cahaya biru-slate lembut (`#EFF6FF`), bubble ajakan yang tidak menutupi wajah robot, serta tombol kontrol Jeda/Putar animasi.
3. **Section Tentang Sistem / About (`#about`):**
   - Profil resmi Helpdesk.AI SMK Wikrama Bogor (latar belakang, tujuan, standar layanan, tata kelola privasi `is_confidential`).
   - 3 Pilar Nilai Sistem (**Satu Pintu Multi-Saluran**, **Klasifikasi Cerdas & Akurat**, **Perlindungan Privasi Otomatis**).
   - Strip statistik publik nyata dari database (`$totalTiket`, `$tiketSelesai`, `$tiketProses`, `04 Divisi`) dan informasi operasional resmi sekolah.
4. **Section 4 Divisi Laporan (`#divisi` - 3D Flip Cards Mode Terang):**
   - 4 Kartu tinggi (`min-h-[410px]`) untuk **Sapras, BK, Kesiswaan, Keamanan**.
   - Sisi Depan: Latar putih bersih beraksen garis atas & tint warna divisi, motif geometris SVG lembut, nomor indeks `01`-`04`, ikon Font Awesome, nama divisi, dan deskripsi singkat.
   - Sisi Belakang (klik/Enter/Space): Daftar contoh kasus + tombol langsung melapor.
5. **Section Alur Pelaporan & Perlindungan Privasi (`#alur`):**
   - Penjelasan 3 tahapan pelaporan bernomor dengan garis pemisah tipis (`border-slate-200`) serta tabel/ringkasan perbandingan **Laporan Publik** vs **Laporan Rahasia (BK/Kesiswaan)**.
6. **Section Lacak Status Tiket (`#lacak`):**
   - Form pencarian kode tiket dengan label jelas, daftar aktivitas publik terbaru (`$recentTickets`), serta panel detail tiket lengkap dengan progress bar, sensor privasi `Konten Dilindungi Privasi`, `Dokumentasi Lampiran`, dan form `Ulasan Kepuasan Pelapor`.
7. **Floating Web Chatbot Widget (Pojok Kanan Bawah - Mode Terang):**
   - Tombol peluncur Navy/Royal Blue, panel chat putih bersih ber-header Deep Navy (`#0F172A`), terisolasi scroll (`data-lenis-prevent`), contoh cepat, lampiran foto, dan alur konfirmasi foto 2-tahap sebelum tiket dibuat.
8. **Footer Formal Sekolah:** Identitas SMK Wikrama Bogor, navigasi cepat, kontak darurat resmi sekolah, dan hak cipta.
