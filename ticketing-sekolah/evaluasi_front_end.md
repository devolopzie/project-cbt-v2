# 📋 Evaluasi & Progres Revamp Frontend (UI/UX)
*Portal Sarana & Prasarana Sekolah / CBT Ticketing*

Dokumen ini mencatat evaluasi, arsitektur desain baru, serta seluruh progres perombakan antarmuka (*frontend revamp*) halaman publik (`welcome.blade.php` dan `layouts/frontend.blade.php`) menuju standar **Zen, Clarity, High Whitespace, & Senior-Friendly**.

---

## 🎯 1. Latar Belakang & Masalah Awal (Kesan "Heboh")

Berdasarkan evaluasi pengguna dan audit visual:
1. **Cognitive Overload (Terlalu Banyak Beban Mata):**
   - Terdapat **8–9 section berbeda yang bertumpuk** dalam satu halaman: Announcement bar hitam pekat, navbar tebal bertingkat, split hero kiri-kanan, 4 kartu KPI angka analitik, 4 kotak SOP panjang, 6 kartu kategori dengan deskripsi tebal, dan footer raksasa dengan badge ISO.
2. **Kurangnya Whitespace (Ruang Bernapas):**
   - Padding antar section terlalu sempit (`py-12`), pembatas garis border tebal di hampir setiap elemen, serta warna latar belakang krem kekuningan (`#F7F4ED`) yang membuat halaman terasa "berat" dan pengap.
3. **Dua Fokus yang Bertabrakan di Viewport Utama:**
   - Di sisi kiri ada headline panjang dan 2 tombol CTA, sementara di sisi kanan ada kotak form pencarian tiket yang sempit. Keduanya berebut perhatian pengguna.
4. **Navigasi Anchor Misaligned:**
   - Menekan menu *"Lacak Tiket"* di navbar sebelumnya menggulir layar melewati kotak pencarian hingga menabrak section Alur Layanan karena terhalang oleh navbar *sticky*.

---

## 🌿 2. Filosofi Desain Baru: "Zen, Clarity & Senior-Friendly"

Prinsip dasar yang diterapkan pada perombakan ini:
- **Zero Confusion:** Pengguna (guru, staf, murid, maupun lansia) datang ke website hanya untuk 2 tujuan: **Lacak Status Tiket** atau **Lapor Kerusakan via WhatsApp**.
- **Generous Whitespace:** Mengganti latar belakang krem dengan kanvas putih bersih (`#FFFFFF`) dipadu aksen abu-abu netral sangat lembut (`#FAFAF9` / Stone-50) serta tipografi hitam berwibawa (`stone-900`/`stone-700`).
- **Senior-Friendly Accessibility:** Ukuran huruf yang terbaca jelas tanpa menyipitkan mata, kontras tinggi, alur proses bergaris visual, dan contoh pesan konkret.

---

## 🛠️ 3. Detail Komponen yang Telah Dirombak

### A. Header & Navigasi Bersih (`layouts/frontend.blade.php`)
- **Peniadaan Announcement Bar Gelap:** Menghapus bar atas hitam pekat sehingga viewport langsung bersih menyambut pengunjung.
- **Navbar Ringan & Melayang:** Menggunakan efek kaca lembut (`bg-white/90 backdrop-blur-md`) dengan logo identitas rapi, indikator dot berdenyut *"Layanan Aktif"*, menu esensial, tombol santai `Lapor via WA`, dan tombol ghost `Login Petugas`.
- **Rute Anchor Akurat:** Tautan navigasi (`Beranda`, `Lacak Tiket`, `Alur Layanan`, `Kategori Fasilitas`) menggunakan rute dinamis `{{ route('home') }}#...` agar dapat diakses dari halaman mana pun.

