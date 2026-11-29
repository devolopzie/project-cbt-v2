@extends('layouts.admin')

@section('title', 'Log Pesan AI & Bot Gateway')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-stone-900 dark:text-adm-text font-display flex items-center gap-2">
            <span>Log Pesan AI &amp; Bot Gateway</span>
            <i class="fas fa-robot text-gold-400 text-lg"></i>
        </h2>
        <p class="text-stone-600 dark:text-adm-muted text-xs sm:text-sm mt-1">
            Audit real-time seluruh pesan Telegram &amp; WhatsApp serta hasil klasifikasi Gemini API / Hybrid Fallback dari tabel <code>message_logs</code>.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <form action="{{ route('log_pesan.index') }}" method="GET">
            <select name="channel" onchange="this.form.submit()" class="bg-white dark:bg-adm-sidebar border border-stone-300 dark:border-adm-border rounded-xl text-xs sm:text-sm px-3 py-2 text-stone-800 dark:text-adm-text font-medium">
                <option value="">📡 Semua Channel</option>
                <option value="telegram" {{ $channelFilter === 'telegram' ? 'selected' : '' }}>Telegram Bot</option>
                <option value="whatsapp" {{ $channelFilter === 'whatsapp' ? 'selected' : '' }}>WhatsApp Fonnte</option>
                <option value="web" {{ $channelFilter === 'web' ? 'selected' : '' }}>Portal Web</option>
            </select>
        </form>
        <a href="{{ route('log_pesan.index') }}" class="px-3.5 py-2 rounded-xl bg-white dark:bg-adm-card hover:bg-stone-50 dark:hover:bg-adm-hover border border-stone-300 dark:border-adm-border text-xs sm:text-sm font-semibold text-stone-700 dark:text-adm-text flex items-center gap-1.5">
            <i class="fas fa-rotate-right text-sage-500"></i> Refresh
        </a>
    </div>
</div>

<!-- 4 KPI Cards Asli dari tabel message_logs -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="admin-card rounded-2xl p-5">
        <div class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-adm-muted mb-1">Total Log Pesan</div>
        <div class="text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">{{ $totalLogs }}</div>
        <div class="text-[11px] text-stone-500 dark:text-adm-muted mt-1">Pesan Masuk Warga</div>
    </div>

    <div class="admin-card rounded-2xl p-5">
        <div class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 mb-1">Google Gemini AI</div>
        <div class="text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">{{ $geminiCount }}</div>
        <div class="text-[11px] text-stone-500 dark:text-adm-muted mt-1">Klasifikasi via Gemini</div>
    </div>

    <div class="admin-card rounded-2xl p-5">
        <div class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-gold-400 mb-1">Hybrid Fallback</div>
        <div class="text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">{{ $fallbackCount }}</div>
        <div class="text-[11px] text-stone-500 dark:text-adm-muted mt-1">smartHybridAnalyze()</div>
    </div>

    <div class="admin-card rounded-2xl p-5">
        <div class="text-xs font-bold uppercase tracking-wider text-sky-700 dark:text-sky-400 mb-1">Rata-rata Respon AI</div>
        <div class="text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">{{ $avgResponseMs }} <span class="text-sm font-normal text-adm-muted">ms</span></div>
        <div class="text-[11px] text-stone-500 dark:text-adm-muted mt-1">Kecepatan routing</div>
    </div>
</div>

