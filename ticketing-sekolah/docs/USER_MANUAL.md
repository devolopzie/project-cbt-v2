# User Manual — Sistem Aduanku.AI Terpadu Sekolah (Multi-Divisi)

**Proyek:** `ticketing-sekolah` — SMK Wikrama Bogor  
**Arsitektur:** Laravel 13 + SQLite (15 Tabel & SQL Trigger) + AI Smart Router (Gemini + Fallback) + Multi-Channel Bot (Telegram & WhatsApp Fonnte)

---

## 1. Akun Demo & Hak Akses (RBAC)

Halaman Login (`/login`) menyediakan fitur **Quick Demo Switcher** untuk berpindah antar-role dalam 1 klik:

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `superadmin@wikrama.sch.id` | `password123` | Melihat seluruh divisi, filter divisi, **Oper/Disposisi Divisi**, export PDF/CSV, kelola warga, lihat semua log pesan. |
| **Admin Sarpras** | `sarpras@wikrama.sch.id` | `password123` | Mengelola tiket kerusakan fasilitas/aset divisi **Sarana & Prasarana** serta seluruh laporan **Barang Hilang** (yang otomatis tampil di halaman publik `/barang-hilang`). |
| **Admin Keamanan** | `keamanan@wikrama.sch.id` | `password123` | Mengelola tiket divisi **Keamanan & Barang Temuan** (penemuan barang & keamanan lingkungan sekolah). |
| **Admin BK/Kesiswaan** | `kesiswaan@wikrama.sch.id` | `password123` | Hanya mengelola tiket rahasia divisi **Kesiswaan & BK** (bullying & konseling). |

---

## 2. Panduan Warga Sekolah (Pelapor)

### A. Mengirim Laporan via Floating Web Chatbot (`/` — Halaman Utama)
1. Buka beranda `/` lalu klik **ikon robot mengambang** di pojok kanan bawah atau klik **bubble teks maskot 3D** untuk membuka jendela **Asisten Helpdesk.AI**.
2. Ketik keluhan dalam bahasa sehari-hari (atau klik salah satu tombol contoh cepat), boleh mengisi nama atau membiarkannya kosong untuk mode anonim.
3. **Konfirmasi Foto Bukti (2-Tahap):** Jika laporan dikirim tanpa foto, bot mencatat draf laporan sementara dan menawarkan tombol **Unggah Foto** atau **Tidak Ada Foto, Buat Tiket** sebelum tiket resmi dibuat.
4. Setelah konfirmasi selesai, bot langsung menampilkan kartu **Kode Tiket (`TK-xxxxx`)**, divisi tujuan, status rahasia (jika BK/Kesiswaan), dan tombol **Lacak Tiket**.

### B. Mengirim Laporan via Bot Telegram (`@lapwik_bot`) atau WhatsApp
1. Kirim pesan biasa dalam bahasa sehari-hari ke Bot Helpdesk AI (tidak perlu memilih menu rumit).
   - Contoh **SARPRAS:** `"AC di Lab PPLG 1 bocor parah airnya menetes ke meja komputer"` atau `"Saya kehilangan tumbler biru dongker di Lapangan Utama"`
   - Contoh **KEAMANAN:** `"Menemukan flashdisk hitam di PC 12 Lab PPLG 2"`
   - Contoh **KESISWAAN & BK:** `"Bu saya mau lapor rahasia, ada siswa yang memalak di koridor lantai 2"`
2. **AI Smart Router** (Google Gemini + fallback lokal `smartHybridAnalyze()`) otomatis menentukan divisi tujuan, kategori, prioritas (`Rendah`/`Sedang`/`Tinggi`), lokasi/aset, dan status kerahasiaan (`is_confidential = true` untuk Kesiswaan/BK).
3. Bot membalas otomatis dengan **Kode Tiket** (misal `#TK-00007`) beserta tautan pelacakan.

