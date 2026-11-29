@extends('layouts.admin')

@section('title', 'Direktori Warga Sekolah')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-stone-900 dark:text-adm-text font-display">Direktori Warga Sekolah</h2>
        <p class="text-stone-600 dark:text-adm-muted text-xs sm:text-sm mt-1">Master data siswa, guru, dan staf beserta riwayat partisipasi pelaporan asli dari database.</p>
    </div>
    <button onclick="document.getElementById('modalTambahWarga').classList.remove('hidden')" class="px-4 py-2.5 bg-sage-700 hover:bg-sage-600 text-cream text-sm font-bold rounded-xl border border-sage-600 shadow-xs transition-colors cursor-pointer">
        <i class="fas fa-plus mr-2"></i>Tambah Warga
    </button>
</div>

<!-- 3 KPI Cards Asli dari Database -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
    <div class="admin-card rounded-2xl p-6 flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center mb-4">
            <i class="fas fa-user-friends text-lg"></i>
        </div>
        <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-adm-muted mb-1">Total Warga Terdaftar</div>
        <div class="text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">{{ $totalWarga }} <span class="text-sm font-normal text-stone-500 dark:text-adm-muted">Orang</span></div>
    </div>

    <div class="admin-card rounded-2xl p-6 flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-gold-400 flex items-center justify-center mb-4">
            <i class="far fa-comment-dots text-lg"></i>
        </div>
        <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-adm-muted mb-1">Total Tiket Terkumpul</div>
        <div class="text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">{{ $totalInteraksi }} <span class="text-sm font-normal text-stone-500 dark:text-adm-muted">Tiket</span></div>
    </div>

    <div class="admin-card rounded-2xl p-6 flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-sky-100 dark:bg-sky-950/60 text-sky-700 dark:text-sky-400 flex items-center justify-center mb-4">
            <i class="fas fa-chart-line text-lg"></i>
        </div>
        <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 dark:text-adm-muted mb-1">Rata-rata Laporan per Warga</div>
        <div class="text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">{{ $rataRataLaporan }} <span class="text-sm font-normal text-stone-500 dark:text-adm-muted">/ Orang</span></div>
    </div>
</div>

