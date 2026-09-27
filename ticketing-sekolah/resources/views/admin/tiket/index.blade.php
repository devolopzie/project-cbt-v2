@extends('layouts.admin')

@section('title', 'Data Tiket Kerusakan')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white font-display">Semua Data Tiket</h2>
        <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm mt-1">Daftar lengkap seluruh tiket kerusakan fasilitas yang pernah masuk ke sistem.</p>
    </div>
</div>

<div class="admin-glass rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
    <div class="p-5 border-b border-slate-200 dark:border-slate-800/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <i class="fas fa-list-check text-blue-500 dark:text-blue-400"></i>
            <h3 class="font-bold text-slate-800 dark:text-white text-base">Tabel Data Tiket</h3>
        </div>
        <div class="text-xs text-slate-500 dark:text-slate-400 font-mono">
            Total {{ $tickets->count() }} tiket
        </div>
    </div>

    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/60 text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    <th scope="col" class="py-3.5 px-5">Waktu Lapor</th>
                    <th scope="col" class="py-3.5 px-5">Ruangan / Aset</th>
                    <th scope="col" class="py-3.5 px-5">Pelapor</th>
                    <th scope="col" class="py-3.5 px-5">Deskripsi Kerusakan</th>
                    <th scope="col" class="py-3.5 px-5">Status Tiket</th>
                    <th scope="col" class="py-3.5 px-5 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60 text-sm">
                @forelse ($tickets as $ticket)
                <tr class="hover:bg-slate-100 dark:hover:bg-slate-900/40 transition-colors duration-150">
                    <td class="py-4 px-5 whitespace-nowrap">
                        <div class="font-mono text-xs text-slate-700 dark:text-slate-200 font-semibold">
                            {{ $ticket->created_at->format('d M Y') }}
                        </div>
                        <div class="text-[10px] text-slate-500 dark:text-slate-500 font-mono">
                            {{ $ticket->created_at->format('H:i') }} WIB
                        </div>
                    </td>

                    <td class="py-4 px-5 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-blue-100 dark:bg-indigo-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xs">
                                <i class="fas fa-door-open"></i>
                            </span>
                            <span class="font-semibold text-slate-800 dark:text-white text-sm">
                                {{ !empty($ticket->ruangan) ? $ticket->ruangan : (!empty($ticket->lokasi) ? $ticket->lokasi : 'Ruang Belum Ditentukan') }}
                            </span>
                        </div>
                    </td>

                    <td class="py-4 px-5 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-slate-200 dark:bg-slate-800 flex items-center justify-center text-[10px] text-slate-600 dark:text-slate-300 font-bold">
                                {{ strtoupper(substr($ticket->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <span class="text-xs text-slate-700 dark:text-slate-300 font-medium">
                                {{ $ticket->user->name ?? 'Pelapor WA' }}
                            </span>
                        </div>
                    </td>

                    <td class="py-4 px-5 max-w-xs">
                        <p class="text-xs text-slate-700 dark:text-slate-300 truncate font-medium" title="{{ $ticket->masalah_asli ?? $ticket->masalah_baku }}">
                            {{ $ticket->rangkuman_ai ?? ($ticket->masalah_baku ?? $ticket->masalah_asli) }}
                        </p>
                        @if($ticket->rangkuman_ai)
                            <span class="inline-flex items-center gap-1 text-[9px] font-mono text-purple-600 dark:text-purple-400 uppercase tracking-wider mt-0.5">
                                <i class="fas fa-robot text-[8px]"></i> AI Summary
                            </span>
                        @endif
                    </td>

                    <td class="py-4 px-5 whitespace-nowrap">
                        @php
                            $badge = match($ticket->status) {
                                'pending' => ['bg' => 'bg-amber-500/20 text-amber-300 border-amber-500/30', 'dot' => 'bg-amber-400', 'label' => 'Pending'],
                                'dibaca' => ['bg' => 'bg-sky-500/20 text-sky-300 border-sky-500/30', 'dot' => 'bg-sky-400', 'label' => 'Dibaca'],
                                'proses' => ['bg' => 'bg-purple-500/20 text-purple-300 border-purple-500/30', 'dot' => 'bg-purple-400', 'label' => 'Proses'],
                                'selesai' => ['bg' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30', 'dot' => 'bg-emerald-400', 'label' => 'Selesai'],
                                default => ['bg' => 'bg-slate-700 text-slate-300 border-slate-600', 'dot' => 'bg-slate-400', 'label' => ucfirst($ticket->status)]
                            };
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badge['bg'] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                            <span>{{ $badge['label'] }}</span>
                        </span>
                    </td>

                    <td class="py-3.5 px-4 sm:px-5 whitespace-nowrap text-right">
                        <form action="{{ route('dashboard.updateStatus', $ticket->id) }}" method="POST" class="inline-flex items-center gap-2">
                            @csrf
                            <select name="status" class="bg-white dark:bg-[#141B15] border border-stone-300 dark:border-adm-border rounded-lg text-xs text-stone-800 dark:text-adm-text px-2.5 py-1.5 focus:outline-none focus:border-sage-500">
                                <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="dibaca" {{ $ticket->status == 'dibaca' ? 'selected' : '' }}>Dibaca</option>
                                <option value="proses" {{ $ticket->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai" {{ $ticket->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <button type="submit" class="bg-sage-700 hover:bg-sage-800 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold border border-sage-600 transition-colors shadow-xs">
                                Simpan
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-16 text-center text-slate-500">
                        Belum Ada Tiket
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
