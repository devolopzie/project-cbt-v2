# Engineering Docs Sistem Aduanku.AI Terpadu Sekolah (Multi-Divisi)

**Nama Proyek:** Aduanku.AI — Sistem Pelaporan & E-Ticketing Terpadu SMK Wikrama Bogor (`ticketing-sekolah`)  
**Stack Teknologi:** PHP 8.3, Laravel 13, SQLite (15 Tabel & Trigger), Tailwind CSS CDN, ApexCharts, Chart.js, Laravel DomPDF, Google Gemini API (`gemini-3.5-flash-lite`), Bot Telegram (`@lapwik_bot`), WhatsApp Fonnte Native Webhook, Floating Web Chatbot

---

## 1. Objective

Membangun sistem pelaporan dan penanganan masalah sekolah multi-saluran (**Web Chatbot**, **Bot Telegram `@lapwik_bot`**, dan **WhatsApp Fonnte**) yang terintegrasi dengan AI Smart Router (**Google Gemini API + Hybrid Fallback lokal**). Sistem ini memastikan:
- Laporan kerusakan fasilitas dan **laporan barang hilang** diarahkan khusus ke divisi **Sarana & Prasarana (`SARPRAS`)** — dengan halaman publik khusus **`/barang-hilang`** untuk output barang hilang.
- Laporan barang temuan dan keamanan lingkungan diarahkan ke divisi **Keamanan (`KEAMANAN`)**.
- Aduan siswa, perundungan (*bullying*), dan konseling diarahkan ke divisi **Kesiswaan & BK (`KESISWAAN`)** dengan proteksi privasi otomatis (`is_confidential = true`).
- Seluruh tiket tersimpan di database relasional 15 tabel + SQLite Trigger dan dapat dikelola maupun ditambah/ubah/hapus secara manual melalui dashboard admin berbasis **Role-Based Access Control (RBAC)**.

---

## 2. Acceptance Criteria

1. Pesan masuk dari Telegram, WhatsApp, maupun Web Chatbot dideteksi otomatis apakah berupa sapaan/niat tanpa detail, perintah penyelesaian tiket (`Selesai <ID>`), permintaan konfirmasi detail, atau laporan valid. (**Terpenuhi**)
2. Laporan valid diklasifikasikan AI ke divisi `SARPRAS` (fasilitas + **Barang Hilang**), `KEAMANAN` (**Barang Temuan** & keamanan), atau `KESISWAAN` (rahasia `is_confidential = true`) dalam format JSON terstruktur dengan fallback lokal `smartHybridAnalyze()`. (**Terpenuhi**)
3. Penyimpanan tiket menggunakan `DB::transaction()` dan mengisi `users`, `wargas`, `tickets`, `ticket_histories`, `message_logs`, opsional `ticket_attachments`, serta salah satu tabel detail 1:1 (`ticket_sarpras_details`, `ticket_lost_found_details`, `ticket_kesiswaan_details`). (**Terpenuhi**)
4. Halaman publik **`/barang-hilang`** menampilkan seluruh output laporan **Barang Hilang** milik divisi **`SARPRAS`** secara terbuka (pencarian, filter status `Belum Ditemukan` / `Sudah Ditemukan`, foto barang), tanpa membocorkan tiket divisi lain maupun tiket rahasia BK. (**Terpenuhi**)
5. Dashboard admin (`/dashboard` & `/tiket`) mendukung **CRUD manual laporan** (`Route::resource('tiket', ...)`), update status + foto bukti multi-tahap, oper divisi (`super_admin`), serta export **CSV** & **PDF (DomPDF)** dengan RBAC `super_admin` vs `admin_divisi`. (**Terpenuhi**)
6. **Out of Scope:** Integrasi pembayaran pengadaan barang, manajemen stok suku cadang gudang, dan pengiriman pesan keluar nyata saat token gateway belum diisi atau jaringan terputus (ditangani aman via *fallback* & diuji via PHPUnit).

---

## 3. Table (Database Schema & Models)

Sistem menggunakan **15 tabel domain** + **1 Database Trigger SQLite (`trg_tickets_after_selesai`)** dengan relasi `1:1`, `1:N`, dan `Self-Referencing`:

### 3.1 `departments`
- **Model:** `App\Models\Department`
- **Migration:** `2026_11_29_000001_create_departments_and_categories_tables.php`
- **Relasi:** `hasMany(Category)`, `hasMany(User)`, `hasMany(Ticket)`

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | bigint unsigned | No | AUTO_INCREMENT | Primary Key |
| `code` | varchar(30) | No | - | Unique (`SARPRAS`, `KEAMANAN`, `KESISWAAN`) |
| `name` | varchar(100) | No | - | Nama resmi divisi |
| `description` | text | Yes | NULL | Deskripsi cakupan divisi |
| `whatsapp_group_id` | varchar(100) | Yes | NULL | ID Grup WhatsApp divisi |
| `telegram_chat_id` | varchar(100) | Yes | NULL | ID Chat/Grup Telegram divisi |
| `is_active` | boolean | No | `true` | Status aktif divisi |
| `created_at`, `updated_at` | timestamp | Yes | NULL | Timestamps |