<!-- Tabel Direktori Warga (Tema Dark Forest) -->
<div class="admin-card rounded-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-stone-200 dark:border-adm-border flex items-center justify-between">
        <h3 class="font-bold text-stone-900 dark:text-adm-text text-base">Daftar Warga Sekolah</h3>
        <span class="text-xs font-mono text-stone-500 dark:text-adm-muted">{{ $totalWarga }} Data Aktif</span>
    </div>
    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-[11px] uppercase tracking-wider text-stone-600 dark:text-adm-muted font-bold bg-stone-50 dark:bg-[#141B15] border-b border-stone-200 dark:border-adm-border">
                    <th class="px-6 py-3.5">Profil &amp; Kontak</th>
                    <th class="px-6 py-3.5">Nomor Induk / Posisi</th>
                    <th class="px-6 py-3.5 text-center">Partisipasi Laporan</th>
                    <th class="px-6 py-3.5">Terdaftar Pada</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200 dark:divide-adm-border/70 text-sm">
                @forelse($wargas as $warga)
                @php
                    $jumlahTiket = $ticketCountByWarga[$warga->id] ?? 0;
                    $cleanPhone = $warga->phone_number ? preg_replace('/[^0-9]/', '', $warga->phone_number) : null;
                @endphp
                <tr class="hover:bg-stone-50 dark:hover:bg-adm-hover transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-sage-800 text-gold-400 border border-sage-700 flex items-center justify-center font-bold text-base shrink-0">
                                {{ strtoupper(substr($warga->nama_lengkap, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-bold text-stone-900 dark:text-adm-text">{{ $warga->nama_lengkap }}</div>
                                <div class="flex flex-wrap items-center gap-2 mt-0.5 text-[11px] font-mono">
                                    @if($warga->telegram_chat_id)
                                        <span class="text-sky-600 dark:text-sky-400"><i class="fab fa-telegram mr-1"></i>{{ $warga->telegram_chat_id }}</span>
                                    @endif
                                    @if($warga->phone_number)
                                        <span class="text-emerald-600 dark:text-emerald-400"><i class="fab fa-whatsapp mr-1"></i>{{ $warga->phone_number }}</span>
                                    @endif
                                    @if(!$warga->telegram_chat_id && !$warga->phone_number)
                                        <span class="text-stone-400 dark:text-adm-muted">Belum ada kontak bot</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-mono font-semibold text-stone-800 dark:text-adm-text">{{ $warga->nomor_induk }}</div>
                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-sage-100 dark:bg-sage-900 text-sage-800 dark:text-sage-200 border border-sage-200 dark:border-sage-700">
                            {{ $warga->posisi }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-semibold {{ $jumlahTiket > 0 ? 'bg-emerald-100 dark:bg-[#142B1E] text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-[#1F422F]' : 'bg-stone-100 dark:bg-[#141B15] text-stone-500 dark:text-adm-muted border border-stone-200 dark:border-adm-border' }}">
                            {{ $jumlahTiket }} Tiket
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-xs font-semibold text-stone-800 dark:text-adm-text">{{ $warga->created_at?->format('d M Y') }}</div>
                        <div class="text-[11px] text-stone-500 dark:text-adm-muted">{{ $warga->created_at?->format('H:i') }} WIB</div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick="openEditModal({{ json_encode(['id' => $warga->id, 'nomor_induk' => $warga->nomor_induk, 'nama_lengkap' => $warga->nama_lengkap, 'posisi' => $warga->posisi, 'phone_number' => $warga->phone_number, 'telegram_chat_id' => $warga->telegram_chat_id]) }})" class="p-2 rounded-lg text-stone-500 dark:text-adm-muted hover:text-gold-400 hover:bg-stone-100 dark:hover:bg-[#141B15] transition-colors cursor-pointer" title="Edit Warga">
                                <i class="fas fa-edit"></i>
                            </button>
                            @if($cleanPhone)
                            <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-emerald-300 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/50 text-xs font-semibold transition-colors">
                                <i class="fab fa-whatsapp"></i> WA
                            </a>
                            @endif
                            <form action="{{ route('warga.destroy', $warga->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data warga ini? (Soft Delete)')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-stone-500 dark:text-adm-muted hover:text-rose-400 hover:bg-stone-100 dark:hover:bg-[#141B15] transition-colors cursor-pointer" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-stone-500 dark:text-adm-muted">
                        Belum ada data warga terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Warga -->
<div id="modalTambahWarga" class="fixed inset-0 z-50 hidden bg-black/60 flex items-center justify-center p-4">
    <div class="admin-card rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-bold text-lg text-stone-900 dark:text-adm-text font-display">Tambah Data Warga</h3>
            <button onclick="document.getElementById('modalTambahWarga').classList.add('hidden')" class="text-stone-400 hover:text-cream cursor-pointer"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('warga.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">NIS / NIP / Nomor Induk</label>
                <input type="text" name="nomor_induk" required class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">Posisi</label>
                <select name="posisi" required class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
                    <option value="Siswa">Siswa</option>
                    <option value="Guru">Guru</option>
                    <option value="Staf">Staf</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">Telegram Chat ID</label>
                    <input type="text" name="telegram_chat_id" placeholder="Opsional" class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">No. WhatsApp</label>
                    <input type="text" name="phone_number" placeholder="628xxx" class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('modalTambahWarga').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-stone-300 dark:border-adm-border text-xs font-semibold text-stone-700 dark:text-adm-muted cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-600 text-cream text-xs font-bold border border-sage-600 cursor-pointer">Simpan Warga</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Warga -->
<div id="modalEditWarga" class="fixed inset-0 z-50 hidden bg-black/60 flex items-center justify-center p-4">
    <div class="admin-card rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-bold text-lg text-stone-900 dark:text-adm-text font-display">Edit Data Warga</h3>
            <button onclick="document.getElementById('modalEditWarga').classList.add('hidden')" class="text-stone-400 hover:text-cream cursor-pointer"><i class="fas fa-times"></i></button>
        </div>
        <form id="formEditWarga" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">NIS / NIP / Nomor Induk</label>
                <input type="text" id="edit_nomor_induk" name="nomor_induk" required class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">Nama Lengkap</label>
                <input type="text" id="edit_nama_lengkap" name="nama_lengkap" required class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">Posisi</label>
                <select id="edit_posisi" name="posisi" required class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
                    <option value="Siswa">Siswa</option>
                    <option value="Guru">Guru</option>
                    <option value="Staf">Staf</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">Telegram Chat ID</label>
                    <input type="text" id="edit_telegram" name="telegram_chat_id" class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-sage-200 mb-1.5">No. WhatsApp</label>
                    <input type="text" id="edit_phone" name="phone_number" class="w-full bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-xl px-3.5 py-2.5 text-sm text-stone-900 dark:text-adm-text">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="document.getElementById('modalEditWarga').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-stone-300 dark:border-adm-border text-xs font-semibold text-stone-700 dark:text-adm-muted cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-600 text-cream text-xs font-bold border border-sage-600 cursor-pointer">Update Data</button>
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