### B. Centered Hero & Universal Search Bar (`welcome.blade.php`)
- **Layout Terpusat (*Centered Single-Column*):** Ruang vertikal yang lapang (`py-20` sampai `py-28`) menghilangkan kesan sempit terbelah dua.
- **Headline Ramah & Lugas:** *"Ada fasilitas rusak di sekolah? Kami siap tangani segera."*
- **Universal Search Bar Elegan:**
  - Kotak pencarian besar di tengah layar: `[ 🔍 Masukkan nomor tiket Anda (contoh: 18 atau TK-00018)... ] [ Lacak Tiket ]`.
  - Dilengkapi `scroll-mt-28 lg:scroll-mt-36` agar saat diklik dari navbar, posisi kotak pencarian tepat di tengah layar (*center alignment*).
  - Skrip JavaScript cerdas yang otomatis mengaktifkan kursor (*auto-focus*) disertai kilatan *glow ring* halus ketika menu Lacak Tiket ditekan.
  - Tautan alternatif cepat tepat di bawahnya: *"Ingin melaporkan kerusakan baru? Lapor via WhatsApp Resmi"*.

### C. Dynamic Tracking Result & Visual Progress Stepper
- Hasil pencarian tiket tampil secara bersih di bawah search bar tanpa reload halaman:
  - **Visual Stepper 3 Tahap:** `1. Diterima` → `2. Dikerjakan` → `3. Selesai` dengan visual bar hijau yang terisi sesuai status penanganan.
  - **Informasi Transparan:** Ruangan/lokasi fasilitas, kategori kendala, uraian masalah, tanggal laporan, dan teknisi penanggung jawab.

### D. Alur Layanan Terhubung (*Senior & Elderly Friendly*)
- **Connecting Process Line:** Garis alur horizontal berwarna yang menghubungkan Langkah 1 ➔ Langkah 2 ➔ Langkah 3 di atas kartu:
  `[ 1 Kirim WhatsApp ] ─────── [ 2 Teknisi Datang ] ─────── [ 3 Beres & Selesai ]`
- **Ikon & Badge Besar Berkontras Tinggi:**
  - **Langkah 1:** Ikon WhatsApp hijau cerah (`w-16 h-16`) + badge `Langkah 1`.
  - **Langkah 2:** Ikon Obeng & Kunci Inggris biru (`w-16 h-16`) + badge `Langkah 2`.
  - **Langkah 3:** Ikon Centang hijau mantap (`w-16 h-16`) + badge `Langkah 3`.
- **Kotak Contoh Nyata (Menghilangkan Kebingungan):**
  - Terdapat simulasi pesan: 💬 *Contoh:* `"Ruangan: Ruang Guru 2 | Laporan: AC menetes air cukup deras"`.
- **Bantuan Pendamping:** Tautan cepat *"Masih bingung cara kirim laporannya? Chat Petugas Sarpras Sekarang"*.

### E. Cakupan Fasilitas (Klasifikasi Minimalis)
- Disederhanakan dari 6 kartu berparagraf tebal menjadi grid modern dengan ikon bersih dan deskripsi 1 baris:
  1. Lab Komputer & CBT
  2. Tata Udara & AC Ruangan
  3. Kelistrikan & Lampu
  4. Proyektor & Audio Multimedia
  5. Sanitasi & Perpipaan Air
  6. Mebel & Ruang Belajar Siswa

### F. Transparansi Aktivitas Terkini
- Menampilkan 3 kartu laporan terbaru secara rapi dan tenang dengan status penanganan (`Selesai`, `Dikerjakan`, `Menunggu`) dan tautan detail yang otomatis mengarah ke pelacakan tiket.

### G. Section "Hubungi Pelayanan & Bantuan Siaga" (Clear, Simpel & Menarik)
- Mengganti box hitam polos sebelumnya menjadi kartu modern dengan gradien elegan `emerald-900` ke `stone-950` dan ambient glow.
- **2 Jalur Interaktif:**
  1. **Chat WhatsApp Resmi (+62 897-0893-030):** Tombol hijau dengan hover interaktif untuk pesan bot atau admin piket.
  2. **Telepon Sekretariat ((021) 1234-5678):** Panggilan langsung ke ruang Sarpras pada jam dinas (07.00 - 16.00 WIB).
