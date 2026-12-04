@extends('layouts.admin')

@section('title', 'Overview')

@section('content')

@php
    $urgentTickets = $tickets->filter(fn ($t) => $t->status !== 'selesai' && strcasecmp($t->prioritas ?? '', 'Tinggi') === 0);
@endphp

@if($urgentTickets->count() > 0)
<div class="mb-5 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <span class="w-8 h-8 rounded-xl bg-rose-600 text-white flex items-center justify-center text-xs shrink-0">
            <i class="fas fa-bolt"></i>
        </span>
        <div class="min-w-0">
            <p class="text-xs font-bold text-rose-950 truncate">
                {{ $urgentTickets->count() }} Tiket Prioritas Tinggi menunggu tindakan
            </p>
            <p class="text-[11px] text-rose-700 truncate">
                {{ $urgentTickets->first()->kode_tiket }} — {{ $urgentTickets->first()->ruangan }}
            </p>
        </div>
    </div>
    <button type="button" onclick="filterStatus('pending'); document.getElementById('ticket-table-container').scrollIntoView({behavior: 'smooth'})" class="px-3 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shrink-0 cursor-pointer">
        Cek
    </button>
</div>
@endif

<!-- Header & Compact Toolbar -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-zinc-950 tracking-tight">Overview</h1>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
            @if(auth()->user()->isSuperAdmin())
            <select name="department_id" onchange="this.form.submit()" class="bg-white border border-zinc-200 rounded-xl text-xs px-3 py-2 text-zinc-800 font-medium focus:outline-none focus:border-zinc-950">
                <option value="">Semua Divisi</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ (string) $departmentFilter === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            @endif

            <input type="date" name="custom_date" id="custom_date" value="{{ request('custom_date') }}" onchange="document.getElementById('filter_select').value='all'; this.form.submit()" class="bg-white border border-zinc-200 rounded-xl text-xs px-3 py-2 text-zinc-800 font-medium focus:outline-none focus:border-zinc-950">

            <select name="filter" id="filter_select" onchange="document.getElementById('custom_date').value=''; this.form.submit()" class="bg-white border border-zinc-200 rounded-xl text-xs px-3 py-2 text-zinc-800 font-medium focus:outline-none focus:border-zinc-950">
                <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>Semua Waktu</option>
                <option value="week" {{ request('filter') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="month" {{ request('filter') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="year" {{ request('filter') == 'year' ? 'selected' : '' }}>Tahun Ini</option>
            </select>
        </form>

        <a href="{{ route('dashboard.exportCsv', ['filter' => request('filter'), 'custom_date' => request('custom_date')]) }}" class="px-3 py-2 rounded-xl bg-white hover:bg-zinc-50 border border-zinc-200 text-xs font-semibold text-zinc-700 flex items-center gap-1.5 transition-colors">
            <i class="fas fa-file-csv text-emerald-600"></i> CSV
        </a>
        <a href="{{ route('dashboard.exportPdf', ['filter' => request('filter'), 'custom_date' => request('custom_date')]) }}" class="px-3 py-2 rounded-xl bg-white hover:bg-zinc-50 border border-zinc-200 text-xs font-semibold text-zinc-700 flex items-center gap-1.5 transition-colors">
            <i class="fas fa-file-pdf text-rose-500"></i> PDF
        </a>
        <button type="button" onclick="openCreateTicketModal()" class="px-3.5 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer">
            <i class="fas fa-plus text-[10px]"></i> Buat Laporan
        </button>
    </div>
</div>

<!-- 4 Clean KPI Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="saas-card p-5">
        <div class="flex items-center justify-between text-xs font-semibold text-zinc-500 mb-2">
            <span>Total</span>
            <i class="fas fa-inbox text-zinc-400"></i>
        </div>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $tickets->count() }}</div>
    </div>

    <div class="saas-card p-5">
        <div class="flex items-center justify-between text-xs font-semibold text-amber-600 mb-2">
            <span>Pending</span>
            <i class="fas fa-clock"></i>
        </div>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $tickets->whereIn('status', ['pending', 'dibaca'])->count() }}</div>
    </div>

    <div class="saas-card p-5">
        <div class="flex items-center justify-between text-xs font-semibold text-sky-600 mb-2">
            <span>Diproses</span>
            <i class="fas fa-spinner"></i>
        </div>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $tickets->where('status', 'proses')->count() }}</div>
    </div>

    <div class="saas-card p-5">
        <div class="flex items-center justify-between text-xs font-semibold text-emerald-600 mb-2">
            <span>Selesai</span>
            <i class="fas fa-circle-check"></i>
        </div>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $tickets->where('status', 'selesai')->count() }}</div>
    </div>
