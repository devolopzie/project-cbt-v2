@extends('layouts.admin')

@section('title', 'Pusat Kendali Tiket')

@section('content')

@php
    $urgentTickets = $tickets->filter(function($t) {
        return $t->status !== 'selesai' && (
            strtolower($t->prioritas ?? '') === 'tinggi' || 
            stripos($t->ruangan, 'cbt') !== false || 
            stripos($t->masalah_asli, 'darurat') !== false ||
            stripos($t->masalah_asli, 'ujian') !== false
        );
    });
@endphp

<!-- Urgent / High Priority Alert Banner (Jika Ada Kendala Mendesak) -->
@if($urgentTickets->count() > 0)
<div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border-2 border-rose-300 dark:border-rose-900/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm animate-pulse">
    <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-lg font-bold flex-shrink-0 shadow-xs">
            <i class="fas fa-triangle-exclamation"></i>
        </div>
        <div>
            <div class="flex items-center gap-2">
                <h4 class="font-bold text-sm sm:text-base text-rose-950 dark:text-rose-200 font-display">
                    Perhatian: {{ $urgentTickets->count() }} Laporan Fasilitas Memerlukan Tindakan Mendesak
                </h4>
                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-rose-200 dark:bg-rose-900 text-rose-900 dark:text-rose-200">
                    Prioritas Tinggi
                </span>
            </div>
            <p class="text-xs text-rose-700 dark:text-rose-300/80 mt-0.5 font-medium">
                {{ $urgentTickets->first()->ruangan }}: {{ Str::limit($urgentTickets->first()->masalah_baku ?: $urgentTickets->first()->masalah_asli, 85) }}
            </p>
        </div>
    </div>
    <button type="button" onclick="filterStatus('pending'); document.getElementById('ticket-table-container').scrollIntoView({behavior: 'smooth', block: 'start'})" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold whitespace-nowrap transition-colors flex items-center justify-center gap-1.5 shadow-xs cursor-pointer">
        <span>Lihat Antrean</span>
        <i class="fas fa-arrow-right text-xs"></i>
    </button>
</div>
@endif

<!-- Top Headline & Info -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-3">
            <h2 class="text-xl sm:text-2xl font-bold text-stone-900 dark:text-adm-text font-display">Pusat Kendali Helpdesk AI</h2>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 flex items-center gap-1.5 shadow-xs" id="sync-status">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>{{ auth()->user()->isSuperAdmin() ? 'Super Admin' : (auth()->user()->department?->name ?? 'Divisi') }}</span>
            </span>
        </div>
        <p class="text-stone-600 dark:text-stone-300 text-xs sm:text-sm mt-1">
            Tiket multi-divisi otomatis dari Telegram Bot &amp; WhatsApp Fonnte melalui AI Smart Router.
        </p>
    </div>
    
    <div class="flex flex-wrap items-center gap-2.5">
        <!-- Filter Form -->
        <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
            @if(auth()->user()->isSuperAdmin())
            <select name="department_id" onchange="this.form.submit()" class="bg-white dark:bg-adm-sidebar border border-stone-300 dark:border-adm-border rounded-lg text-xs sm:text-sm px-3 py-2 focus:outline-none focus:border-sage-500 text-stone-800 dark:text-adm-text font-medium shadow-xs">
                <option value="">🏢 Semua Divisi</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ (string) $departmentFilter === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            @endif

            <input type="date" name="custom_date" id="custom_date" value="{{ request('custom_date') }}" onchange="document.getElementById('filter_select').value='all'; this.form.submit()" class="bg-white dark:bg-adm-sidebar border border-stone-300 dark:border-adm-border rounded-lg text-xs sm:text-sm px-3 py-2 focus:outline-none focus:border-sage-500 text-stone-800 dark:text-adm-text font-medium shadow-xs" title="Pilih Tanggal Spesifik">
            
            <select name="filter" id="filter_select" onchange="document.getElementById('custom_date').value=''; this.form.submit()" class="bg-white dark:bg-adm-sidebar border border-stone-300 dark:border-adm-border rounded-lg text-xs sm:text-sm px-3 py-2 focus:outline-none focus:border-sage-500 text-stone-800 dark:text-adm-text font-medium shadow-xs">
                <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>📅 Semua Waktu</option>
                <option value="week" {{ request('filter') == 'week' ? 'selected' : '' }}>📅 Minggu Ini</option>
                <option value="month" {{ request('filter') == 'month' ? 'selected' : '' }}>📅 Bulan Ini</option>
                <option value="year" {{ request('filter') == 'year' ? 'selected' : '' }}>📅 Tahun Ini</option>
            </select>
        </form>

        <!-- Export Buttons -->
        <a href="{{ route('dashboard.exportCsv', ['filter' => request('filter'), 'custom_date' => request('custom_date')]) }}" class="bg-white hover:bg-stone-50 dark:bg-adm-card dark:hover:bg-adm-hover text-stone-700 dark:text-stone-200 border border-stone-300 dark:border-adm-border px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors flex items-center gap-1.5 shadow-xs">
            <i class="fas fa-file-csv text-emerald-600 dark:text-emerald-400"></i> CSV
        </a>
        <a href="{{ route('dashboard.exportPdf', ['filter' => request('filter'), 'custom_date' => request('custom_date')]) }}" class="bg-white hover:bg-stone-50 dark:bg-adm-card dark:hover:bg-adm-hover text-stone-700 dark:text-stone-200 border border-stone-300 dark:border-adm-border px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors flex items-center gap-1.5 shadow-xs">
            <i class="fas fa-file-pdf text-rose-600 dark:text-rose-400"></i> PDF
        </a>
    </div>