### 3.2 `categories`
- **Model:** `App\Models\Category`
- **Migration:** `2026_11_29_000001_create_departments_and_categories_tables.php`
- **Relasi:** `belongsTo(Department)`, `hasMany(Ticket)`
- **Catatan Revisi:** Kategori **Barang Hilang** sekarang terhubung ke `SARPRAS`, sedangkan **Barang Temuan** tetap berada di `KEAMANAN`.

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | bigint unsigned | No | AUTO_INCREMENT | Primary Key |
| `department_id` | bigint unsigned | No | - | FK -> `departments.id` (`CASCADE`) |
| `name` | varchar(100) | No | - | Nama kategori laporan |
| `default_priority` | enum | No | `'Sedang'` | `Rendah`, `Sedang`, `Tinggi` |
| `sla_hours` | integer unsigned | No | `24` | Target batas waktu SLA (jam) |
| `is_confidential_default` | boolean | No | `false` | Default kerahasiaan kategori |
| `created_at`, `updated_at` | timestamp | Yes | NULL | Timestamps |

### 3.3 `locations` (Self-Referencing) & `school_assets`
- **Model:** `App\Models\Location`, `App\Models\SchoolAsset`
- **Migration:** `2026_11_29_000002_create_locations_and_school_assets_tables.php`
- **Relasi:** `Location` self-referencing via `parent_id` (`gedung` -> `lantai` -> `ruangan`), `SchoolAsset` `belongsTo(Location)`.

| Tabel | Kolom Utama | Keterangan |
| --- | --- | --- |
| `locations` | `id`, `parent_id` (FK -> `locations.id` `SET NULL`), `code`, `name`, `type` (`gedung`/`lantai`/`ruangan`) | Hierarki lokasi sekolah |
| `school_assets` | `id`, `location_id` (FK `SET NULL`), `asset_code`, `name`, `category`, `condition` (`baik`/`rusak_ringan`/`rusak_berat`/`perbaikan`) | Master inventaris aset sekolah |

### 3.4 `users`
- **Model:** `App\Models\User`
- **Migration:** `0001_01_01_000000_create_users_table.php`, `2026_11_29_000003_update_users_wargas_and_tickets_for_multidivisi.php`
- **Relasi:** `belongsTo(Department)`, `hasMany(Ticket, 'user_id')`, `hasMany(Ticket, 'assigned_to')`

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | bigint unsigned | No | AUTO_INCREMENT | Primary Key |
| `name` | varchar(255) | No | - | Nama lengkap pengguna |
| `email` | varchar(255) | No | - | Unique email login |
| `password` | varchar(255) | No | - | Password ter-hash |
| `phone_number` | varchar(255) | Yes | NULL | Nomor WhatsApp |
| `telegram_chat_id` | varchar(64) | Yes | NULL | Unique ID chat Telegram pelapor |
| `role` | varchar(255) | No | `'siswa'` | `super_admin`, `admin_divisi`, `guru`, `siswa` |
| `department_id` | bigint unsigned | Yes | NULL | FK -> `departments.id` (`SET NULL`) |
| `nomor_induk` | varchar(255) | Yes | NULL | NIS / NIP / Nomor Induk |

### 3.5 `wargas`
- **Model:** `App\Models\Warga`
- **Migration:** `2026_09_18_052955_create_wargas_table.php`, `2026_11_29_000003_update_users_wargas_and_tickets_for_multidivisi.php`
- **Kolom:** `id`, `nomor_induk` (unique), `nama_lengkap`, `posisi` (`Siswa`/`Guru`/`Staf`), `phone_number`, `telegram_chat_id`, `deleted_at` (SoftDeletes).

### 3.6 `tickets`
- **Model:** `App\Models\Ticket`
- **Migration:** `2026_09_16_140459_create_tickets_table.php` s/d `2026_11_29_000003_update_users_wargas_and_tickets_for_multidivisi.php`
- **Relasi:** `belongsTo(User)`, `belongsTo(Department)`, `belongsTo(Category)`, `belongsTo(User, 'assigned_to')`, `hasMany(TicketHistory)`, `hasMany(TicketTransfer)`, `hasMany(TicketAttachment)`, `hasMany(MessageLog)`, `hasOne(TicketFeedback)`, `hasOne(TicketSarprasDetail)`, `hasOne(TicketLostFoundDetail)`, `hasOne(TicketKesiswaanDetail)`.

