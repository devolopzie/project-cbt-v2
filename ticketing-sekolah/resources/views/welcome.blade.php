@extends('layouts.frontend')

@section('title', 'Aduanku.AI - Portal Pelaporan Terpadu SMK Wikrama Bogor')

@section('content')

{{-- 1. HERO SECTION --}}
<section class="relative overflow-hidden border-b border-slate-200 bg-[#F8FAFC] min-h-[calc(100vh-4.5rem)] flex items-center">
    <img src="{{ asset('images/hero-bg.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none select-none">
    <div class="absolute inset-0 bg-gradient-to-r from-[#F8FAFC]/95 via-[#F8FAFC]/80 to-[#F8FAFC]/30 pointer-events-none" aria-hidden="true"></div>
    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 reveal-up">
        @if(session('success'))
            <div role="status" class="mb-6 max-w-xl px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[#065F46] text-sm font-medium">
                <i class="fas fa-circle-check text-[#047857] mr-2" aria-hidden="true"></i>{{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-5 text-center lg:text-left">
                <p class="font-mono text-xs sm:text-sm font-semibold text-[#1D4ED8] uppercase tracking-wide">
                    Portal Resmi SMK Wikrama Bogor
                </p>
                <h1 class="font-display font-extrabold text-4xl sm:text-5xl text-[#0F172A] leading-tight">
                    Pusat Pelaporan &amp; Layanan Sekolah Terpadu.
                </h1>
                <p class="text-base text-[#475569] max-w-xl mx-auto lg:mx-0">
                    Satu pintu pelaporan resmi untuk sarana prasarana, keamanan barang, kesiswaan, dan bimbingan konseling dengan perlindungan privasi penuh.
                </p>

                <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                    <button type="button" onclick="openWebChatbot()" class="cta-primary px-6 py-3.5 min-h-[48px] rounded-xl text-sm font-bold inline-flex items-center gap-2">
                        <i class="fas fa-comments" aria-hidden="true"></i>
                        <span>Lapor via Chat Bot</span>
                    </button>
                    <a href="#lacak" class="px-6 py-3.5 min-h-[48px] rounded-xl bg-white border border-slate-300 hover:border-[#1D4ED8] text-sm font-semibold text-[#0F172A] inline-flex items-center">
                        Lacak Status Tiket
                    </a>
                </div>

                <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-4 text-xs sm:text-sm text-[#475569]">
                    <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer" class="hover:text-[#1D4ED8] font-medium">
                        <i class="fab fa-telegram text-[#1D4ED8] mr-1.5" aria-hidden="true"></i>Telegram <strong class="font-mono">@lapwik_bot</strong>
                    </a>
                    <span class="text-slate-300" aria-hidden="true">|</span>
                    <span><i class="fas fa-lock text-[#047857] mr-1.5" aria-hidden="true"></i>Mode Anonim BK &amp; Kesiswaan</span>
                </div>
            </div>

            {{-- Maskot 3D Three.js --}}
            <!-- <div class="lg:col-span-5 flex items-center justify-center">
                <div class="relative w-full max-w-[420px] h-[380px] sm:h-[420px] flex items-center justify-center select-none">
                    <div class="absolute w-72 h-72 rounded-full bg-[#EFF6FF] border border-slate-200 pointer-events-none" aria-hidden="true"></div>
                    <button type="button" onclick="openWebChatbot()" aria-label="Buka percakapan Chat Bot Helpdesk AI"
                            class="absolute top-2 right-0 z-20 px-3.5 py-2 min-h-[40px] rounded-2xl rounded-bl-sm bg-white border border-slate-200 hover:border-[#1D4ED8] text-xs font-semibold text-[#0F172A] shadow-sm">
                        Ada kendala? Klik untuk chat.
                    </button>
                    <canvas id="mascot-canvas" class="w-full h-full cursor-grab active:cursor-grabbing relative z-10" aria-label="Maskot 3D Helpdesk AI"></canvas>
                    <div class="absolute bottom-1 inset-x-0 z-20 flex items-center justify-center gap-3">
                        <span class="text-xs font-mono text-[#475569]">Gerakkan kursor / Klik maskot</span>
                        <button type="button" id="mascot-motion-toggle" aria-pressed="false" class="px-3 py-1 min-h-[36px] rounded-lg border border-slate-300 bg-white text-[11px] font-mono font-semibold text-[#334155]">
                            <span id="mascot-motion-label">Jeda</span>
                        </button>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</section>

<!-- {{-- 2. SECTION TENTANG SISTEM (ABOUT) --}}
<section id="about" class="relative overflow-hidden py-16 sm:py-20 bg-white bg-dot-grid min-h-[calc(100vh-4.5rem)] flex items-center scroll-mt-20">
    <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-blue-100/60 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-emerald-100/50 blur-3xl" aria-hidden="true"></div>
    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12 reveal-up">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200 font-mono text-xs font-semibold text-[#1D4ED8] uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#1D4ED8]"></span>
                    01 / Tentang Aduanku.AI
                </span>
                <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-[#0F172A] leading-tight">
                    Tata kelola pelaporan sekolah yang tertib dan terukur.
                </h2>
                <p class="text-sm sm:text-base text-[#475569]">
                    <strong>Aduanku.AI</strong> adalah sistem layanan pelaporan terpadu SMK Wikrama Bogor yang menggabungkan Web Chatbot, Bot Telegram, dan WhatsApp ke dalam satu sistem tiket berbasis database relasional.
                </p>
                <dl class="pt-4 border-t border-slate-200 grid grid-cols-2 gap-4 text-sm">
                    <div class="p-3.5 rounded-xl bg-white/90 border border-slate-200">
                        <dt class="font-mono text-xs text-[#475569]">Layanan Bot</dt>
                        <dd class="font-bold text-[#0F172A] mt-0.5">Aktif 24 Jam</dd>
                    </div>
                    <div class="p-3.5 rounded-xl bg-white/90 border border-slate-200">
                        <dt class="font-mono text-xs text-[#475569]">Tindak Lanjut Petugas</dt>
                        <dd class="font-bold text-[#0F172A] mt-0.5">Senin - Jumat, 07:00 - 16:00</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-6 space-y-3.5">
                <div class="card-elevate p-5 rounded-2xl bg-white/95 border border-slate-200 flex items-start gap-4">
                    <span class="w-10 h-10 rounded-xl bg-blue-50 text-[#1D4ED8] border border-blue-200 flex items-center justify-center shrink-0">
                        <i class="fas fa-comments" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h3 class="font-display font-bold text-base text-[#0F172A]">Satu Pintu Multi-Saluran</h3>
                        <p class="text-sm text-[#475569] mt-1">Pelapor cukup mengirim pesan lewat Web Chatbot atau Telegram, lalu AI meneruskannya otomatis ke divisi terkait.</p>
                    </div>
                </div>
                <div class="card-elevate p-5 rounded-2xl bg-white/95 border border-slate-200 flex items-start gap-4">
                    <span class="w-10 h-10 rounded-xl bg-emerald-50 text-[#047857] border border-emerald-200 flex items-center justify-center shrink-0">
                        <i class="fas fa-clipboard-check" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h3 class="font-display font-bold text-base text-[#0F172A]">Dokumentasi &amp; Akuntabilitas</h3>
                        <p class="text-sm text-[#475569] mt-1">Setiap laporan mendapat nomor tiket unik, riwayat status, lampiran foto bukti, dan survei kepuasan pelapor.</p>
                    </div>
                </div>
                <div class="card-elevate p-5 rounded-2xl bg-white/95 border border-slate-200 flex items-start gap-4">
                    <span class="w-10 h-10 rounded-xl bg-rose-50 text-[#BE123C] border border-rose-200 flex items-center justify-center shrink-0">
                        <i class="fas fa-user-shield" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h3 class="font-display font-bold text-base text-[#0F172A]">Sensor Privasi Otomatis</h3>
                        <p class="text-sm text-[#475569] mt-1">Laporan BK &amp; Kesiswaan ditandai rahasia (<span class="font-mono text-xs">is_confidential</span>) dan disembunyikan dari halaman publik.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistik Publik Riil Database --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card-elevate p-5 rounded-2xl bg-white/95 border border-slate-200 border-t-4 border-t-[#0F172A]">
                <span class="font-mono font-bold text-3xl text-[#0F172A] block">{{ $totalTiket }}</span>
                <span class="text-xs sm:text-sm text-[#475569] mt-1 block">Laporan Publik Tercatat</span>
            </div>
            <div class="card-elevate p-5 rounded-2xl bg-white/95 border border-slate-200 border-t-4 border-t-[#047857]">
                <span class="font-mono font-bold text-3xl text-[#047857] block">{{ $tiketSelesai }}</span>
                <span class="text-xs sm:text-sm text-[#475569] mt-1 block">Tiket Tuntas Ditangani</span>
            </div>
            <div class="card-elevate p-5 rounded-2xl bg-white/95 border border-slate-200 border-t-4 border-t-[#1D4ED8]">
                <span class="font-mono font-bold text-3xl text-[#1D4ED8] block">{{ $tiketProses }}</span>
                <span class="text-xs sm:text-sm text-[#475569] mt-1 block">Sedang Diproses</span>
            </div>
            <div class="card-elevate p-5 rounded-2xl bg-white/95 border border-slate-200 border-t-4 border-t-[#1E3A8A]">
                <span class="font-mono font-bold text-3xl text-[#0F172A] block">04</span>
                <span class="text-xs sm:text-sm text-[#475569] mt-1 block">Divisi Sekolah Terintegrasi</span>
            </div>
        </div>
    </div>
</section> -->
<!-- 
{{-- 3. SECTION 4 DIVISI (3D FLIP CARDS) --}}
@php
    $divisions = [
        ['index' => '01', 'name' => 'Sapras', 'full' => 'Sarana & Prasarana', 'icon' => 'fa-screwdriver-wrench', 'accent' => '#D97706', 'text' => '#B45309', 'bg' => '#FFFBEB', 'tagline' => 'Perbaikan fasilitas kelas, lab komputer, AC, dan kelistrikan.', 'examples' => ['AC kelas/lab bocor', 'Proyektor/HDMI mati', 'WiFi atau PC lab bermasalah', 'Meja/kursi rusak']],
        ['index' => '02', 'name' => 'BK', 'full' => 'Bimbingan Konseling', 'icon' => 'fa-comments', 'accent' => '#4F46E5', 'text' => '#4338CA', 'bg' => '#EEF2FF', 'tagline' => 'Ruang konsultasi aman dan pendampingan privat siswa.', 'examples' => ['Jadwal konseling tatap muka', 'Tekanan akademik', 'Mediasi pertemanan', 'Konsultasi mode anonim']],
        ['index' => '03', 'name' => 'Kesiswaan', 'full' => 'Kesiswaan & Disiplin', 'icon' => 'fa-user-shield', 'accent' => '#059669', 'text' => '#047857', 'bg' => '#ECFDF5', 'tagline' => 'Penanganan perundungan, perlindungan siswa, dan disiplin.', 'examples' => ['Laporan bullying', 'Pemalakan di sekolah', 'Pelanggaran tata tertib', 'Aspirasi kegiatan siswa']],
        ['index' => '04', 'name' => 'Keamanan', 'full' => 'Keamanan & Lost-Found', 'icon' => 'fa-shield-halved', 'accent' => '#E11D48', 'text' => '#BE123C', 'bg' => '#FFF1F2', 'tagline' => 'Pusat informasi barang hilang, barang temuan, dan keamanan.', 'examples' => ['Kehilangan tumbler/dompet', 'Penemuan kunci/flashdisk', 'Area parkir rawan', 'Klaim barang di Pos Satpam']],
    ];
@endphp -->
<!-- 
<section id="divisi" class="py-16 sm:py-20 bg-gradient-to-b from-[#F8FAFC] to-[#EFF6FF]/60 border-y border-slate-200 min-h-[calc(100vh-4.5rem)] flex items-center scroll-mt-20">
    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 reveal-up">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <p class="font-mono text-xs font-semibold text-[#1D4ED8] uppercase mb-1">02 / Empat Unit Layanan</p>
                <h2 class="font-display font-extrabold text-3xl text-[#0F172A]">Cakupan Divisi Penanganan</h2>
            </div>
            <p class="text-sm text-[#475569]">Klik kartu untuk membalik dan melihat contoh laporan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
            @foreach($divisions as $div)
            <div class="divisi-card-wrap perspective-1000 min-h-[370px] select-none rounded-2xl"
                 role="button" tabindex="0" aria-pressed="false"
                 style="--divisi-hover-glow: 0 18px 36px -14px rgba(15,23,42,0.18); --divisi-border-hover: {{ $div['accent'] }};"
                 onclick="toggleFlipCard(this)" onkeydown="handleFlipCardKeydown(event, this)">
                <div class="flip-card-inner relative w-full h-full preserve-3d transition-transform duration-700">
                    {{-- Sisi Depan --}}
                    <div class="divisi-face-front absolute inset-0 backface-hidden rounded-2xl p-6 flex flex-col justify-between bg-white border border-slate-200 shadow-sm overflow-hidden">
                        <div class="absolute top-0 inset-x-0 h-1" style="background-color: {{ $div['accent'] }};" aria-hidden="true"></div>
                        <div class="flex items-center justify-between">
                            <span class="w-11 h-11 rounded-xl flex items-center justify-center" style="background-color: {{ $div['bg'] }}; color: {{ $div['text'] }};" aria-hidden="true">
                                <i class="fas {{ $div['icon'] }}"></i>
                            </span>
                            <span class="font-mono text-xs font-bold" style="color: {{ $div['text'] }};">{{ $div['index'] }}</span>
                        </div>
                        <div class="mt-8">
                            <p class="font-mono text-xs font-semibold" style="color: {{ $div['text'] }};">{{ $div['full'] }}</p>
                            <h3 class="font-display font-extrabold text-2xl text-[#0F172A]">{{ $div['name'] }}</h3>
                            <p class="text-sm text-[#475569] mt-2">{{ $div['tagline'] }}</p>
                        </div>
                        <div class="pt-4 border-t border-slate-200 flex items-center justify-between text-xs font-semibold text-[#334155]">
                            <span>Lihat contoh kasus</span>
                            <i class="fas fa-rotate" aria-hidden="true"></i>
                        </div>
                    </div>

                    {{-- Sisi Belakang --}}
                    <div class="absolute inset-0 backface-hidden rotate-y-180 rounded-2xl p-6 flex flex-col justify-between bg-[#0F172A] text-white" style="border: 1px solid {{ $div['accent'] }};">
                        <div>
                            <h3 class="font-display font-bold text-base mb-4">{{ $div['name'] }}</h3>
                            <ul class="space-y-2 text-sm text-slate-200">
                                @foreach($div['examples'] as $ex)
                                    <li><i class="fas fa-check text-xs mr-2" style="color: {{ $div['accent'] }};" aria-hidden="true"></i>{{ $ex }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" onclick="event.stopPropagation(); openWebChatbot();" class="w-full py-2.5 min-h-[44px] rounded-xl bg-white text-[#0F172A] font-bold text-sm hover:bg-slate-100">
                            Lapor ke {{ $div['name'] }}
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section> -->
<!-- 
{{-- 4. SECTION ALUR PELAPORAN --}}
<section id="alur" class="relative overflow-hidden py-16 sm:py-20 bg-blueprint-dark text-white min-h-[calc(100vh-4.5rem)] flex items-center scroll-mt-20">
    <div class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 w-[540px] h-64 rounded-full bg-blue-600/20 blur-3xl" aria-hidden="true"></div>
    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 reveal-up">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/15 border border-blue-400/30 font-mono text-xs font-semibold text-blue-300 uppercase mb-3">
                    03 / Alur Layanan
                </span>
                <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-white">Tiga Tahapan Pelaporan</h2>
            </div>
            <p class="text-sm text-slate-300 max-w-sm">Proses otomatis dari chat masuk hingga verifikasi petugas dan ulasan pelapor.</p>
        </div>

        <div class="relative grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="hidden md:block absolute top-11 left-[16%] right-[16%] h-px bg-gradient-to-r from-blue-500/40 via-indigo-400/50 to-emerald-400/40" aria-hidden="true"></div>

            <div class="card-elevate relative p-7 rounded-2xl border border-slate-700/80 bg-slate-900/80 backdrop-blur-sm hover:border-blue-400/60">
                <div class="flex items-center justify-between mb-6">
                    <span class="w-12 h-12 rounded-xl bg-blue-500/15 border border-blue-400/30 text-blue-300 flex items-center justify-center text-lg">
                        <i class="fas fa-paper-plane" aria-hidden="true"></i>
                    </span>
                    <span class="font-mono text-xs font-bold text-blue-300 px-2.5 py-1 rounded-lg bg-blue-500/10 border border-blue-400/20">TAHAP 01</span>
                </div>
                <h3 class="font-display font-bold text-xl text-white">Kirim Laporan</h3>
                <p class="text-sm text-slate-300 mt-2 leading-relaxed">Laporkan kendala melalui Web Chatbot atau Telegram <span class="font-mono text-blue-300">@lapwik_bot</span> beserta foto bukti jika ada.</p>
            </div>

            <div class="card-elevate relative p-7 rounded-2xl border border-slate-700/80 bg-slate-900/80 backdrop-blur-sm hover:border-indigo-400/60">
                <div class="flex items-center justify-between mb-6">
                    <span class="w-12 h-12 rounded-xl bg-indigo-500/15 border border-indigo-400/30 text-indigo-300 flex items-center justify-center text-lg">
                        <i class="fas fa-microchip" aria-hidden="true"></i>
                    </span>
                    <span class="font-mono text-xs font-bold text-indigo-300 px-2.5 py-1 rounded-lg bg-indigo-500/10 border border-indigo-400/20">TAHAP 02</span>
                </div>
                <h3 class="font-display font-bold text-xl text-white">Klasifikasi &amp; Privasi AI</h3>
                <p class="text-sm text-slate-300 mt-2 leading-relaxed">Sistem mengarahkan tiket ke divisi terkait dan menyensor otomatis laporan sensitif BK/Kesiswaan.</p>
            </div>

            <div class="card-elevate relative p-7 rounded-2xl border border-slate-700/80 bg-slate-900/80 backdrop-blur-sm hover:border-emerald-400/60">
                <div class="flex items-center justify-between mb-6">
                    <span class="w-12 h-12 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 flex items-center justify-center text-lg">
                        <i class="fas fa-chart-line" aria-hidden="true"></i>
                    </span>
                    <span class="font-mono text-xs font-bold text-emerald-300 px-2.5 py-1 rounded-lg bg-emerald-500/10 border border-emerald-400/20">TAHAP 03</span>
                </div>
                <h3 class="font-display font-bold text-xl text-white">Pantau &amp; Beri Rating</h3>
                <p class="text-sm text-slate-300 mt-2 leading-relaxed">Lacak progres dengan kode tiket unik, lihat dokumentasi perbaikan, dan isi ulasan kepuasan.</p>
            </div>
        </div>
    </div>
</section> -->

{{-- 5. SECTION LACAK STATUS TIKET --}}
<section id="lacak" class="py-16 sm:py-20 bg-[#F8FAFC] bg-dot-grid border-t border-slate-200 min-h-[calc(100vh-4.5rem)] flex items-center scroll-mt-20">
    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center reveal-up">
        <div class="lg:col-span-5 space-y-5">
            <p class="font-mono text-xs font-semibold text-[#1D4ED8] uppercase">04 / Pelacakan Real-Time</p>
            <h2 class="font-display font-extrabold text-3xl text-[#0F172A]">Lacak Status Tiket</h2>
            <form action="{{ route('lacak_tiket') }}" method="GET" class="space-y-2.5">
                <label for="ticket_id" class="block text-xs font-mono font-semibold text-[#334155]">Nomor atau Kode Tiket</label>
                <div class="flex gap-2">
                    <input type="text" id="ticket_id" name="ticket_id" value="{{ request('ticket_id') ?? (isset($ticket) && $ticket ? $ticket->id : '') }}"
                           placeholder="Contoh: TK-00001 atau 1" required
                           class="flex-1 min-h-[48px] px-4 rounded-xl bg-white border border-slate-300 font-mono text-sm text-[#0F172A]">
                    <button type="submit" class="cta-primary px-5 min-h-[48px] rounded-xl text-sm font-bold">Cek Tiket</button>
                </div>
            </form>
            <p class="text-xs text-[#475569]"><strong class="text-[#0F172A]">Mode Anonim Aktif:</strong> Tiket BK &amp; Kesiswaan otomatis disensor saat dilacak publik.</p>
        </div>

        <div class="lg:col-span-7">
            @if(session('feedback_success'))
                <div role="status" class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[#065F46] text-sm font-medium">
                    {{ session('feedback_success') }}
                </div>
            @endif

            @if(isset($ticket) && $ticket)
                @php
                    $isConfidential = (bool) $ticket->is_confidential;
                    $deptName = $ticket->department?->name ?? 'Helpdesk';
                    $petugasNama = $ticket->petugas ?: ($ticket->assignee?->name ?? 'Tim ' . $deptName);
                @endphp
                <div class="rounded-2xl bg-white border border-slate-200 p-6 space-y-5 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                        <div>
                            <span class="font-mono text-xs font-bold text-[#475569]">{{ $ticket->department?->code ?? 'SARPRAS' }}</span>
                            @if($isConfidential)
                                <span class="ml-2 px-2 py-0.5 rounded font-mono text-[11px] font-bold bg-rose-50 text-[#BE123C] border border-rose-200">RAHASIA</span>
                            @endif
                            <h3 class="font-mono text-2xl font-bold text-[#0F172A]">{{ $ticket->kode_tiket }}</h3>
                        </div>
                        <span class="px-3 py-1 rounded-lg text-xs font-bold bg-blue-50 text-[#1E3A8A] border border-blue-200">{{ ucfirst($ticket->status) }}</span>
                    </div>

                    <dl class="grid grid-cols-2 gap-4 text-sm border-b border-slate-200 pb-4">
                        <div>
                            <dt class="text-xs font-mono text-[#475569]">Lokasi</dt>
                            <dd class="font-semibold text-[#0F172A]">{{ $isConfidential ? 'Area Terlindungi (Privasi BK)' : ($ticket->lokasi ?? $ticket->ruangan ?? 'Umum') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-mono text-[#475569]">Kategori</dt>
                            <dd class="font-semibold text-[#0F172A]">{{ $isConfidential ? 'Laporan Rahasia' : ($ticket->kategori ?: 'Umum') }}</dd>
                        </div>
                    </dl>

                    @if($isConfidential)
                        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-[#881337]">
                            <strong>Konten Dilindungi Privasi:</strong> Rincian laporan rahasia disembunyikan dari publik dan hanya dapat diakses oleh petugas BK / Kesiswaan berwenang.
                        </div>
                    @else
                        <p class="text-sm text-[#0F172A]">{{ $ticket->masalah_baku ?: $ticket->masalah_asli }}</p>
                        @if($ticket->attachments && $ticket->attachments->count() > 0)
                            <div class="pt-3 border-t border-slate-200 space-y-2">
                                <span class="text-xs font-mono text-[#475569] block">Dokumentasi Lampiran</span>
                                @foreach($ticket->attachments as $att)
                                    <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" rel="noopener noreferrer" class="block text-sm text-[#1D4ED8] hover:underline">
                                        {{ strtoupper($att->stage) }}: {{ $att->caption ?: basename($att->file_path) }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    @endif

                    @if($ticket->status === 'selesai')
                        <div class="pt-4 border-t border-slate-200">
                            @if($ticket->feedback)
                                <p class="text-sm font-bold text-[#0F172A]">Ulasan Kepuasan Pelapor (Rating {{ $ticket->feedback->rating }}/5)</p>
                                @if($ticket->feedback->comment)<p class="text-sm text-[#475569] italic">"{{ $ticket->feedback->comment }}"</p>@endif
                            @else
                                <form action="{{ route('lacak_tiket.feedback', $ticket->id) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                                    @csrf
                                    <select name="rating" required aria-label="Pilih rating" class="min-h-[44px] px-3 rounded-xl border border-slate-300 text-sm">
                                        <option value="5">5 / 5</option><option value="4">4 / 5</option><option value="3">3 / 5</option><option value="2">2 / 5</option><option value="1">1 / 5</option>
                                    </select>
                                    <input type="text" name="comment" placeholder="Tulis ulasan kepuasan..." class="flex-1 min-h-[44px] px-3 rounded-xl border border-slate-300 text-sm">
                                    <button type="submit" class="cta-primary px-4 min-h-[44px] rounded-xl text-sm font-bold">Kirim Rating</button>
                                </form>
                            @endif
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-200 flex justify-between text-xs text-[#475569]">
                        <span class="font-mono">{{ $ticket->created_at->format('d M Y, H:i') }} WIB</span>
                        <span>Petugas: <strong class="text-[#0F172A]">{{ $petugasNama }}</strong></span>
                    </div>
                </div>
            @elseif(isset($searched) && $searched)
                <div role="alert" class="p-6 rounded-2xl border border-amber-300 bg-amber-50 text-sm text-[#78350F]">
                    <strong>Tiket tidak ditemukan:</strong> Kode <span class="font-mono">#{{ request('ticket_id') }}</span> belum terdaftar.
                </div>
            @else
                <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                    <h3 class="font-display font-bold text-lg text-[#0F172A] pb-3 border-b border-slate-200">Aktivitas Publik Terbaru</h3>
                    @forelse($recentTickets ?? [] as $item)
                        <a href="{{ route('lacak_tiket', ['ticket_id' => $item->id]) }}#lacak" class="block py-3.5 border-b last:border-b-0 border-slate-200 hover:bg-slate-50 px-2 -mx-2 rounded-lg">
                            <div class="flex justify-between text-sm">
                                <span class="font-mono font-bold text-[#0F172A]">{{ $item->kode_tiket }} <span class="font-normal text-[#475569]">({{ $item->department?->code ?? 'SAPRAS' }})</span></span>
                                <span class="font-mono text-xs font-bold text-[#1D4ED8]">{{ ucfirst($item->status) }}</span>
                            </div>
                            <p class="text-sm text-[#475569] line-clamp-1 mt-0.5">{{ $item->masalah_baku ?: $item->masalah_asli }}</p>
                        </a>
                    @empty
                        <p class="text-sm text-[#475569] py-6 text-center">Belum ada laporan publik terbaru.</p>
                    @endforelse
                </div>
            @endif
        </div>
    </div>
</section>

{{-- 6. FLOATING WEB CHATBOT WIDGET --}}
<div class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3">
    <div id="web-chatbot-panel" data-lenis-prevent role="dialog" aria-labelledby="web-chatbot-title"
         class="hidden w-[calc(100vw-2.5rem)] sm:w-[390px] h-[520px] max-h-[78vh] rounded-2xl bg-white border border-slate-200 shadow-2xl flex flex-col overflow-hidden overscroll-contain">
        <div class="px-4 py-3 bg-[#0F172A] text-white flex items-center justify-between shrink-0">
            <div>
                <h2 id="web-chatbot-title" class="font-display font-bold text-sm">Asisten Aduanku.AI</h2>
                <p class="text-[11px] font-mono text-emerald-300">Gemini AI Smart Router</p>
            </div>
            <button type="button" id="web-chatbot-close" aria-label="Tutup chat bot" class="w-9 h-9 rounded-lg border border-white/20 text-slate-200 hover:text-white">
                <i class="fas fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div class="px-4 py-2 bg-[#F8FAFC] border-b border-slate-200 flex items-center gap-2 shrink-0">
            <label for="chat-sender-name" class="text-xs font-mono text-[#475569]">Nama:</label>
            <input type="text" id="chat-sender-name" placeholder="Warga Sekolah (opsional)" class="w-full bg-transparent text-xs text-[#0F172A] focus:outline-none">
        </div>

        <div id="web-chatbot-messages" data-lenis-prevent class="flex-1 min-h-0 overflow-y-auto overscroll-contain p-4 space-y-3 text-sm bg-white">
            <div class="rounded-2xl rounded-tl-sm bg-[#F8FAFC] border border-slate-200 p-3 text-xs sm:text-sm text-[#0F172A] space-y-2">
                <p>Halo! Sampaikan laporan fasilitas, barang hilang, atau konseling BK di sini.</p>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" class="chat-quick-chip px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-[11px] font-semibold text-[#92400E]" data-prompt="AC di Lab PPLG 1 bocor">AC Lab bocor</button>
                    <button type="button" class="chat-quick-chip px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 text-[11px] font-semibold text-[#9F1239]" data-prompt="Saya kehilangan botol minum di kantin">Barang hilang</button>
                    <button type="button" class="chat-quick-chip px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-200 text-[11px] font-semibold text-[#3730A3]" data-prompt="Bu saya mau lapor rahasia, ada bullying di kelas">Lapor rahasia BK</button>
                </div>
            </div>
        </div>

        <div id="chat-photo-preview" class="hidden px-4 py-2 bg-blue-50 border-t border-blue-200 flex items-center justify-between text-xs">
            <span id="chat-photo-name" class="truncate text-[#1E3A8A] font-mono"></span>
            <button type="button" id="chat-photo-clear" aria-label="Hapus foto"><i class="fas fa-xmark" aria-hidden="true"></i></button>
        </div>

        <form id="web-chatbot-form" data-endpoint="{{ route('web_chat', [], false) }}" data-csrf="{{ csrf_token() }}" class="p-3 bg-[#F8FAFC] border-t border-slate-200 flex items-center gap-2 shrink-0">
            <label for="chat-photo-input" class="w-11 h-11 rounded-xl bg-white border border-slate-300 inline-flex items-center justify-center text-[#475569] cursor-pointer" title="Lampirkan foto">
                <i class="fas fa-camera" aria-hidden="true"></i><span class="sr-only">Lampirkan foto</span>
            </label>
            <input type="file" id="chat-photo-input" accept="image/*" class="hidden">
            <input type="text" id="web-chatbot-input" placeholder="Tulis laporan atau sapa bot..." class="flex-1 min-h-[44px] px-3 rounded-xl bg-white border border-slate-300 text-sm text-[#0F172A]">
            <button type="submit" id="web-chatbot-send" aria-label="Kirim pesan" class="cta-primary w-11 h-11 rounded-xl inline-flex items-center justify-center">
                <i class="fas fa-paper-plane" aria-hidden="true"></i>
            </button>
        </form>
    </div>

    <button type="button" id="web-chatbot-launcher" aria-expanded="false" aria-controls="web-chatbot-panel" aria-label="Buka Chat Bot Aduanku.AI"
            class="relative w-14 h-14 rounded-2xl bg-[#1E3A8A] hover:bg-[#1D4ED8] text-white shadow-lg flex items-center justify-center">
        <i id="web-chatbot-launcher-icon" class="fas fa-robot text-xl" aria-hidden="true"></i>
        <span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-[#10B981] border-2 border-white" aria-hidden="true"></span>
    </button>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js" defer></script>
<script src="{{ asset('js/mascot.js') }}" defer></script>
<script src="{{ asset('js/chatbot.js') }}" defer></script>
@endpush
