<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\MessageLog;
use App\Models\SchoolAsset;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\TicketHistory;
use App\Models\TicketKesiswaanDetail;
use App\Models\TicketLostFoundDetail;
use App\Models\TicketSarprasDetail;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TicketIntakeService
{
    public function __construct(
        protected AiTicketClassifierService $classifier,
        protected TelegramBotService $telegram,
        protected FonnteService $fonnte,
    ) {}

    /**
     * Memproses pesan masuk dari Telegram atau WhatsApp Fonnte dalam 1 pintu layanan inti.
     *
     * @param array{
     *   channel: 'telegram'|'whatsapp'|'web',
     *   sender_identifier: string,
     *   sender_name?: string|null,
     *   message: string,
     *   group_id?: string|null,
     *   foto_path?: string|null
     * } $payload
     */
    public function processIncomingMessage(array $payload): array
    {
        $channel = $payload['channel'] ?? 'telegram';
        $senderId = trim((string) ($payload['sender_identifier'] ?? ''));
        $senderName = trim((string) ($payload['sender_name'] ?? '')) ?: ('Warga (' . substr($senderId, -4) . ')');
        $message = trim((string) ($payload['message'] ?? ''));
        $groupId = $payload['group_id'] ?? null;
        $fotoPath = $payload['foto_path'] ?? null;

        if ($message === '') {
            return ['handled' => false, 'reason' => 'empty_message'];
        }

        // 1. Perintah /start atau /help pada Telegram
        if (preg_match('/^\/(start|help)\b/i', $message)) {
            $welcome = "👋 <b>Halo {$senderName}!</b>\n\n"
                . "Selamat datang di <b>Aduanku.AI Terpadu SMK Wikrama Bogor</b>.\n"
                . "Kirimkan langsung laporan Anda dalam bahasa sehari-hari, sistem AI akan otomatis meneruskan ke divisi terkait:\n\n"
                . "• 🔧 <b>SARPRAS</b> — Kerusakan fasilitas, AC, proyektor, WiFi, kelas\n"
                . "• 🛡️ <b>KEAMANAN</b> — Barang hilang & barang temuan (Lost & Found)\n"
                . "• 🔒 <b>KESISWAAN & BK</b> — Aduan siswa, bullying, konseling (otomatis <i>rahasia</i>)\n\n"
                . "<i>Untuk petugas: ketik <code>Selesai [ID]</code> (contoh: <code>Selesai 12</code>) untuk menandai tiket selesai.</i>";

            $this->replyToSender($channel, $senderId, $welcome);

            return ['handled' => true, 'type' => 'help'];
        }

        // 2. Cek perintah penyelesaian tiket: "Selesai 12" / "/selesai #TK-00012"
        if (preg_match('/^\/?(selesai|done)\s+#?(?:tk-)?0*(\d+)(?:\s+(.*))?$/i', $message, $matches)) {
            $ticketId = (int) $matches[2];
            $notes = trim((string) ($matches[3] ?? ''));
            return $this->completeTicketByCommand($ticketId, $senderName, $channel, $senderId, $notes);
        }

        // 2a. Cek apakah pengirim sedang melengkapi lokasi/waktu untuk laporan sebelumnya (Telegram/WA)
        $pendingCacheKey = 'intake_pending_' . $channel . '_' . md5($senderId);
        $pendingDraft = in_array($channel, ['telegram', 'whatsapp'], true)
            ? Cache::get($pendingCacheKey)
            : null;

        if (is_array($pendingDraft) && !empty($pendingDraft['message'])) {
            Cache::forget($pendingCacheKey);

            $lowerReply = mb_strtolower(trim($message));
            if (in_array($lowerReply, ['batal', 'cancel', 'gajadi', 'ga jadi'], true)) {
                $this->replyToSender($channel, $senderId, 'Baik, draf laporan sebelumnya dibatalkan. Silakan kirim laporan baru jika ada kendala.');
                return ['handled' => true, 'type' => 'conversation', 'reply' => 'Draf dibatalkan.'];
            }

            $skipDetail = in_array($lowerReply, ['ya', 'iya', 'yes', 'ok', 'oke', 'sip', 'siap', 'skip', 'tidak ada', 'ga ada', 'ngga ada', 'tidak tahu', 'ga tau', 'gatau', 'langsung', 'lanjut', 'ini foto buktinya', 'ini fotonya'], true);
            $message = $skipDetail
                ? (string) $pendingDraft['message']
                : ((string) $pendingDraft['message']) . ' (Detail tambahan: ' . $message . ')';
            $fotoPath = $fotoPath ?? ($pendingDraft['foto_path'] ?? null);
            $payload['skip_conversational_check'] = true;
            $payload['skip_clarification_check'] = true;
            $payload['require_confirmation'] = false;
        }

        // 2b. Cek apakah pesan hanya sapaan / percakapan umum (belum berisi laporan)
        if (empty($payload['skip_conversational_check'])) {
            $conversationalReply = $this->classifier->detectConversationalReply($message, $senderName);
            if ($conversationalReply !== null) {
                MessageLog::create([
                    'ticket_id' => null,
                    'channel' => $channel,
                    'direction' => 'inbound',
                    'sender_identifier' => $senderId,
                    'sender_name' => $senderName,
                    'message_body' => $message,
                    'ai_provider' => 'hybrid_fallback',
                    'detected_department' => null,
                    'delivery_status' => 'processed',
                ]);

                $this->replyToSender($channel, $senderId, $conversationalReply);

                return [
                    'handled' => true,
                    'type' => 'conversation',
                    'reply' => $conversationalReply,
                ];
            }
        }

        // 3. Klasifikasi AI (Gemini API + fallback lokal smartHybridAnalyze)
        $ai = $this->classifier->analyze($message);

        // 3b. Konfirmasi interaktif untuk SEMUA divisi sebelum tiket resmi dibuat (ketika require_confirmation = true atau lokasi belum jelas)
        $genericLocations = ['umum', 'area sekolah', 'ruang bk', 'tidak diketahui', ''];
        $detectedRoomLower = mb_strtolower(trim((string) ($ai['ruangan'] ?? '')));
        $hasLocationCue = (bool) preg_match('/\b(di|dekat|deket|depan|belakang|samping|kelas|lab|ruang|ruangan|kantin|lapangan|toilet|koridor|gerbang|parkir|parkiran|jalan|jl|masjid|perpustakaan|lobby)\b/i', $message);
        $needsConfirmation = !empty($payload['require_confirmation'])
            || (!$hasLocationCue && in_array($detectedRoomLower, $genericLocations, true));

        if (
            in_array($channel, ['telegram', 'whatsapp'], true)
            && empty($payload['skip_clarification_check'])
            && $needsConfirmation
        ) {
            Cache::put($pendingCacheKey, [
                'message' => $message,
                'foto_path' => $fotoPath,
            ], now()->addMinutes(15));

            $deptCode = strtoupper((string) ($ai['department_code'] ?? 'SARPRAS'));
            $isBarangHilang = str_contains(mb_strtolower((string) ($ai['kategori'] ?? '')), 'hilang')
                || (($ai['detail']['jenis_laporan'] ?? '') === 'hilang');

            if ($isBarangHilang) {
                $askQuestions = "• <b>Nama &amp; ciri-ciri barangnya apa</b> (warna/merk)?\n• <b>Di mana &amp; kapan terakhir terlihat?</b>\n• <i>(Opsional)</i> Kirim <b>foto barang</b> jika ada.";
                $deptLabel = 'Sarana & Prasarana (Barang Hilang)';
            } else {
                $askQuestions = match ($deptCode) {
                    'KEAMANAN' => "• <b>Nama &amp; ciri-ciri barangnya apa</b> (warna/merk)?\n• <b>Di mana &amp; kapan ditemukan?</b>\n• <i>(Opsional)</i> Kirim <b>foto barang</b> jika ada.",
                    'KESISWAAN' => "• <b>Di mana &amp; kapan kejadiannya berlangsung?</b>\n• <b>Apakah butuh pendampingan/konseling BK?</b>\n• <i>(Opsional)</i> Kirim <b>foto bukti</b> jika ada (tetap dijaga <b>RAHASIA</b>).",
                    default => "• <b>Aset/fasilitas spesifiknya apa</b> (misal AC/proyektor/kursi) dan <b>di ruangan mana</b>?\n• <b>Seberapa parah kerusakannya?</b>\n• <i>(Opsional)</i> Kirim <b>foto kondisi kerusakan</b> jika ada.",
                };

                $deptLabel = match ($deptCode) {
                    'KEAMANAN' => 'Keamanan & Barang Temuan',
                    'KESISWAAN' => 'Kesiswaan & BK (Rahasia)',
                    default => 'Sarana & Prasarana (Sarpras)',
                };
            }

            $askText = "Baik, laporan untuk divisi <b>{$deptLabel}</b> sudah saya catat sementara:\n"
                . "<i>\"{$message}\"</i>\n\n"
                . "Sebelum saya terbitkan nomor tiketnya, boleh lengkapi dulu:\n"
                . "{$askQuestions}\n\n"
                . "<i>Balas dengan detail/foto di bawah, ketik <code>ya</code> / <code>lanjut</code> jika sudah lengkap, atau ketik <code>batal</code> untuk membatalkan.</i>";

            $this->replyToSender($channel, $senderId, $askText);

            return [
                'handled' => true,
                'type' => 'clarification_needed',
                'department' => $deptCode,
                'reply' => $askText,
            ];
        }

        // 4. Simpan seluruh entitas tiket secara atomik menggunakan DB::transaction()
        $result = DB::transaction(function () use ($channel, $senderId, $senderName, $message, $groupId, $fotoPath, $ai) {
            // Cari akun pelapor di tabel users; jika baru pertama kali lapor, langsung dibuatkan otomatis (users + wargas)
            $user = $this->findOrCreateReporter($channel, $senderId, $senderName);

            $department = Department::where('code', $ai['department_code'])->first()
                ?? Department::firstOrCreate(
                    ['code' => 'SARPRAS'],
                    ['name' => 'Sarana & Prasarana', 'is_active' => true]
                );

            $category = Category::where('department_id', $department->id)
                ->where('name', 'like', '%' . $ai['kategori'] . '%')
                ->first()
                ?? Category::where('department_id', $department->id)->first();

            $location = $this->matchLocation($ai['ruangan']);
            $asset = $department->code === 'SARPRAS'
                ? $this->matchAsset($location?->id, $ai['detail']['nama_aset'] ?? null)
                : null;

            $slaHours = $category?->sla_hours ?? 24;
            $isConfidential = $ai['is_confidential'] || ($category?->is_confidential_default ?? false) || $department->code === 'KESISWAAN';

            $ticket = Ticket::create([
                'user_id' => $user->id,
                'department_id' => $department->id,
                'category_id' => $category?->id,
                'kategori' => $category?->name ?? $ai['kategori'],
                'ruangan' => $location?->name ?? $ai['ruangan'],
                'lokasi' => $location?->full_path ?? $ai['ruangan'],
                'masalah_asli' => $message,
                'masalah_baku' => $ai['masalah_baku'],
                'prioritas' => $ai['prioritas'],
                'foto' => $fotoPath,
                'status' => 'pending',
                'rangkuman_ai' => $ai['rangkuman_ai'],
                'group_id' => $groupId,
                'source_channel' => $channel,
                'is_confidential' => $isConfidential,
                'sla_due_at' => now()->addHours($slaHours),
            ]);

            // Buat tabel detail 1:1 sesuai divisi
            $this->createDepartmentDetail($ticket, $department->code, $ai, $location?->id, $asset?->id);

            // Riwayat awal tiket
            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'action_by' => $user->id,
                'action' => 'ticket_created_' . $channel,
                'notes' => "Tiket masuk melalui {$channel} dan dirutekan ke {$department->name} ({$ai['ai_provider']}).",
            ]);

            // Simpan lampiran foto tahap 'before' jika ada
            if ($fotoPath) {
                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'uploaded_by' => $user->id,
                    'stage' => 'before',
                    'file_path' => $fotoPath,
                    'caption' => 'Lampiran foto awal dari pelapor via ' . strtoupper($channel),
                ]);
            }

            // Catat log pesan masuk ke message_logs (sensor isi jika rahasia)
            $log = MessageLog::create([
                'ticket_id' => $ticket->id,
                'channel' => $channel,
                'direction' => 'inbound',
                'sender_identifier' => $senderId,
                'sender_name' => $isConfidential ? 'Anonim (Terlindungi)' : $user->name,
                'message_body' => $isConfidential ? '[Pesan rahasia disensor secara otomatis]' : $message,
                'ai_provider' => $ai['ai_provider'],
                'detected_department' => $department->code,
                'ai_response_json' => [
                    'department_code' => $department->code,
                    'kategori' => $ticket->kategori,
                    'prioritas' => $ticket->prioritas,
                    'ruangan' => $ticket->ruangan,
                    'is_confidential' => $isConfidential,
                ],
                'response_time_ms' => $ai['response_time_ms'],
                'delivery_status' => 'processed',
            ]);

            return compact('ticket', 'department', 'user', 'log');
        });

        /** @var Ticket $ticket */
        $ticket = $result['ticket'];
        /** @var Department $department */
        $department = $result['department'];
        $kodeTiket = $ticket->kode_tiket;

        // 5. Kirim balasan otomatis ke pelapor + notifikasi grup divisi
        $trackUrl = url('/lacak-tiket?ticket_id=' . $ticket->id);
        $privacyNote = $ticket->is_confidential
            ? "\n🔒 <i>Laporan Anda otomatis ditandai <b>RAHASIA</b> dan disembunyikan dari publik.</i>"
            : '';

        if ($channel === 'telegram') {
            $replyText = "✅ <b>Laporan Diterima!</b>\n\n"
                . "🎫 <b>Kode Tiket:</b> <code>{$kodeTiket}</code>\n"
                . "🏢 <b>Divisi Tujuan:</b> {$department->name}\n"
                . "🏷️ <b>Kategori:</b> {$ticket->kategori}\n"
                . "⚠️ <b>Prioritas:</b> {$ticket->prioritas}\n"
                . "📍 <b>Lokasi:</b> {$ticket->lokasi}{$privacyNote}\n\n"
                . "🔎 Pantau status tiket:\n{$trackUrl}";
        } else {
            $replyText = "✅ *Laporan Diterima!*\n\n"
                . "🎫 *Kode Tiket:* {$kodeTiket}\n"
                . "🏢 *Divisi Tujuan:* {$department->name}\n"
                . "🏷️ *Kategori:* {$ticket->kategori}\n"
                . "⚠️ *Prioritas:* {$ticket->prioritas}\n"
                . "📍 *Lokasi:* {$ticket->lokasi}"
                . ($ticket->is_confidential ? "\n🔒 _Laporan ditandai RAHASIA dan disembunyikan dari publik._" : '')
                . "\n\n🔎 Pantau status tiket:\n{$trackUrl}";
        }

        $this->replyToSender($channel, $senderId, $replyText, $ticket->id, $department->code);

        return [
            'handled' => true,
            'type' => 'ticket_created',
            'kode_tiket' => $kodeTiket,
            'department' => $department->code,
            'ai_provider' => $ai['ai_provider'],
            'ticket' => $ticket->load(['department', 'sarprasDetail', 'lostFoundDetail', 'kesiswaanDetail']),
        ];
    }

    /**
     * Menandai tiket selesai melalui perintah chat (Telegram/WA).
     * SQLite Trigger trg_tickets_after_selesai akan otomatis mengisi resolved_at,
     * mengubah claim_status -> claimed (jika KEAMANAN), dan mencatat ticket_histories.
     */
    public function completeTicketByCommand(
        int $ticketId,
        string $petugasName,
        string $channel,
        string $senderId,
        string $notes = ''
    ): array {
        $ticket = Ticket::with(['user', 'department', 'lostFoundDetail'])->find($ticketId);

        if (!$ticket) {
            $notFoundMsg = "❌ Tiket #{$ticketId} tidak ditemukan dalam sistem.";
            $this->replyToSender($channel, $senderId, $notFoundMsg);
            return ['handled' => true, 'type' => 'not_found', 'ticket_id' => $ticketId];
        }

        DB::transaction(function () use ($ticket, $petugasName, $notes, $channel) {
            $ticket->status = 'selesai';
            $ticket->petugas = $petugasName;
            $ticket->resolved_at = $ticket->resolved_at ?? now();
            $ticket->save();

            // Pastikan sinkronisasi untuk non-SQLite driver juga tetap konsisten
            if ($ticket->lostFoundDetail && $ticket->lostFoundDetail->claim_status !== 'claimed') {
                $ticket->lostFoundDetail->update([
                    'claim_status' => 'claimed',
                    'claimed_at' => now(),
                ]);
            }

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'action_by' => $ticket->assigned_to ?? $ticket->user_id,
                'action' => 'completed_via_' . $channel,
                'notes' => $notes !== '' ? $notes : "Tiket diselesaikan oleh {$petugasName} via " . strtoupper($channel) . '.',
            ]);
        });

        $kode = $ticket->kode_tiket;
        $this->replyToSender($channel, $senderId, "✅ Tiket <b>{$kode}</b> berhasil ditandai <b>SELESAI</b> oleh {$petugasName}.", $ticket->id, $ticket->department?->code);

        // Kirim notifikasi ke pelapor asli jika berbeda dengan petugas
        $reporterTarget = $ticket->source_channel === 'telegram'
            ? $ticket->user?->telegram_chat_id
            : $ticket->user?->phone_number;

        if ($reporterTarget && (string) $reporterTarget !== (string) $senderId) {
            $notif = "✅ Tiket {$kode} Anda telah SELESAI ditangani oleh {$petugasName}. "
                . "Silakan beri ulasan kepuasan di: " . url('/lacak-tiket?ticket_id=' . $ticket->id);
            $this->replyToSender($ticket->source_channel, (string) $reporterTarget, $notif, $ticket->id, $ticket->department?->code);
        }

        return [
            'handled' => true,
            'type' => 'ticket_completed',
            'kode_tiket' => $kode,
            'ticket' => $ticket->fresh(['lostFoundDetail', 'histories']),
        ];
    }

    /**
     * Cari atau buat akun pelapor otomatis berdasarkan channel (Telegram / Web / WhatsApp).
     * Tujuan: agar kolom tickets.user_id selalu terisi tanpa pelapor harus register manual dulu.
     * Pelapor baru otomatis dibuatkan baris di tabel users (role 'siswa', email dummy) & tabel wargas.
     */
    protected function findOrCreateReporter(string $channel, string $senderId, string $senderName): User
    {
        if ($channel === 'telegram') {
            // Jika chat_id Telegram sudah pernah lapor sebelumnya, pakai akun yang sudah ada
            $user = User::where('telegram_chat_id', $senderId)->first();
            if ($user) {
                return $user;
            }

            // Belum ada -> langsung insert akun User baru (email dummy tg_...) + data Warga
            $user = User::create([
                'name' => $senderName,
                'email' => 'tg_' . preg_replace('/[^0-9a-zA-Z]/', '', $senderId) . '@wikrama.sch.id',
                'password' => Hash::make('warga123'),
                'telegram_chat_id' => $senderId,
                'role' => 'siswa',
                'nomor_induk' => 'TG-' . $senderId,
            ]);

            Warga::firstOrCreate(
                ['nomor_induk' => 'TG-' . $senderId],
                [
                    'nama_lengkap' => $senderName,
                    'posisi' => 'Siswa',
                    'telegram_chat_id' => $senderId,
                ]
            );

            return $user;
        }

        if ($channel === 'web') {
            // Untuk web chat tanpa login, identitas dibuat dari hash session/IP (WEB-XXXXXXXX)
            $cleanWebId = preg_replace('/[^0-9a-zA-Z_-]/', '', $senderId) ?: 'guest';
            $webCode = 'WEB-' . strtoupper(substr(md5($cleanWebId), 0, 8));
            $user = User::where('nomor_induk', $webCode)->first();
            if ($user) {
                return $user;
            }

            // Belum ada -> buat akun User (email dummy web_...) + data Warga
            $user = User::create([
                'name' => $senderName,
                'email' => 'web_' . strtolower(substr(md5($cleanWebId), 0, 8)) . '@wikrama.sch.id',
                'password' => Hash::make('warga123'),
                'role' => 'siswa',
                'nomor_induk' => $webCode,
            ]);

            Warga::firstOrCreate(
                ['nomor_induk' => $webCode],
                [
                    'nama_lengkap' => $senderName,
                    'posisi' => 'Siswa',
                ]
            );

            return $user;
        }

        // WhatsApp: bersihkan nomor pengirim dari Fonnte jadi angka saja, lalu cek di tabel users
        $cleanPhone = preg_replace('/[^0-9]/', '', $senderId) ?: $senderId;
        $user = User::where('phone_number', $cleanPhone)->first();
        if ($user) {
            return $user;
        }

        // Belum pernah lapor -> otomatis buat akun User (email dummy wa_...) & simpan nomor WA ke users + wargas
        $user = User::create([
            'name' => $senderName,
            'email' => 'wa_' . $cleanPhone . '@wikrama.sch.id',
            'password' => Hash::make('warga123'),
            'phone_number' => $cleanPhone,
            'role' => 'siswa',
            'nomor_induk' => $cleanPhone,
        ]);

        Warga::firstOrCreate(
            ['nomor_induk' => $cleanPhone],
            [
                'nama_lengkap' => $senderName,
                'posisi' => 'Siswa',
                'phone_number' => $cleanPhone,
            ]
        );

        return $user;
    }

    protected function matchLocation(string $roomText): ?Location
    {
        if (trim($roomText) === '' || strtolower(trim($roomText)) === 'umum') {
            return null;
        }

        return Location::where('type', 'ruangan')
            ->where(function ($q) use ($roomText) {
                $q->where('name', 'like', '%' . $roomText . '%')
                    ->orWhereRaw('LOWER(?) LIKE "%" || LOWER(name) || "%"', [$roomText]);
            })
            ->first();
    }

    protected function matchAsset(?int $locationId, ?string $assetName): ?SchoolAsset
    {
        $query = SchoolAsset::query();
        if ($locationId) {
            $query->where('location_id', $locationId);
        }
        if ($assetName) {
            $matched = (clone $query)->where('name', 'like', '%' . $assetName . '%')->first();
            if ($matched) {
                return $matched;
            }
        }
        return $locationId ? $query->first() : null;
    }

    protected function createDepartmentDetail(
        Ticket $ticket,
        string $deptCode,
        array $ai,
        ?int $locationId,
        ?int $assetId
    ): void {
        $detail = $ai['detail'] ?? [];
        $isLostItem = $deptCode === 'KEAMANAN'
            || str_contains(mb_strtolower((string) $ticket->kategori), 'hilang')
            || (($detail['jenis_laporan'] ?? '') === 'hilang');

        if ($isLostItem) {
            TicketLostFoundDetail::create([
                'ticket_id' => $ticket->id,
                'jenis_laporan' => ($detail['jenis_laporan'] ?? 'hilang') === 'temuan' ? 'temuan' : 'hilang',
                'nama_barang' => $detail['nama_barang'] ?? 'Barang Pribadi',
                'ciri_barang' => $detail['ciri_barang'] ?? $ticket->masalah_baku,
                'lokasi_kejadian' => $ticket->lokasi,
                'claim_status' => 'unclaimed',
            ]);
            return;
        }

        if ($deptCode === 'SARPRAS') {
            TicketSarprasDetail::create([
                'ticket_id' => $ticket->id,
                'location_id' => $locationId,
                'school_asset_id' => $assetId,
                'nama_aset' => $detail['nama_aset'] ?? 'Fasilitas Sekolah',
                'tingkat_kerusakan' => in_array($detail['tingkat_kerusakan'] ?? '', ['ringan', 'sedang', 'berat'], true)
                    ? $detail['tingkat_kerusakan']
                    : 'sedang',
            ]);
            return;
        }

        if ($deptCode === 'KESISWAAN') {
            TicketKesiswaanDetail::create([
                'ticket_id' => $ticket->id,
                'jenis_kasus' => $detail['jenis_kasus'] ?? 'Konseling & Aduan Siswa',
                'tingkat_kerahasiaan' => ($detail['tingkat_kerahasiaan'] ?? 'rahasia') === 'sangat_rahasia'
                    ? 'sangat_rahasia'
                    : 'rahasia',
                'butuh_konseling' => (bool) ($detail['butuh_konseling'] ?? true),
                'pelapor_anonim' => true,
            ]);
        }
    }

    protected function replyToSender(
        string $channel,
        string $recipient,
        string $message,
        ?int $ticketId = null,
        ?string $deptCode = null
    ): void {
        if ($channel === 'telegram') {
            $this->telegram->sendMessage($recipient, $message);
        } elseif ($channel === 'whatsapp') {
            $plain = strip_tags($message);
            $this->fonnte->sendMessage($recipient, $plain);
        }
    }
}
