@extends('layouts.admin')

@section('title', 'Warga')

@section('content')
<div class="mb-6 flex items-center justify-between gap-3">
    <h1 class="text-2xl font-extrabold text-zinc-950 tracking-tight">Warga Sekolah</h1>
    <button onclick="document.getElementById('modalTambahWarga').classList.remove('hidden')" class="px-3.5 py-2 bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold rounded-xl transition-colors cursor-pointer flex items-center gap-1.5">
        <i class="fas fa-plus text-[10px]"></i>
        <span>Tambah</span>
    </button>
</div>

<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-zinc-500 block mb-1">Warga</span>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $totalWarga }}</div>
    </div>
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-zinc-500 block mb-1">Total Tiket</span>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $totalInteraksi }}</div>
    </div>
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-zinc-500 block mb-1">Rata-rata</span>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $rataRataLaporan }}</div>
    </div>
</div>

<div class="saas-card overflow-hidden">
    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-zinc-50/80 border-b border-zinc-200 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                    <th class="px-5 py-3">Nama &amp; Kontak</th>
                    <th class="px-5 py-3">Nomor Induk</th>
                    <th class="px-5 py-3 text-center">Laporan</th>
                    <th class="px-5 py-3">Terdaftar</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 text-xs sm:text-sm">
                @forelse($wargas as $warga)
                @php
                    $jumlahTiket = $ticketCountByWarga[$warga->id] ?? 0;
                    $cleanPhone = $warga->phone_number ? preg_replace('/[^0-9]/', '', $warga->phone_number) : null;
                @endphp
                <tr class="hover:bg-zinc-50/70 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-zinc-100 text-zinc-800 border border-zinc-200 flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr($warga->nama_lengkap, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-bold text-xs text-zinc-950">{{ $warga->nama_lengkap }}</div>
                                <div class="flex items-center gap-2 text-[11px] font-mono text-zinc-400 mt-0.5">
                                    @if($warga->telegram_chat_id)
                                        <span class="text-sky-600"><i class="fab fa-telegram mr-1"></i>{{ $warga->telegram_chat_id }}</span>
                                    @endif
                                    @if($warga->phone_number)
                                        <span class="text-emerald-600"><i class="fab fa-whatsapp mr-1"></i>{{ $warga->phone_number }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-mono font-semibold text-xs text-zinc-900">{{ $warga->nomor_induk }}</div>
                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-semibold bg-zinc-100 text-zinc-600">{{ $warga->posisi }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-center">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $jumlahTiket > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-zinc-50 text-zinc-400 border-zinc-200' }}">
                            {{ $jumlahTiket }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 font-mono text-xs text-zinc-500">
                        {{ $warga->created_at?->format('d M Y') }}
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <button onclick="openEditModal({{ json_encode(['id' => $warga->id, 'nomor_induk' => $warga->nomor_induk, 'nama_lengkap' => $warga->nama_lengkap, 'posisi' => $warga->posisi, 'phone_number' => $warga->phone_number, 'telegram_chat_id' => $warga->telegram_chat_id]) }})" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-900 hover:bg-zinc-100 cursor-pointer">
                                <i class="fas fa-pen text-xs"></i>
                            </button>
                            @if($cleanPhone)
                            <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50">
                                <i class="fab fa-whatsapp text-sm"></i>
                            </a>
                            @endif
                            <form action="{{ route('warga.destroy', $warga->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data warga ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-zinc-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-12 text-center text-xs text-zinc-400">Belum ada warga.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambahWarga" class="fixed inset-0 z-50 hidden bg-zinc-950/40 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="bg-white border border-zinc-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-base text-zinc-950">Tambah Warga</h3>
            <button onclick="document.getElementById('modalTambahWarga').classList.add('hidden')" class="text-zinc-400 hover:text-zinc-900 cursor-pointer"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('warga.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="text" name="nomor_induk" required placeholder="NIS / NIP" class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
            <input type="text" name="nama_lengkap" required placeholder="Nama Lengkap" class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
            <select name="posisi" required class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
                <option value="Siswa">Siswa</option>
                <option value="Guru">Guru</option>
                <option value="Staf">Staf</option>
            </select>
            <div class="grid grid-cols-2 gap-2.5">
                <input type="text" name="telegram_chat_id" placeholder="Telegram ID" class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                <input type="text" name="phone_number" placeholder="628xxx" class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalTambahWarga').classList.add('hidden')" class="px-3.5 py-2 rounded-xl border border-zinc-200 text-xs font-semibold text-zinc-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEditWarga" class="fixed inset-0 z-50 hidden bg-zinc-950/40 backdrop-blur-[2px] flex items-center justify-center p-4">
    <div class="bg-white border border-zinc-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-base text-zinc-950">Edit Warga</h3>
            <button onclick="document.getElementById('modalEditWarga').classList.add('hidden')" class="text-zinc-400 hover:text-zinc-900 cursor-pointer"><i class="fas fa-times"></i></button>
        </div>
        <form id="formEditWarga" method="POST" class="space-y-3">
            @csrf
            @method('PUT')
            <input type="text" id="edit_nomor_induk" name="nomor_induk" required class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
            <input type="text" id="edit_nama_lengkap" name="nama_lengkap" required class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
            <select id="edit_posisi" name="posisi" required class="w-full bg-white border border-zinc-300 rounded-xl px-3.5 py-2 text-sm text-zinc-950">
                <option value="Siswa">Siswa</option>
                <option value="Guru">Guru</option>
                <option value="Staf">Staf</option>
            </select>
            <div class="grid grid-cols-2 gap-2.5">
                <input type="text" id="edit_telegram" name="telegram_chat_id" placeholder="Telegram ID" class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
                <input type="text" id="edit_phone" name="phone_number" placeholder="628xxx" class="w-full bg-white border border-zinc-300 rounded-xl px-3 py-2 text-sm text-zinc-950">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditWarga').classList.add('hidden')" class="px-3.5 py-2 rounded-xl border border-zinc-200 text-xs font-semibold text-zinc-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold cursor-pointer">Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditModal(warga) {
    document.getElementById('formEditWarga').action = '/warga/' + warga.id;
    document.getElementById('edit_nomor_induk').value = warga.nomor_induk || '';
    document.getElementById('edit_nama_lengkap').value = warga.nama_lengkap || '';
    document.getElementById('edit_posisi').value = warga.posisi || 'Siswa';
    document.getElementById('edit_telegram').value = warga.telegram_chat_id || '';
    document.getElementById('edit_phone').value = warga.phone_number || '';
    document.getElementById('modalEditWarga').classList.remove('hidden');
}
</script>
@endpush
@endsection