</div>

<!-- 4 KPI Summary Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card: Total -->
    <div class="admin-card rounded-xl p-4 sm:p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-stone-300">Total Laporan</span>
            <div class="w-8 h-8 rounded-lg bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300 flex items-center justify-center text-xs">
                <i class="fas fa-folder-tree"></i>
            </div>
        </div>
        <div class="text-2xl sm:text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">
            {{ $tickets->count() }}
        </div>
        <div class="text-xs text-stone-600 dark:text-stone-300 mt-1 font-medium">Tiket terdaftar di sistem</div>
    </div>

    <!-- Card: Pending (Perlu Respon) -->
    <div class="admin-card rounded-xl p-4 sm:p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-gold-400">Perlu Respon</span>
            <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-gold-400 flex items-center justify-center text-xs">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="text-2xl sm:text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">
            {{ $tickets->whereIn('status', ['pending', 'dibaca'])->count() }}
        </div>
        <div class="text-xs text-stone-600 dark:text-stone-300 mt-1 font-medium">Tiket baru / Belum dikerjakan</div>
    </div>

    <!-- Card: Proses (Pengerjaan) -->
    <div class="admin-card rounded-xl p-4 sm:p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-bold uppercase tracking-wider text-blue-700 dark:text-sky-400">Pengerjaan</span>
            <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-sky-400 flex items-center justify-center text-xs">
                <i class="fas fa-wrench"></i>
            </div>
        </div>
        <div class="text-2xl sm:text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">
            {{ $tickets->where('status', 'proses')->count() }}
        </div>
        <div class="text-xs text-stone-600 dark:text-stone-300 mt-1 font-medium">Teknisi sedang bertugas</div>
    </div>

    <!-- Card: Selesai -->
    <div class="admin-card rounded-xl p-4 sm:p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Selesai</span>
            <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-xs">
                <i class="fas fa-circle-check"></i>
            </div>
        </div>
        <div class="text-2xl sm:text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">
            {{ $tickets->where('status', 'selesai')->count() }}
        </div>
        <div class="text-xs text-stone-600 dark:text-stone-300 mt-1 font-medium">Fasilitas berhasil diperbaiki</div>
    </div>
</div>

<!-- Chart Section -->
<div class="admin-card rounded-xl p-4 sm:p-5 mb-6 mt-6">
    <h3 class="font-bold text-stone-900 dark:text-adm-text text-sm sm:text-base mb-4 flex items-center gap-2">
        <i class="fas fa-chart-area text-sage-600"></i>
        <span>Tren Laporan Masuk</span>
    </h3>
    <div id="chart"></div>
</div>

