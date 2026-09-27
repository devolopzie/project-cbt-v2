@extends('layouts.admin')

@section('title', 'Log Pesan AI')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white font-display flex items-center gap-2">
            Log Pesan AI <i class="fas fa-sparkles text-purple-500 text-lg"></i>
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm mt-1">Pantau hasil analisis dan rekomendasi otomatis dari bot WargaSpeak.</p>
    </div>
    <button class="px-4 py-2 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 text-sm font-semibold rounded-xl shadow-sm transition-colors flex items-center gap-2">
        <i class="fas fa-sync-alt"></i>Refresh Log
    </button>
</div>

<!-- 3 KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-pink-50 dark:bg-pink-500/10 text-pink-500 flex items-center justify-center mb-4">
            <i class="fas fa-robot text-lg"></i>
        </div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mb-1">Total Tiket Dianalisis AI</div>
        <div class="text-3xl font-bold text-slate-800 dark:text-white font-display">{{ $tickets->count() }} <span class="text-base font-normal text-slate-500">Laporan</span></div>
    </div>
    
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/10 text-blue-500 flex items-center justify-center mb-4">
            <i class="fas fa-tags text-lg"></i>
        </div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mb-1">Lokasi/Kategori Terbanyak</div>
        <div class="text-3xl font-bold text-slate-800 dark:text-white font-display truncate" title="{{ $tickets->groupBy('ruangan')->sortByDesc(function ($group) { return $group->count(); })->keys()->first() ?? 'Belum ada data' }}">
            {{ $tickets->groupBy('ruangan')->sortByDesc(function ($group) { return $group->count(); })->keys()->first() ?? '-' }}
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-500 flex items-center justify-center mb-4">
            <i class="fas fa-check-circle text-lg"></i>
        </div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mb-1">Coverage Bantuan AI</div>
        <div class="text-3xl font-bold text-slate-800 dark:text-white font-display">
            {{ $tickets->count() > 0 ? round($tickets->whereNotNull('rangkuman_ai')->count() / $tickets->count() * 100) : 0 }}%
            <span class="text-base font-normal text-slate-500">Coverage</span>
        </div>
    </div>
</div>

<!-- List Pemrosesan Teks -->
<div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800">
        <h3 class="font-bold text-slate-800 dark:text-white text-lg">Riwayat Pemrosesan Teks</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-xs uppercase tracking-wider text-slate-500 dark:text-slate-400 font-semibold bg-slate-50/50 dark:bg-slate-800/30">
                    <th class="px-6 py-4 w-1/3">Tiket & Prompt Warga</th>
                    <th class="px-6 py-4 w-1/2">Hasil Analisis & Rekomendasi AI</th>
                    <th class="px-6 py-4">Metadata</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                @forelse($tickets as $ticket)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <td class="px-6 py-6 align-top">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300">#WGS-{{ $ticket->created_at->format('ymd') }}-{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}</span>
                            <span class="font-bold text-slate-800 dark:text-white">{{ $ticket->user->name ?? 'Pelapor Anonim' }}</span>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-950 p-3 rounded-lg border border-slate-100 dark:border-slate-800 relative">
                            <i class="fas fa-quote-left absolute top-3 left-3 text-slate-200 dark:text-slate-800 text-lg"></i>
                            <p class="relative z-10 italic text-slate-600 dark:text-slate-400 text-sm ml-6">
                                "{{ $ticket->masalah_asli ?? $ticket->masalah_baku ?? 'Tidak ada prompt teks' }}"
                            </p>
                        </div>
                    </td>
                    <td class="px-6 py-6 align-top">
                        <div class="bg-indigo-50/50 dark:bg-indigo-900/10 p-4 rounded-xl border border-indigo-100/50 dark:border-indigo-800/30">
                            <div class="flex items-center gap-2 mb-2 text-[11px] font-bold tracking-wider uppercase text-indigo-600 dark:text-indigo-400">
                                <i class="fas fa-wand-magic-sparkles"></i> Rekomendasi Sistem (Rangkuman AI)
                            </div>
                            <p class="text-indigo-900 dark:text-indigo-200 text-sm leading-relaxed">
                                {{ $ticket->rangkuman_ai ?? 'Tidak ada rekomendasi/rangkuman AI untuk laporan ini.' }}
                            </p>
                        </div>
                    </td>
                    <td class="px-6 py-6 align-top">
                        <div class="mb-4">
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Kategori / Ruangan Terdeteksi</div>
                            <span class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-800">
                                {{ $ticket->ruangan ?? 'Lainnya' }}
                            </span>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Diproses Pada</div>
                            <div class="flex items-center gap-1.5 text-sm text-slate-600 dark:text-slate-400 font-medium">
                                <i class="far fa-clock"></i> {{ $ticket->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-12 text-center text-slate-500">
                        Belum ada riwayat pemrosesan AI.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
