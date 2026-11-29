@extends('layouts.admin')

@section('title', 'Data Tiket Multi-Divisi')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-stone-900 dark:text-adm-text font-display">Data Tiket Helpdesk</h2>
        <p class="text-stone-600 dark:text-adm-muted text-xs sm:text-sm mt-1">
            @if(auth()->user()->isSuperAdmin())
                Seluruh tiket lintas divisi (Sarpras, Keamanan, Kesiswaan &amp; BK) beserta fitur oper divisi.
            @else
                Daftar tiket khusus divisi <strong>{{ auth()->user()->department?->name }}</strong>.
            @endif
        </p>
    </div>

    <form action="{{ route('tiket.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
        @if(auth()->user()->isSuperAdmin())
        <select name="department_id" onchange="this.form.submit()" class="bg-white dark:bg-adm-sidebar border border-stone-300 dark:border-adm-border rounded-xl text-xs sm:text-sm px-3 py-2 text-stone-800 dark:text-adm-text font-medium">
            <option value="">🏢 Semua Divisi</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ (string) $departmentFilter === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
        </select>
        @endif

        <select name="status" onchange="this.form.submit()" class="bg-white dark:bg-adm-sidebar border border-stone-300 dark:border-adm-border rounded-xl text-xs sm:text-sm px-3 py-2 text-stone-800 dark:text-adm-text font-medium">
            <option value="">📌 Semua Status</option>
            <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="dibaca" {{ $statusFilter === 'dibaca' ? 'selected' : '' }}>Dibaca</option>
            <option value="proses" {{ $statusFilter === 'proses' ? 'selected' : '' }}>Proses</option>
            <option value="selesai" {{ $statusFilter === 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
    </form>
</div>

<div class="admin-card rounded-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-stone-200 dark:border-adm-border flex items-center justify-between">
        <div class="flex items-center gap-2">
            <i class="fas fa-ticket-simple text-gold-400"></i>
            <h3 class="font-bold text-stone-900 dark:text-adm-text text-base">Daftar Tiket Masuk</h3>
        </div>
        <span class="text-xs font-mono text-stone-500 dark:text-adm-muted">Total {{ $tickets->count() }} tiket</span>
    </div>

    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-stone-200 dark:border-adm-border bg-stone-50 dark:bg-[#141B15] text-[11px] font-bold uppercase tracking-wider text-stone-600 dark:text-adm-muted">
                    <th class="py-3.5 px-5">Kode &amp; Divisi</th>
                    <th class="py-3.5 px-5">Lokasi &amp; Detail 1:1</th>
                    <th class="py-3.5 px-5">Pelapor &amp; Channel</th>
                    <th class="py-3.5 px-5">Ringkasan Masalah</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200 dark:divide-adm-border/70 text-sm">
                @forelse($tickets as $ticket)
                @php
                    $deptCode = $ticket->department?->code ?? 'SARPRAS';
                    $deptClass = match($deptCode) {
                        'KEAMANAN' => 'bg-sky-100 dark:bg-[#132433] text-sky-800 dark:text-sky-300 border-sky-300 dark:border-[#1E3850]',
                        'KESISWAAN' => 'bg-rose-100 dark:bg-[#33151B] text-rose-800 dark:text-rose-300 border-rose-300 dark:border-[#52222C]',
                        default => 'bg-sage-100 dark:bg-[#1E2D22] text-sage-800 dark:text-sage-200 border-sage-300 dark:border-[#2F4434]',
                    };
                    $statusBadge = match($ticket->status) {
                        'pending' => 'bg-amber-100 dark:bg-[#38260F] text-amber-900 dark:text-gold-400 border-amber-300 dark:border-[#523A1B]',
                        'dibaca' => 'bg-sky-100 dark:bg-[#132433] text-sky-900 dark:text-sky-300 border-sky-300 dark:border-[#1E3850]',
                        'proses' => 'bg-sage-100 dark:bg-[#1E2D22] text-sage-900 dark:text-sage-200 border-sage-300 dark:border-[#2F4434]',
                        'selesai' => 'bg-emerald-100 dark:bg-[#142B1E] text-emerald-900 dark:text-emerald-300 border-emerald-300 dark:border-[#1F422F]',
                        default => 'bg-stone-200 dark:bg-stone-800 text-stone-700 dark:text-stone-300 border-stone-300 dark:border-stone-700',
                    };
                @endphp
                <tr class="hover:bg-stone-50 dark:hover:bg-adm-hover transition-colors">
                    <td class="py-4 px-5 whitespace-nowrap align-top">
                        <div class="font-mono text-xs font-bold text-stone-900 dark:text-adm-text">{{ $ticket->kode_tiket }}</div>
                        <div class="flex flex-wrap items-center gap-1 mt-1.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border {{ $deptClass }}">{{ $deptCode }}</span>
                            @if($ticket->is_confidential)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-rose-950 text-rose-300 border border-rose-800">
                                    <i class="fas fa-lock text-[9px] mr-0.5"></i>Rahasia
                                </span>
                            @endif
                        </div>
                        <div class="text-[10px] font-mono text-stone-500 dark:text-adm-muted mt-1.5">{{ $ticket->created_at?->format('d M Y, H:i') }}</div>
                    </td>

                    <td class="py-4 px-5 align-top">
                        <div class="font-semibold text-xs sm:text-sm text-stone-900 dark:text-adm-text">{{ $ticket->ruangan }}</div>
                        <div class="text-[11px] text-stone-500 dark:text-adm-muted">{{ $ticket->kategori }}</div>
                        @if($ticket->sarprasDetail)
                            <div class="mt-1 text-[11px] text-sage-700 dark:text-sage-200">
                                <i class="fas fa-cube text-[10px] mr-1"></i>{{ $ticket->sarprasDetail->nama_aset ?? 'Aset' }} ({{ ucfirst($ticket->sarprasDetail->tingkat_kerusakan) }})
                            </div>
                        @elseif($ticket->lostFoundDetail)
                            <div class="mt-1 text-[11px] text-sky-700 dark:text-sky-300">
                                <i class="fas fa-box-open text-[10px] mr-1"></i>{{ $ticket->lostFoundDetail->nama_barang }} •
                                <span class="font-bold uppercase">{{ $ticket->lostFoundDetail->claim_status }}</span>
                            </div>
                        @elseif($ticket->kesiswaanDetail)
                            <div class="mt-1 text-[11px] text-rose-700 dark:text-rose-300">
                                <i class="fas fa-user-shield text-[10px] mr-1"></i>{{ $ticket->kesiswaanDetail->jenis_kasus }}
                            </div>
                        @endif
                    </td>

                    <td class="py-4 px-5 whitespace-nowrap align-top">
                        <div class="text-xs font-semibold text-stone-900 dark:text-adm-text">
                            {{ $ticket->is_confidential ? 'Anonim (Terlindungi)' : ($ticket->user?->name ?? 'Warga') }}
                        </div>
                        <div class="mt-1">
                            @if($ticket->source_channel === 'telegram')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-sky-100 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300">
                                    <i class="fab fa-telegram"></i> Telegram
                                </span>
                            @elseif($ticket->source_channel === 'whatsapp')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-stone-200 dark:bg-stone-800 text-stone-700 dark:text-stone-300">
                                    <i class="fas fa-globe"></i> Web
                                </span>
                            @endif
                        </div>
                    </td>

                    <td class="py-4 px-5 max-w-xs align-top">
                        <p class="text-xs text-stone-800 dark:text-stone-200 line-clamp-2 font-medium">{{ $ticket->rangkuman_ai ?: $ticket->masalah_baku }}</p>
                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ strcasecmp($ticket->prioritas, 'Tinggi') === 0 ? 'bg-rose-950/70 text-rose-300' : (strcasecmp($ticket->prioritas, 'Rendah') === 0 ? 'bg-stone-800 text-stone-300' : 'bg-amber-950/60 text-gold-400') }}">
                            Prioritas: {{ $ticket->prioritas }}
                        </span>
                    </td>

                    <td class="py-4 px-5 whitespace-nowrap align-top">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusBadge }}">
                            {{ ucfirst($ticket->status) }}
                        </span>
                        @if($ticket->petugas)
                            <div class="text-[11px] text-stone-500 dark:text-adm-muted mt-1">{{ $ticket->petugas }}</div>
                        @endif
                    </td>

                    <td class="py-4 px-5 whitespace-nowrap text-right align-top">
                        <div class="flex flex-col items-end gap-2">
                            <form action="{{ route('dashboard.updateStatus', $ticket->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                @csrf
                                <select name="status" class="bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-lg text-xs text-stone-800 dark:text-adm-text px-2 py-1.5">
                                    <option value="pending" {{ $ticket->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="dibaca" {{ $ticket->status === 'dibaca' ? 'selected' : '' }}>Dibaca</option>
                                    <option value="proses" {{ $ticket->status === 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ $ticket->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                <button type="submit" class="bg-sage-700 hover:bg-sage-600 text-cream px-3 py-1.5 rounded-lg text-xs font-bold border border-sage-600 cursor-pointer">
                                    Simpan
                                </button>
                            </form>

                            @if(auth()->user()->isSuperAdmin())
                            <button type="button" onclick="openTransferModal({{ $ticket->id }}, '{{ $ticket->kode_tiket }}', {{ (int) $ticket->department_id }})" class="text-[11px] font-semibold text-gold-500 hover:text-gold-400 cursor-pointer">
                                <i class="fas fa-right-left mr-1"></i>Oper Divisi
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-14 text-center text-stone-500 dark:text-adm-muted">Belum ada tiket pada filter ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->isSuperAdmin())
<!-- Modal Oper / Disposisi Divisi -->
<div id="modalTransferDivisi" class="fixed inset-0 z-50 hidden bg-black/60 flex items-center justify-center p-4">
    <div class="admin-card rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-lg text-stone-900 dark:text-adm-text font-display">
                Oper Divisi <span id="transferKode" class="text-gold-400 font-mono"></span>
            </h3>
            <button onclick="document.getElementById('modalTransferDivisi').classList.add('hidden')" class="text-stone-400 hover:text-cream cursor-pointer"><i class="fas fa-times"></i></button>
        </div>
        <form id="formTransferDivisi" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">Divisi Tujuan</label>
                <select id="transferDeptSelect" name="to_department_id" required class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->code }} — {{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">Alasan Disposisi</label>
                <textarea name="reason" rows="3" required placeholder="Contoh: Salah klasifikasi, laporan ini merupakan barang hilang (Keamanan)." class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalTransferDivisi').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-stone-300 dark:border-adm-border text-xs font-semibold text-stone-700 dark:text-adm-muted cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gold-600 hover:bg-gold-500 text-white text-xs font-bold cursor-pointer">Oper Tiket</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openTransferModal(ticketId, kode, currentDeptId) {
    document.getElementById('transferKode').innerText = kode;
    document.getElementById('formTransferDivisi').action = '/dashboard/tickets/' + ticketId + '/transfer';
    document.getElementById('transferDeptSelect').value = currentDeptId;
    document.getElementById('modalTransferDivisi').classList.remove('hidden');
}
</script>
@endpush
@endif
@endsection
