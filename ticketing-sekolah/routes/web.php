<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PublicPortalController;
use App\Http\Middleware\AdminMiddleware;

// Auth Routes
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login']);
Route::post('/login/demo', [AdminAuthController::class, 'demoLogin'])->name('login.demo');
Route::get('/register', [AdminAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AdminAuthController::class, 'register']);
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

// Admin Protected Routes
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/tickets/{id}/status', [AdminDashboardController::class, 'updateStatus'])->name('dashboard.updateStatus');
    Route::post('/dashboard/tickets/{id}/transfer', [AdminDashboardController::class, 'transferDepartment'])->name('dashboard.transferDepartment');
    Route::get('/dashboard/export/csv', [AdminDashboardController::class, 'exportCsv'])->name('dashboard.exportCsv');
    Route::get('/dashboard/export/pdf', [AdminDashboardController::class, 'exportPdf'])->name('dashboard.exportPdf');
    Route::get('/statistik', [AdminDashboardController::class, 'statistik'])->name('statistik');
    
    // CRUD Master Data Warga
    Route::resource('warga', \App\Http\Controllers\Admin\WargaController::class)->except(['create', 'show', 'edit']);
    
    // CRUD Data Tiket Laporan (Manual Admin) & Log Pesan AI
    Route::resource('tiket', \App\Http\Controllers\Admin\TiketController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/log-pesan', [\App\Http\Controllers\Admin\LogPesanController::class, 'index'])->name('log_pesan.index');
});

// Frontend Routes (Portal Publik dengan Sensor Privasi is_confidential)
Route::get('/', [PublicPortalController::class, 'index'])->name('home');
Route::get('/barang-hilang', [PublicPortalController::class, 'barangHilang'])->name('barang_hilang');
Route::get('/lacak-tiket', [PublicPortalController::class, 'lacakTiket'])->name('lacak_tiket');
Route::post('/lacak-tiket/{ticket}/feedback', [PublicPortalController::class, 'storeFeedback'])->name('lacak_tiket.feedback');
Route::post('/web-chat', [PublicPortalController::class, 'webChat'])->name('web_chat');