### C. Melihat Daftar Barang Hilang Publik (`/barang-hilang`) & Lacak Tiket (`/lacak-tiket`)
1. Buka `/barang-hilang` dari menu navigasi atas untuk melihat seluruh output laporan **Barang Hilang** dari Divisi Sarpras (lengkap dengan foto, lokasi, ciri barang, pencarian, dan status `Belum Ditemukan` / `Sudah Ditemukan`).
2. Buka beranda `/` untuk melihat transparansi penanganan terkini *(tiket rahasia `is_confidential = true` otomatis disembunyikan)*.
2. Masukkan nomor tiket di kotak pencarian (misal `1` atau `TK-00001`), lalu klik **Lacak Tiket**.
3. Sistem menampilkan progress stepper (`Diterima → Ditangani → Selesai`), lokasi, nama **Petugas**, serta dokumentasi foto lampiran.
   - *Perlindungan Privasi:* Jika tiket bersifat rahasia (misal `#TK-00005`), isi laporan dan lokasi otomatis **disensor** di portal publik.
4. Jika status tiket sudah **Selesai**, pelapor dapat mengisi **Form Rating Kepuasan (1–5 Bintang + Ulasan)** yang langsung masuk ke KPI analitik sekolah.

---

## 3. Panduan Admin & Super Admin

### A. Pusat Kendali (`/dashboard`)
- Menampilkan KPI ringkas, grafik tren laporan (harian/bulanan/tahunan/tanggal spesifik), filter divisi (khusus Super Admin), dan antrean tiket.
- Klik tombol **Detail** pada tiket untuk melihat:
  - Metadata detail 1:1 (Hierarki lokasi & aset Sarpras, status `unclaimed`/`claimed` Lost & Found, atau jenis kasus & kerahasiaan BK).
  - Form **Update Status + Upload Foto Lampiran** (`before`/`progress`/`after`).
  - Panel **Oper / Disposisi Divisi** *(khusus Super Admin)* untuk memindahkan tiket salah klasifikasi ke divisi lain (tercatat otomatis di `ticket_transfers`).
- Gunakan tombol **PDF** untuk mengunduh laporan resmi berbasis **Laravel DomPDF**, atau **CSV** untuk spreadsheet.

### B. Data Tiket (`/tiket`)
- Daftar lengkap tiket sesuai scope divisi admin (RBAC), lengkap dengan filter status, filter divisi (Super Admin), dan tombol **Oper Divisi**.

### C. Direktori Warga (`/warga`)
- CRUD Master Data Warga (Siswa/Guru/Staf) beserta ID Telegram dan No. WhatsApp.
- Menampilkan jumlah partisipasi laporan asli dari database (bukan data dummy) dan mendukung Soft Delete.

### D. Log Pesan AI (`/log-pesan`)
- Menampilkan seluruh audit log dari tabel `message_logs`: channel (`Telegram`/`WhatsApp`/`Web`), arah pesan (`inbound`/`outbound`), provider AI (`Gemini AI` vs `Hybrid Fallback`), dan waktu respon AI (`ms`).
- Pesan rahasia Kesiswaan/BK otomatis disensor di log.

### E. Analitik & Laporan (`/statistik`)
- Grafik Donut rasio status, Pie chart distribusi kategori, leaderboard ruangan paling rawan, **KPI Rating Kepuasan Pelapor**, distribusi per divisi, inventaris aset sekolah terpantau, serta tombol **Export PDF (DomPDF)**.

---

## 4. Menjalankan Aplikasi & Bot Telegram di Lokal

1. Pastikan `extension=pdo_sqlite` dan `extension=sqlite3` aktif di `php.ini` PHP 8.3+.
2. Jalankan migrasi & data demo:
   ```bash
   php artisan migrate:fresh --seed
   ```
3. Jalankan server web lokal:
   ```bash
   php artisan serve
   ```
4. *(Untuk live demo Bot Telegram di localhost tanpa ngrok/cloudflared)*:
   - Isi `TELEGRAM_BOT_TOKEN=...` (dari `@BotFather`) dan opsional `GEMINI_API_KEY=...` di file `.env`.
   - Buka terminal kedua lalu jalankan:
     ```bash
     php artisan telegram:poll
     ```
5. *(Opsional WhatsApp Fonnte Native)*:
   - Isi `FONNTE_TOKEN` & `FONNTE_WEBHOOK_SECRET` di `.env`, arahkan webhook Fonnte ke `POST /api/webhook/fonnte` dengan header `X-Webhook-Secret`.