| Kolom | Tipe | Null | Default | Keterangan |
| --- | --- | --- | --- | --- |
| `id` | bigint unsigned | No | AUTO_INCREMENT | Primary Key (`#TK-00001` via accessor `kode_tiket`) |
| `user_id` | bigint unsigned | No | - | FK -> `users.id` (`CASCADE`) |
| `department_id` | bigint unsigned | Yes | NULL | FK -> `departments.id` (`SET NULL`) |
| `category_id` | bigint unsigned | Yes | NULL | FK -> `categories.id` (`SET NULL`) |
| `kategori` | varchar(255) | No | - | Nama kategori laporan |
| `ruangan` | varchar(255) | No | - | Nama ruangan / area |
| `lokasi` | varchar(255) | Yes | NULL | Path hierarki lokasi / area kejadian |
| `masalah_asli` | text | No | - | Pesan asli dari pelapor |
| `masalah_baku` | text | No | - | Kalimat laporan hasil pembakuan AI / input manual |
| `prioritas` | enum | No | `'Sedang'` | `Rendah`, `Sedang`, `Tinggi` |
| `foto` | varchar(255) | Yes | NULL | Path foto utama di `storage/public` |
| `status` | enum | No | `'pending'` | `pending`, `dibaca`, `proses`, `selesai` |
| `petugas` | varchar(255) | Yes | NULL | Nama petugas penanggung jawab |
| `assigned_to` | bigint unsigned | Yes | NULL | FK -> `users.id` (`SET NULL`) |
| `rangkuman_ai` | text | Yes | NULL | Ringkasan hasil analisis AI |
| `group_id` | varchar(255) | Yes | NULL | ID grup chat sumber (jika grup) |
| `source_channel` | enum | No | `'telegram'` | `whatsapp`, `telegram`, `web` |
| `is_confidential` | boolean | No | `false` | Penanda laporan rahasia (BK/Kesiswaan) |
| `sla_due_at` | timestamp | Yes | NULL | Batas waktu penyelesaian SLA |
| `resolved_at` | timestamp | Yes | NULL | Diisi aplikasi & Trigger saat `selesai` |

### 3.7 `ticket_histories`, `ticket_transfers`, `message_logs`, `ticket_attachments`, `ticket_feedbacks`
- **`ticket_histories`:** Riwayat aksi tiket (`ticket_id`, `action_by`, `action`, `notes`).
- **`ticket_transfers`** (`2026_11_29_000004`): Audit disposisi antar-divisi (`ticket_id`, `from_department_id`, `to_department_id`, `transferred_by`, `reason`).
- **`message_logs`** (`2026_11_29_000006`): Log komunikasi multi-channel (`ticket_id`, `channel`, `direction`, `sender_identifier`, `sender_name`, `message_body`, `ai_provider`, `detected_department`, `ai_response_json`, `response_time_ms`, `delivery_status`). Pesan rahasia otomatis disensor.
- **`ticket_attachments`** (`2026_11_29_000007`): Foto bukti bertahap (`stage`: `before`/`progress`/`after`, `file_path`, `caption`).
- **`ticket_feedbacks`** (`2026_11_29_000007`): Rating 1-5 bintang dan ulasan pelapor pada tiket `selesai`.

### 3.8 Tabel Detail Spesifik 1:1 & Trigger SQLite
Migration `2026_11_29_000005_create_ticket_detail_tables.php` mendefinisikan 3 tabel detail dengan **UNIQUE FK `ticket_id -> tickets.id` (`CASCADE`)**:
- **`ticket_sarpras_details`** (`App\Models\TicketSarprasDetail`): `location_id`, `school_asset_id`, `nama_aset`, `kode_aset`, `tingkat_kerusakan` (`ringan`/`sedang`/`berat`), `estimasi_biaya`.
- **`ticket_lost_found_details`** (`App\Models\TicketLostFoundDetail`): `jenis_laporan` (`hilang`/`temuan`), `nama_barang`, `ciri_barang`, `lokasi_kejadian`, `claim_status` (`unclaimed`/`claimed`), `claimed_by`, `claimed_at`. *(Dipakai oleh **`SARPRAS`** untuk **Barang Hilang** dan **`KEAMANAN`** untuk **Barang Temuan**).*
- **`ticket_kesiswaan_details`** (`App\Models\TicketKesiswaanDetail`): `jenis_kasus`, `tingkat_kerahasiaan` (`rahasia`/`sangat_rahasia`), `butuh_konseling` (boolean), `pelapor_anonim` (boolean), `catatan_bk`.
- **SQLite Trigger (`2026_11_29_000008_create_ticket_resolved_trigger.php`):** Trigger `trg_tickets_after_selesai` (`AFTER UPDATE OF status ON tickets WHEN NEW.status = 'selesai' AND OLD.status <> 'selesai'`) otomatis mengisi `resolved_at`, mengubah `ticket_lost_found_details.claim_status = 'claimed'`, dan mencatat `status_resolved_trigger` di `ticket_histories`.

---

## 4. Controller & Route

### 4.1 Daftar Controller, Console & Service Utama
- **`App\Http\Controllers\PublicPortalController`**: `index()`, `barangHilang()`, `lacakTiket()`, `storeFeedback()`, `webChat()`
- **`App\Services\TicketIntakeService`**: `processIncomingMessage()`, `completeTicketByCommand()` (satu pintu inti untuk Web, Telegram, WhatsApp)
- **`App\Services\AiTicketClassifierService`**: `detectConversationalReply()`, `analyze()`, `callGemini()`, `smartHybridAnalyze()`
- **`App\Services\TelegramBotService` & `FonnteService`**: Pengiriman pesan, download foto Telegram, serta worker CLI `php artisan telegram:poll` (`TelegramPollCommand`)
- **`App\Http\Controllers\Api\TicketWebhookController`**: `telegramWebhook()`, `fonnteWebhook()`, `complete()`
- **`App\Http\Controllers\AdminDashboardController`**: `index()`, `updateStatus()`, `transferDepartment()`, `exportCsv()`, `exportPdf()`, `statistik()`
- **`App\Http\Controllers\Admin\TiketController`**: `index()`, `store()`, `update()`, `destroy()` (CRUD manual semua divisi)
- **`App\Http\Controllers\Admin\WargaController`**: `index()`, `store()`, `update()`, `destroy()`
- **`App\Http\Controllers\Admin\LogPesanController`** & **`AdminAuthController`**: Audit log AI & autentikasi + Demo Switcher

