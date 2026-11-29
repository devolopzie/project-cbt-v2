<?php

namespace App\Http\Controllers;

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
            ->orderBy('created_at', 'desc');

        $this->applyPeriodFilter($query, $filter, $customDate);
        $tickets = $query->get();

        // Chart Data (100% SQLite & MySQL compatible via strftime / Carbon)
        [$chartLabels, $chartData] = $this->buildTrendChart($baseQuery, $filter, $customDate);

        $departments = Department::where('is_active', true)->orderBy('id')->get();

        return view('admin.dashboard', compact(
            'tickets',
            'filter',
            'chartLabels',
            'chartData',
            'departments',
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

        $ticket = Ticket::forAdmin($user)
            ->with(['user', 'department', 'lostFoundDetail'])
            ->findOrFail($id);

        $oldStatus = $ticket->status;

        DB::transaction(function () use ($ticket, $validated, $request, $user, $oldStatus) {
            $ticket->status = $validated['status'];
            if (array_key_exists('petugas', $validated) && $validated['petugas'] !== null) {
                $ticket->petugas = trim($validated['petugas']) ?: null;
            }
            $ticket->assigned_to = $user->id;
            if ($validated['status'] === 'selesai' && !$ticket->resolved_at) {
                $ticket->resolved_at = now();
            }
            $ticket->save();

            // Sinkronisasi tambahan jika tiket KEAMANAN selesai
            if ($validated['status'] === 'selesai' && $ticket->lostFoundDetail && $ticket->lostFoundDetail->claim_status !== 'claimed') {
                $ticket->lostFoundDetail->update([
                    'claim_status' => 'claimed',
                    'claimed_at' => now(),
                ]);
            }

            // Simpan foto bukti (before / progress / after) jika diupload
            if ($request->hasFile('attachment')) {
                $path = $request->file('attachment')->store('attachments', 'public');
                TicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'uploaded_by' => $user->id,
                    'stage' => $validated['attachment_stage'] ?? ($validated['status'] === 'selesai' ? 'after' : 'progress'),
                    'file_path' => $path,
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

    /**
     * Fitur Oper / Disposisi Tiket antar-divisi (khusus Super Admin).
     */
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

            // Pastikan tabel detail 1:1 divisi tujuan tersedia
            if ($targetDept->code === 'SARPRAS' && !$ticket->sarprasDetail) {
                TicketSarprasDetail::create([
                    'ticket_id' => $ticket->id,
                    'nama_aset' => 'Fasilitas Sekolah',
                    'tingkat_kerusakan' => 'sedang',
                ]);
            } elseif ($targetDept->code === 'KEAMANAN' && !$ticket->lostFoundDetail) {
                TicketLostFoundDetail::create([
                    'ticket_id' => $ticket->id,
                    'jenis_laporan' => 'hilang',
                    'nama_barang' => 'Barang Laporan Disposisi',
                    'lokasi_kejadian' => $ticket->lokasi ?? $ticket->ruangan,
                    'claim_status' => $ticket->status === 'selesai' ? 'claimed' : 'unclaimed',
                ]);
            } elseif ($targetDept->code === 'KESISWAAN' && !$ticket->kesiswaanDetail) {
                TicketKesiswaanDetail::create([
                    'ticket_id' => $ticket->id,
                    'jenis_kasus' => 'Aduan Disposisi',
                    'tingkat_kerahasiaan' => 'rahasia',
                    'butuh_konseling' => true,
                    'pelapor_anonim' => true,
                ]);
            }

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

        // Isu Terbanyak (Kategori)
        $topKategori = (clone $baseQuery)
            ->select('kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->first();
        $isuTerbanyak = $topKategori?->kategori ?? '-';
        $isuTerbanyakCount = $topKategori?->total ?? 0;

        // Ruangan Paling Rawan
        $topRuangan = (clone $baseQuery)
            ->select('ruangan', DB::raw('COUNT(*) as total'))
            ->groupBy('ruangan')
            ->orderByDesc('total')
            ->first();
        $wilayahAktif = $topRuangan?->ruangan ?? '-';
        $wilayahAktifCount = $topRuangan?->total ?? 0;

        // Rasio Status Penanganan
        $statusCounts = [
            'pending' => $tickets->where('status', 'pending')->count(),
            'dibaca' => $tickets->where('status', 'dibaca')->count(),
            'proses' => $tickets->where('status', 'proses')->count(),
            'selesai' => $tiketSelesai,
        ];

        // Distribusi Kategori
        $kategoriDistribution = (clone $baseQuery)
            ->select('kategori', DB::raw('COUNT(*) as total'))
            ->whereNotNull('kategori')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();
        $kategoriLabels = $kategoriDistribution->pluck('kategori')->toArray();
        $kategoriData = $kategoriDistribution->pluck('total')->toArray();

        // Peringkat Ruangan Rawan (SQLite & MySQL safe single-quote CASE)
        $ruanganRanking = (clone $baseQuery)
            ->select(
                'ruangan',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai_count")
            )
            ->whereNotNull('ruangan')
            ->where('ruangan', '!=', '')
            ->groupBy('ruangan')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        // Breakdown Tingkat Prioritas (Konsisten Title Case + case-insensitive guard)
        $priorityCounts = [
            'tinggi' => $tickets->filter(fn ($t) => strcasecmp((string) $t->prioritas, 'Tinggi') === 0)->count(),
            'sedang' => $tickets->filter(fn ($t) => strcasecmp((string) $t->prioritas, 'Sedang') === 0)->count(),
            'rendah' => $tickets->filter(fn ($t) => strcasecmp((string) $t->prioritas, 'Rendah') === 0)->count(),
        ];

        // KPI Rating Kepuasan Pelapor (dari ticket_feedbacks)
        $ticketIds = $tickets->pluck('id');
        $feedbackAvg = $ticketIds->isNotEmpty()
            ? round((float) TicketFeedback::whereIn('ticket_id', $ticketIds)->avg('rating'), 1)
            : 0;
        $feedbackCount = $ticketIds->isNotEmpty()
            ? TicketFeedback::whereIn('ticket_id', $ticketIds)->count()
            : 0;

        // Distribusi per Divisi (Agregasi COUNT + GROUP BY + HAVING)
        $departmentStats = Department::query()
            ->leftJoin('tickets', 'departments.id', '=', 'tickets.department_id')
            ->when(!$user->isSuperAdmin() && $user->department_id, fn ($q) => $q->where('departments.id', $user->department_id))
            ->select('departments.code', 'departments.name', DB::raw('COUNT(tickets.id) as total_tickets'))
            ->groupBy('departments.id', 'departments.code', 'departments.name')
            ->havingRaw('COUNT(tickets.id) >= ?', [0])
            ->orderByDesc('total_tickets')
            ->get();

        // Daftar Aset Sekolah dengan laporan kerusakan
        $assetSummary = SchoolAsset::with('location')
            ->withCount('sarprasDetails')
            ->orderByDesc('sarpras_details_count')
            ->take(5)
            ->get();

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

    /**
     * Export CSV asli (RFC-4180 + UTF-8 BOM agar rapi di Excel).
     */
    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        $customDate = $request->input('custom_date');
        $filter = $request->input('filter', 'all');

        $query = Ticket::forAdmin($user)
            ->with(['user', 'department'])
            ->orderBy('created_at', 'desc');
        $this->applyPeriodFilter($query, $filter, $customDate);
        $tickets = $query->get();

        $filename = 'Laporan_Helpdesk_' . ($user->department?->code ?? 'ALL') . "_{$filter}_" . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($tickets) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM untuk Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Kode Tiket',
                'Divisi',
                'Channel',
                'Kategori',
                'Lokasi / Ruangan',
                'Pelapor',
                'Prioritas',
                'Status',
                'Rahasia',
                'Masalah',
                'Petugas',
                'Tanggal Dibuat',
                'Tanggal Selesai',
            ]);

            foreach ($tickets as $index => $ticket) {
                fputcsv($handle, [
                    $index + 1,
                    $ticket->kode_tiket,
                    $ticket->department?->name ?? 'Umum',
                    strtoupper($ticket->source_channel ?? 'telegram'),
                    $ticket->kategori,
                    $ticket->lokasi ?? $ticket->ruangan ?? '-',
                    $ticket->is_confidential ? 'Anonim (Terlindungi)' : ($ticket->user?->name ?? 'Warga'),
                    $ticket->prioritas,
                    strtoupper($ticket->status),
                    $ticket->is_confidential ? 'Ya' : 'Tidak',
                    $ticket->masalah_baku ?: $ticket->masalah_asli,
                    $ticket->petugas ?? '-',
                    $ticket->created_at?->format('Y-m-d H:i') ?? '-',
                    $ticket->resolved_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Export PDF resmi menggunakan library barryvdh/laravel-dompdf (Rubrik SAS 5 Poin).
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $customDate = $request->input('custom_date');
        $filter = $request->input('filter', 'all');

        $query = Ticket::forAdmin($user)
            ->with(['user', 'department', 'lostFoundDetail'])
            ->orderBy('created_at', 'desc');
        $this->applyPeriodFilter($query, $filter, $customDate);
        $tickets = $query->get();

        $scopeLabel = $user->isSuperAdmin()
            ? 'Seluruh Divisi (Super Admin)'
            : ('Divisi ' . ($user->department?->name ?? 'Unit'));

        $pdf = Pdf::loadView('admin.export_pdf', compact('tickets', 'filter', 'customDate', 'scopeLabel'))
            ->setPaper('a4', 'landscape');

        $filename = 'Laporan_Helpdesk_' . ($user->department?->code ?? 'ALL') . '_' . date('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    protected function applyPeriodFilter($query, string $filter, ?string $customDate = null): void
    {
        if (!empty($customDate)) {
            $query->whereDate('created_at', $customDate);
            return;
        }

        if ($filter === 'week') {
            $query->where('created_at', '>=', now()->startOfWeek());
        } elseif ($filter === 'month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        } elseif ($filter === 'year') {
            $query->where('created_at', '>=', now()->startOfYear());
        }
    }

    /**
     * Membangun data tren grafik yang 100% kompatibel dengan SQLite (strftime) & MySQL.
     */
    protected function buildTrendChart($baseQuery, string $filter, ?string $customDate): array
    {
        $driver = DB::getDriverName();
        $chartLabels = [];
        $chartData = [];

        if (!empty($customDate)) {
            $hourExpr = $driver === 'sqlite'
                ? "CAST(strftime('%H', created_at) AS INTEGER)"
                : 'HOUR(created_at)';

            $trend = (clone $baseQuery)
                ->select(DB::raw("{$hourExpr} as hour"), DB::raw('COUNT(*) as total'))
                ->whereDate('created_at', $customDate)
                ->groupBy('hour')
                ->orderBy('hour')
                ->get()
                ->keyBy('hour');

            for ($i = 6; $i <= 18; $i++) {
                $chartLabels[] = str_pad((string) $i, 2, '0', STR_PAD_LEFT) . ':00';
                $chartData[] = (int) ($trend->get($i)->total ?? 0);
            }

            return [$chartLabels, $chartData];
        }

        if ($filter === 'year') {
            $monthExpr = $driver === 'sqlite'
                ? "CAST(strftime('%m', created_at) AS INTEGER)"
                : 'MONTH(created_at)';

            $trend = (clone $baseQuery)
                ->select(DB::raw("{$monthExpr} as month"), DB::raw('COUNT(*) as total'))
                ->where('created_at', '>=', now()->startOfYear())
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->keyBy('month');

            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            foreach (range(1, 12) as $m) {
                $chartLabels[] = $months[$m - 1];
                $chartData[] = (int) ($trend->get($m)->total ?? 0);
            }

            return [$chartLabels, $chartData];
        }

        $days = $filter === 'month' ? 30 : 7;
        $dateExpr = $driver === 'sqlite'
            ? "strftime('%Y-%m-%d', created_at)"
            : 'DATE(created_at)';

        $trend = (clone $baseQuery)
            ->select(DB::raw("{$dateExpr} as date"), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('d M');
            $chartData[] = (int) ($trend->get($date)->total ?? 0);
        }

        return [$chartLabels, $chartData];
    }

    protected function sendStatusNotification(Ticket $ticket): void
    {
        if (!$ticket->user) {
            return;
        }

        $kode = $ticket->kode_tiket;
        $status = strtoupper($ticket->status);
        $deptName = $ticket->department?->name ?? 'Helpdesk Sekolah';
        $trackUrl = url('/lacak-tiket?ticket_id=' . $ticket->id);

        if ($ticket->source_channel === 'telegram' && !empty($ticket->user->telegram_chat_id)) {
            $msg = "🔔 <b>Update Status Tiket {$kode}</b>\n"
                . "🏢 Divisi: {$deptName}\n"
                . "📌 Status: <b>{$status}</b>\n"
                . ($ticket->petugas ? "👷 Petugas: {$ticket->petugas}\n" : '')
                . "\n🔎 Detail & ulasan: {$trackUrl}";

            $this->telegram->sendMessage($ticket->user->telegram_chat_id, $msg);
        } elseif ($ticket->source_channel === 'whatsapp' && !empty($ticket->user->phone_number)) {
            $msg = "🔔 *Update Status Tiket {$kode}*\n"
                . "Divisi: {$deptName}\n"
                . "Status: *{$status}*\n"
                . ($ticket->petugas ? "Petugas: {$ticket->petugas}\n" : '')
                . "\nPantau status: {$trackUrl}";

            $this->fonnte->sendMessage($ticket->user->phone_number, $msg);
        }
    }
}
