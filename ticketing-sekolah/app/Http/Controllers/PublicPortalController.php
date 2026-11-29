<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketFeedback;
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