<!-- Tabel Riwayat Message Logs -->
<div class="admin-card rounded-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-stone-200 dark:border-adm-border flex items-center justify-between">
        <h3 class="font-bold text-stone-900 dark:text-adm-text text-base">Riwayat Pemrosesan Pesan &amp; AI Router</h3>
        <span class="text-xs font-mono text-stone-500 dark:text-adm-muted">{{ $logs->count() }} Entri</span>
    </div>

    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-[11px] uppercase tracking-wider text-stone-600 dark:text-adm-muted font-bold bg-stone-50 dark:bg-[#141B15] border-b border-stone-200 dark:border-adm-border">
                    <th class="px-6 py-3.5">Channel &amp; Pengirim</th>
                    <th class="px-6 py-3.5 w-2/5">Isi Pesan</th>
                    <th class="px-6 py-3.5">Hasil AI Smart Router</th>
                    <th class="px-6 py-3.5">Waktu &amp; Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200 dark:divide-adm-border/70 text-sm">
                @forelse($logs as $log)
                <tr class="hover:bg-stone-50 dark:hover:bg-adm-hover transition-colors">
                    <td class="px-6 py-4 align-top whitespace-nowrap">
                        <div class="flex items-center gap-2 mb-1.5">
                            @if($log->channel === 'telegram')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-sky-100 dark:bg-[#132433] text-sky-800 dark:text-sky-300 border border-sky-300 dark:border-[#1E3850]">
                                    <i class="fab fa-telegram mr-1"></i>Telegram
                                </span>
                            @elseif($log->channel === 'whatsapp')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-100 dark:bg-[#142B1E] text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-[#1F422F]">
                                    <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-stone-200 dark:bg-stone-800 text-stone-700 dark:text-stone-300">Web</span>
                            @endif

                            <span class="px-2 py-0.5 rounded text-[10px] font-mono uppercase {{ $log->direction === 'inbound' ? 'bg-sage-900 text-sage-200' : 'bg-amber-950 text-gold-400' }}">
                                {{ $log->direction }}
                            </span>
                        </div>
                        <div class="font-bold text-xs text-stone-900 dark:text-adm-text">{{ $log->sender_name ?? 'Pengguna' }}</div>
                        <div class="text-[11px] font-mono text-stone-500 dark:text-adm-muted">{{ $log->sender_identifier ?? '-' }}</div>
                        @if($log->ticket)
                            <div class="mt-1.5 text-[11px] font-mono font-bold text-gold-500">{{ $log->ticket->kode_tiket }}</div>
                        @endif
                    </td>

                    <td class="px-6 py-4 align-top">
                        <div class="p-3 rounded-xl bg-stone-50 dark:bg-[#141B15] border border-stone-200 dark:border-adm-border text-xs text-stone-700 dark:text-stone-300 leading-relaxed">
                            {{ $log->message_body }}
                        </div>
                    </td>

                    <td class="px-6 py-4 align-top whitespace-nowrap">
                        <div class="flex flex-wrap items-center gap-1.5 mb-2">
                            @if($log->detected_department)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-sage-800 text-cream border border-sage-700">
                                    {{ $log->detected_department }}
                                </span>
                            @endif

                            @if($log->ai_provider === 'gemini')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-950 text-emerald-300 border border-emerald-800">
                                    <i class="fas fa-sparkles mr-1"></i>Gemini AI
                                </span>
                            @elseif($log->ai_provider === 'hybrid_fallback')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-950 text-gold-400 border border-amber-800">
                                    <i class="fas fa-microchip mr-1"></i>Hybrid Fallback
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-stone-800 text-stone-400">Bot Reply</span>
                            @endif
                        </div>

                        @if($log->response_time_ms)
                            <div class="text-[11px] font-mono text-stone-500 dark:text-adm-muted">
                                Latency: <strong>{{ $log->response_time_ms }} ms</strong>
                            </div>
                        @endif
                    </td>

                    <td class="px-6 py-4 align-top whitespace-nowrap">
                        <div class="text-xs font-semibold text-stone-800 dark:text-adm-text">{{ $log->created_at?->format('d M Y, H:i') }}</div>
                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $log->delivery_status === 'failed' ? 'bg-rose-950 text-rose-300' : 'bg-emerald-950/70 text-emerald-300' }}">
                            {{ $log->delivery_status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-stone-500 dark:text-adm-muted">
                        Belum ada log pesan bot tercatat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
