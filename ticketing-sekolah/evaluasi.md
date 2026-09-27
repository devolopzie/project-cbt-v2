# Evaluasi dan Rencana Pengembangan Lanjutan

## Kendala Saat Ini (Iseng & Spam)
Sistem Webhook Fonnte saat ini menangkap **seluruh** pesan WhatsApp yang masuk ke nomor bot dan langsung memprosesnya menjadi tiket laporan. Hal ini menyebabkan masuknya tiket-tiket "sampah" dari orang iseng atau pesan biasa (seperti "halo", "Info lc", dll) yang tidak relevan dengan laporan sarpras.

## Rencana Solusi: Filter Keyword (Trigger Word)
Untuk mencegah masuknya tiket iseng, besok kita akan menerapkan sistem **Kata Kunci (Keyword)**. 

### Mekanisme yang Direncanakan:
1. **Validasi Kata Kunci**: Bot hanya akan merespon dan membuat tiket jika pesan diawali atau mengandung kata kunci tertentu. Contoh: `!lapor`, `#LAPOR`, atau `Lapor:`.
2. **Abaikan Pesan Biasa**: Jika ada pesan masuk tanpa kata kunci tersebut, sistem webhook di Laravel akan langsung mengabaikannya dan tidak akan mengirimkan request ke OpenAI atau menyimpan tiket ke database.
3. **Auto-Reply Panduan (Opsional)**: Bot bisa diprogram untuk memberikan balasan otomatis berupa panduan penggunaan jika format laporan salah (misal: *"Format salah. Untuk membuat laporan, ketik: !lapor [keluhan fasilitas Anda]"*).

### Format Laporan yang Disarankan:
Agar memudahkan user, dapat diterapkan panduan format laporan seperti berikut:
```text
Ruangan : [Nama Ruangan/Lokasi]
Laporan : [Detail Keluhan/Kerusakan]
```

### Langkah Implementasi Esok Hari:
1. **Modifikasi Logic Webhook**: Mengedit controller yang menangani webhook Fonnte (misalnya `TicketWebhookController.php`).
2. **Penambahan Filter String**: Menambahkan logika `Str::startsWith()` atau Regex di awal script untuk memfilter pesan masuk.
3. **Pembersihan Database**: Mengosongkan kembali dummy tiket yang sudah terlanjur masuk agar sistem bersih saat diuji coba besok.

## Pembaruan Terkini: Penutupan Tiket dari WhatsApp
Mengingat tim Sarpras lebih sering bertugas menggunakan HP dan API webhook saat ini tidak menyertakan context pesan yang di-reply (*quoted message*) pada grup, proses penutupan tiket telah disederhanakan untuk kenyamanan (UX):
- Tim **tidak perlu lagi** mengetikkan kode lengkap seperti `#TK-00018`.
- Cukup balas dengan mengetikkan `selesai` atau `ok` diikuti dengan **angka tiketnya saja**.
- **Contoh**: `selesai 18` atau `ok 18`.
- Hal ini mengurangi salah ketik dan mempermudah tindakan respon cepat langsung dari HP.
- Pesan auto-reply dari sistem bot juga sudah diubah untuk mencantumkan petunjuk ringkas ini.

## Pembaruan Terkini: Conversation Bot & Anti-Spam (Intent Filter)
Sistem webhook di `TicketWebhookController.php` telah diperbarui dengan conversational intent detection:
1. **Penyaringan Sapaan / Chat Iseng:** Pesan seperti *"halo"*, *"p"*, sapaan waktu, atau pesan yang tidak terkait kerusakan fasilitas **tidak lagi dijadikan tiket**.
2. **Auto-Reply Panduan:** Bot langsung membalas secara interaktif memperkenalkan diri dan memberikan format pelaporan ringkas:
   ```text
   Ruangan : [Nama Ruangan]
   Laporan : [Kerusakan Fasilitas]
   ```
3. **Database Cleanup:** 11 tiket sampah yang sebelumnya masuk (seperti *"Pengguna menyapa"*, *"aril..."*, dsb.) telah dibersihkan dari database, menyisakan tiket laporan riil sehingga dashboard admin kembali rapi.

## Pembaruan Terkini: Tracking Petugas (Teknisi) Fleksibel
Sistem kini dilengkapi dengan kapabilitas untuk mencatat nama teknisi yang mengerjakan (menanggung jawabi) sebuah tiket secara *seamless* dan fleksibel, tanpa memerlukan setup divisi yang kaku:
1. **Deteksi Cerdas via WhatsApp (Regex):** Ketika teknisi membalas laporan di grup WA (misal: `"selesai 18 dani"` atau `"proses 18 - asep"`), bot akan secara cerdas memisahkan ID Tiket dan Nama Petugas ("Dani" / "Asep"). Jika hanya diketik `"ok 18"`, bot akan otomatis menarik nama profil pengirim dari WhatsApp.
2. **Fleksibilitas Database:** Menggunakan kolom teks bebas (`petugas`) di database, memungkinkan sistem berjalan lancar bagi tipe teknisi *all-rounder* (serabutan) tanpa mengharuskan pembuatan/mapping akun di sistem untuk masing-masing teknisi.
3. **Notifikasi Transparan:** Saat tiket diselesaikan, pelapor otomatis mendapat balasan WhatsApp yang mencantumkan nama teknisinya (Contoh: *"Perbaikan telah diselesaikan oleh: Dani."*).
4. **Admin Dashboard Terintegrasi:** Kolom "Petugas" telah dihadirkan dalam tabel *dashboard* (di bawah *badge* status). Admin juga dapat mengubah nama petugas dengan mudah lewat *inline edit*.
5. **Ekspor Laporan (PDF & Excel):** Laporan bulanan untuk Kepala Sekolah / Sarpras kini mencantumkan kolom "Petugas", sangat transparan untuk bahan evaluasi performa teknisi.

## Pembaruan Terkini: Perbaikan Logika Dashboard & UX (User Experience)
Berdasarkan pengujian langsung di Dashboard Admin, telah dilakukan dua penyesuaian kritis agar interaksi lebih intuitif:
1. **Perbaikan Logika Status "Perlu Respon":** Tiket dengan status `dibaca` kini dikategorikan ke dalam tab/filter **Perlu Respon** (bersama tiket `pending`), bukan lagi masuk ke "Dikerjakan". Hal ini karena tiket yang baru sekadar dibaca pada dasarnya belum dieksekusi atau diperbaiki, sehingga masih memerlukan respons mendesak. Sementara tab **Dikerjakan** kini eksklusif hanya untuk tiket bersatus `proses` (teknisi sedang bertugas).
2. **Smooth Scrolling pada Notifikasi Darurat:** Tombol **"Lihat Antrean ->"** pada banner merah notifikasi tiket darurat kini telah diperbaiki. Sebelumnya, tombol hanya melakukan filter tabel secara sembunyi-sembunyi di latar belakang. Kini, saat ditekan, layar akan melakukan *smooth scrolling* otomatis turun ke area tabel, sehingga admin langsung menyadari bahwa tabel telah berhasil difilter untuk menampilkan tiket mendesak tersebut.
