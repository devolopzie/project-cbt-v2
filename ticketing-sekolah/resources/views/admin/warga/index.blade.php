@extends('layouts.admin')

@section('title', 'Data Warga')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white font-display">Data Warga</h2>
        <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm mt-1">Direktori profil dan tingkat partisipasi pelaporan.</p>
    </div>
    <button onclick="document.getElementById('modalTambahWarga').classList.remove('hidden')" class="px-4 py-2 bg-sage-700 hover:bg-sage-800 text-white text-sm font-bold rounded-xl border border-sage-600 shadow-xs transition-colors">
        <i class="fas fa-plus mr-2"></i>Tambah Warga
    </button>
</div>

<!-- 3 KPI Cards for Data Warga -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-500 flex items-center justify-center mb-4">
            <i class="fas fa-user-friends text-lg"></i>
        </div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mb-1">Total Warga Partisipan</div>
        <div class="text-3xl font-bold text-slate-800 dark:text-white font-display">{{ $wargas->count() }} <span class="text-base font-normal text-slate-500">Orang</span></div>
    </div>
    
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/10 text-blue-500 flex items-center justify-center mb-4">
            <i class="far fa-comment-dots text-lg"></i>
        </div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mb-1">Total Interaksi / Laporan</div>
        <div class="text-3xl font-bold text-slate-800 dark:text-white font-display">13 <span class="text-base font-normal text-slate-500">Tiket</span></div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-500 flex items-center justify-center mb-4">
            <i class="fas fa-chart-line text-lg"></i>
        </div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mb-1">Rata-rata Laporan per Warga</div>
        <div class="text-3xl font-bold text-slate-800 dark:text-white font-display">2.6 <span class="text-base font-normal text-slate-500">/ Orang</span></div>
    </div>
</div>

