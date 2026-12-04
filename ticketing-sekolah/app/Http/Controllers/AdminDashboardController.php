<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Department;
use App\Models\SchoolAsset;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\TicketFeedback;
use App\Models\TicketHistory;
use App\Models\TicketKesiswaanDetail;
use App\Models\TicketLostFoundDetail;
use App\Models\TicketSarprasDetail;
use App\Models\TicketTransfer;
use App\Services\FonnteService;
use App\Services\TelegramBotService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function __construct(
        protected TelegramBotService $telegram,
        protected FonnteService $fonnte,
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $customDate = $request->input('custom_date');
        $filter = $request->input('filter', 'all');
        $departmentFilter = $user->isSuperAdmin() ? $request->input('department_id') : null;

        $baseQuery = Ticket::forAdmin($user)
            ->when($departmentFilter, fn ($q) => $q->where('department_id', $departmentFilter));

        $query = (clone $baseQuery)
            ->with([
                'user',
                'department',
                'category',
                'sarprasDetail.location.parent',
                'sarprasDetail.schoolAsset',
                'lostFoundDetail',
                'kesiswaanDetail',
                'attachments',
                'transfers.fromDepartment',
                'transfers.toDepartment',
            ])
            ->latest();

        $this->applyPeriodFilter($query, $filter, $customDate);
        $tickets = $query->get();

        [$chartLabels, $chartData] = $this->buildTrendChart($baseQuery, $filter, $customDate);
        $departments = Department::where('is_active', true)->orderBy('id')->get();
        $categories = Category::orderBy('department_id')->orderBy('id')->get();

        return view('admin.dashboard', compact(
            'tickets',
            'filter',
            'chartLabels',
            'chartData',
            'departments',
            'categories',
            'departmentFilter'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'status' => 'required|in:pending,dibaca,proses,selesai',
            'petugas' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:500',
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'attachment_stage' => 'nullable|in:before,progress,after',
        ]);

        $ticket = Ticket::forAdmin($user)->with(['user', 'department', 'lostFoundDetail'])->findOrFail($id);
        $oldStatus = $ticket->status;

        DB::transaction(function () use ($ticket, $validated, $request, $user, $oldStatus) {
            $ticket->status = $validated['status'];
            $ticket->assigned_to = $user->id;
            if (array_key_exists('petugas', $validated) && $validated['petugas'] !== null) {
                $ticket->petugas = trim($validated['petugas']) ?: null;
            }
            if ($validated['status'] === 'selesai' && !$ticket->resolved_at) {
                $ticket->resolved_at = now();
            }
            $ticket->save();

            if ($validated['status'] === 'selesai' && $ticket->lostFoundDetail && $ticket->lostFoundDetail->claim_status !== 'claimed') {
                $ticket->lostFoundDetail->update(['claim_status' => 'claimed', 'claimed_at' => now()]);
            }

            if ($request->hasFile('attachment')) {
                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'uploaded_by' => $user->id,
                    'stage' => $validated['attachment_stage'] ?? ($validated['status'] === 'selesai' ? 'after' : 'progress'),
                    'file_path' => $request->file('attachment')->store('attachments', 'public'),
                    'caption' => $validated['catatan'] ?? ('Lampiran status ' . strtoupper($validated['status'])),
                ]);
            }

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'action_by' => $user->id,
                'action' => 'status_updated',
                'notes' => !empty($validated['catatan'])
                    ? $validated['catatan']
                    : "Status diubah dari {$oldStatus} ke {$validated['status']} oleh {$user->name}.",
            ]);
        });

        $this->sendStatusNotification($ticket->fresh(['user', 'department']));

        return back()->with('success', "Tiket {$ticket->kode_tiket} berhasil diperbarui ke status " . strtoupper($ticket->status) . '.');
    }

    public function transferDepartment(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat mengoper tiket antar-divisi.');
        }

        $validated = $request->validate([
            'to_department_id' => 'required|exists:departments,id',
            'reason' => 'required|string|max:500',
        ]);

        $ticket = Ticket::with(['department', 'sarprasDetail', 'lostFoundDetail', 'kesiswaanDetail'])->findOrFail($id);
        $targetDept = Department::findOrFail($validated['to_department_id']);

        if ((int) $ticket->department_id === (int) $targetDept->id) {
            return back()->with('error', 'Tiket sudah berada di divisi ' . $targetDept->name . '.');
        }

        DB::transaction(function () use ($ticket, $targetDept, $user, $validated) {
            $fromDeptId = $ticket->department_id;
            $fromDeptName = $ticket->department?->name ?? 'Divisi Awal';

            $ticket->department_id = $targetDept->id;
            if ($targetDept->code === 'KESISWAAN') {
                $ticket->is_confidential = true;
            }
            $ticket->save();

            $this->ensureDivisionDetail($ticket, $targetDept->code);

            if ($fromDeptId) {
                TicketTransfer::create([
                    'ticket_id' => $ticket->id,
                    'from_department_id' => $fromDeptId,
                    'to_department_id' => $targetDept->id,
                    'transferred_by' => $user->id,
                    'reason' => $validated['reason'],
                ]);
            }

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'action_by' => $user->id,
                'action' => 'department_transferred',
                'notes' => "Tiket dioper dari {$fromDeptName} ke {$targetDept->name}. Alasan: {$validated['reason']}",
            ]);
        });

        return back()->with('success', "Tiket {$ticket->kode_tiket} berhasil didisposisikan ke divisi {$targetDept->name}.");
    }

    public function statistik(Request $request)
    {
        $user = Auth::user();
        $filter = $request->input('filter', 'all');

        $baseQuery = Ticket::forAdmin($user);
        $this->applyPeriodFilter($baseQuery, $filter);

        $tickets = (clone $baseQuery)->with(['department', 'feedback'])->get();
        $totalLaporan = $tickets->count();
        $tiketSelesai = $tickets->where('status', 'selesai')->count();
        $persenSelesai = $totalLaporan > 0 ? round(($tiketSelesai / $totalLaporan) * 100) : 0;

        // Ringkasan kategori & ruangan dari koleksi tiket
        $kategoriGrouped = $tickets->whereNotNull('kategori')->groupBy('kategori')->map->count()->sortDesc();
        $isuTerbanyak = $kategoriGrouped->keys()->first() ?? '-';
        $isuTerbanyakCount = $kategoriGrouped->first() ?? 0;
        $kategoriLabels = $kategoriGrouped->keys()->values()->toArray();
        $kategoriData = $kategoriGrouped->values()->toArray();

        $ruanganRanking = $tickets->filter(fn ($t) => !empty($t->ruangan))
            ->groupBy('ruangan')
            ->map(fn ($items, $ruangan) => (object) [
                'ruangan' => $ruangan,
                'total' => $items->count(),
                'selesai_count' => $items->where('status', 'selesai')->count(),
            ])
            ->sortByDesc('total')
            ->take(6)
            ->values();

        $wilayahAktif = $ruanganRanking->first()?->ruangan ?? '-';
        $wilayahAktifCount = $ruanganRanking->first()?->total ?? 0;

        $statusCounts = [
            'pending' => $tickets->where('status', 'pending')->count(),
            'dibaca' => $tickets->where('status', 'dibaca')->count(),
            'proses' => $tickets->where('status', 'proses')->count(),
            'selesai' => $tiketSelesai,
        ];

        $priorityCounts = [
            'tinggi' => $tickets->filter(fn ($t) => strcasecmp((string) $t->prioritas, 'Tinggi') === 0)->count(),
            'sedang' => $tickets->filter(fn ($t) => strcasecmp((string) $t->prioritas, 'Sedang') === 0)->count(),
            'rendah' => $tickets->filter(fn ($t) => strcasecmp((string) $t->prioritas, 'Rendah') === 0)->count(),
        ];

        // KPI Rating Kepuasan Pelapor
        $ticketIds = $tickets->pluck('id');
        $feedbackAvg = $ticketIds->isNotEmpty() ? round((float) TicketFeedback::whereIn('ticket_id', $ticketIds)->avg('rating'), 1) : 0;
        $feedbackCount = $ticketIds->isNotEmpty() ? TicketFeedback::whereIn('ticket_id', $ticketIds)->count() : 0;

        // Distribusi per Divisi (Agregasi COUNT + GROUP BY + HAVING)
        $departmentStats = Department::query()
            ->leftJoin('tickets', 'departments.id', '=', 'tickets.department_id')
            ->when(!$user->isSuperAdmin() && $user->department_id, fn ($q) => $q->where('departments.id', $user->department_id))
            ->select('departments.code', 'departments.name', DB::raw('COUNT(tickets.id) as total_tickets'))
            ->groupBy('departments.id', 'departments.code', 'departments.name')
            ->havingRaw('COUNT(tickets.id) >= ?', [0])
            ->orderByDesc('total_tickets')
            ->get();

        $assetSummary = SchoolAsset::with('location')->withCount('sarprasDetails')->orderByDesc('sarpras_details_count')->take(5)->get();

        return view('admin.statistik', compact(
            'totalLaporan',
            'persenSelesai',
            'isuTerbanyak',
            'isuTerbanyakCount',
            'wilayahAktif',
            'wilayahAktifCount',
            'statusCounts',
            'kategoriLabels',
            'kategoriData',
            'ruanganRanking',
            'priorityCounts',
            'feedbackAvg',
            'feedbackCount',
            'departmentStats',
            'assetSummary',
            'filter'
        ));
    }

    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        $filter = $request->input('filter', 'all');
        $customDate = $request->input('custom_date');

        $query = Ticket::forAdmin($user)->with(['user', 'department'])->latest();
        $this->applyPeriodFilter($query, $filter, $customDate);
        $tickets = $query->get();

        $filename = 'Laporan_Helpdesk_' . ($user->department?->code ?? 'ALL') . "_{$filter}_" . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($tickets) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No', 'Kode Tiket', 'Divisi', 'Channel', 'Kategori', 'Lokasi / Ruangan', 'Pelapor', 'Prioritas', 'Status', 'Rahasia', 'Masalah', 'Petugas', 'Tanggal Dibuat', 'Tanggal Selesai']);

            foreach ($tickets as $i => $t) {
                fputcsv($handle, [
                    $i + 1,
                    $t->kode_tiket,
                    $t->department?->name ?? 'Umum',
                    strtoupper($t->source_channel ?? 'telegram'),
                    $t->kategori,
                    $t->lokasi ?? $t->ruangan ?? '-',
                    $t->is_confidential ? 'Anonim (Terlindungi)' : ($t->user?->name ?? 'Warga'),
                    $t->prioritas,
                    strtoupper($t->status),
                    $t->is_confidential ? 'Ya' : 'Tidak',
                    $t->masalah_baku ?: $t->masalah_asli,
                    $t->petugas ?? '-',
                    $t->created_at?->format('Y-m-d H:i') ?? '-',
                    $t->resolved_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $filter = $request->input('filter', 'all');
        $customDate = $request->input('custom_date');

        $query = Ticket::forAdmin($user)->with(['user', 'department', 'lostFoundDetail'])->latest();
        $this->applyPeriodFilter($query, $filter, $customDate);
        $tickets = $query->get();

        $scopeLabel = $user->isSuperAdmin()
            ? 'Seluruh Divisi (Super Admin)'
            : ('Divisi ' . ($user->department?->name ?? 'Unit'));

        $pdf = Pdf::loadView('admin.export_pdf', compact('tickets', 'filter', 'customDate', 'scopeLabel'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Helpdesk_' . ($user->department?->code ?? 'ALL') . '_' . date('Ymd') . '.pdf');
    }

    protected function applyPeriodFilter($query, string $filter, ?string $customDate = null): void
    {
        if (!empty($customDate)) {
            $query->whereDate('created_at', $customDate);
        } elseif ($filter === 'week') {
            $query->where('created_at', '>=', now()->startOfWeek());
        } elseif ($filter === 'month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        } elseif ($filter === 'year') {
            $query->where('created_at', '>=', now()->startOfYear());
        }
    }

    /**
     * Grouping grafik tren berbasis Carbon/Collection (kompatibel SQLite & MySQL tanpa query mentah kompleks).
     */
    protected function buildTrendChart($baseQuery, string $filter, ?string $customDate): array
    {
        $labels = [];
        $data = [];

        if (!empty($customDate)) {
            $counts = (clone $baseQuery)->whereDate('created_at', $customDate)->get(['created_at'])
                ->groupBy(fn ($t) => (int) $t->created_at->format('H'))->map->count();
            for ($h = 6; $h <= 18; $h++) {
                $labels[] = str_pad((string) $h, 2, '0', STR_PAD_LEFT) . ':00';
                $data[] = $counts->get($h, 0);
            }
            return [$labels, $data];
        }

        if ($filter === 'year') {
            $counts = (clone $baseQuery)->where('created_at', '>=', now()->startOfYear())->get(['created_at'])
                ->groupBy(fn ($t) => (int) $t->created_at->format('n'))->map->count();
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            foreach (range(1, 12) as $m) {
                $labels[] = $months[$m - 1];
                $data[] = $counts->get($m, 0);
            }
            return [$labels, $data];
        }

        $days = $filter === 'month' ? 30 : 7;
        $counts = (clone $baseQuery)->where('created_at', '>=', now()->subDays($days))->get(['created_at'])
            ->groupBy(fn ($t) => $t->created_at->format('Y-m-d'))->map->count();

        for ($i = $days - 1; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $labels[] = $d->format('d M');
            $data[] = $counts->get($d->format('Y-m-d'), 0);
        }

        return [$labels, $data];
    }

    protected function ensureDivisionDetail(Ticket $ticket, string $deptCode): void
    {
        if ($deptCode === 'SARPRAS' && !$ticket->sarprasDetail) {
            TicketSarprasDetail::create(['ticket_id' => $ticket->id, 'nama_aset' => 'Fasilitas Sekolah', 'tingkat_kerusakan' => 'sedang']);
        } elseif ($deptCode === 'KEAMANAN' && !$ticket->lostFoundDetail) {
            TicketLostFoundDetail::create([
                'ticket_id' => $ticket->id,
                'jenis_laporan' => 'hilang',
                'nama_barang' => 'Barang Laporan Disposisi',
                'lokasi_kejadian' => $ticket->lokasi ?? $ticket->ruangan,
                'claim_status' => $ticket->status === 'selesai' ? 'claimed' : 'unclaimed',
            ]);
        } elseif ($deptCode === 'KESISWAAN' && !$ticket->kesiswaanDetail) {
            TicketKesiswaanDetail::create([
                'ticket_id' => $ticket->id,
                'jenis_kasus' => 'Aduan Disposisi',
                'tingkat_kerahasiaan' => 'rahasia',
                'butuh_konseling' => true,
                'pelapor_anonim' => true,
            ]);
        }
    }

    protected function sendStatusNotification(Ticket $ticket): void
    {
        if (!$ticket->user) {
            return;
        }

        $trackUrl = url('/lacak-tiket?ticket_id=' . $ticket->id);
        $deptName = $ticket->department?->name ?? 'Helpdesk Sekolah';
        $status = strtoupper($ticket->status);

        if ($ticket->source_channel === 'telegram' && !empty($ticket->user->telegram_chat_id)) {
            $msg = "🔔 <b>Update Status Tiket {$ticket->kode_tiket}</b>\n🏢 Divisi: {$deptName}\n📌 Status: <b>{$status}</b>"
                . ($ticket->petugas ? "\n👷 Petugas: {$ticket->petugas}" : '')
                . "\n\n🔎 Detail & ulasan: {$trackUrl}";
            $this->telegram->sendMessage($ticket->user->telegram_chat_id, $msg);
        } elseif ($ticket->source_channel === 'whatsapp' && !empty($ticket->user->phone_number)) {
            $msg = "🔔 *Update Status Tiket {$ticket->kode_tiket}*\nDivisi: {$deptName}\nStatus: *{$status}*"
                . ($ticket->petugas ? "\nPetugas: {$ticket->petugas}" : '')
                . "\n\nPantau status: {$trackUrl}";
            $this->fonnte->sendMessage($ticket->user->phone_number, $msg);
        }
    }
}
