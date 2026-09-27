# 📋 Frontend Plan: Revamp UI/UX & Eliminasi "AI Slop"
*Portal Sarpras Sekolah / CBT Ticketing*

Dokumen ini adalah rencana kerja, hasil audit visual, serta panduan implementasi untuk merombak tampilan antarmuka (**Frontend Revamp**) agar bersih, tenang, manusiawi, dan bebas dari *anti-patterns* (AI slop).

---

## 📌 Catatan Khusus: Arsitektur SPA (Point No. 3 - Di-Keep untuk Fase Berikutnya)

> [!IMPORTANT]
> **Status Point No. 3 (SPA Migration): DI-KEEP / DITUNDA.**
> Rencana migrasi ke **Single Page Application (SPA)** penuh (menggunakan stack seperti Laravel + Inertia.js dengan React/Vue atau headless Next.js/Vite) disimpan sebagai **Target Fase Lanjutan (Future Milestone)**.
> 
> **Fokus Fase Saat Ini:**
> Kita tetap menggunakan stack **Laravel Blade + Tailwind CSS**, namun melakukan perombakan total pada sisi **desain visual, tipografi, kontras warna, dan hierarki komponen** agar menghilangkan kesan "heboh" dan anti-pattern tanpa merusak stabilitas backend/routing yang sudah 100% berjalan.

---

## 🔍 Hasil Audit Ekstensi "Impeccable" (AI Slop & Anti-Patterns)

Berdasarkan audit langsung menggunakan ekstensi linter desain **Impeccable**:
- **Halaman Beranda (`welcome.blade.php`)**: Terdeteksi **39 Anti-Patterns**.
- **Dashboard Admin (`admin/dashboard.blade.php`)**: Terdeteksi **26 Anti-Patterns**.

### Daftar Anti-Pattern Utama yang Terdeteksi:

| No | Tipe Anti-Pattern | Lokasi / Gejala | Dampak Masalah | Solusi Rombak |
|---|---|---|---|---|
| 1 | **Tiny Body Text** | Subteks KPI card (`text-[11px]`), deskripsi tiket, footer card | Teks terlalu kecil, tidak memenuhi standar aksesibilitas WCAG, mata cepat lelah | Naikkan base text ke minimal `text-xs` (12px) atau `text-sm` (14px) dengan *line-height* yang proporsional |
| 2 | **Low Contrast Text** | Header menu sidebar ("MENU UTAMA"), subjudul "Pusat Kendali", badge status "Petugas Resmi" | Teks pudar (`#92A294` di kanvas gelap, `text-stone-400` di kanvas terang), sulit dibaca | Tingkatkan kontras rasio minimal 4.5:1 (WCAG AA), gunakan warna teks yang solid dan tegas |
| 3 | **Side-Tab Accent Border** | Border tebal samping pada 4 KPI cards (`border-l-4 border-gold-600`), active nav sidebar | Ciri khas UI template AI yang klise dan berlebihan ("heboh") | Hapus border-l tebal. Gunakan pembeda visual yang lebih organik (status badge subtle, latar belakang bersih, tipografi tegas) |
| 4 | **Nested Cards** | Kotak profil user di dalam sidebar, kartu di dalam kartu section lacak | Layer kartu berulang-ulang membuat layout sesak dan bertingkat tanpa alasan | Flattener layout: hapus border kartu bersarang, gunakan pembatas whitespace atau subtle divider |
| 5 | **Undersized Functional Text** | Badge "Live Sinkronisasi" (`text-[10px]`), badge filter tanggal | Tombol/badge fungsional terlalu mikro sehingga sulit diklik atau dibaca sepintas | Ukuran badge minimal `text-xs font-semibold` dengan padding yang nyaman (`px-2.5 py-1`) |
| 6 | **Overused / Cluttered Typography** | Campuran Plus Jakarta Sans & Outfit dengan bobot font random | Terlalu banyak variasi bobot (400, 500, 600, 700, 800) dan huruf kapital mikro | Standarisasi tipografi menjadi sistem hierarki 3 level sederhana: Heading (Bold), Body (Regular/Medium), Meta/Label (Medium) |
| 7 | **Visual Noise ("Heboh")** | Terlalu banyak lencana bulat, aksen emas berlebih, kotak bergaris di setiap elemen | Halaman terasa sibuk, mata tidak tahu harus fokus ke mana | Terapkan prinsip *negative space* / whitespace yang lapang dan layout yang tenang |

---

## 🎯 Arah Desain Baru (Clean, Human-Crafted, Professional Civic SaaS)

### 1. Filosofi Tampilan
- **Tenang & Berwibawa:** Mengedepankan fungsionalitas aplikasi administrasi sekolah modern.
- **Hierarki Jelas:** Mata langsung menangkap hal terpenting: (Lapor Cepat via WA di Beranda, Status Tiket Mendesak di Dashboard).
- **Aksesibel & Legible:** Teks mudah dibaca sekilas oleh guru, staf, maupun teknisi di berbagai jenis monitor/layar HP.