<!-- Tabel Direktori Warga -->
<div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800">
        <h3 class="font-bold text-slate-800 dark:text-white text-lg">Direktori Warga</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400 font-semibold bg-slate-50/50 dark:bg-slate-800/30">
                    <th class="px-6 py-4">Profil Warga</th>
                    <th class="px-6 py-4">Nomor Induk / Posisi</th>
                    <th class="px-6 py-4 text-center">Partisipasi Laporan</th>
                    <th class="px-6 py-4">Terakhir Aktif</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                @forelse($wargas as $warga)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-300 flex items-center justify-center font-bold text-lg">
                                {{ strtoupper(substr($warga->nama_lengkap, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-bold text-slate-800 dark:text-white">{{ $warga->nama_lengkap }}</div>
                                @php
                                    $phoneDisplay = preg_match('/^(08|62)/', $warga->nomor_induk) ? $warga->nomor_induk : '-';
                                    $waLink = $phoneDisplay !== '-' ? (str_starts_with($phoneDisplay, '0') ? '62'.substr($phoneDisplay, 1) : $phoneDisplay) : '6287743674815';
                                @endphp
                                @if($phoneDisplay !== '-')
                                <div class="text-xs text-emerald-500 font-mono mt-0.5"><i class="fab fa-whatsapp mr-1"></i>{{ $phoneDisplay }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-700 dark:text-slate-300">{{ $warga->nomor_induk }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $warga->posisi }}</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400">
                            {{ rand(1, 9) }} Tiket
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $warga->created_at->format('d M Y') }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $warga->created_at->format('H:i') }} WIB</div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <!-- Edit Button -->
                            <button onclick="openEditModal({{ $warga->id }}, '{{ $warga->nomor_induk }}', '{{ $warga->nama_lengkap }}', '{{ $warga->posisi }}')" class="p-2 text-slate-400 hover:text-blue-500 transition-colors" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <!-- WA Button -->
                            <a href="https://wa.me/{{ $waLink }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-emerald-200 dark:border-emerald-800 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 text-xs font-medium transition-colors">
                                <i class="fab fa-whatsapp"></i> Chat WA
                            </a>
                            <!-- Delete Button -->
                            <form action="{{ route('warga.destroy', $warga->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus warga ini? (Soft Delete)')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-500 transition-colors" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                        Belum ada data warga.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah (Keep the same) -->
<div id="modalTambahWarga" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl w-full max-w-md border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center">
            <h3 class="font-bold text-slate-800 dark:text-white">Tambah Data Warga</h3>
            <button onclick="document.getElementById('modalTambahWarga').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 dark:hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('warga.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Nomor Induk (NIS/NIP)</label>
                <input type="text" name="nomor_induk" required class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-2 text-sm text-slate-800 dark:text-white focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-2 text-sm text-slate-800 dark:text-white focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mb-1.5">Posisi</label>
                <select name="posisi" required class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-2 text-sm text-slate-800 dark:text-white focus:outline-none focus:border-blue-500">
                    <option value="Siswa">Siswa</option>
                    <option value="Guru">Guru</option>
                    <option value="Staf">Staf</option>
                </select>
            </div>
            <div class="pt-4 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalTambahWarga').classList.add('hidden')" class="px-4 py-2 bg-stone-100 dark:bg-stone-800 text-stone-600 dark:text-stone-300 rounded-xl text-sm font-semibold hover:bg-stone-200 dark:hover:bg-stone-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-sage-700 hover:bg-sage-800 text-white border border-sage-600 rounded-xl text-sm font-bold shadow-xs">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit (Keep the same) -->
<div id="modalEditWarga" class="fixed inset-0 z-50 hidden bg-stone-900/60 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-adm-card rounded-2xl shadow-xl w-full max-w-md border border-stone-200 dark:border-adm-border overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-200 dark:border-adm-border flex justify-between items-center">
            <h3 class="font-bold text-stone-800 dark:text-white">Edit Data Warga</h3>
            <button onclick="document.getElementById('modalEditWarga').classList.add('hidden')" class="text-stone-400 hover:text-stone-600 dark:hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="formEditWarga" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-stone-500 dark:text-stone-400 mb-1.5">Nomor Induk (NIS/NIP)</label>
                <input type="text" name="nomor_induk" id="edit_nomor_induk" required class="w-full bg-stone-50 dark:bg-adm-bg border border-stone-200 dark:border-adm-border rounded-xl px-4 py-2 text-sm text-stone-800 dark:text-white focus:outline-none focus:border-sage-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-500 dark:text-stone-400 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="edit_nama_lengkap" required class="w-full bg-stone-50 dark:bg-adm-bg border border-stone-200 dark:border-adm-border rounded-xl px-4 py-2 text-sm text-stone-800 dark:text-white focus:outline-none focus:border-sage-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-500 dark:text-stone-400 mb-1.5">Posisi</label>
                <select name="posisi" id="edit_posisi" required class="w-full bg-stone-50 dark:bg-adm-bg border border-stone-200 dark:border-adm-border rounded-xl px-4 py-2 text-sm text-stone-800 dark:text-white focus:outline-none focus:border-sage-500">
                    <option value="Siswa">Siswa</option>
                    <option value="Guru">Guru</option>
                    <option value="Staf">Staf</option>
                </select>
            </div>
            <div class="pt-4 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalEditWarga').classList.add('hidden')" class="px-4 py-2 bg-stone-100 dark:bg-stone-800 text-stone-600 dark:text-stone-300 rounded-xl text-sm font-semibold hover:bg-stone-200 dark:hover:bg-stone-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-sage-700 hover:bg-sage-800 text-white border border-sage-600 rounded-xl text-sm font-bold shadow-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, nomor, nama, posisi) {
        document.getElementById('edit_nomor_induk').value = nomor;
        document.getElementById('edit_nama_lengkap').value = nama;
        document.getElementById('edit_posisi').value = posisi;
        
        let form = document.getElementById('formEditWarga');
        form.action = `/warga/${id}`;
        
        document.getElementById('modalEditWarga').classList.remove('hidden');
    }
</script>
@endsection
