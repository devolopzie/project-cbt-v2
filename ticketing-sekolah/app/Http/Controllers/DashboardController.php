<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard beserta data analitik Sarpras
     */
    public function index()
    {
        // 1. Hitung total tiket berdasarkan masing-masing status
        $statusCounts = \App\Models\Ticket::select('status', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $totals = [
            'pending' => $statusCounts['pending'] ?? 0,
            'dibaca'  => $statusCounts['dibaca'] ?? 0,
            'proses'  => $statusCounts['proses'] ?? 0,
            'selesai' => $statusCounts['selesai'] ?? 0,
        ];

        // 2. Dapatkan Top 5 ruangan yang paling sering rusak secara keseluruhan
        $topRuanganOverall = \App\Models\Ticket::select('ruangan', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->whereNotNull('ruangan')
            ->where('ruangan', '!=', '')
            ->groupBy('ruangan')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // 3. Dapatkan Top 5 ruangan yang paling sering rusak khusus pada bulan ini
        $topRuanganThisMonth = \App\Models\Ticket::select('ruangan', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->whereNotNull('ruangan')
            ->where('ruangan', '!=', '')
            ->whereMonth('created_at', \Carbon\Carbon::now()->month)
            ->whereYear('created_at', \Carbon\Carbon::now()->year)
            ->groupBy('ruangan')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('totals', 'topRuanganOverall', 'topRuanganThisMonth'));
    }

    /**
     * Memperbarui status tiket via API / AJAX (untuk frontend trigger n8n)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,dibaca,proses,selesai',
        ]);

        $ticket = \App\Models\Ticket::findOrFail($id);
        $oldStatus = $ticket->status;
        $ticket->status = $request->status;
        $ticket->save();

        // Return response dalam format JSON
        return response()->json([
            'success' => true,
            'message' => 'Status tiket berhasil diperbarui',
            'data'    => [
                'ticket_id'  => $ticket->id,
                'ruangan'    => $ticket->ruangan,
                'old_status' => $oldStatus,
                'new_status' => $ticket->status,
            ]
        ]);
    }
}