### 4.2 Tabel Route Penting

| Method | URI | Controller @ Method | Route Name | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/` | `PublicPortalController@index` | `home` | `web` |
| GET | `/barang-hilang` | `PublicPortalController@barangHilang` | `barang_hilang` | `web` |
| GET | `/lacak-tiket` | `PublicPortalController@lacakTiket` | `lacak_tiket` | `web` |
| POST | `/lacak-tiket/{ticket}/feedback` | `PublicPortalController@storeFeedback` | `lacak_tiket.feedback` | `web` |
| POST | `/web-chat` | `PublicPortalController@webChat` | `web_chat` | `web` |
| GET / POST | `/login` | `AdminAuthController@showLoginForm` / `login` | `login` | `web` |
| POST | `/login/demo` | `AdminAuthController@demoLogin` | `login.demo` | `web` |
| POST | `/logout` | `AdminAuthController@logout` | `logout` | `web` |
| GET | `/dashboard` | `AdminDashboardController@index` | `dashboard` | `auth`, `AdminMiddleware` |
| POST | `/dashboard/tickets/{id}/status` | `AdminDashboardController@updateStatus` | `dashboard.updateStatus` | `auth`, `AdminMiddleware` |
| POST | `/dashboard/tickets/{id}/transfer` | `AdminDashboardController@transferDepartment` | `dashboard.transferDepartment` | `auth`, `AdminMiddleware` |
| GET | `/dashboard/export/csv` | `AdminDashboardController@exportCsv` | `dashboard.exportCsv` | `auth`, `AdminMiddleware` |
| GET | `/dashboard/export/pdf` | `AdminDashboardController@exportPdf` | `dashboard.exportPdf` | `auth`, `AdminMiddleware` |
| GET | `/statistik` | `AdminDashboardController@statistik` | `statistik` | `auth`, `AdminMiddleware` |
| RESOURCE | `/tiket` | `Admin\TiketController` (`index`, `store`, `update`, `destroy`) | `tiket.*` | `auth`, `AdminMiddleware` |
| RESOURCE | `/warga` | `Admin\WargaController` (except `create`, `show`, `edit`) | `warga.*` | `auth`, `AdminMiddleware` |
| GET | `/log-pesan` | `Admin\LogPesanController@index` | `log_pesan.index` | `auth`, `AdminMiddleware` |
| POST | `/api/webhook/telegram` | `TicketWebhookController@telegramWebhook` | `webhook.telegram` | `api` |
| POST | `/api/webhook/fonnte` | `TicketWebhookController@fonnteWebhook` | `webhook.fonnte` | `api` |
| POST | `/api/webhook/tickets/complete` | `TicketWebhookController@complete` | `webhook.complete` | `api` |

### 4.3 Validasi & Hak Akses
- **Validasi Input:** `ruangan` `required|string|max:120`, `prioritas` `required|in:Rendah,Sedang,Tinggi`, `status` `required|in:pending,dibaca,proses,selesai`, `masalah_asli` `required|string|max:2000`, `foto` `nullable|image|max:4096`, `rating` `required|integer|min:1|max:5`.
- **Hak Akses:** `AdminMiddleware` memastikan `Auth::check() && Auth::user()->isAdmin()`. Scope `Ticket::forAdmin($user)` membatasi `admin_divisi` pada `department_id` miliknya sendiri, sedangkan `TiketController::update()` dan `destroy()` menolak akses lintas divisi (`403 Forbidden`).

---

## 5. View (Blade) & Aset Frontend

- `resources/views/layouts/frontend.blade.php`: Master layout portal publik **Aduanku.AI** (tema *Institutional Light*, Lenis smooth scroll, animasi `.reveal-up`, `.bg-dot-grid`, `.bg-blueprint-dark`, navigasi ke Beranda & **`/barang-hilang`**).
- `resources/views/welcome.blade.php` + `public/js/chatbot.js` + `public/js/mascot.js`: Beranda **full-screen** (Hero dengan `public/images/hero-bg.jpg`, Tentang, 4 Kartu Flip 3D Divisi, Alur Layanan Dark Blueprint, Pelacakan Real-Time + Form Rating, serta Floating Web Chatbot).
- `resources/views/barang_hilang.blade.php` + `public/images/lost-found-banner.jpg`: **Halaman Publik Barang Hilang (Sarpras)** dengan banner hero biru royal, kolom pencarian & filter status (`Belum Ditemukan` / `Sudah Ditemukan`), kartu item lengkap dengan foto/ikon, lokasi, dan link detail tiket.
- `resources/views/layouts/admin.blade.php`: Master layout panel admin (*Clean Light SaaS Workspace*) dengan indikator role & divisi.
- `resources/views/admin/dashboard.blade.php`, `admin/tiket/index.blade.php`, & `admin/tiket/_modals.blade.php`: Pusat kendali, grafik tren ApexCharts, tabel tiket, detail & lampiran foto multi-tahap, oper divisi, export CSV/PDF (`admin/export_pdf.blade.php`), serta modal **CRUD Manual Tiket** untuk semua divisi.
- `resources/views/admin/statistik.blade.php`, `admin/warga/index.blade.php`, `admin/log_pesan/index.blade.php`, serta `auth/login.blade.php` & `register.blade.php`.

---

## 6. Flow

1. **Pesan Masuk Multi-Channel:** Warga mengirim laporan lewat Floating Web Chatbot (`POST /web-chat`), Bot Telegram (`@lapwik_bot` via `telegram:poll` atau `POST /api/webhook/telegram`), atau WhatsApp Fonnte (`POST /api/webhook/fonnte`).
2. **Filter Percakapan & Konfirmasi Interaktif:**
   - Web Chatbot mengecek sapaan lewat `detectConversationalReply()` dan menanyakan kelengkapan foto bukti berbasis Session (`web_chat_pending_report`) sebelum membuat tiket.
   - `TicketIntakeService::processIncomingMessage()` menangani `/start`, perintah petugas `Selesai <ID>`, serta konfirmasi detail lokasi/waktu/foto berbasis Cache (`intake_pending_...`) untuk seluruh divisi pada saluran Telegram/WhatsApp.
3. **Klasifikasi AI & Routing Khusus Barang Hilang:** `AiTicketClassifierService::analyze()` memanggil Google Gemini API (`gemini-3.5-flash-lite`) dengan fallback `smartHybridAnalyze()`:
   - Kerusakan fasilitas & **Barang Hilang** -> **`SARPRAS`** (laporan barang hilang otomatis muncul di halaman publik **`/barang-hilang`**).
   - **Barang Temuan** & keamanan lingkungan -> **`KEAMANAN`**.
   - Bullying, kedisiplinan, & konseling -> **`KESISWAAN`** (`is_confidential = true`).
4. **Penyimpanan Transaksional:** `DB::transaction()` membuat/mencocokkan pelapor, menyimpan `Ticket`, membuat detail 1:1 (`TicketLostFoundDetail` untuk barang hilang/temuan, `TicketSarprasDetail` untuk aset Sarpras, atau `TicketKesiswaanDetail` untuk BK), serta mencatat `TicketHistory`, `TicketAttachment`, dan `MessageLog`.
5. **Pengelolaan Admin & Trigger Otomatis:** Admin di `/dashboard` atau `/tiket` dapat menambah/mengedit/menghapus tiket secara manual atau mengubah status ke `selesai` (otomatis memicu `trg_tickets_after_selesai` sehingga `claim_status` berubah menjadi `claimed` dan status di **`/barang-hilang`** langsung berubah menjadi **Sudah Ditemukan**).

---

## 7. Code

Contoh **Query Halaman Publik Barang Hilang (Khusus Sarpras)** di `PublicPortalController::barangHilang()`:

```php
$sarpras = Department::where('code', 'SARPRAS')->first();

