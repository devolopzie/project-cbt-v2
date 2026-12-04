# Addendum Engineering Docs (Update 15 Tabel, Trigger, DomPDF & Multi-Channel)

Catatan pembaruan untuk disinkronkan ke dokumen Engineering Docs (PDF 25 Nov 2026):

1. **Brand & Skema Database Diperluas (Aduanku.AI — 15 Tabel Domain SQLite):**
   - 11 tabel inti: `departments`, `categories`, `locations` (self-referencing), `users`, `wargas`, `tickets`, `ticket_histories`, `ticket_transfers`, `ticket_sarpras_details`, `ticket_lost_found_details`, `ticket_kesiswaan_details`.
   - 4 tabel pelengkap terintegrasi UI:
     - `school_assets` (master inventaris aset per lokasi, direferensi oleh `ticket_sarpras_details`).
     - `message_logs` (audit pesan multi-channel Telegram/WhatsApp + provider AI `gemini`/`hybrid_fallback` + latency ms, dipakai halaman `/log-pesan`).
     - `ticket_attachments` (lampiran multi-tahap `before`/`progress`/`after`).
     - `ticket_feedbacks` (rating 1–5 bintang + ulasan pelapor di `/lacak-tiket` & KPI `/statistik`).
2. **Database Trigger SQLite (`2026_11_29_000008_create_ticket_resolved_trigger.php`):**
   - Trigger `trg_tickets_after_selesai` (`AFTER UPDATE OF status ON tickets WHEN NEW.status = 'selesai'`) otomatis mengisi `resolved_at`, mengubah `ticket_lost_found_details.claim_status = 'claimed'`, dan mencatat `status_resolved_trigger` di `ticket_histories`.
3. **Export PDF Resmi (`barryvdh/laravel-dompdf` v3.1.2):**
   - `AdminDashboardController::exportPdf()` kini memakai `Barryvdh\DomPDF\Facade\Pdf::loadView('admin.export_pdf', ...)->setPaper('a4', 'landscape')->download(...)`, dan `exportCsv()` memakai streaming `fputcsv()` UTF-8 BOM.
4. **Multi-Channel Gateway (Telegram Bot + WhatsApp Fonnte Native + Web Chatbot):**
   - `POST /api/webhook/telegram` + `php artisan telegram:poll` (channel utama demo anti-blokir).
   - `POST /api/webhook/fonnte` tetap dipertahankan utuh dengan validasi `X-Webhook-Secret` (`FONNTE_WEBHOOK_SECRET`).
   - `POST /web-chat` melayani Floating Web Chatbot Widget pada beranda (`/`), lengkap dengan konfirmasi kelengkapan foto bukti 2-tahap berbasis session sebelum tiket dibuat.
   - Ketiganya memakai satu layanan inti bersama `TicketIntakeService` (`DB::transaction`) + `AiTicketClassifierService`.
