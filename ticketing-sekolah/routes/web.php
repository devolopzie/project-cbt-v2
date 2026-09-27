<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\N8nTestController;
use App\Http\Middleware\AdminMiddleware;

// Auth Routes
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login']);
Route::get('/register', [AdminAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AdminAuthController::class, 'register']);
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

// Admin Protected Routes
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/tickets/{id}/status', [AdminDashboardController::class, 'updateStatus'])->name('dashboard.updateStatus');
    Route::get('/dashboard/export/csv', [AdminDashboardController::class, 'exportCsv'])->name('dashboard.exportCsv');
    Route::get('/dashboard/export/pdf', [AdminDashboardController::class, 'exportPdf'])->name('dashboard.exportPdf');
    Route::get('/statistik', [AdminDashboardController::class, 'statistik'])->name('statistik');
    
    // CRUD Master Data Warga
    Route::resource('warga', \App\Http\Controllers\Admin\WargaController::class)->except(['create', 'show', 'edit']);
    
    // Data Tiket & Log Pesan AI
    Route::get('/tiket', [\App\Http\Controllers\Admin\TiketController::class, 'index'])->name('tiket.index');
    Route::get('/log-pesan', [\App\Http\Controllers\Admin\LogPesanController::class, 'index'])->name('log_pesan.index');
});

// Route untuk testing webhook n8n
Route::get('/test-n8n', [N8nTestController::class, 'testWebhook']);

Route::get('/test-webhook', function () {
    // Ganti URL di bawah dengan Test URL Webhook n8n lu
    $webhookUrl = 'http://localhost:5678/webhook/a394b86d-84c8-41ce-83a3-53321e73653c';

    $response = Http::post($webhookUrl, [
        'pesan' => 'Tolong dong, AC di Ruang Guru 2 netes airnya deres banget dari tadi pagi, lantainya jadi becek.'
    ]);

    return $response->json();
});

// Frontend Routes
Route::get('/', function () {
    $totalTiket = \App\Models\Ticket::count();
    $tiketSelesai = \App\Models\Ticket::where('status', 'selesai')->count();
    $tiketProses = \App\Models\Ticket::whereIn('status', ['proses', 'dibaca'])->count();
    $recentTickets = \App\Models\Ticket::latest()->take(3)->get();
    $ticket = null;
    $searched = false;
    
    return view('welcome', compact('totalTiket', 'tiketSelesai', 'tiketProses', 'recentTickets', 'ticket', 'searched'));
})->name('home');

Route::get('/lacak-tiket', function (\Illuminate\Http\Request $request) {
    $nomor = $request->query('ticket_id');
    $ticket = null;
    $searched = false;
    
    if ($nomor !== null && trim($nomor) !== '') {
        $searched = true;
        $cleanId = preg_replace('/[^0-9]/', '', $nomor);
        if ($cleanId) {
            $ticket = \App\Models\Ticket::with(['user', 'assignee'])->find($cleanId);
        }
    }
    
    if ($request->ajax() || $request->wantsJson()) {
        if ($ticket) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $ticket->id,
                    'kode' => '#TK-' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT),
                    'ruangan' => $ticket->ruangan ?? $ticket->lokasi ?? 'Umum',
                    'kategori' => $ticket->kategori,
                    'prioritas' => $ticket->prioritas,
                    'status' => $ticket->status,
                    'masalah' => $ticket->masalah_baku ?: $ticket->masalah_asli,
                    'rangkuman' => $ticket->rangkuman_ai,
                    'created_at' => $ticket->created_at ? $ticket->created_at->format('d M Y, H:i') : '-',
                    'updated_at' => $ticket->updated_at ? $ticket->updated_at->format('d M Y, H:i') : '-',
                    'teknisi' => $ticket->assignee ? $ticket->assignee->name : 'Tim Sarpras',
                ]
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'Laporan tiket #' . htmlspecialchars($nomor) . ' tidak ditemukan dalam sistem.'
        ], 404);
    }
    
    $totalTiket = \App\Models\Ticket::count();
    $tiketSelesai = \App\Models\Ticket::where('status', 'selesai')->count();
    $tiketProses = \App\Models\Ticket::whereIn('status', ['proses', 'dibaca'])->count();
    $recentTickets = \App\Models\Ticket::latest()->take(3)->get();
    
    return view('welcome', compact('ticket', 'searched', 'nomor', 'totalTiket', 'tiketSelesai', 'tiketProses', 'recentTickets'));
})->name('lacak_tiket');