$tickets = Ticket::publicVisible()
    ->with(['user', 'department', 'lostFoundDetail', 'attachments'])
    ->when($sarpras, fn ($q) => $q->where('department_id', $sarpras->id))
    ->where(function ($q) {
        $q->where('kategori', 'like', '%Barang Hilang%')
            ->orWhereHas('lostFoundDetail', fn ($d) => $d->where('jenis_laporan', 'hilang'));
    })
    ->latest()
    ->get();
```

Contoh **CRUD Manual Tiket Multi-Divisi dengan RBAC** di `TiketController::store()` & `ensureDivisionDetail()`:

```php
$departmentId = $user->isSuperAdmin()
    ? (int) $validated['department_id']
    : (int) ($user->department_id ?: $validated['department_id']);

$department = Department::findOrFail($departmentId);

$ticket = DB::transaction(function () use ($user, $department, $category, $validated, $fotoPath, $request) {
    $ticket = Ticket::create([
        'user_id' => $user->id,
        'department_id' => $department->id,
        'category_id' => $category?->id,
        'kategori' => $category?->name ?? 'Laporan Manual',
        'ruangan' => trim($validated['ruangan']),
        'prioritas' => $validated['prioritas'],
        'masalah_asli' => trim($validated['masalah_asli']),
        'status' => 'pending',
        'source_channel' => 'web',
    ]);
    $this->ensureDivisionDetail($ticket, $department->code);
    return $ticket;
});
```

---

## 8. Edge Cases

1. **Gemini API Timeout / SSL Error / Offline:** Ditangani oleh blok `try/catch` di `AiTicketClassifierService::analyze()` yang otomatis turun ke `smartHybridAnalyze()`.
2. **Sapaan atau Niat Lapor Tanpa Detail ("halo", "mau laporan"):** Dicegat oleh `detectConversationalReply()` sehingga tidak menghasilkan tiket kosong di database.
3. **Laporan Rahasia (Bullying / Konseling BK) pada Portal Publik & `/barang-hilang`:** `Ticket::publicVisible()` wajib menyaring `is_confidential = false`, `message_logs` menyensor isi pesan, dan `/lacak-tiket` menyensor lokasi serta masalah asli.
4. **Barang Hilang vs Barang Temuan:** `AiTicketClassifierService` dan `TicketIntakeService::createDepartmentDetail()` memisahkan `Barang Hilang` ke `SARPRAS` (tampil di `/barang-hilang` dengan `TicketLostFoundDetail`), sementara `Barang Temuan` tetap ke `KEAMANAN` dan tidak tercampur di `/barang-hilang`.
5. **Akses Lintas Divisi pada CRUD Manual:** `TiketController::update()` dan `destroy()` memvalidasi kepemilikan `department_id` dan mengembalikan `403` untuk admin divisi lain.

---

## 9. Testing

Pengujian otomatis dijalankan melalui **PHPUnit (`tests/Feature/HelpdeskMultiDivisiTest.php`)** dengan hasil **7/7 tests passed, 69 assertions**:

1. `test_webhook_rejects_invalid_secret_and_accepts_valid_telegram_and_fonnte`: Validasi secret webhook Telegram/Fonnte (`401` jika salah), klasifikasi `SARPRAS` & `KESISWAAN` rahasia (`is_confidential = true` + sensor `message_logs`), serta filter sapaan.
2. `test_sqlite_trigger_sets_resolved_claimed_and_history_on_complete`: Verifikasi trigger `trg_tickets_after_selesai` saat tiket berubah ke `selesai`.
3. `test_public_register_cannot_create_admin_and_rbac_enforces_department_scope`: Verifikasi register publik role `siswa`, scope RBAC (`super_admin` melihat 6 tiket seed vs `sarpras` melihat 3 tiket seed), `403` oper divisi ilegal, dan audit `ticket_transfers`.
4. `test_public_portal_hides_and_censors_confidential_tickets_and_accepts_feedback`: Beranda `/` dan `/lacak-tiket?ticket_id=5` menyensor tiket rahasia BK dan menerima rating feedback pada tiket selesai.
5. `test_admin_dashboard_sqlite_charts_and_dompdf_export`: Verifikasi `/dashboard`, `/statistik`, `/warga`, `/tiket`, `/log-pesan`, dan export PDF DomPDF (`%PDF-`).
6. `test_manual_ticket_crud_works_across_all_divisions_with_rbac`: Verifikasi Create, Update, Delete manual di `SARPRAS`, `KEAMANAN`, dan `KESISWAAN` beserta proteksi `403` lintas divisi.
7. `test_barang_hilang_routes_to_sarpras_and_renders_dedicated_page`: Verifikasi laporan kehilangan otomatis masuk `SARPRAS` (`Barang Hilang` + `TicketLostFoundDetail`) dan halaman publik `GET /barang-hilang` (`200 OK` tanpa login) menampilkan daftar barang hilang Sarpras serta menyembunyikan barang temuan Keamanan & tiket rahasia BK.

---

## 10. Deployment

1. Install dependency: `composer install --no-dev --optimize-autoloader`
2. Konfigurasi `.env`: `APP_URL`, `DB_CONNECTION=sqlite`, `GEMINI_API_KEY`, `GEMINI_MODEL=gemini-3.5-flash-lite`, `TELEGRAM_BOT_TOKEN`, `TELEGRAM_WEBHOOK_SECRET`, `FONNTE_TOKEN`, `FONNTE_WEBHOOK_SECRET`.
3. Jalankan migrasi & seeder: `php artisan migrate --force && php artisan db:seed --force`
4. Buat symlink storage untuk foto bukti: `php artisan storage:link`
5. Bersihkan cache: `php artisan optimize:clear`
6. Untuk demo lokal Bot Telegram tanpa HTTPS publik, jalankan `php artisan telegram:poll`.

---

## 11. Changelog & Catatan

- **16-22 Sep 2026:** Inisiasi proyek Laravel 13, tabel `users`, `tickets`, `ticket_histories`, `wargas`, dan dashboard awal.
- **16-25 Nov 2026:** Upgrade arsitektur menjadi Multi-Divisi AI Router (Google Gemini API + fallback hybrid), RBAC `super_admin` vs `admin_divisi`, serta penyusunan Engineering Docs awal.
- **29 Nov - 02 Des 2026:** Perluasan skema menjadi **15 tabel + SQLite Trigger (`trg_tickets_after_selesai`)**, integrasi **Bot Telegram `@lapwik_bot` (`telegram:poll`) + Floating Web Chatbot (`POST /web-chat`)**, dan export **PDF resmi via Laravel DomPDF**.
- **03 Des 2026:** Redesign portal publik menjadi *Clean Institutional Light* + full-screen section (`hero-bg.jpg`), penyederhanaan controller & `welcome.blade.php` (ekstrak `mascot.js` & `chatbot.js`), penambahan **CRUD manual laporan semua divisi**, konfirmasi interaktif bot, serta rebrand dari Helpdesk.AI menjadi **Aduanku.AI**.
- **04 Des 2026:** Pemindahan routing **Barang Hilang** khusus ke divisi **`SARPRAS`** dan pembuatan **halaman publik `/barang-hilang`** (`PublicPortalController@barangHilang` + `barang_hilang.blade.php` dengan banner & filter status) lengkap dengan update test PHPUnit (`7/7 passed`).

---

## 12. Definition of Done

- [x] Seluruh Acceptance Criteria terpenuhi dan terverifikasi lewat **7/7 test PHPUnit (`HelpdeskMultiDivisiTest`)**.
- [x] Routing AI & database untuk **Barang Hilang khusus `SARPRAS`** dan halaman publik **`/barang-hilang`** berjalan sesuai revisi terbaru.
- [x] CRUD manual tiket semua divisi dan proteksi privasi `is_confidential` terverifikasi aman.
- [x] Dokumen Engineering Docs lokal dan Google Docs telah diperbarui sesuai kondisi kode terbaru.

# Card Revisi: Halaman Publik Barang Hilang (Sarpras), CRUD Manual & Rebrand Aduanku.AI

**Tanggal Revisi:** 04 Desember 2026 | **Nama Fitur:** Halaman Publik Output Barang Hilang Khusus Sarpras (`/barang-hilang`), CRUD Manual Tiket Multi-Divisi, Rebrand Aduanku.AI, & Penguatan Bot Interaktif

### R1. Objective (Revisi)
Memisahkan laporan kehilangan barang agar seluruhnya ditangani khusus oleh **Divisi Sarana & Prasarana (`SARPRAS`)** dan menyediakan **halaman publik khusus (`/barang-hilang`)** sehingga seluruh warga sekolah dapat langsung melihat daftar barang hilang terbaru tanpa perlu login dashboard admin. Sekaligus menambahkan **CRUD manual tiket** untuk semua divisi, konfirmasi interaktif bot, penyederhanaan kode frontend (`welcome.blade.php`), dan rebrand portal menjadi **Aduanku.AI**.

### R2. Acceptance Criteria (Revisi)
1. Setiap laporan kehilangan barang dari **Web Chatbot (`POST /web-chat`)**, **Bot Telegram (`@lapwik_bot`)**, maupun **CRUD Manual** otomatis masuk ke divisi **`SARPRAS`** dengan kategori **`Barang Hilang`** dan menyimpan detail `ticket_lost_found_details`. (**Terpenuhi**)
2. Halaman publik **`GET /barang-hilang`** dapat diakses tanpa login, menampilkan daftar laporan barang hilang milik **`SARPRAS`**, menyediakan pencarian & filter status (`Belum Ditemukan` / `Sudah Ditemukan`), serta tidak menampilkan tiket `Barang Temuan` (`KEAMANAN`) ataupun tiket rahasia `is_confidential = true` (`KESISWAAN`). (**Terpenuhi**)
3. Halaman admin `/dashboard` dan `/tiket` menyediakan tombol **+ Buat Laporan**, **Edit**, dan **Hapus** (`Route::resource('tiket', ...)`) dengan proteksi RBAC per divisi (`403` untuk akses lintas divisi). (**Terpenuhi**)
4. Seluruh antarmuka web, panel admin, PDF export, dan balasan bot menampilkan nama brand **Aduanku.AI**. (**Terpenuhi**)

### R3. Table (Dampak Skema & Data)
Revisi ini tetap menggunakan **15 tabel + Trigger `trg_tickets_after_selesai`** yang sama tanpa menambah tabel baru, dengan penyesuaian relasi data berikut:

| Tabel / Trigger | Penyesuaian pada Revisi | Keterangan |
| --- | --- | --- |
| `categories` | Kategori `Barang Hilang` dipindah ke `department_id` milik `SARPRAS` | `Barang Temuan` tetap di `KEAMANAN` |
| `tickets` | Tiket `Barang Hilang` menggunakan `department_id = SARPRAS` & `is_confidential = false` | Otomatis tampil di `/barang-hilang` via scope `publicVisible()` |
| `ticket_lost_found_details` | Diisi juga ketika `SARPRAS` menerima tiket kategori `Barang Hilang` | Menyimpan `nama_barang`, `ciri_barang`, `lokasi_kejadian`, `claim_status` |
| `trg_tickets_after_selesai` | Saat status diubah jadi `selesai` di Sarpras, `claim_status` otomatis jadi `claimed` | Status kartu di `/barang-hilang` otomatis berubah jadi **Sudah Ditemukan** |

### R4. Controller & Route (Revisi)

| Method | URI | Controller @ Method | Route Name | Akses |
| --- | --- | --- | --- | --- |
| GET | `/barang-hilang` | `PublicPortalController@barangHilang` | `barang_hilang` | Publik (`web`) |
| POST | `/tiket` | `Admin\TiketController@store` | `tiket.store` | `auth`, `AdminMiddleware` |
| PUT/PATCH | `/tiket/{tiket}` | `Admin\TiketController@update` | `tiket.update` | `auth`, `AdminMiddleware` |
| DELETE | `/tiket/{tiket}` | `Admin\TiketController@destroy` | `tiket.destroy` | `auth`, `AdminMiddleware` |

- **Layanan Terkait:** `AiTicketClassifierService::callGemini()` & `smartHybridAnalyze()` mengarahkan kata kunci kehilangan ke `SARPRAS`; `TicketIntakeService::createDepartmentDetail()` & `TiketController::ensureDivisionDetail()` memastikan `TicketLostFoundDetail` ikut terbuat.

### R5. View (Blade & Asset Baru)
- `resources/views/barang_hilang.blade.php`: Halaman publik baru dengan banner biru royal (`public/images/lost-found-banner.jpg`), bar pencarian & filter status, grid kartu output laporan barang hilang Sarpras, serta kartu ringkasan status.
- `resources/views/layouts/frontend.blade.php`: Penambahan link menu **Barang Hilang** di navbar desktop, drawer mobile, dan footer, serta utilitas visual `.bg-dot-grid`, `.bg-blueprint-dark`, dan `.reveal-up`.
- `resources/views/welcome.blade.php`, `public/js/mascot.js`, `public/js/chatbot.js`, `public/images/hero-bg.jpg`: Penyederhanaan tampilan menjadi full-screen sections + pemisahan JS.
- `resources/views/admin/tiket/_modals.blade.php`, `admin/tiket/index.blade.php`, `admin/dashboard.blade.php`: Modal Tambah & Edit tiket manual lintas divisi.

### R6. Flow (Alur Fitur Revisi)
1. Pelapor mengirim laporan kehilangan barang (misal *"Saya kehilangan dompet di kantin"*) melalui Web Chatbot atau Telegram `@lapwik_bot`.
2. Sistem menanyakan kelengkapan detail/foto bukti, lalu `AiTicketClassifierService` mengklasifikasikan ke **`SARPRAS`** kategori **`Barang Hilang`**.
3. `TicketIntakeService` menyimpan tiket ke tabel `tickets` dan detail barang ke `ticket_lost_found_details` dalam `DB::transaction()`.
4. Tiket otomatis muncul pada halaman publik **`/barang-hilang`** dengan lencana **Belum Ditemukan**.
5. Saat Admin Sarpras mengubah status tiket menjadi `selesai` di `/dashboard` atau `/tiket`, Trigger SQLite memperbarui `claim_status` menjadi `claimed` dan halaman **`/barang-hilang`** otomatis menampilkan status **Sudah Ditemukan**.

### R7. Code (Cuplikan Fitur Revisi)
Cuplikan query output publik barang hilang Sarpras di `PublicPortalController::barangHilang()`:

```php
$sarpras = Department::where('code', 'SARPRAS')->first();

