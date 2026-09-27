# Poin Presentasi: Sistem Ticketing Sarpras (Terintegrasi WhatsApp)

## 1. Latar Belakang & Identifikasi Masalah
- **Masalah:** Laporan kerusakan fasilitas sekolah (AC, kursi, lampu) disampaikan manual via grup WA.
- **Dampak:** Laporan tertumpuk, sering hilang, tidak ada tracking status penyelesaian, dan tidak jelas siapa teknisi yang bertanggung jawab.
- **Kelemahan Manajerial:** Sekolah kesulitan merekap data kerusakan dan performa teknisi di akhir bulan karena tidak ada database terpusat.

## 2. Solusi & Product Requirements (PRD)
- **Konsep Utama:** Sistem ticketing yang menangkap keluhan langsung dari WhatsApp, tanpa memaksa guru (pelapor) belajar aplikasi baru.
- **Pilar Fungsional (PRD):**
  1. **Omnichannel Input:** Laporan dapat dilakukan via Bot WhatsApp (otomatis) maupun form Web.
  2. **Flexible Tracking:** Sistem melacak status pengerjaan dan mengikat nama teknisi yang merespons langsung dari chat WA.
  3. **Executive Dashboard:** Panel admin/kepala sekolah untuk melihat tren laporan, SLA, dan generate laporan (Excel/PDF).

## 3. Arsitektur Sistem & Alur Kerja
- **Tech Stack:** Laravel (PHP), MySQL, TailwindCSS, Cloudflare Tunnel (Networking).
- **Integrasi API:** Menggunakan layanan Fonnte Webhook untuk menjembatani WhatsApp dengan database Laravel secara *real-time*.
- **Alur Kerja (Workflow):**
  - Guru kirim pesan ke Bot WA.
  - Webhook Fonnte mengirim *payload* ke Endpoint Laravel.
  - Laravel memvalidasi *intent* (apakah ini keluhan valid atau sekadar pesan spam/sapaan).
  - Tiket tersimpan di DB, pelapor dapat auto-reply berisi nomor tiket.
  - Teknisi balas di grup WA (contoh: "selesai 18").
  - Webhook membaca respon, sistem otomatis menutup tiket 18 dan mencatat nama teknisi.
  - Guru otomatis mendapat WA notifikasi bahwa perbaikan telah selesai.

## 4. Struktur Database & ERD
- **Tabel Utama:**
  - `users`: Autentikasi dan data master pelapor/admin.
  - `tickets`: Menyimpan data keluhan (kategori, ruangan, masalah, status, dan teks bebas nama petugas).
  - `ticket_histories`: Audit trail / log yang mencatat setiap pergerakan status tiket beserta waktu dan pelakunya.
- **Highlight Database Design:**
  - Menggunakan tipe data `string` (teks bebas) pada kolom `petugas` di tabel `tickets`.
  - **Alasan Teknis:** Pekerjaan teknisi sekolah bersifat *all-rounder* (serabutan). Teks bebas memberikan fleksibilitas sistem tanpa memaksa admin memetakan / membuatkan relasi ID akun kaku untuk masing-masing teknisi lapangan.

## 5. Fitur Unggulan & Penyelesaian Masalah Teknis (Tech Highlights)
- **Regex Parsing (Natural Language Processing ringan):** Menggunakan *Regular Expression* di PHP untuk mengekstrak ID tiket dan Nama Teknisi dari chat bebas (contoh: mampu mendeteksi *"ok 18 dani"* atau *"selesai 18 oleh budi"*).
- **Spam Filtering / Intent Detection:** Filter Webhook untuk memblokir pesan *junk* (seperti "halo", "tes") masuk menjadi tiket sampah.
- **Asynchronous & Live Search UI:** Dashboard admin dibangun dengan fitur pencarian dan filter instan tanpa *page reload*, memberikan UX sekelas SPA (Single Page Application).
- **Auto-Sync Notification:** Sinkronisasi notifikasi penyelesaian dua arah antara teknisi (grup WA) dan pelapor (japri WA).