### 2. Rencana Perubahan Halaman

#### A. Beranda Publik (`welcome.blade.php` & `layouts/frontend.blade.php`) — *Konsep: Zen & Clarity (Zero Pusing)*

1. **Prinsip Utama: Negative Space & Single-Focus Intent**
   - **Eliminasi Beban Kognitif:** Guru, murid, atau staf yang membuka web hanya butuh 2 hal: **Lacak Tiket** atau **Lapor Kerusakan via WA**.
   - Hapus tumpukan elemen dekoratif: buang announcement bar gelap di atas, hilangkan checklist berjejal, hilangkan kartu analitik KPI yang rumit, dan hapus badge-badge kecil tanpa fungsi jelas.
   - Gunakan kanvas bersih: Putih murni (`#FFFFFF`) dipadu dengan netral abu-abu sangat lembut (`#FAFAF9` / Stone-50) menggantikan krem kekuningan yang pekat.

2. **Hero Section Terpusat (Centered & Spacious Layout):**
   - Layout dibuat satu kolom terpusat (*centered single-column*) yang lapang dengan ruang vertikal lega (`py-20` sampai `py-24`).
   - **Headline Bersahabat & Tegas:** *"Layanan Pemeliharaan Fasilitas Sekolah."*
   - **Universal Search Bar Elegan:**
     - Kotak input pencarian nomor tiket diletakkan di tengah dengan ukuran proporsional dan bersahabat: `[ 🔍 Masukkan Nomor Tiket (misal: 18) ] [ Lacak Status ]`.
     - Aksi alternatif yang ramah tepat di bawahnya: *"Butuh menyampaikan kendala baru? [ 💬 Lapor Cepat via WhatsApp ]"*.
   - **Dynamic Result Stepper:**
     - Hasil pelacakan tiket muncul langsung di bawah bar pencarian dalam kartu flat yang bersih tanpa reload kasar.
     - Menampilkan visual progress bertahap yang sangat mudah dipahami: `Diterima` → `Dikerjakan` → `Selesai`, lengkap dengan nama teknisi dan status pengerjaan.

3. **Penyederhanaan Section Pendukung:**
   - **Alur Pelaporan (SOP):** Ubah dari 4 kotak berjejal teks panjang menjadi 3 langkah visual horizontal yang sangat ringan dan lapang (Lapor WA → Penugasan Teknisi → Selesai).
   - **Cakupan Fasilitas:** Ganti paragraf panjang 6 kartu menjadi grid minimalis yang rapi (ikon outline halus + nama kategori: Lab Komputer, Tata Udara AC, Listrik, Proyektor, Sanitasi Air, Mebel).
   - **Footer Sederhana:** Ganti footer raksasa 4 kolom dengan footer minimalis 2 kolom yang tenang dan rapi.


#### B. Dashboard Admin (`admin/dashboard.blade.php` & `layouts/admin.blade.php`)
1. **Sidebar Navigation:**
   - Ganti `border-l-4` tebal dengan active state yang clean (subtle background + icon color).
   - Perbaiki kontras teks "MENU UTAMA" dan nama/role petugas.
   - Hilangkan nested card pada user profile bottom-bar.
2. **KPI Summary Cards:**
   - Buang `border-l-4` pada masing-masing kartu status.
   - Naikkan font subteks dari `11px` ke `13px/14px`.
   - Gunakan indikator dot atau pill badge kecil yang elegan untuk status warna (Kuning Pending, Hijau Selesai, Biru Proses).
3. **Tabel & Filter Kontrol:**
   - Standarisasi ukuran teks header tabel dan cell data.
   - Tombol Export (Excel & PDF) dibuat selaras dengan tombol aksi lain, bukan warna-warni kontras tinggi yang saling bertabrakan.

---

## 🚀 Tahapan Eksekusi (Setelah Diskusi & Persetujuan)

- [ ] **Diskusi & Finalisasi Konsep Desain** (Tahap saat ini)
- [ ] Refaktor `layouts/admin.blade.php` & `admin/dashboard.blade.php` (Perbaikan kontras, font size, eliminasi nested cards & side-borders)
- [ ] Refaktor `layouts/frontend.blade.php` & `welcome.blade.php` (Penyederhanaan hero, kartu lacak, eliminasi 39 anti-patterns)
- [ ] Pengujian ulang dengan ekstensi **Impeccable** untuk memastikan skor anti-pattern turun drastis menuju 0
- [ ] Verifikasi fungsionalitas (pencarian tiket, filter tanggal, export excel/pdf tetap 100% lancar)
- [ ] *[Future Phase]* Persiapan migrasi ke Single Page Application (SPA / Inertia.js)