- Catatan komitmen penanganan darurat asesmen CBT dan kelistrikan sekolah.

### H. Footer Ringan & Rapang
- Footer bersih 3 kolom yang lapang, mencantumkan profil instansi, tautan penting, dan kontak resmi tanpa badge berlebih.

---

## 📱 4. Sinkronisasi Kontak Resmi WhatsApp

Seluruh tautan WhatsApp di frontend telah diselaraskan dengan nomor bot resmi Sarpras:
- **Nomor:** `+62 897-0893-030`
- **Format URL:** `https://wa.me/628970893030?text=...`
- **Lokasi Terpasang:**
  - Header & Navbar (Desktop & Mobile)
  - Hero Quick Action
  - Alur Layanan (Help Banner)
  - Hubungi Pelayanan (Hotline Card)
  - Footer Kontak

---

## 🚀 5. Rencana Fase Berikutnya (*Next Milestones*)

- [x] **Filter Conversational Webhook Fonnte & Database Cleanup (SELESAI):**
  - Bot tidak lagi menelan mentah-mentah pesan sapaan/iseng menjadi tiket.
  - Sapaan/pesan tidak jelas langsung dibalas panduan format pelaporan ramah via WhatsApp.
  - Tiket-tiket sampah sebelumnya di database telah dibersihkan sehingga dashboard admin kembali rapi.
- [x] **Revamp Dashboard Petugas/Admin (`admin/dashboard.blade.php` & `layouts/admin.blade.php`) (SELESAI):**
  - **Filter Tabs Cepat:** `Semua`, `Perlu Respon (Pending)`, `Dikerjakan (Proses)`, dan `Selesai` di atas tabel untuk memfilter antrean secara instan.
  - **Pencarian Cepat Real-time:** Kotak search instan menyaring tiket berdasarkan ID, nama ruangan, pelapor, atau keluhan tanpa reload halaman.
  - **Modal Pop-up Detail Tiket:** Tampilan lengkap mencakup kode tiket, foto kerusakan asli (bisa diperbesar), pesan asli pelapor, rangkuman AI, dan prioritas.
  - **Aksi 1-Klik Chat WhatsApp:** Tombol langsung membuka chat WA ke guru/pelapor dengan draf pesan otomatis untuk konfirmasi penanganan teknisi.
- [x] **Revamp Halaman Analitik & Laporan Sarpras (`admin/statistik.blade.php` & `AdminDashboardController.php`) (SELESAI):**
  - **Perbaikan Glitch Teks Terpotong (`w-32`):** Nama ruangan dan kategori terpanjang kini tampil proporsional tanpa terpotong kaku.
  - **Standardisasi Istilah Sarpras Sekolah:** Menghilangkan sisa terminologi lama (*WargaSpeak / Laporan Warga*) menjadi *Analitik Sarana & Prasarana Sekolah*.
  - **Filter Periode Dinamis & Tombol Cetak:** Menyediakan dropdown periode (Semua Waktu, Bulan Ini, Tahun Ini) dan tombol cetak laporan cepat (`window.print()`).
  - **Visualisasi Urgensi / Prioritas:** 3 kartu metrik prioritas (Darurat/Tinggi, Sedang, Rendah) untuk memantau beban fasilitas kritis seperti ujian CBT dan kelistrikan.
  - **Tabel Peringkat Ruangan Bermasalah (*Hotspot Leaderboard*):** Mengisi ruang kosong di bawah grafik dengan tabel evaluasi aset ruangan paling sering rusak, lengkap dengan progress bar penanganan dan tingkat ketuntasan teknisi.
- [ ] **Persiapan SPA (Milestone Masa Depan):**
  - Evaluasi migrasi antarmuka ke Laravel Inertia.js + React/Vue sesuai dokumen `frontend_plan.md`.


