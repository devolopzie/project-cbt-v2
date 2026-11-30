@extends('layouts.admin')

@section('title', 'Log AI')

@section('content')
<div class="mb-6 flex items-center justify-between gap-3">
    <h1 class="text-2xl font-extrabold text-zinc-950 tracking-tight">Log Pesan AI</h1>

    <div class="flex items-center gap-2">
        <form action="{{ route('log_pesan.index') }}" method="GET">
            <select name="channel" onchange="this.form.submit()" class="bg-white border border-zinc-200 rounded-xl text-xs px-3 py-2 text-zinc-800 font-medium">
                <option value="">Semua Channel</option>
                <option value="telegram" {{ $channelFilter === 'telegram' ? 'selected' : '' }}>Telegram</option>
                <option value="whatsapp" {{ $channelFilter === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                <option value="web" {{ $channelFilter === 'web' ? 'selected' : '' }}>Web</option>
            </select>
        </form>
        <a href="{{ route('log_pesan.index') }}" class="px-3 py-2 rounded-xl bg-white hover:bg-zinc-50 border border-zinc-200 text-xs font-semibold text-zinc-700">
            <i class="fas fa-rotate-right"></i>
        </a>
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-zinc-500 block mb-1">Pesan Masuk Warga</span>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $totalLogs }}</div>
    </div>
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-emerald-600 block mb-1">Gemini AI</span>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $geminiCount }}</div>
    </div>
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-amber-600 block mb-1">Hybrid Fallback</span>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $fallbackCount }}</div>
    </div>
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-sky-600 block mb-1">Latency</span>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $avgResponseMs }} <span class="text-xs font-mono font-normal text-zinc-400">ms</span></div>
    </div>
</div>

<div class="saas-card overflow-hidden">
    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-zinc-50/80 border-b border-zinc-200 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                    <th class="px-5 py-3">Pengirim</th>
                    <th class="px-5 py-3 w-2/5">Pesan</th>
                    <th class="px-5 py-3">AI Router</th>
                    <th class="px-5 py-3">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 text-xs sm:text-sm">
                @forelse($logs as $log)
                <tr class="hover:bg-zinc-50/70 transition-colors">
                    <td class="px-5 py-3.5 align-top whitespace-nowrap">
                        <div class="flex items-center gap-1.5 mb-1">
                            @if($log->channel === 'telegram')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">Telegram</span>
                            @elseif($log->channel === 'whatsapp')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">WhatsApp</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-zinc-100 text-zinc-700">Web</span>
                            @endif
                            @if($log->ticket)
                                <span class="font-mono text-[11px] font-bold text-zinc-900">{{ $log->ticket->kode_tiket }}</span>
                            @endif
                        </div>
                        <div class="font-semibold text-xs text-zinc-900">{{ $log->sender_name ?? 'Warga' }}</div>
                        <div class="text-[10px] font-mono text-zinc-400">{{ $log->sender_identifier }}</div>
                    </td>

                    <td class="px-5 py-3.5 align-top">
                        <p class="p-2.5 rounded-xl bg-zinc-50 border border-zinc-200/80 text-xs text-zinc-700">{{ $log->message_body }}</p>
                    </td>

                    <td class="px-5 py-3.5 align-top whitespace-nowrap">
                        <div class="flex items-center gap-1.5">
                            @if($log->detected_department)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-zinc-900 text-white">{{ $log->detected_department }}</span>
                            @endif
                            @if($log->ai_provider === 'gemini')
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Gemini</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Fallback</span>
                            @endif
                        </div>
                        @if($log->response_time_ms)
                            <div class="text-[10px] font-mono text-zinc-400 mt-1">{{ $log->response_time_ms }} ms</div>
                        @endif
                    </td>

                    <td class="px-5 py-3.5 align-top whitespace-nowrap font-mono text-xs text-zinc-500">
                        {{ $log->created_at?->format('d M, H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-12 text-center text-xs text-zinc-400">Belum ada log pesan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