<!-- Main Table Card with Instant Filter Tabs & Search -->
<div id="ticket-table-container" class="admin-card rounded-xl overflow-hidden shadow-xs">
    
    <!-- Table Toolbar: Filter Tabs & Real-time Search -->
    <div class="p-4 sm:p-5 border-b border-stone-200 dark:border-adm-border flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-stone-50/50 dark:bg-[#1A221C]">
        
        <!-- Status Tabs Filter -->
        <div class="flex flex-wrap items-center gap-1.5">
            <button type="button" onclick="filterStatus('all')" id="tab-all" class="status-tab px-3.5 py-1.5 rounded-lg text-xs font-bold bg-sage-700 text-white transition-all cursor-pointer shadow-2xs">
                Semua ({{ $tickets->count() }})
            </button>
            <button type="button" onclick="filterStatus('pending')" id="tab-pending" class="status-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-stone-200/80 dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-amber-100 dark:hover:bg-amber-950/60 transition-all flex items-center gap-1.5 cursor-pointer">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <span>Perlu Respon ({{ $tickets->whereIn('status', ['pending', 'dibaca'])->count() }})</span>
            </button>
            <button type="button" onclick="filterStatus('proses')" id="tab-proses" class="status-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-stone-200/80 dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-blue-100 dark:hover:bg-blue-950/60 transition-all flex items-center gap-1.5 cursor-pointer">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                <span>Dikerjakan ({{ $tickets->where('status', 'proses')->count() }})</span>
            </button>
            <button type="button" onclick="filterStatus('selesai')" id="tab-selesai" class="status-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-stone-200/80 dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-emerald-100 dark:hover:bg-emerald-950/60 transition-all flex items-center gap-1.5 cursor-pointer">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>Selesai ({{ $tickets->where('status', 'selesai')->count() }})</span>
            </button>
        </div>

        <!-- Live Instant Search Input -->
        <div class="relative w-full lg:w-80">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
            <input 
                type="text" 
                id="ticket-search-input" 
                onkeyup="searchTickets()" 
                placeholder="Cari ID, ruangan, pelapor, atau keluhan..." 
                class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-stone-300 dark:border-adm-border bg-white dark:bg-[#141B15] text-xs sm:text-sm text-stone-900 dark:text-adm-text placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-sage-500/30 focus:border-sage-600 font-medium"
            >
        </div>
    </div>

    <!-- Table Content -->
    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-stone-200 dark:border-adm-border bg-stone-100/70 dark:bg-[#151D17] text-xs font-semibold uppercase tracking-wider text-stone-700 dark:text-stone-300">
                    <th scope="col" class="py-3 px-4 sm:px-5">Tiket & Waktu</th>
                    <th scope="col" class="py-3 px-4 sm:px-5">Ruangan / Lokasi</th>
                    <th scope="col" class="py-3 px-4 sm:px-5">Pelapor</th>
                    <th scope="col" class="py-3 px-4 sm:px-5">Masalah / Ringkasan AI</th>
                    <th scope="col" class="py-3 px-4 sm:px-5">Status</th>
                    <th scope="col" class="py-3 px-4 sm:px-5 text-right">Aksi & Detail</th>
                </tr>
            </thead>
            <tbody id="ticket-table-body" class="divide-y divide-stone-200 dark:divide-adm-border/70 text-xs sm:text-sm">
                @forelse ($tickets as $ticket)
                @php
                    $deptCode = $ticket->department?->code ?? 'SARPRAS';
                    $deptName = $ticket->department?->name ?? 'Sarana & Prasarana';
                    $detailSummary = 'Tidak ada metadata tambahan';
                    if ($ticket->sarprasDetail) {
                        $detailSummary = 'Aset: ' . ($ticket->sarprasDetail->nama_aset ?? '-') . ' • Kerusakan: ' . ucfirst($ticket->sarprasDetail->tingkat_kerusakan) . ($ticket->sarprasDetail->location ? ' • ' . $ticket->sarprasDetail->location->full_path : '');
                    } elseif ($ticket->lostFoundDetail) {
                        $detailSummary = 'Lost & Found (' . strtoupper($ticket->lostFoundDetail->jenis_laporan) . '): ' . $ticket->lostFoundDetail->nama_barang . ' • Status Klaim: ' . strtoupper($ticket->lostFoundDetail->claim_status);
                    } elseif ($ticket->kesiswaanDetail) {
                        $detailSummary = 'Kesiswaan & BK: ' . $ticket->kesiswaanDetail->jenis_kasus . ' • Kerahasiaan: ' . strtoupper(str_replace('_', ' ', $ticket->kesiswaanDetail->tingkat_kerahasiaan));
                    }

                    $ticketData = [
                        'id' => $ticket->id,
                        'kode' => '#TK-' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT),
                        'department_id' => $ticket->department_id,
                        'department_code' => $deptCode,
                        'department_name' => $deptName,
                        'source_channel' => strtoupper($ticket->source_channel ?? 'telegram'),
                        'is_confidential' => (bool) $ticket->is_confidential,
                        'detail_summary' => $detailSummary,
                        'ruangan' => $ticket->ruangan ?? $ticket->lokasi ?? 'Umum',
                        'kategori' => $ticket->kategori ?: 'Fasilitas',
                        'prioritas' => ucfirst($ticket->prioritas ?: 'Sedang'),
                        'status' => $ticket->status,
                        'pelapor_nama' => $ticket->is_confidential ? 'Anonim (Terlindungi)' : ($ticket->user->name ?? 'Warga'),
                        'pelapor_phone' => $ticket->is_confidential ? '' : ($ticket->user->phone_number ?? ''),
                        'masalah_asli' => $ticket->masalah_asli,
                        'masalah_baku' => $ticket->masalah_baku ?: $ticket->masalah_asli,
                        'rangkuman_ai' => $ticket->rangkuman_ai,
                        'foto_url' => $ticket->foto ? asset('storage/' . $ticket->foto) : null,
                        'attachments' => $ticket->attachments->map(fn ($att) => [
                            'stage' => strtoupper($att->stage),
                            'url' => asset('storage/' . $att->file_path),
                            'caption' => $att->caption ?: basename($att->file_path),
                        ])->values()->toArray(),
                        'waktu' => $ticket->created_at->format('d M Y, H:i') . ' WIB',
                        'action_url' => route('dashboard.updateStatus', $ticket->id),
                        'transfer_url' => route('dashboard.transferDepartment', $ticket->id),
                    ];

                    $badge = match($ticket->status) {
                        'pending' => [
                            'bg' => 'bg-amber-100 text-amber-900 dark:bg-[#38260F] dark:text-gold-300 border-amber-300 dark:border-[#523A1B]',
                            'dot' => 'bg-amber-600 dark:bg-gold-400',
                            'label' => 'Pending',
                        ],
                        'dibaca' => [
                            'bg' => 'bg-blue-100 text-blue-900 dark:bg-[#132433] dark:text-sky-300 border-blue-300 dark:border-[#1E3850]',
                            'dot' => 'bg-blue-600 dark:bg-sky-400',
                            'label' => 'Dibaca',
                        ],
                        'proses' => [
                            'bg' => 'bg-sage-100 text-sage-900 dark:bg-[#1E2D22] dark:text-sage-300 border-sage-300 dark:border-[#2F4434]',
                            'dot' => 'bg-sage-600 dark:bg-sage-400',
                            'label' => 'Proses',
                        ],
                        'selesai' => [
                            'bg' => 'bg-emerald-100 text-emerald-900 dark:bg-[#142B1E] dark:text-emerald-300 border-emerald-300 dark:border-[#1F422F]',
                            'dot' => 'bg-emerald-600 dark:bg-emerald-400',
                            'label' => 'Selesai',
                        ],
                        default => [
                            'bg' => 'bg-stone-200 text-stone-800 dark:bg-stone-800 dark:text-stone-300 border-stone-300 dark:border-stone-700',
                            'dot' => 'bg-stone-500',
                            'label' => ucfirst($ticket->status),
                        ]
                    };

                    $isPrioritasTinggi = strtolower($ticket->prioritas ?? '') === 'tinggi';
                @endphp
                <tr 
                    class="ticket-row hover:bg-stone-50 dark:hover:bg-adm-hover transition-colors"
                    data-status="{{ $ticket->status }}"
                    data-search="#tk-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }} {{ $ticket->id }} {{ strtolower($ticket->ruangan ?? '') }} {{ strtolower($ticket->user->name ?? '') }} {{ strtolower($ticket->user->phone_number ?? '') }} {{ strtolower($ticket->masalah_baku ?: $ticket->masalah_asli) }}"
                >
                    <!-- Date & Ticket Code -->
                    <td class="py-3.5 px-4 sm:px-5 whitespace-nowrap">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="font-mono text-xs sm:text-sm text-stone-900 dark:text-adm-text font-bold">
                                #TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}
                            </span>
                            @if($isPrioritasTinggi)
                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse" title="Prioritas Tinggi"></span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1 mt-1 flex-wrap">
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-sage-900 text-sage-200 border border-sage-700">{{ $deptCode }}</span>
                            @if($ticket->is_confidential)
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-rose-950 text-rose-300 border border-rose-800"><i class="fas fa-lock text-[8px] mr-0.5"></i>Rahasia</span>
                            @endif
                        </div>
                        <div class="text-xs text-stone-500 dark:text-stone-400 font-mono mt-1">
                            {{ $ticket->created_at->format('d M Y, H:i') }}
                        </div>
                    </td>

                    <!-- Ruangan -->
                    <td class="py-3.5 px-4 sm:px-5 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-stone-100 dark:bg-sage-950 text-stone-700 dark:text-sage-200 flex items-center justify-center text-xs">
                                <i class="fas fa-door-closed"></i>
                            </span>
                            <div>
                                <span class="font-semibold text-stone-900 dark:text-adm-text text-xs sm:text-sm block">
                                    {{ !empty($ticket->ruangan) ? $ticket->ruangan : (!empty($ticket->lokasi) ? $ticket->lokasi : 'Umum') }}
                                </span>
                                <span class="text-[11px] text-stone-500 dark:text-adm-muted font-normal">
                                    {{ $ticket->kategori ?: 'Fasilitas' }}
                                </span>
                            </div>
                        </div>
                    </td>

                    <!-- Pelapor -->
                    <td class="py-3.5 px-4 sm:px-5 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-300 flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr($ticket->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <span class="text-xs sm:text-sm text-stone-900 dark:text-stone-200 font-semibold block">
                                    {{ $ticket->user->name ?? 'Pelapor WA' }}
                                </span>
                                @if($ticket->user && $ticket->user->phone_number)
                                    <span class="text-[11px] text-stone-500 dark:text-stone-400 font-mono">
                                        {{ $ticket->user->phone_number }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>

                    <!-- Rangkuman Kerusakan -->
                    <td class="py-3.5 px-4 sm:px-5 max-w-xs">
                        <p class="text-xs sm:text-sm text-stone-800 dark:text-stone-200 truncate font-medium" title="{{ $ticket->masalah_asli ?? $ticket->masalah_baku }}">
                            {{ $ticket->rangkuman_ai ?? ($ticket->masalah_baku ?? $ticket->masalah_asli) }}
                        </p>
                        <div class="flex items-center gap-2 mt-1">
                            @if($ticket->rangkuman_ai)
                                <span class="inline-flex items-center gap-1 text-[11px] text-sage-700 dark:text-sage-300 font-medium">
                                    <i class="fas fa-robot text-[10px]"></i> AI Ringkasan
                                </span>
                            @endif
                            @if($ticket->foto)
                                <span class="inline-flex items-center gap-1 text-[11px] text-blue-600 dark:text-blue-400 font-semibold">
                                    <i class="fas fa-camera text-[10px]"></i> Ada Foto
                                </span>
                            @endif
                        </div>
                    </td>

                    <!-- Status Badge -->
                    <td class="py-3.5 px-4 sm:px-5 whitespace-nowrap">
                        <div class="flex flex-col gap-1.5 items-start">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $badge['bg'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                <span>{{ $badge['label'] }}</span>
                            </span>
                            @if($ticket->petugas)
                            <div class="text-[11px] font-medium text-stone-600 dark:text-stone-400 bg-stone-100 dark:bg-stone-800/50 px-2 py-0.5 rounded border border-stone-200 dark:border-stone-700/50">
                                <i class="fas fa-user-wrench text-[10px] mr-1 text-sage-600 dark:text-sage-400"></i> {{ $ticket->petugas }}
                            </div>
                            @endif
                        </div>
                    </td>

                    <!-- Aksi & Tombol Detail -->
                    <td class="py-3.5 px-4 sm:px-5 whitespace-nowrap text-right">
                        <div class="inline-flex items-center gap-2">
                            <!-- View Detail Modal Button -->
                            <button 
                                type="button" 
                                onclick="openTicketModal({{ json_encode($ticketData) }})" 
                                class="p-2 rounded-lg bg-stone-100 hover:bg-stone-200 dark:bg-stone-800 dark:hover:bg-stone-700 text-stone-700 dark:text-stone-200 text-xs font-semibold transition-colors flex flex-col items-center justify-center gap-1 shadow-2xs h-[56px] w-[56px]"
                                title="Lihat Detail Tiket & Foto"
                            >
                                <i class="fas fa-eye text-sm text-sage-600"></i>
                                <span class="text-[10px]">Detail</span>
                            </button>

                            <!-- Inline Quick Status Form -->
                            <form action="{{ route('dashboard.updateStatus', $ticket->id) }}" method="POST" class="flex flex-col gap-1.5 w-[140px]">
                                @csrf
                                <div class="flex gap-1.5">
                                    <select name="status" class="bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-lg text-xs text-stone-800 dark:text-adm-text px-2 py-1.5 focus:outline-none focus:border-sage-500 font-medium w-full">
                                        <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="dibaca" {{ $ticket->status == 'dibaca' ? 'selected' : '' }}>Dibaca</option>
                                        <option value="proses" {{ $ticket->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                        <option value="selesai" {{ $ticket->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <button type="submit" title="Simpan Perubahan" class="bg-sage-700 hover:bg-sage-800 text-white px-2 py-1.5 rounded-lg text-xs font-semibold border border-sage-600 transition-colors shadow-2xs cursor-pointer flex-shrink-0">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                                <input type="text" name="petugas" value="{{ $ticket->petugas }}" placeholder="Petugas (Opsional)" class="bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-lg text-[11px] text-stone-800 dark:text-adm-text px-2 py-1 focus:outline-none focus:border-sage-500 font-medium w-full placeholder-stone-400">
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr id="ticket-empty-row">
                    <td colspan="6" class="py-14 text-center">
                        <div class="w-14 h-14 rounded-xl bg-stone-100 dark:bg-adm-bg mx-auto flex items-center justify-center text-xl text-stone-400 dark:text-adm-muted mb-2">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-stone-500 font-medium">Belum ada data tiket tercatat</p>
                    </td>
                </tr>
                @endforelse
                
                <!-- No match search row -->
                <tr id="ticket-no-search-row" class="hidden">
                    <td colspan="6" class="py-12 text-center text-stone-500 text-xs sm:text-sm">
                        <i class="fas fa-magnifying-glass text-lg mb-1.5 block text-stone-400"></i>
                        Tidak ditemukan tiket yang sesuai dengan filter atau kata kunci pencarian.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Pop-up: Detail Tiket & Tindak Lanjut -->
<div id="ticket-modal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white dark:bg-adm-card border border-stone-300 dark:border-adm-border rounded-2xl max-w-xl w-full p-6 sm:p-7 space-y-5 shadow-2xl relative max-h-[90vh] overflow-y-auto custom-scroll text-left text-stone-900 dark:text-adm-text">
        
        <!-- Close Button -->
        <button onclick="closeTicketModal()" class="absolute right-4 top-4 w-8 h-8 rounded-lg bg-stone-100 dark:bg-stone-800 hover:bg-stone-200 text-stone-500 dark:text-stone-300 flex items-center justify-center text-sm transition-colors cursor-pointer">
            <i class="fas fa-times"></i>
        </button>

        <!-- Header: Ticket Code & Badges -->
        <div class="flex items-center gap-3 pr-8">
            <span id="modal-ticket-id" class="font-mono font-bold text-xl text-stone-900 dark:text-adm-text">#TK-00000</span>
            <span id="modal-status-badge" class="px-2.5 py-0.5 rounded-md text-xs font-semibold">Status</span>
            <span id="modal-priority-badge" class="px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider">Sedang</span>
        </div>

        <!-- Ruangan & Pelapor Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
            <div class="p-3.5 rounded-xl bg-stone-50 dark:bg-[#141B15] border border-stone-200 dark:border-adm-border">
                <span class="text-stone-500 dark:text-adm-muted text-xs block font-medium">Lokasi / Ruangan</span>
                <span id="modal-ruangan" class="font-bold text-stone-900 dark:text-adm-text mt-0.5 block">-</span>
                <span id="modal-kategori" class="text-xs text-stone-500 mt-0.5 block">Kategori: -</span>
            </div>
            <div class="p-3.5 rounded-xl bg-stone-50 dark:bg-[#141B15] border border-stone-200 dark:border-adm-border">
                <span class="text-stone-500 dark:text-adm-muted text-xs block font-medium">Pelapor</span>
                <span id="modal-pelapor" class="font-bold text-stone-900 dark:text-adm-text mt-0.5 block">-</span>
                <span id="modal-phone" class="text-xs text-stone-500 font-mono mt-0.5 block">-</span>
            </div>
        </div>

        <!-- Detail Spesifik Divisi (1:1) -->
        <div class="p-3.5 rounded-xl bg-sage-900/40 border border-sage-700/60 text-xs">
            <div class="flex items-center justify-between mb-1">
                <span class="font-bold uppercase tracking-wider text-gold-400">
                    <i class="fas fa-sitemap mr-1"></i> <span id="modal-dept-name">Divisi</span>
                </span>
                <span id="modal-channel-badge" class="px-2 py-0.5 rounded bg-adm-bg text-sage-200 font-mono text-[10px]">TELEGRAM</span>
            </div>
            <p id="modal-detail-summary" class="text-stone-700 dark:text-sage-100 font-medium">-</p>
        </div>

        <!-- Ringkasan AI & Masalah Asli -->
        <div class="space-y-3 text-xs sm:text-sm">
            <div>
                <span class="text-stone-500 dark:text-adm-muted text-xs font-bold uppercase tracking-wider block mb-1">
                    <i class="fas fa-robot text-emerald-600 mr-1"></i> Rangkuman Sistem / AI:
                </span>
                <p id="modal-rangkuman" class="p-3.5 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/60 text-emerald-900 dark:text-emerald-300 leading-relaxed font-medium">
                    -
                </p>
            </div>
            <div>
                <span class="text-stone-500 dark:text-adm-muted text-xs font-bold uppercase tracking-wider block mb-1">
                    <i class="fas fa-comment-dots text-stone-400 mr-1"></i> Pesan Asli Pelapor:
                </span>
                <p id="modal-masalah-asli" class="p-3.5 rounded-xl bg-stone-50 dark:bg-[#141B15] border border-stone-200 dark:border-adm-border text-stone-700 dark:text-stone-300 leading-relaxed max-h-36 overflow-y-auto custom-scroll font-normal">
                    -
                </p>
            </div>
        </div>

        <!-- Foto Bukti & Galeri Lampiran (Before / Progress / After) -->
        <div id="modal-foto-section" class="space-y-2.5">
            <span class="text-stone-500 dark:text-adm-muted text-xs font-bold uppercase tracking-wider block">
                <i class="fas fa-camera text-blue-500 mr-1"></i> Foto Bukti &amp; Lampiran:
            </span>
            <div id="modal-foto-container" class="hidden">
                <div class="relative rounded-xl overflow-hidden border border-stone-200 dark:border-adm-border max-h-60 bg-stone-100 dark:bg-[#141B15] flex items-center justify-center">
                    <img id="modal-foto-img" src="" alt="Foto Bukti Laporan" class="w-full h-full object-cover">
                    <a id="modal-foto-link" href="#" target="_blank" class="absolute bottom-2 right-2 px-3 py-1.5 rounded-lg bg-black/75 hover:bg-black text-white text-xs font-semibold transition-colors flex items-center gap-1.5 shadow-md">
                        <i class="fas fa-magnifying-glass-plus"></i>
                        <span>Buka Ukuran Penuh</span>
                    </a>
                </div>
            </div>
            <div id="modal-attachments-list" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 hidden"></div>
            <p id="modal-foto-empty" class="text-xs text-stone-500 dark:text-adm-muted italic p-3 rounded-xl bg-stone-50 dark:bg-[#141B15] border border-dashed border-stone-300 dark:border-adm-border">
                Belum ada foto dilampirkan dari pelapor maupun petugas.
            </p>
        </div>

        <!-- Tombol Aksi: Chat WhatsApp Pelapor & Form Update Status -->
        <div class="pt-4 border-t border-stone-200 dark:border-adm-border space-y-3">
            <!-- WA Direct Chat Button -->
            <a id="modal-wa-btn" href="#" target="_blank" class="w-full py-2.5 px-4 rounded-xl font-semibold text-xs sm:text-sm bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center gap-2 transition-colors shadow-xs">
                <i class="fab fa-whatsapp text-lg"></i>
                <span id="modal-wa-text">Chat Pelapor via WhatsApp</span>
            </a>

            <!-- Status Form + Upload Bukti Foto inside Modal -->
            <form id="modal-status-form" action="" method="POST" enctype="multipart/form-data" class="space-y-2.5">
                @csrf
                <div class="flex items-center gap-2">
                    <select id="modal-status-select" name="status" class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl text-xs sm:text-sm text-stone-800 dark:text-adm-text px-3 py-2 focus:outline-none focus:border-sage-500 font-medium">
                        <option value="pending">Pending (Menunggu)</option>
                        <option value="dibaca">Dibaca (Verifikasi)</option>
                        <option value="proses">Proses (Dikerjakan)</option>
                        <option value="selesai">Selesai (Diperbaiki)</option>
                    </select>
                    <button type="submit" class="bg-sage-700 hover:bg-sage-800 text-white px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold border border-sage-600 transition-colors shadow-xs whitespace-nowrap cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <input type="file" name="attachment" accept="image/*" class="text-[11px] text-stone-500 dark:text-adm-muted file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-sage-800 file:text-cream file:text-[11px] file:font-semibold">
                    <select name="attachment_stage" class="bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-lg text-xs text-stone-700 dark:text-adm-text px-2.5 py-1.5">
                        <option value="after">Tahap Foto: Bukti Selesai (After)</option>
                        <option value="progress">Tahap Foto: Pengerjaan (Progress)</option>
                        <option value="before">Tahap Foto: Kondisi Awal (Before)</option>
                    </select>
                </div>
            </form>

            @if(auth()->user()->isSuperAdmin())
            <!-- Oper / Disposisi Divisi (Khusus Super Admin) -->
            <form id="modal-transfer-form" action="" method="POST" class="pt-3 border-t border-stone-200 dark:border-adm-border space-y-2">
                @csrf
                <div class="text-[11px] font-bold uppercase tracking-wider text-gold-500">
                    <i class="fas fa-right-left mr-1"></i> Oper / Disposisi Divisi (Super Admin)
                </div>
                <div class="flex flex-col sm:flex-row gap-2">
                    <select id="modal-transfer-dept" name="to_department_id" class="bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl text-xs text-stone-800 dark:text-adm-text px-3 py-2 font-medium">
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->code }} — {{ $dept->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="reason" required placeholder="Alasan oper divisi..." class="flex-1 bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl text-xs text-stone-800 dark:text-adm-text px-3 py-2">
                    <button type="submit" class="bg-gold-600 hover:bg-gold-500 text-white px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap cursor-pointer">
                        Oper Tiket
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    let currentStatusFilter = 'all';

    // Filter by Status Tab
    function filterStatus(status) {
        currentStatusFilter = status;
        
        // Update active tab buttons styling
        document.querySelectorAll('.status-tab').forEach(tab => {
            tab.classList.remove('bg-sage-700', 'text-white', 'font-bold');
            tab.classList.add('bg-stone-200/80', 'dark:bg-stone-800', 'text-stone-700', 'dark:text-stone-300');
        });
        const activeTab = document.getElementById('tab-' + status);
        if (activeTab) {
            activeTab.classList.add('bg-sage-700', 'text-white', 'font-bold');
            activeTab.classList.remove('bg-stone-200/80', 'dark:bg-stone-800', 'text-stone-700', 'dark:text-stone-300');
        }
        
        applyFilters();
    }

    // Instant Search Input
    function searchTickets() {
        applyFilters();
    }

    // Apply Tab + Search simultaneously
    function applyFilters() {
        const query = (document.getElementById('ticket-search-input')?.value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('.ticket-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
            const rowSearchText = (row.getAttribute('data-search') || '').toLowerCase();

            const matchStatus = (currentStatusFilter === 'all') || 
                (currentStatusFilter === 'pending' && (rowStatus === 'pending' || rowStatus === 'dibaca')) ||
                (rowStatus === currentStatusFilter);

            const matchQuery = !query || rowSearchText.includes(query);

            if (matchStatus && matchQuery) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        const noSearchRow = document.getElementById('ticket-no-search-row');
        if (noSearchRow) {
            noSearchRow.classList.toggle('hidden', visibleCount > 0 || rows.length === 0);
        }
    }

    // Open Detail Modal with rich ticket data
    function openTicketModal(ticket) {
        if (!ticket) return;

        document.getElementById('modal-ticket-id').innerText = ticket.kode;
        document.getElementById('modal-dept-name').innerText = (ticket.department_name || 'Divisi') + (ticket.is_confidential ? ' 🔒 RAHASIA' : '');
        document.getElementById('modal-channel-badge').innerText = ticket.source_channel || 'TELEGRAM';
        document.getElementById('modal-detail-summary').innerText = ticket.detail_summary || '-';
        document.getElementById('modal-ruangan').innerText = ticket.ruangan;
        document.getElementById('modal-kategori').innerText = 'Kategori: ' + ticket.kategori;
        document.getElementById('modal-pelapor').innerText = ticket.pelapor_nama;
        document.getElementById('modal-phone').innerText = ticket.pelapor_phone ? 'Kontak: ' + ticket.pelapor_phone : (ticket.is_confidential ? 'Identitas dilindungi' : 'Kontak tidak tercatat');
        document.getElementById('modal-rangkuman').innerText = ticket.rangkuman_ai || ticket.masalah_baku;
        document.getElementById('modal-masalah-asli').innerText = ticket.masalah_asli || ticket.masalah_baku;

        const transferForm = document.getElementById('modal-transfer-form');
        if (transferForm && ticket.transfer_url) {
            transferForm.action = ticket.transfer_url;
            const deptSelect = document.getElementById('modal-transfer-dept');
            if (deptSelect && ticket.department_id) {
                deptSelect.value = ticket.department_id;
            }
        }

        // Status Badge in modal
        const statusBadge = document.getElementById('modal-status-badge');
        statusBadge.innerText = ticket.status.toUpperCase();
        statusBadge.className = 'px-2.5 py-0.5 rounded-md text-xs font-semibold ' + (
            ticket.status === 'selesai' ? 'bg-emerald-100 text-emerald-800' :
            (ticket.status === 'proses' || ticket.status === 'dibaca' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800')
        );

        // Priority Badge
        const priorityBadge = document.getElementById('modal-priority-badge');
        priorityBadge.innerText = ticket.prioritas;
        priorityBadge.className = 'px-2 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider ' + (
            ticket.prioritas.toLowerCase() === 'tinggi' ? 'bg-rose-100 text-rose-800' :
            (ticket.prioritas.toLowerCase() === 'rendah' ? 'bg-stone-100 text-stone-700' : 'bg-blue-100 text-blue-800')
        );

        // Foto utama & galeri ticket_attachments (before / progress / after)
        const fotoContainer = document.getElementById('modal-foto-container');
        const attachmentsList = document.getElementById('modal-attachments-list');
        const fotoEmpty = document.getElementById('modal-foto-empty');
        const attachments = Array.isArray(ticket.attachments) ? ticket.attachments : [];

        if (ticket.foto_url) {
            document.getElementById('modal-foto-img').src = ticket.foto_url;
            document.getElementById('modal-foto-link').href = ticket.foto_url;
            fotoContainer.classList.remove('hidden');
        } else {
            fotoContainer.classList.add('hidden');
        }

        attachmentsList.innerHTML = '';
        if (attachments.length > 0) {
            attachments.forEach(att => {
                const card = document.createElement('a');
                card.href = att.url;
                card.target = '_blank';
                card.className = 'block p-2.5 rounded-xl bg-stone-50 dark:bg-[#141B15] border border-stone-200 dark:border-adm-border hover:border-sage-500 transition-colors';
                card.innerHTML = `
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-sage-800 text-cream">${att.stage}</span>
                        <span class="text-[10px] text-sage-400"><i class="fas fa-arrow-up-right-from-square"></i> Buka</span>
                    </div>
                    <img src="${att.url}" alt="${att.caption}" class="w-full h-28 object-cover rounded-lg mb-1.5 bg-adm-bg" onerror="this.style.display='none'">
                    <p class="text-[11px] text-stone-700 dark:text-stone-300 truncate">${att.caption}</p>
                `;
                attachmentsList.appendChild(card);
            });
            attachmentsList.classList.remove('hidden');
        } else {
            attachmentsList.classList.add('hidden');
        }

        if (ticket.foto_url || attachments.length > 0) {
            fotoEmpty.classList.add('hidden');
        } else {
            fotoEmpty.classList.remove('hidden');
        }

        // WhatsApp Direct Link
        const waBtn = document.getElementById('modal-wa-btn');
        if (ticket.pelapor_phone) {
            const cleanPhone = ticket.pelapor_phone.replace(/[^0-9]/g, '');
            const defaultMsg = encodeURIComponent("Halo Bpk/Ibu " + ticket.pelapor_nama + ", mengenai laporan fasilitas " + ticket.ruangan + " (" + ticket.kode + "), teknisi Sarpras sedang menindaklanjuti kendala tersebut ya. Terima kasih.");
            waBtn.href = "https://wa.me/" + cleanPhone + "?text=" + defaultMsg;
            waBtn.classList.remove('hidden');
            document.getElementById('modal-wa-text').innerText = "Chat Pelapor (" + ticket.pelapor_nama + ")";
        } else {
            waBtn.classList.add('hidden');
        }

        // Action form update status
        const form = document.getElementById('modal-status-form');
        form.action = ticket.action_url;
        document.getElementById('modal-status-select').value = ticket.status;

        // Show Modal
        document.getElementById('ticket-modal').classList.remove('hidden');
    }

    function closeTicketModal() {
        document.getElementById('ticket-modal').classList.add('hidden');
    }

    // Close on backdrop click or ESC key
    window.addEventListener('click', function(e) {
        const modal = document.getElementById('ticket-modal');
        if (e.target === modal) {
            closeTicketModal();
        }
    });

    window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeTicketModal();
        }
    });

    // Initialize Page
    document.addEventListener("DOMContentLoaded", function() {
        // Render Chart
        var isDark = document.documentElement.classList.contains('dark');
        var textColor = isDark ? '#92A294' : '#6b7280';
        var gridColor = isDark ? '#324035' : '#e5e7eb';
        
        var options = {
            chart: { type: 'area', height: 280, toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif', background: 'transparent' },
            colors: ['#6D8269'],
            series: [{ name: 'Laporan Masuk', data: @json($chartData) }],
            xaxis: { 
                categories: @json($chartLabels),
                labels: { style: { colors: textColor } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: { 
                labels: { style: { colors: textColor } },
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0, stops: [0, 90, 100] }
            },
            grid: { borderColor: gridColor, strokeDashArray: 4 }
        };
        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();

        // Auto-Refresh (Live Sync)
        setInterval(function() {
            var syncBadge = document.getElementById('sync-status');
            if(syncBadge) {
                syncBadge.classList.add('bg-amber-100', 'text-amber-800', 'border-amber-300');
                syncBadge.classList.remove('bg-emerald-100', 'text-emerald-800', 'border-emerald-300');
                syncBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span><span>Sinkronisasi...</span>';
            }
            
            fetch(window.location.href)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTbody = doc.querySelector('#ticket-table-body')?.innerHTML;
                if (newTbody) {
                    document.querySelector('#ticket-table-body').innerHTML = newTbody;
                    applyFilters();
                }
                
                if(syncBadge) {
                    setTimeout(() => {
                        syncBadge.classList.remove('bg-amber-100', 'text-amber-800', 'border-amber-300');
                        syncBadge.classList.add('bg-emerald-100', 'text-emerald-800', 'border-emerald-300');
                        syncBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span><span>Live Sinkronisasi</span>';
                    }, 1000);
                }
            })
            .catch(err => console.error('Sync failed:', err));
        }, 60000);
    });
</script>
@endpush

@endsection
