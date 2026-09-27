<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $customDate = $request->input('custom_date');
        $filter = $request->input('filter', 'all');
        $query = Ticket::with('user')->orderBy('created_at', 'desc');

        if (!empty($customDate)) {
            $query->whereDate('created_at', $customDate);
        } else {
            if ($filter == 'week') {
                $query->where('created_at', '>=', now()->startOfWeek());
            } elseif ($filter == 'month') {
                $query->where('created_at', '>=', now()->startOfMonth());
            } elseif ($filter == 'year') {
                $query->where('created_at', '>=', now()->startOfYear());
            }
        }

        $tickets = $query->get();

        // Chart Data 
        $chartData = [];
        $chartLabels = [];
        
        if (!empty($customDate)) {
            $trend = Ticket::select(DB::raw('HOUR(created_at) as hour'), DB::raw('count(*) as total'))
                ->whereDate('created_at', $customDate)
                ->groupBy('hour')
                ->orderBy('hour')
                ->get();
            for($i=6; $i<=18; $i++) {
                $chartLabels[] = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00';
                $match = $trend->firstWhere('hour', $i);
                $chartData[] = $match ? $match->total : 0;
            }
        } elseif ($filter == 'year') {
            $trend = Ticket::select(DB::raw('MONTH(created_at) as month'), DB::raw('count(*) as total'))
                ->where('created_at', '>=', now()->startOfYear())
                ->groupBy('month')
                ->orderBy('month')
                ->get();
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            foreach(range(1, 12) as $m) {
                $chartLabels[] = $months[$m-1];
                $match = $trend->firstWhere('month', $m);
                $chartData[] = $match ? $match->total : 0;
            }
        } else {
            $days = ($filter == 'month') ? 30 : 7;
            $trend = Ticket::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
                ->where('created_at', '>=', now()->subDays($days))
                ->groupBy('date')
                ->orderBy('date')
                ->get();
                
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $chartLabels[] = now()->subDays($i)->format('d M');
                $match = $trend->firstWhere('date', $date);
                $chartData[] = $match ? $match->total : 0;
            }
        }

        return view('admin.dashboard', compact('tickets', 'filter', 'chartLabels', 'chartData'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,dibaca,proses,selesai',
            'petugas' => 'nullable|string',
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket->status = $request->status;
        if ($request->has('petugas')) {
            $ticket->petugas = $request->petugas;
        }
        $ticket->save();

        $this->sendFonnteNotification($ticket);

        return back()->with('success', 'Status tiket berhasil diupdate.');
    }

    private function sendFonnteNotification(Ticket $ticket)
    {
        $kodeTiket = '#TK-' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT);
        $status = strtoupper($ticket->status);
        $ruangan = $ticket->ruangan;

        try {
            // 1. Notifikasi ke Grup Sarpras
            $targetGrup = !empty($ticket->group_id) ? $ticket->group_id : env('SARPRAS_GROUP_ID', '');
            $messageGrup = "📢 *Update Sarpras ({$kodeTiket})*\n"
                . "Ruangan: *{$ruangan}*\n"
                . "Status: *{$status}*";

            Http::timeout(5)
                ->withHeaders(['Authorization' => env('FONNTE_TOKEN')])
                ->post('https://api.fonnte.com/send', [
                    'target'  => $targetGrup,
                    'message' => $messageGrup,
                ]);

            // 2. Jika status SELESAI, kirim notifikasi langsung ke WhatsApp Pelapor
            if ($ticket->status === 'selesai' && $ticket->user && !empty($ticket->user->phone_number)) {
                $pesanPelapor = "✅ *PEMBERITAHUAN: LAPORAN TELAH SELESAI*\n"
                    . "━━━━━━━━━━━━━━━━━━━━\n"
                    . "Halo Bpk/Ibu *{$ticket->user->name}*,\n\n"
                    . "Laporan fasilitas yang Anda sampaikan:\n"
                    . "🎫 *Kode Tiket:* {$kodeTiket}\n"
                    . "📍 *Ruangan:* {$ticket->ruangan}\n"
                    . "📌 *Fasilitas:* " . ($ticket->masalah_baku ?: $ticket->masalah_asli) . "\n\n"
                    . "Status saat ini: *SELESAI DIPERBAIKI* ✅\n"
                    . "Petugas Sarpras telah menyelesaikan perbaikan fasilitas tersebut.\n\n"
                    . "Terima kasih atas kepedulian Anda dalam menjaga fasilitas sekolah! 🙏\n"
                    . "━━━━━━━━━━━━━━━━━━━━\n"
                    . "Lacak status online: " . url('/lacak-tiket?ticket_id=' . $ticket->id);

                Http::timeout(5)
                    ->withHeaders(['Authorization' => env('FONNTE_TOKEN')])
                    ->post('https://api.fonnte.com/send', [
                        'target'  => $ticket->user->phone_number,
                        'message' => $pesanPelapor,
                    ]);
            }
        } catch (\Exception $e) {
            Log::error('Fonnte API Dashboard Error: ' . $e->getMessage());
        }
    }

    public function statistik(Request $request)
    {
        $filter = $request->input('filter', 'all');
        $query = Ticket::query();

        if ($filter == 'week') {
            $query->where('created_at', '>=', now()->startOfWeek());
        } elseif ($filter == 'month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        } elseif ($filter == 'year') {
            $query->where('created_at', '>=', now()->startOfYear());
        }

        $tickets = $query->get();
        $totalLaporan = $tickets->count();
        
        // Penyelesaian (Selesai)
        $tiketSelesai = $tickets->where('status', 'selesai')->count();
        $persenSelesai = $totalLaporan > 0 ? round(($tiketSelesai / $totalLaporan) * 100) : 0;

        // Isu Terbanyak (Kategori)
        $topKategori = Ticket::select('kategori', DB::raw('count(*) as total'))
            ->when($filter == 'month', fn($q) => $q->where('created_at', '>=', now()->startOfMonth()))
            ->when($filter == 'year', fn($q) => $q->where('created_at', '>=', now()->startOfYear()))
            ->groupBy('kategori')
            ->orderBy('total', 'desc')
            ->first();
        $isuTerbanyak = $topKategori ? $topKategori->kategori : '-';
        $isuTerbanyakCount = $topKategori ? $topKategori->total : 0;

        // Ruangan Paling Sering Lapor
        $topRuangan = Ticket::select('ruangan', DB::raw('count(*) as total'))
            ->when($filter == 'month', fn($q) => $q->where('created_at', '>=', now()->startOfMonth()))
            ->when($filter == 'year', fn($q) => $q->where('created_at', '>=', now()->startOfYear()))
            ->groupBy('ruangan')
            ->orderBy('total', 'desc')
            ->first();
        $wilayahAktif = $topRuangan ? $topRuangan->ruangan : '-';
        $wilayahAktifCount = $topRuangan ? $topRuangan->total : 0;

        // Data for Rasio Status Penanganan (Donut Chart)
        $statusCounts = [
            'pending' => $tickets->where('status', 'pending')->count(),
            'dibaca' => $tickets->where('status', 'dibaca')->count(),
            'proses' => $tickets->where('status', 'proses')->count(),
            'selesai' => $tiketSelesai,
        ];

        // Data for Distribusi Kategori Masalah (Pie Chart)
        $kategoriDistribution = Ticket::select('kategori', DB::raw('count(*) as total'))
            ->when($filter == 'month', fn($q) => $q->where('created_at', '>=', now()->startOfMonth()))
            ->when($filter == 'year', fn($q) => $q->where('created_at', '>=', now()->startOfYear()))
            ->whereNotNull('kategori')
            ->groupBy('kategori')
            ->orderBy('total', 'desc')
            ->get();

        $kategoriLabels = $kategoriDistribution->pluck('kategori')->toArray();
        $kategoriData = $kategoriDistribution->pluck('total')->toArray();

        // Peringkat Ruangan Rawan (Leaderboard)
        $ruanganRanking = Ticket::select('ruangan', DB::raw('count(*) as total'), DB::raw('sum(case when status = "selesai" then 1 else 0 end) as selesai_count'))
            ->when($filter == 'month', fn($q) => $q->where('created_at', '>=', now()->startOfMonth()))
            ->when($filter == 'year', fn($q) => $q->where('created_at', '>=', now()->startOfYear()))
            ->whereNotNull('ruangan')
            ->where('ruangan', '!=', '')
            ->groupBy('ruangan')
            ->orderBy('total', 'desc')
            ->take(6)
            ->get();

        // Breakdown Tingkat Prioritas
        $priorityCounts = [
            'tinggi' => $tickets->where('prioritas', 'tinggi')->count(),
            'sedang' => $tickets->where('prioritas', 'sedang')->count(),
            'rendah' => $tickets->where('prioritas', 'rendah')->count(),
        ];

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
            'filter'
        ));
    }

    public function exportCsv(Request $request)
    {
        $customDate = $request->input('custom_date');
        $filter = $request->input('filter', 'all');
        $query = Ticket::with('user')->orderBy('created_at', 'desc');

        if (!empty($customDate)) {
            $query->whereDate('created_at', $customDate);
        } else {
            if ($filter == 'week') {
                $query->where('created_at', '>=', now()->startOfWeek());
            } elseif ($filter == 'month') {
                $query->where('created_at', '>=', now()->startOfMonth());
            } elseif ($filter == 'year') {
                $query->where('created_at', '>=', now()->startOfYear());
            }
        }

        $tickets = $query->get();

        $filename = "Laporan_Tiket_{$filter}_" . date('Ymd') . ".xls";
        $headers = [
            "Content-type"        => "application/vnd.ms-excel",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($tickets) {
            echo '<table border="1" style="border-collapse:collapse; font-family:Arial, sans-serif; font-size:12px;">';
            echo '<thead>';
            echo '<tr>';
            echo '<th style="background-color:#6D8269; color:#ffffff; width:50px; font-weight:bold; padding:10px;">No</th>';
            echo '<th style="background-color:#6D8269; color:#ffffff; width:100px; font-weight:bold; padding:10px;">ID Tiket</th>';
            echo '<th style="background-color:#6D8269; color:#ffffff; width:150px; font-weight:bold; padding:10px;">Kategori</th>';
            echo '<th style="background-color:#6D8269; color:#ffffff; width:200px; font-weight:bold; padding:10px;">Ruangan/Lokasi</th>';
            echo '<th style="background-color:#6D8269; color:#ffffff; width:180px; font-weight:bold; padding:10px;">Pelapor</th>';
            echo '<th style="background-color:#6D8269; color:#ffffff; width:300px; font-weight:bold; padding:10px;">Masalah</th>';
            echo '<th style="background-color:#6D8269; color:#ffffff; width:120px; font-weight:bold; padding:10px;">Status</th>';
            echo '<th style="background-color:#6D8269; color:#ffffff; width:150px; font-weight:bold; padding:10px;">Petugas</th>';
            echo '<th style="background-color:#6D8269; color:#ffffff; width:150px; font-weight:bold; padding:10px;">Tanggal</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
            
            $no = 1;
            foreach ($tickets as $ticket) {
                $kode = '#TK-' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT);
                $tanggal = $ticket->created_at->format('Y-m-d H:i');
                $pelapor = htmlspecialchars($ticket->user->name ?? 'Pelapor WA');
                $kategori = htmlspecialchars($ticket->kategori);
                $ruangan = htmlspecialchars($ticket->ruangan ?? $ticket->lokasi ?? '-');
                $masalah = htmlspecialchars($ticket->masalah_baku ?: $ticket->masalah_asli);
                $petugas = htmlspecialchars($ticket->petugas ?? '-');
                
                // Color code status
                $statusColor = match($ticket->status) {
                    'pending' => '#f59e0b',
                    'dibaca' => '#3b82f6',
                    'proses' => '#10b981',
                    'selesai' => '#059669',
                    default => '#6b7280'
                };
                $status = strtoupper($ticket->status);

                echo '<tr>';
                echo "<td style='text-align:center; padding:8px;'>{$no}</td>";
                echo "<td style='text-align:center; padding:8px;'>{$kode}</td>";
                echo "<td style='text-align:center; padding:8px;'>{$kategori}</td>";
                echo "<td style='padding:8px;'>{$ruangan}</td>";
                echo "<td style='padding:8px;'>{$pelapor}</td>";
                echo "<td style='padding:8px;'>{$masalah}</td>";
                echo "<td style='text-align:center; font-weight:bold; color:{$statusColor}; padding:8px;'>{$status}</td>";
                echo "<td style='text-align:center; padding:8px;'>{$petugas}</td>";
                echo "<td style='text-align:center; padding:8px;'>{$tanggal}</td>";
                echo '</tr>';
                $no++;
            }
            echo '</tbody>';
            echo '</table>';
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $customDate = $request->input('custom_date');
        $filter = $request->input('filter', 'all');
        $query = Ticket::with('user')->orderBy('created_at', 'desc');

        if (!empty($customDate)) {
            $query->whereDate('created_at', $customDate);
        } else {
            if ($filter == 'week') {
                $query->where('created_at', '>=', now()->startOfWeek());
            } elseif ($filter == 'month') {
                $query->where('created_at', '>=', now()->startOfMonth());
            } elseif ($filter == 'year') {
                $query->where('created_at', '>=', now()->startOfYear());
            }
        }

        $tickets = $query->get();
        return view('admin.export_pdf', compact('tickets', 'filter', 'customDate'));
    }
}