$tickets = Ticket::publicVisible()
    ->with(['user', 'department', 'lostFoundDetail', 'attachments'])
    ->when($sarpras, fn ($q) => $q->where('department_id', $sarpras->id))
    ->where(function ($q) {
        $q->where('kategori', 'like', '%Barang Hilang%')
            ->orWhereHas('lostFoundDetail', fn ($d) => $d->where('jenis_laporan', 'hilang'));
    })
    ->latest()
    ->get();
```

### R8. Edge Cases (Revisi)
1. **Barang Temuan vs Barang Hilang:** Kata kunci penemuan (*"nemu"*, *"menemukan"*, *"temuan"*) tetap masuk ke `KEAMANAN`, sehingga tidak ikut muncul di `/barang-hilang`.
2. **Tiket Rahasia BK (`is_confidential = true`):** Disaring oleh scope `Ticket::publicVisible()` agar tidak pernah bocor ke halaman publik `/barang-hilang`.
3. **CRUD Manual Kategori Barang Hilang:** `TiketController::ensureDivisionDetail()` mendeteksi kategori mengandung kata `hilang` untuk otomatis membuat `TicketLostFoundDetail` meski diinput manual.

### R9. Testing (Revisi)
Hasil eksekusi `vendor\bin\phpunit tests\Feature\HelpdeskMultiDivisiTest.php`: **7/7 tests passed, 69 assertions**, khususnya 2 skenario pengujian revisi terbaru:
1. `test_manual_ticket_crud_works_across_all_divisions_with_rbac` — verifikasi `POST/PUT/DELETE /tiket` di `SARPRAS`, `KEAMANAN`, `KESISWAAN`, dan penolakan `403` lintas divisi.
2. `test_barang_hilang_routes_to_sarpras_and_renders_dedicated_page` — verifikasi laporan kehilangan via chatbot masuk `SARPRAS` (`Barang Hilang`), tampil di `GET /barang-hilang` (`200 OK` tanpa login), dan menyembunyikan `Barang Temuan` Keamanan serta tiket rahasia BK.

### R10. Deployment (Revisi)
1. Pastikan file gambar aset baru tersedia di `public/images/hero-bg.jpg` dan `public/images/lost-found-banner.jpg`.
2. Jalankan `php artisan db:seed` (untuk fresh install) atau sinkronisasi kategori `Barang Hilang` ke `department_id` milik `SARPRAS`, lalu `php artisan optimize:clear`.

### R11. Changelog (Revisi)
- **03 Des 2026:** Rebrand `Helpdesk.AI` -> `Aduanku.AI`, CRUD manual tiket semua divisi (`TiketController` + `_modals.blade.php`), penyederhanaan `welcome.blade.php` + full-screen layout.
- **04 Des 2026:** Routing khusus `Barang Hilang` ke `SARPRAS` + pembuatan halaman publik `/barang-hilang` (`PublicPortalController@barangHilang` & `barang_hilang.blade.php`) + verifikasi PHPUnit (`7/7 passed`).

### R12. Definition of Done (Revisi)
- [x] Routing `Barang Hilang` khusus `SARPRAS` aktif di AI Classifier, Intake Service, Seeder, dan CRUD Manual.
- [x] Halaman publik `/barang-hilang` tampil dengan layout baru sesuai referensi desain dan terverifikasi `200 OK`.
- [x] Seluruh 7 test PHPUnit (`69 assertions`) lulus tanpa error dan Google Docs siap dibagikan per bagian revisi.
