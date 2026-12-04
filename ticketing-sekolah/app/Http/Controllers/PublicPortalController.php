<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Ticket;
use App\Models\TicketFeedback;
use App\Services\AiTicketClassifierService;
use App\Services\TicketIntakeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicPortalController extends Controller
{
    public function index()
    {
        return view('welcome', array_merge($this->getPublicStats(), [
            'ticket' => null,
            'searched' => false,
        ]));
    }

    public function lacakTiket(Request $request)
    {
        $nomor = trim((string) $request->query('ticket_id', ''));
        $searched = $nomor !== '';
        $ticket = null;

        if ($searched) {
            $cleanId = preg_replace('/[^0-9]/', '', $nomor);
            if ($cleanId !== '') {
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
            return $this->jsonTrackingResponse($ticket, $nomor);
        }

        return view('welcome', array_merge($this->getPublicStats(), compact('ticket', 'searched', 'nomor')));
    }

    public function barangHilang(Request $request)
    {
        $sarpras = Department::where('code', 'SARPRAS')->first();
        $statusFilter = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = Ticket::publicVisible()
            ->with(['user', 'department', 'lostFoundDetail', 'attachments'])
            ->when($sarpras, fn ($q) => $q->where('department_id', $sarpras->id))
            ->where(function ($q) {
                $q->where('kategori', 'like', '%Barang Hilang%')
                    ->orWhereHas('lostFoundDetail', fn ($d) => $d->where('jenis_laporan', 'hilang'));
            });

        $allLost = (clone $baseQuery)->get();
        $totalBarangHilang = $allLost->count();
        $belumDitemukan = $allLost->where('status', '!=', 'selesai')->count();
        $sudahDitemukan = $allLost->where('status', 'selesai')->count();

        $tickets = (clone $baseQuery)
            ->when($statusFilter === 'belum', fn ($q) => $q->where('status', '!=', 'selesai'))
            ->when($statusFilter === 'selesai', fn ($q) => $q->where('status', 'selesai'))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('ruangan', 'like', "%{$search}%")
                        ->orWhere('masalah_baku', 'like', "%{$search}%")
                        ->orWhere('masalah_asli', 'like', "%{$search}%")
                        ->orWhereHas('lostFoundDetail', fn ($d) => $d->where('nama_barang', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->get();

        return view('barang_hilang', compact(
            'tickets',
            'statusFilter',
            'search',
            'totalBarangHilang',
            'belumDitemukan',
            'sudahDitemukan'
        ));
    }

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
     * Web Chatbot sederhana:
     * 1. Cek sapaan -> balas ramah.
     * 2. Jika laporan belum disertai foto -> simpan draf di session & tanya dulu.
     * 3. Jika sudah ada foto atau user pilih "Tidak Ada Foto" -> buat tiket via TicketIntakeService.
     */
    public function webChat(Request $request, TicketIntakeService $intake, AiTicketClassifierService $classifier): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'nullable|string|max:1500',
            'sender_name' => 'nullable|string|max:100',
            'foto' => 'nullable|image|max:4096',
        ]);

        $message = trim((string) ($validated['message'] ?? ''));
        $fotoPath = $request->hasFile('foto') ? $request->file('foto')->store('tickets/web', 'public') : null;
        $senderName = trim((string) ($validated['sender_name'] ?? '')) ?: 'Warga Sekolah';

        if ($message === '' && !$fotoPath) {
            return response()->json(['ok' => false, 'message' => 'Tulis pesan atau lampirkan foto dulu.'], 422);
        }

        $lower = mb_strtolower($message);
        $draft = $request->session()->get('web_chat_pending_report');

        // Jika ada draf menunggu konfirmasi foto
        if ($draft) {
            if (in_array($lower, ['batal', 'cancel', 'gajadi', 'ga jadi'], true)) {
                $request->session()->forget(['web_chat_pending_report', 'web_chat_pending_photo']);
                return response()->json(['ok' => true, 'type' => 'conversation', 'reply' => 'Draf laporan dibatalkan. Silakan kirim laporan baru jika ada.']);
            }

            if ($fotoPath || $this->isNoPhotoReply($lower)) {
                $finalText = $fotoPath && !in_array($lower, ['', 'ini fotonya', 'foto', 'ini'], true)
                    ? $draft['message'] . ' (' . $message . ')'
                    : $draft['message'];

                return $this->createWebTicket($request, $intake, $finalText, $draft['sender_name'], $fotoPath);
            }

            return response()->json([
                'ok' => true,
                'type' => 'ask_photo',
                'reply' => 'Klik ikon kamera untuk unggah foto bukti, atau pilih "Tidak Ada Foto, Buat Tiket" agar tiket langsung dibuat.',
            ]);
        }

        // Cek apakah pesan hanya sapaan / percakapan umum
        $reply = $classifier->detectConversationalReply($message ?: 'ini fotonya', $senderName);
        if ($reply !== null) {
            if ($fotoPath) {
                $request->session()->put('web_chat_pending_photo', $fotoPath);
                return response()->json(['ok' => true, 'type' => 'conversation', 'reply' => 'Foto sudah diterima. Boleh jelaskan kendala dan lokasinya?']);
            }

            $plain = html_entity_decode(strip_tags(str_replace(['<br>', '<br/>'], "\n", $reply)), ENT_QUOTES, 'UTF-8');
            return response()->json(['ok' => true, 'type' => 'conversation', 'reply' => $plain]);
        }

        // Jika foto sudah ada (dikirim langsung atau dari pesan sebelumnya), langsung buat tiket
        $attachedFoto = $fotoPath ?? $request->session()->get('web_chat_pending_photo');
        if ($attachedFoto) {
            return $this->createWebTicket($request, $intake, $message, $senderName, $attachedFoto);
        }

        // Belum ada foto -> simpan draf sementara di session & tanyakan ke pelapor
        $request->session()->put('web_chat_pending_report', [
            'message' => $message,
            'sender_name' => $senderName,
        ]);

        return response()->json([
            'ok' => true,
            'type' => 'ask_photo',
            'reply' => "Laporan kamu sudah saya catat sementara:\n\"{$message}\"\n\nSebelum dibuatkan tiket, apakah ada foto bukti yang ingin dilampirkan?",
        ]);
    }

    protected function createWebTicket(Request $request, TicketIntakeService $intake, string $message, string $senderName, ?string $fotoPath): JsonResponse
    {
        $request->session()->forget(['web_chat_pending_report', 'web_chat_pending_photo']);

        $result = $intake->processIncomingMessage([
            'channel' => 'web',
            'sender_identifier' => 'web_' . ($request->session()->getId() ?: $request->ip()),
            'sender_name' => $senderName,
            'message' => $message,
            'foto_path' => $fotoPath,
            'skip_conversational_check' => true,
        ]);

        $ticket = $result['ticket'] ?? null;
        if (($result['type'] ?? '') !== 'ticket_created' || !$ticket) {
            return response()->json(['ok' => true, 'type' => 'conversation', 'reply' => 'Laporan belum bisa diproses. Boleh jelaskan ulang?']);
        }

        return response()->json([
            'ok' => true,
            'type' => 'ticket_created',
            'reply' => $fotoPath
                ? 'Foto bukti terlampir! Laporan kamu resmi dicatat dan diteruskan ke divisi terkait.'
                : 'Laporan kamu resmi dicatat tanpa foto dan langsung diteruskan ke divisi terkait.',
            'ticket' => [
                'id' => $ticket->id,
                'kode_tiket' => $ticket->kode_tiket,
                'department' => $ticket->department?->name ?? 'Helpdesk',
                'department_code' => $result['department'] ?? 'SARPRAS',
                'kategori' => $ticket->is_confidential ? 'Laporan Rahasia' : $ticket->kategori,
                'prioritas' => $ticket->prioritas,
                'lokasi' => $ticket->is_confidential ? 'Area Terlindungi (Privasi BK)' : ($ticket->lokasi ?? 'Umum'),
                'is_confidential' => (bool) $ticket->is_confidential,
                'has_photo' => (bool) $fotoPath,
                'ai_provider' => $result['ai_provider'] ?? 'hybrid_fallback',
                'track_url' => route('lacak_tiket', ['ticket_id' => $ticket->id]) . '#lacak',
            ],
        ]);
    }

    protected function isNoPhotoReply(string $lower): bool
    {
        $keywords = ['tidak ada', 'ga ada', 'gaada', 'ngga ada', 'gak ada', 'tanpa foto', 'skip', 'lanjut', 'langsung', 'tidak', 'engga', 'enggak'];
        foreach ($keywords as $word) {
            if (str_contains($lower, $word)) {
                return true;
            }
        }
        return false;
    }

    protected function jsonTrackingResponse(?Ticket $ticket, string $nomor): JsonResponse
    {
        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan tiket #' . e($nomor) . ' tidak ditemukan dalam sistem.',
            ], 404);
        }

        $isConfidential = (bool) $ticket->is_confidential;
        $deptName = $ticket->department?->name ?? 'Helpdesk Sekolah';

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
                    ? 'Konten laporan ini bersifat RAHASIA dan dilindungi oleh Divisi Kesiswaan & BK.'
                    : ($ticket->masalah_baku ?: $ticket->masalah_asli),
                'rangkuman' => $isConfidential ? null : $ticket->rangkuman_ai,
                'created_at' => $ticket->created_at?->format('d M Y, H:i') ?? '-',
                'updated_at' => $ticket->updated_at?->format('d M Y, H:i') ?? '-',
                'teknisi' => $ticket->petugas ?: ($ticket->assignee?->name ?? 'Tim ' . $deptName),
            ],
        ]);
    }

    protected function getPublicStats(): array
    {
        $publicQuery = Ticket::publicVisible();

        return [
            'totalTiket' => (clone $publicQuery)->count(),
            'tiketSelesai' => (clone $publicQuery)->where('status', 'selesai')->count(),
            'tiketProses' => (clone $publicQuery)->whereIn('status', ['proses', 'dibaca'])->count(),
            'recentTickets' => (clone $publicQuery)->with('department')->latest()->take(3)->get(),
        ];
    }
}