</div>

<!-- Clean Trend Chart -->
<div class="saas-card p-5 mb-6">
    <div class="flex items-center justify-between mb-2">
        <h3 class="text-sm font-bold text-zinc-950">Tren Laporan</h3>
        <span class="text-[11px] font-mono text-zinc-400">Aktivitas</span>
    </div>
    <div id="trendChart" class="w-full h-56"></div>
</div>

<!-- Ticket Queue Table -->
<div id="ticket-table-container" class="saas-card overflow-hidden">
    <div class="p-4 border-b border-zinc-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-1.5 flex-wrap">
            <button type="button" id="tab-all" onclick="filterStatus('all')" class="status-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-zinc-950 text-white cursor-pointer">Semua</button>
            <button type="button" id="tab-pending" onclick="filterStatus('pending')" class="status-tab px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-100 text-zinc-600 hover:text-zinc-950 cursor-pointer">Pending</button>
            <button type="button" id="tab-proses" onclick="filterStatus('proses')" class="status-tab px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-100 text-zinc-600 hover:text-zinc-950 cursor-pointer">Proses</button>
            <button type="button" id="tab-selesai" onclick="filterStatus('selesai')" class="status-tab px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-100 text-zinc-600 hover:text-zinc-950 cursor-pointer">Selesai</button>
        </div>

        <div class="relative w-full sm:w-64">
            <i class="fas fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-zinc-400 text-xs"></i>
            <input type="text" id="ticket-search-input" oninput="searchTickets()" placeholder="Cari kode, lokasi, pelapor..." class="w-full bg-zinc-50 border border-zinc-200 rounded-xl pl-8 pr-3 py-1.5 text-xs text-zinc-900 placeholder-zinc-400 focus:outline-none focus:bg-white focus:border-zinc-950">
        </div>
    </div>

    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-zinc-50/80 border-b border-zinc-200 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                    <th class="py-3 px-5">Tiket</th>
                    <th class="py-3 px-5">Lokasi</th>
                    <th class="py-3 px-5">Pelapor</th>
                    <th class="py-3 px-5">Ringkasan</th>
                    <th class="py-3 px-5">Status</th>
                    <th class="py-3 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 text-xs sm:text-sm">
                @forelse($tickets as $ticket)
                @php
                    $deptCode = $ticket->department?->code ?? 'SARPRAS';
                    $deptName = $ticket->department?->name ?? 'Sarana & Prasarana';
                    $detailSummary = '-';
                    if ($ticket->sarprasDetail) {
                        $detailSummary = ($ticket->sarprasDetail->nama_aset ?? 'Aset') . ' • ' . ucfirst($ticket->sarprasDetail->tingkat_kerusakan) . ($ticket->sarprasDetail->location ? ' • ' . $ticket->sarprasDetail->location->full_path : '');
                    } elseif ($ticket->lostFoundDetail) {
                        $detailSummary = strtoupper($ticket->lostFoundDetail->jenis_laporan) . ': ' . $ticket->lostFoundDetail->nama_barang . ' (' . strtoupper($ticket->lostFoundDetail->claim_status) . ')';
                    } elseif ($ticket->kesiswaanDetail) {
                        $detailSummary = $ticket->kesiswaanDetail->jenis_kasus . ' (' . strtoupper(str_replace('_', ' ', $ticket->kesiswaanDetail->tingkat_kerahasiaan)) . ')';
                    }

                    $ticketData = [
                        'id' => $ticket->id,
                        'kode' => $ticket->kode_tiket,
                        'department_id' => $ticket->department_id,
                        'category_id' => $ticket->category_id,
                        'petugas' => $ticket->petugas,
                        'department_code' => $deptCode,
                        'department_name' => $deptName,
                        'source_channel' => strtoupper($ticket->source_channel ?? 'telegram'),
                        'is_confidential' => (bool) $ticket->is_confidential,
                        'detail_summary' => $detailSummary,
                        'ruangan' => $ticket->ruangan ?? $ticket->lokasi ?? 'Umum',
                        'kategori' => $ticket->kategori ?: 'Umum',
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
                        'action_url' => route('dashboard.updateStatus', $ticket->id),
                        'transfer_url' => route('dashboard.transferDepartment', $ticket->id),
                    ];

                    $deptBadge = match($deptCode) {
                        'KEAMANAN' => 'bg-sky-50 text-sky-700 border-sky-200',
                        'KESISWAAN' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    };

                    $statusBadge = match($ticket->status) {
                        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'proses', 'dibaca' => 'bg-sky-50 text-sky-700 border-sky-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                @endphp
                <tr class="ticket-row hover:bg-zinc-50/80 transition-colors"
                    data-status="{{ $ticket->status }}"
                    data-search="{{ strtolower($ticket->kode_tiket . ' ' . $ticket->ruangan . ' ' . ($ticket->user->name ?? '') . ' ' . ($ticket->masalah_baku ?: $ticket->masalah_asli)) }}">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <div class="flex items-center gap-1.5">
                            <span class="font-mono font-bold text-xs text-zinc-950">{{ $ticket->kode_tiket }}</span>
                            @if(strcasecmp($ticket->prioritas ?? '', 'Tinggi') === 0)
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500" title="Prioritas Tinggi"></span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1 mt-1">
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $deptBadge }}">{{ $deptCode }}</span>
                            @if($ticket->is_confidential)
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200"><i class="fas fa-lock text-[8px]"></i></span>
                            @endif
                        </div>
                    </td>

                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <div class="font-semibold text-xs text-zinc-900">{{ $ticket->ruangan }}</div>
                        <div class="text-[11px] text-zinc-500">{{ $ticket->kategori }}</div>
                    </td>

                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <div class="font-medium text-xs text-zinc-900">{{ $ticket->is_confidential ? 'Anonim' : ($ticket->user->name ?? 'Warga') }}</div>
                        <div class="text-[11px] font-mono text-zinc-400 uppercase">{{ $ticket->source_channel }}</div>
                    </td>

                    <td class="py-3.5 px-5 max-w-xs">
                        <p class="text-xs text-zinc-700 truncate">{{ $ticket->rangkuman_ai ?: $ticket->masalah_baku }}</p>
                        @if($ticket->foto || $ticket->attachments->isNotEmpty())
                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-sky-600 mt-0.5">
                                <i class="fas fa-image text-[9px]"></i> Foto
                            </span>
                        @endif
                    </td>

                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $statusBadge }}">
                            {{ ucfirst($ticket->status) }}
                        </span>
                        @if($ticket->petugas)
                            <div class="text-[10px] text-zinc-500 mt-1 truncate max-w-[120px]">{{ $ticket->petugas }}</div>
                        @endif
                    </td>

                    <td class="py-3.5 px-5 whitespace-nowrap text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <button type="button" onclick="openTicketModal({{ json_encode($ticketData) }})" class="px-2.5 py-1.5 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-zinc-800 text-xs font-semibold transition-colors cursor-pointer">
                                Detail
                            </button>

                            <button type="button" onclick="openEditTicketModal({{ json_encode($ticketData) }})" title="Edit Tiket" class="p-1.5 rounded-lg text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100 cursor-pointer">
                                <i class="fas fa-pen text-xs"></i>
                            </button>

                            <form action="{{ route('tiket.destroy', $ticket->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tiket {{ $ticket->kode_tiket }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus Tiket" class="p-1.5 rounded-lg text-zinc-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>

                            <form action="{{ route('dashboard.updateStatus', $ticket->id) }}" method="POST" class="inline-flex items-center gap-1">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="bg-white border border-zinc-200 rounded-lg text-xs text-zinc-800 px-2 py-1.5 focus:outline-none focus:border-zinc-950 cursor-pointer">
                                    <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="dibaca" {{ $ticket->status == 'dibaca' ? 'selected' : '' }}>Dibaca</option>
                                    <option value="proses" {{ $ticket->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ $ticket->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-12 text-center text-xs text-zinc-400">Belum ada tiket.</td>
                </tr>
                @endforelse

                <tr id="ticket-no-search-row" class="hidden">
                    <td colspan="6" class="py-10 text-center text-xs text-zinc-400">Tiket tidak ditemukan.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Clean SaaS Detail Modal -->
<div id="ticket-modal" class="fixed inset-0 z-50 hidden bg-zinc-950/40 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="bg-white border border-zinc-200 rounded-2xl max-w-xl w-full p-6 space-y-4 shadow-xl relative max-h-[90vh] overflow-y-auto custom-scroll">
        <button onclick="closeTicketModal()" class="absolute right-4 top-4 w-8 h-8 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-zinc-600 flex items-center justify-center text-xs cursor-pointer">
            <i class="fas fa-times"></i>
        </button>

        <div class="flex items-center gap-2 pr-8">
            <span id="modal-ticket-id" class="font-mono font-bold text-lg text-zinc-950">#TK-00000</span>
            <span id="modal-status-badge" class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border">Status</span>
            <span id="modal-priority-badge" class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase border">Sedang</span>
        </div>

        <div class="grid grid-cols-2 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-zinc-50 border border-zinc-200/80">
                <span class="text-zinc-400 block">Lokasi</span>
                <span id="modal-ruangan" class="font-bold text-zinc-950 mt-0.5 block">-</span>
                <span id="modal-kategori" class="text-[11px] text-zinc-500 block">-</span>
            </div>
            <div class="p-3 rounded-xl bg-zinc-50 border border-zinc-200/80">
                <span class="text-zinc-400 block">Pelapor</span>
                <span id="modal-pelapor" class="font-bold text-zinc-950 mt-0.5 block">-</span>
                <span id="modal-phone" class="text-[11px] font-mono text-zinc-500 block">-</span>
            </div>
        </div>

        <div class="p-3 rounded-xl bg-zinc-50 border border-zinc-200/80 text-xs flex items-center justify-between gap-2">
            <div>
                <span id="modal-dept-name" class="font-bold text-zinc-900 block">Divisi</span>
                <span id="modal-detail-summary" class="text-zinc-600">-</span>
            </div>
            <span id="modal-channel-badge" class="px-2 py-0.5 rounded-md bg-white border border-zinc-200 font-mono text-[10px] text-zinc-600">TELEGRAM</span>
        </div>

        <div class="space-y-2.5 text-xs">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 block mb-1">Ringkasan AI</span>
                <p id="modal-rangkuman" class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200 text-emerald-950 font-medium">-</p>
            </div>
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 block mb-1">Pesan Pelapor</span>
                <p id="modal-masalah-asli" class="p-3 rounded-xl bg-zinc-50 border border-zinc-200/80 text-zinc-700">-</p>
            </div>
        </div>

        <!-- Foto Bukti & Lampiran -->
        <div class="space-y-2">
            <span class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 block">Foto &amp; Lampiran</span>
            <div id="modal-foto-container" class="hidden relative rounded-xl overflow-hidden border border-zinc-200 max-h-56 bg-zinc-100">
                <img id="modal-foto-img" src="" alt="Foto" class="w-full h-full object-cover">
                <a id="modal-foto-link" href="#" target="_blank" class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg bg-zinc-950/80 text-white text-[11px] font-semibold">
                    Buka Penuh
                </a>
            </div>
            <div id="modal-attachments-list" class="grid grid-cols-2 gap-2 hidden"></div>
            <p id="modal-foto-empty" class="text-xs text-zinc-400 italic p-3 rounded-xl bg-zinc-50 border border-dashed border-zinc-200">
                Belum ada foto dilampirkan.
            </p>
        </div>

        <!-- Actions: Update Status + Upload Attachment + Transfer Divisi -->
        <div class="pt-3 border-t border-zinc-200 space-y-3">
            <form id="modal-status-form" action="" method="POST" enctype="multipart/form-data" class="space-y-2">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <select id="modal-status-select" name="status" class="bg-white border border-zinc-300 rounded-xl text-xs text-zinc-900 px-3 py-2 font-medium">
                        <option value="pending">Pending</option>
                        <option value="dibaca">Dibaca</option>
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                    <input type="text" id="modal-petugas-input" name="petugas" placeholder="Nama petugas..." class="bg-white border border-zinc-300 rounded-xl text-xs text-zinc-900 px-3 py-2">
                    <button type="submit" class="bg-zinc-950 hover:bg-zinc-800 text-white px-4 py-2 rounded-xl text-xs font-semibold cursor-pointer">
                        Simpan
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <input type="file" name="attachment" accept="image/*" class="text-[11px] text-zinc-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border file:border-zinc-200 file:bg-zinc-50 file:text-zinc-800 file:text-[11px] file:font-semibold">
                    <select name="attachment_stage" class="bg-white border border-zinc-200 rounded-lg text-xs text-zinc-700 px-2.5 py-1.5">
                        <option value="after">Foto: Selesai (After)</option>
                        <option value="progress">Foto: Proses (Progress)</option>
                        <option value="before">Foto: Awal (Before)</option>
                    </select>
                </div>
            </form>

            @if(auth()->user()->isSuperAdmin())
            <form id="modal-transfer-form" action="" method="POST" class="pt-3 border-t border-zinc-100 flex flex-col sm:flex-row gap-2">
                @csrf
                <select id="modal-transfer-dept" name="to_department_id" class="bg-zinc-50 border border-zinc-200 rounded-xl text-xs text-zinc-900 px-3 py-2 font-medium">
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->code }} — {{ $dept->name }}</option>
                    @endforeach
                </select>
                <input type="text" name="reason" required placeholder="Alasan oper divisi..." class="flex-1 bg-zinc-50 border border-zinc-200 rounded-xl text-xs text-zinc-900 px-3 py-2">
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shrink-0 cursor-pointer">
                    Oper Divisi
                </button>
            </form>
            @endif
        </div>
    </div>
