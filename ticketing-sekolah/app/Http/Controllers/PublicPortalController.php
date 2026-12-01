<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketFeedback;
use App\Services\AiTicketClassifierService;
use App\Services\TicketIntakeService;
use Illuminate\Http\Request;

class PublicPortalController extends Controller
{
    public function index()
    {
        $publicStats = $this->getPublicStats();
        $ticket = null;
        $searched = false;

        return view('welcome', array_merge($publicStats, compact('ticket', 'searched')));
    }

    public function lacakTiket(Request $request)
    {
        $nomor = $request->query('ticket_id');
        $ticket = null;
        $searched = false;

        if ($nomor !== null && trim((string) $nomor) !== '') {
            $searched = true;
            $cleanId = preg_replace('/[^0-9]/', '', (string) $nomor);
            if ($cleanId) {
                $ticket = Ticket::with([
                    'user',
                    'assignee',
                    'department',
                    'attachments',
                    'feedback',
                    'lostFoundDetail',
                    'sarprasDetail.location.parent',
                ])->find($cleanId);
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            if ($ticket) {
                $isConfidential = (bool) $ticket->is_confidential;
                $deptName = $ticket->department?->name ?? 'Helpdesk Sekolah';
                $petugas = $ticket->petugas ?: ($ticket->assignee?->name ?? 'Tim ' . $deptName);

                return response()->json([
                    'success' => true,
                    'data' => [
                        'id' => $ticket->id,
                        'kode' => $ticket->kode_tiket,
                        'divisi' => $deptName,
                        'is_confidential' => $isConfidential,
                        'ruangan' => $isConfidential ? 'Area Terlindungi (Privasi BK)' : ($ticket->lokasi ?? $ticket->ruangan ?? 'Umum'),
                        'kategori' => $isConfidential ? 'Laporan Rahasia' : $ticket->kategori,
                        'prioritas' => $ticket->prioritas,
                        'status' => $ticket->status,
                        'masalah' => $isConfidential
                            ? 'Konten laporan ini bersifat RAHASIA dan dilindungi oleh Divisi Kesiswaan & BK. Hanya status penanganan yang ditampilkan di portal publik.'
                            : ($ticket->masalah_baku ?: $ticket->masalah_asli),
                        'rangkuman' => $isConfidential ? null : $ticket->rangkuman_ai,
                        'created_at' => $ticket->created_at ? $ticket->created_at->format('d M Y, H:i') : '-',
                        'updated_at' => $ticket->updated_at ? $ticket->updated_at->format('d M Y, H:i') : '-',
                        'teknisi' => $petugas,
                    ],
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Laporan tiket #' . e((string) $nomor) . ' tidak ditemukan dalam sistem.',
            ], 404);
        }

        $publicStats = $this->getPublicStats();

        return view('welcome', array_merge($publicStats, compact('ticket', 'searched', 'nomor')));
    }

    /**
     * Menyimpan rating kepuasan pelapor (1-5 bintang) pada tiket berstatus selesai.
     */
    public function storeFeedback(Request $request, Ticket $ticket)
    {
        if ($ticket->status !== 'selesai') {
            return redirect()
                ->to(route('lacak_tiket', ['ticket_id' => $ticket->id]) . '#lacak')
                ->with('error', 'Ulasan kepuasan hanya dapat diberikan untuk tiket yang sudah selesai.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        TicketFeedback::updateOrCreate(
            ['ticket_id' => $ticket->id],
            [
                'user_id' => $ticket->user_id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return redirect()
            ->to(route('lacak_tiket', ['ticket_id' => $ticket->id]) . '#lacak')
            ->with('feedback_success', 'Terima kasih! Rating kepuasan Anda (' . $validated['rating'] . '/5 bintang) telah tercatat.');
    }

    /**
     * Endpoint Web Chatbot Widget dengan konfirmasi kelengkapan foto sebelum membuat tiket.
     */
    public function webChat(Request $request, TicketIntakeService $intake, AiTicketClassifierService $classifier)
    {
        $validated = $request->validate([
            'message' => 'nullable|string|max:1500',
            'sender_name' => 'nullable|string|max:100',
            'foto' => 'nullable|image|max:4096',
        ]);

        $rawMessage = trim((string) ($validated['message'] ?? ''));
        $hasFoto = $request->hasFile('foto');

        if ($rawMessage === '' && !$hasFoto) {
            return response()->json([
                'ok' => false,
                'message' => 'Tulis pesan laporan atau lampirkan foto terlebih dahulu.',
            ], 422);
        }

        $fotoPath = $hasFoto ? $request->file('foto')->store('tickets/web', 'public') : null;

        $senderName = trim((string) ($validated['sender_name'] ?? ''));
        if ($senderName === '') {
            $senderName = 'Warga Sekolah';
        }

        $pendingReport = $request->session()->get('web_chat_pending_report');
        $pendingPhoto = $request->session()->get('web_chat_pending_photo');

        $cleanLower = trim(mb_strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $rawMessage)));
        $cleanLower = preg_replace('/\s+/', ' ', $cleanLower);

        // 0. Pembatalan laporan yang sedang menunggu konfirmasi foto
        if ($pendingReport && in_array($cleanLower, ['batal', 'cancel', 'ga jadi', 'gajadi', 'tidak jadi', 'hapus'], true)) {
            $request->session()->forget(['web_chat_pending_report', 'web_chat_pending_photo']);
            return response()->json([
                'ok' => true,
                'type' => 'conversation',
                'reply' => 'Baik, draf laporan sebelumnya dibatalkan. Silakan kirim laporan baru kapan saja jika ada kendala.',
            ]);
        }

        $sessionKey = $request->session()->getId() ?: $request->ip();

        // Helper closure untuk memanggil TicketIntakeService dan format JSON tiket
        $submitTicket = function (string $finalMessage, string $finalSender, ?string $finalFoto) use ($intake, $sessionKey, $request) {
            $request->session()->forget(['web_chat_pending_report', 'web_chat_pending_photo']);

            $result = $intake->processIncomingMessage([
                'channel' => 'web',
                'sender_identifier' => 'web_' . $sessionKey,
                'sender_name' => $finalSender,
                'message' => $finalMessage,
                'foto_path' => $finalFoto,
                'skip_conversational_check' => true,
            ]);

            if (($result['type'] ?? '') === 'ticket_created' && isset($result['ticket'])) {
                $ticket = $result['ticket'];
                return response()->json([
                    'ok' => true,
                    'type' => 'ticket_created',
                    'reply' => $finalFoto
                        ? 'Foto bukti sudah terlampir! Laporan kamu resmi dicatat dan diteruskan ke divisi terkait.'
                        : 'Baik, laporan kamu resmi dicatat tanpa foto dan langsung diteruskan ke divisi terkait.',
                    'ticket' => [
                        'id' => $ticket->id,
                        'kode_tiket' => $ticket->kode_tiket,
                        'department' => $ticket->department?->name ?? ($result['department'] ?? 'Helpdesk'),
                        'department_code' => $result['department'] ?? 'SARPRAS',
                        'kategori' => $ticket->is_confidential ? 'Laporan Rahasia' : $ticket->kategori,
                        'prioritas' => $ticket->prioritas,
                        'lokasi' => $ticket->is_confidential ? 'Area Terlindungi (Privasi BK)' : ($ticket->lokasi ?? 'Umum'),
                        'is_confidential' => (bool) $ticket->is_confidential,
                        'has_photo' => (bool) $finalFoto,
                        'ai_provider' => $result['ai_provider'] ?? 'hybrid_fallback',
                        'track_url' => route('lacak_tiket', ['ticket_id' => $ticket->id]) . '#lacak',
                    ],
                ]);
            }

            return response()->json([
                'ok' => true,
                'type' => 'conversation',
                'reply' => 'Laporan kamu belum bisa diproses. Boleh jelaskan ulang keluhan dan lokasinya?',
            ]);
        };

        // 1. Jika ada laporan tertunda yang menunggu konfirmasi foto
        if (is_array($pendingReport) && !empty($pendingReport['message'])) {
            $pendingText = (string) $pendingReport['message'];
            $pendingSender = $senderName !== 'Warga Sekolah' ? $senderName : ($pendingReport['sender_name'] ?? 'Warga Sekolah');

            // 1a. User mengunggah foto bukti sekarang -> gabungkan teks laporan + foto dan buat tiket!
            if ($fotoPath !== null) {
                $photoNoteTriggers = ['', 'ini fotonya', 'ini foto', 'foto', 'fotonya', 'lampiran', 'bukti', 'ini buktinya', 'sudah', 'ini'];
                $combinedText = in_array($cleanLower, $photoNoteTriggers, true)
                    ? $pendingText
                    : $pendingText . ' (' . $rawMessage . ')';

                return $submitTicket($combinedText, $pendingSender, $fotoPath);
            }

            // 1b. User mengonfirmasi TIDAK ADA foto -> buat tiket tanpa foto!
            $noPhotoPhrases = [
                'tidak ada', 'tidak ada foto', 'ga ada', 'gaada', 'ngga ada', 'nggak ada', 'gak ada',
                'ga ada foto', 'ngga ada foto', 'tanpa foto', 'engga', 'enggak', 'tidak', 'no',
                'skip', 'lewati', 'lanjut', 'langsung', 'langsung aja', 'buat tiket', 'ngga', 'ga', 'gak',
            ];
            if (in_array($cleanLower, $noPhotoPhrases, true) || str_contains($cleanLower, 'tidak ada foto') || str_contains($cleanLower, 'tanpa foto') || str_contains($cleanLower, 'ga ada foto')) {
                return $submitTicket($pendingText, $pendingSender, null);
            }

            // 1c. User mengirim pesan lain sebelum menjawab ada foto atau tidak
            if ($classifier->detectConversationalReply($rawMessage, $pendingSender) === null && mb_strlen($rawMessage) > 12) {
                $pendingText .= '. ' . $rawMessage;
                $request->session()->put('web_chat_pending_report', [
                    'message' => $pendingText,
                    'sender_name' => $pendingSender,
                ]);
                return response()->json([
                    'ok' => true,
                    'type' => 'ask_photo',
                    'reply' => "Detail tambahan sudah dicatat ke laporan sementara.\n\nApakah ada foto bukti yang ingin dilampirkan sebelum tiket dibuat?",
                ]);
            }

            return response()->json([
                'ok' => true,
                'type' => 'ask_photo',
                'reply' => 'Laporan kamu masih menunggu konfirmasi foto bukti. Klik ikon kamera untuk unggah foto, atau pilih "Tidak Ada Foto" agar tiket langsung dibuat.',
            ]);
        }

        // 2. Belum ada laporan tertunda: cek jika user mengirim foto terlebih dahulu tanpa deskripsi jelas
        $effectiveMessage = $rawMessage !== '' ? $rawMessage : 'Ini foto bukti laporannya';
        $conversationalReply = $classifier->detectConversationalReply($effectiveMessage, $senderName);

        if ($conversationalReply !== null) {
            // Jika ada foto terlampir tapi teks hanya "ini fotonya" / singkat -> simpan foto sementara lalu tanya detailnya
            if ($fotoPath !== null) {
                $request->session()->put('web_chat_pending_photo', $fotoPath);
                return response()->json([
                    'ok' => true,
                    'type' => 'conversation',
                    'reply' => 'Foto bukti sudah saya terima! Boleh jelaskan kendala/kejadian apa yang dilaporkan dan di ruangan/lokasi mana? Setelah itu langsung saya buatkan tiketnya.',
                ]);
            }

            $cleanReply = html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $conversationalReply)), ENT_QUOTES, 'UTF-8');
            return response()->json([
                'ok' => true,
                'type' => 'conversation',
                'reply' => $cleanReply,
            ]);
        }

        // 3. Pesan adalah laporan valid! Cek apakah sudah ada foto (langsung dikirim atau dari pesan sebelumnya)
        $attachedFoto = $fotoPath ?? $pendingPhoto;
        if ($attachedFoto !== null) {
            return $submitTicket($effectiveMessage, $senderName, $attachedFoto);
        }

        // 4. Belum ada foto -> simpan draf laporan ke session dan konfirmasi dulu ke pelapor!
        $request->session()->put('web_chat_pending_report', [
            'message' => $effectiveMessage,
            'sender_name' => $senderName,
        ]);

        return response()->json([
            'ok' => true,
            'type' => 'ask_photo',
            'reply' => "Laporan kamu sudah saya catat sementara:\n\"{$effectiveMessage}\"\n\nSebelum saya buatkan tiketnya, apakah ada foto bukti yang ingin dilampirkan?",
        ]);
    }

    protected function getPublicStats(): array
    {
        $publicQuery = Ticket::publicVisible();

        return [
            'totalTiket' => (clone $publicQuery)->count(),
            'tiketSelesai' => (clone $publicQuery)->where('status', 'selesai')->count(),
            'tiketProses' => (clone $publicQuery)->whereIn('status', ['proses', 'dibaca'])->count(),
            'recentTickets' => (clone $publicQuery)
                ->with('department')
                ->latest()
                ->take(3)
                ->get(),
        ];
    }
}
