@extends('layouts.admin')

@section('title', 'Tiket')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <h1 class="text-2xl font-extrabold text-zinc-950 tracking-tight">Data Tiket</h1>

    <div class="flex flex-wrap items-center gap-2">
        <form action="{{ route('tiket.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            @if(auth()->user()->isSuperAdmin())
            <select name="department_id" onchange="this.form.submit()" class="bg-white border border-zinc-200 rounded-xl text-xs px-3 py-2 text-zinc-800 font-medium">
                <option value="">Semua Divisi</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ (string) $departmentFilter === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            @endif

            <select name="status" onchange="this.form.submit()" class="bg-white border border-zinc-200 rounded-xl text-xs px-3 py-2 text-zinc-800 font-medium">
                <option value="">Semua Status</option>
                <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="dibaca" {{ $statusFilter === 'dibaca' ? 'selected' : '' }}>Dibaca</option>
                <option value="proses" {{ $statusFilter === 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ $statusFilter === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </form>

        <button type="button" onclick="openCreateTicketModal()" class="px-3.5 py-2 bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold rounded-xl transition-colors cursor-pointer flex items-center gap-1.5">
            <i class="fas fa-plus text-[10px]"></i>
            <span>Buat Laporan</span>
        </button>
    </div>
</div>

<div class="saas-card overflow-hidden">
    <div class="px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between">
        <span class="text-xs font-bold text-zinc-700">Daftar Tiket</span>
        <span class="text-xs font-mono text-zinc-400">{{ $tickets->count() }} tiket</span>
    </div>

    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-zinc-50/80 border-b border-zinc-200 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                    <th class="py-3 px-5">Kode</th>
                    <th class="py-3 px-5">Lokasi &amp; Detail</th>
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
                    $deptClass = match($deptCode) {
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
                <tr class="hover:bg-zinc-50/70 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap align-top">
                        <div class="font-mono text-xs font-bold text-zinc-950">{{ $ticket->kode_tiket }}</div>
                        <div class="flex items-center gap-1 mt-1">
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $deptClass }}">{{ $deptCode }}</span>
                            @if($ticket->is_confidential)
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200"><i class="fas fa-lock text-[8px]"></i></span>
                            @endif
                        </div>
                        <div class="text-[10px] font-mono text-zinc-400 mt-1">{{ $ticket->created_at?->format('d M, H:i') }}</div>
                    </td>

                    <td class="py-3.5 px-5 align-top">
                        <div class="font-semibold text-xs text-zinc-900">{{ $ticket->ruangan }}</div>
                        <div class="text-[11px] text-zinc-500">{{ $ticket->kategori }}</div>
                        @if($ticket->sarprasDetail)
                            <div class="mt-0.5 text-[11px] text-emerald-700">{{ $ticket->sarprasDetail->nama_aset }} ({{ $ticket->sarprasDetail->tingkat_kerusakan }})</div>
                        @elseif($ticket->lostFoundDetail)
                            <div class="mt-0.5 text-[11px] text-sky-700">{{ $ticket->lostFoundDetail->nama_barang }} • {{ strtoupper($ticket->lostFoundDetail->claim_status) }}</div>
                        @elseif($ticket->kesiswaanDetail)
                            <div class="mt-0.5 text-[11px] text-rose-700">{{ $ticket->kesiswaanDetail->jenis_kasus }}</div>
                        @endif
                    </td>

                    <td class="py-3.5 px-5 whitespace-nowrap align-top">
                        <div class="text-xs font-semibold text-zinc-900">{{ $ticket->is_confidential ? 'Anonim' : ($ticket->user?->name ?? 'Warga') }}</div>
                        <span class="text-[10px] font-mono uppercase text-zinc-400">{{ $ticket->source_channel }}</span>
                    </td>

                    <td class="py-3.5 px-5 max-w-xs align-top">
                        <p class="text-xs text-zinc-700 line-clamp-2">{{ $ticket->rangkuman_ai ?: $ticket->masalah_baku }}</p>
                    </td>

                    <td class="py-3.5 px-5 whitespace-nowrap align-top">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $statusBadge }}">
                            {{ ucfirst($ticket->status) }}
                        </span>
                    </td>

                    <td class="py-3.5 px-5 whitespace-nowrap text-right align-top">
                        @php
                            $editPayload = [
                                'id' => $ticket->id,
                                'kode' => $ticket->kode_tiket,
                                'department_id' => $ticket->department_id,
                                'category_id' => $ticket->category_id,
                                'ruangan' => $ticket->ruangan,
                                'prioritas' => ucfirst($ticket->prioritas ?: 'Sedang'),
                                'status' => $ticket->status,
                                'masalah_asli' => $ticket->masalah_asli,
                                'petugas' => $ticket->petugas,
                            ];
                        @endphp
                        <div class="flex flex-col items-end gap-1.5">
                            <form action="{{ route('dashboard.updateStatus', $ticket->id) }}" method="POST" class="inline-flex items-center gap-1">
                                @csrf
                                <select name="status" class="bg-white border border-zinc-200 rounded-lg text-xs text-zinc-800 px-2 py-1">
                                    <option value="pending" {{ $ticket->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="dibaca" {{ $ticket->status === 'dibaca' ? 'selected' : '' }}>Dibaca</option>
                                    <option value="proses" {{ $ticket->status === 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ $ticket->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                <button type="submit" class="bg-zinc-950 hover:bg-zinc-800 text-white px-2.5 py-1 rounded-lg text-xs font-semibold cursor-pointer">
                                    OK
                                </button>
                            </form>

                            <div class="inline-flex items-center gap-1">
                                <button type="button" onclick="openEditTicketModal({{ json_encode($editPayload) }})" title="Edit Tiket" class="p-1.5 rounded-lg text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100 cursor-pointer">
                                    <i class="fas fa-pen text-xs"></i>
                                </button>
                                <form action="{{ route('tiket.destroy', $ticket->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tiket {{ $ticket->kode_tiket }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Tiket" class="p-1.5 rounded-lg text-zinc-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                                @if(auth()->user()->isSuperAdmin())
                                <button type="button" onclick="openTransferModal({{ $ticket->id }}, '{{ $ticket->kode_tiket }}', {{ (int) $ticket->department_id }})" class="ml-1 text-[11px] font-semibold text-amber-600 hover:text-amber-700 cursor-pointer">
                                    Oper Divisi
                                </button>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-12 text-center text-xs text-zinc-400">Belum ada tiket.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->isSuperAdmin())
<div id="modalTransferDivisi" class="fixed inset-0 z-50 hidden bg-zinc-950/40 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="bg-white border border-zinc-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-base text-zinc-950">Oper Divisi <span id="transferKode" class="font-mono text-emerald-600"></span></h3>
            <button onclick="document.getElementById('modalTransferDivisi').classList.add('hidden')" class="text-zinc-400 hover:text-zinc-900 cursor-pointer"><i class="fas fa-times"></i></button>
        </div>
        <form id="formTransferDivisi" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1">Divisi Tujuan</label>
                <select id="transferDeptSelect" name="to_department_id" required class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->code }} — {{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1">Alasan</label>
                <textarea name="reason" rows="2" required placeholder="Alasan oper divisi..." class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalTransferDivisi').classList.add('hidden')" class="px-3.5 py-2 rounded-xl border border-zinc-200 text-xs font-semibold text-zinc-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold cursor-pointer">Oper</button>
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

@include('admin.tiket._modals')
@endsection