</div>

@include('admin.tiket._modals')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    const $ = id => document.getElementById(id);
    let currentStatusFilter = 'all';

    function filterStatus(status) {
        currentStatusFilter = status;
        document.querySelectorAll('.status-tab').forEach(t => {
            t.className = 'status-tab px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-100 text-zinc-600 hover:text-zinc-950 cursor-pointer';
        });
        const active = $('tab-' + status);
        if (active) active.className = 'status-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-zinc-950 text-white cursor-pointer';
        applyFilters();
    }

    const searchTickets = applyFilters;

    function applyFilters() {
        const q = ($('ticket-search-input')?.value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('.ticket-row');
        let visible = 0;

        rows.forEach(row => {
            const st = (row.dataset.status || '').toLowerCase();
            const matchStatus = currentStatusFilter === 'all'
                || (currentStatusFilter === 'pending' && (st === 'pending' || st === 'dibaca'))
                || st === currentStatusFilter;
            const show = matchStatus && (!q || (row.dataset.search || '').toLowerCase().includes(q));
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        $('ticket-no-search-row')?.classList.toggle('hidden', visible > 0 || rows.length === 0);
    }

    const BADGE_STYLE = {
        selesai: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        proses:  'bg-sky-50 text-sky-700 border-sky-200',
        dibaca:  'bg-sky-50 text-sky-700 border-sky-200',
        tinggi:  'bg-rose-50 text-rose-700 border-rose-200',
        rendah:  'bg-zinc-100 text-zinc-600 border-zinc-200',
    };

    function openTicketModal(t) {
        if (!t) return;

        Object.entries({
            'modal-ticket-id': t.kode,
            'modal-dept-name': t.department_name + (t.is_confidential ? ' 🔒' : ''),
            'modal-channel-badge': t.source_channel,
            'modal-detail-summary': t.detail_summary || '-',
            'modal-ruangan': t.ruangan,
            'modal-kategori': t.kategori,
            'modal-pelapor': t.pelapor_nama,
            'modal-phone': t.pelapor_phone || (t.is_confidential ? 'Dilindungi' : '-'),
            'modal-rangkuman': t.rangkuman_ai || t.masalah_baku,
            'modal-masalah-asli': t.masalah_asli || t.masalah_baku,
        }).forEach(([id, val]) => { if ($(id)) $(id).innerText = val; });

        $('modal-status-badge').innerText = t.status.toUpperCase();
        $('modal-status-badge').className = 'px-2.5 py-0.5 rounded-full text-[11px] font-semibold border ' + (BADGE_STYLE[t.status] || 'bg-amber-50 text-amber-700 border-amber-200');

        $('modal-priority-badge').innerText = t.prioritas;
        $('modal-priority-badge').className = 'px-2 py-0.5 rounded-md text-[10px] font-bold uppercase border ' + (BADGE_STYLE[t.prioritas.toLowerCase()] || 'bg-amber-50 text-amber-700 border-amber-200');

        $('modal-foto-container').classList.toggle('hidden', !t.foto_url);
        if (t.foto_url) {
            $('modal-foto-img').src = t.foto_url;
            $('modal-foto-link').href = t.foto_url;
        }

        const atts = Array.isArray(t.attachments) ? t.attachments : [];
        const listEl = $('modal-attachments-list');
        listEl.classList.toggle('hidden', atts.length === 0);
        listEl.innerHTML = atts.map(a => `
            <a href="${a.url}" target="_blank" class="block p-2 rounded-xl bg-zinc-50 border border-zinc-200 hover:border-zinc-400 transition-colors">
                <div class="flex items-center justify-between text-[10px] font-bold text-zinc-600 mb-1">
                    <span>${a.stage}</span><i class="fas fa-arrow-up-right-from-square text-[9px]"></i>
                </div>
                <img src="${a.url}" alt="${a.caption}" class="w-full h-24 object-cover rounded-lg mb-1 bg-zinc-100" onerror="this.style.display='none'">
                <p class="text-[11px] text-zinc-700 truncate">${a.caption}</p>
            </a>`).join('');

        $('modal-foto-empty').classList.toggle('hidden', Boolean(t.foto_url) || atts.length > 0);
        $('modal-status-form').action = t.action_url;
        $('modal-status-select').value = t.status;

        if ($('modal-transfer-form') && t.transfer_url) {
            $('modal-transfer-form').action = t.transfer_url;
            if ($('modal-transfer-dept') && t.department_id) $('modal-transfer-dept').value = t.department_id;
        }

        $('ticket-modal').classList.remove('hidden');
    }

    const closeTicketModal = () => $('ticket-modal')?.classList.add('hidden');

    document.addEventListener('DOMContentLoaded', () => {
        const el = document.querySelector('#trendChart');
        if (!el || typeof ApexCharts === 'undefined') return;
        new ApexCharts(el, {
            chart: { type: 'area', height: 220, toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif' },
            series: [{ name: 'Tiket', data: @json($chartData) }],
            xaxis: { categories: @json($chartLabels), labels: { style: { colors: '#71717A', fontSize: '11px' } }, axisBorder: { show: false }, axisTicks: { show: false } },
            yaxis: { labels: { style: { colors: '#71717A', fontSize: '11px' }, formatter: v => Math.floor(v) } },
            colors: ['#059669'],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.22, opacityTo: 0, stops: [0, 95, 100] } },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2.2 },
            grid: { borderColor: '#F4F4F5', strokeDashArray: 4 }
        }).render();
    });
</script>
@endpush
@endsection
