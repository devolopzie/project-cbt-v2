@extends('layouts.frontend')

@section('title', 'Aduanku.AI - Portal Pelaporan Terpadu SMK Wikrama Bogor')

@section('content')

{{-- 1. HERO SECTION (go.arch Style) --}}
<section class="relative overflow-hidden bg-[#272727] min-h-[calc(100vh-4.5rem)] flex">
    <!-- Left Vertical Architectural Rail -->
    <aside class="hidden sm:flex w-20 md:w-28 lg:w-32 bg-[#202020] border-r border-white/10 flex-col justify-end py-8 px-4 md:px-6 shrink-0 z-20 select-none">
        <div class="flex flex-col items-center gap-6">
            <span class="font-arch text-[10px] tracking-[0.45em] uppercase text-slate-400 [writing-mode:vertical-rl] rotate-180">
                SMK WIKRAMA BOGOR
            </span>
            <span class="w-px h-14 bg-white/15" aria-hidden="true"></span>
            <div class="flex flex-col items-center gap-4 text-slate-400 text-sm">
                <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer" aria-label="Telegram Bot" class="hover:text-[#C5A47E] transition-colors">
                    <i class="fab fa-telegram"></i>
                </a>
                <button type="button" onclick="openWebChatbot()" aria-label="Buka Web Chatbot" class="hover:text-[#C5A47E] transition-colors">
                    <i class="fas fa-robot"></i>
                </button>
                <a href="{{ route('barang_hilang') }}" aria-label="Barang Hilang" class="hover:text-[#C5A47E] transition-colors">
                    <i class="fas fa-box-open"></i>
                </a>
                <a href="{{ route('login') }}" aria-label="Portal Admin" class="hover:text-[#C5A47E] transition-colors">
                    <i class="fas fa-shield-halved"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Architectural Hero Stage -->
    <div class="relative flex-1 flex items-center overflow-hidden">
        <img src="{{ asset('images/arch-hero.jpg') }}" alt="" aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none select-none">
        <div class="absolute inset-0 bg-gradient-to-r from-[#1E1E1E]/90 via-[#222222]/65 to-[#1E1E1E]/85 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute inset-0 arch-grid-lines pointer-events-none" aria-hidden="true"></div>

        <!-- Subtle Watermark -->
        <span class="hidden lg:block pointer-events-none select-none absolute -left-8 top-1/2 -translate-y-1/2 font-arch font-bold text-[120px] tracking-tight text-white/[0.04]" aria-hidden="true">
            aduanku.ai
        </span>

        <div class="relative z-10 w-full max-w-5xl mx-auto px-6 sm:px-10 lg:px-16 py-16">
            @if(session('success'))
                <div role="status" class="mb-6 max-w-xl px-4 py-3 rounded-xl bg-emerald-950/80 border border-emerald-500/40 text-emerald-200 text-sm font-medium">
                    <i class="fas fa-circle-check text-emerald-400 mr-2" aria-hidden="true"></i>{{ session('success') }}
                </div>
            @endif

            <!-- Right-balanced Editorial Hero Block -->
            <div class="max-w-2xl md:ml-auto md:text-right space-y-5 reveal-up">
                <h1 class="font-arch font-semibold text-4xl sm:text-5xl lg:text-[54px] uppercase tracking-[0.14em] text-white leading-[1.15]">
                    Pusat Pelaporan Sekolah Terpadu
                </h1>
                <p class="text-sm sm:text-base text-slate-200 leading-relaxed max-w-xl md:ml-auto">
                    Satu pintu layanan pengaduan SMK Wikrama Bogor untuk sarana prasarana, barang hilang Sarpras, keamanan sekolah, serta bimbingan konseling dengan perlindungan privasi penuh.
                </p>

                <div class="pt-3 flex flex-wrap items-center md:justify-end gap-3">
                    <button type="button" onclick="openWebChatbot()"
                            class="cta-primary px-7 py-3.5 min-h-[48px] rounded-full text-xs font-bold uppercase tracking-[0.2em] inline-flex items-center gap-2.5">
                        <span>Lapor Chatbot</span>
                        <i class="fas fa-arrow-right text-[11px]" aria-hidden="true"></i>
                    </button>
                    <a href="#lacak" data-lenis-scroll="#lacak"
                       class="px-7 py-3.5 min-h-[48px] rounded-full border border-white/30 hover:border-[#C5A47E] text-xs font-semibold uppercase tracking-[0.2em] text-white hover:text-[#C5A47E] inline-flex items-center transition-colors">
                        Lacak Tiket
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. ABOUT ADUANKU.AI --}}
<section id="about" class="relative overflow-hidden bg-[#272727] border-t border-white/10 min-h-[calc(100vh-4.5rem)] flex items-center py-20 scroll-mt-[72px]">
    <div class="absolute inset-0 arch-grid-lines pointer-events-none" aria-hidden="true"></div>
    <span class="hidden lg:block pointer-events-none select-none absolute left-4 top-24 font-sans font-extrabold text-[150px] leading-none text-white/[0.025]" aria-hidden="true">
        About
    </span>

    <div class="relative z-10 w-full max-w-6xl mx-auto px-6 sm:px-8 space-y-16 reveal-up">
        <div class="text-center">
            <h2 class="font-arch font-medium text-2xl sm:text-3xl uppercase tracking-[0.32em] text-white">
                About <span class="text-[#C5A47E]">Aduanku.AI</span>
            </h2>
        </div>

        <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-14 items-start">
            <!-- Col 1: Editorial Statement -->
            <div class="md:col-span-7 space-y-5">
                <h3 class="font-sans font-bold text-2xl sm:text-[26px] text-white leading-snug">
                    kami ubah aduan menjadi aksi nyata.
                </h3>
                <p class="text-sm text-slate-300 leading-relaxed">
                    <strong>Aduanku.AI</strong> menghubungkan Web Chatbot, Bot Telegram <span class="font-mono text-[#C5A47E]">@lapwik_bot</span>, dan WhatsApp ke dalam satu database relasional. Setiap pesan diklasifikasikan otomatis oleh AI ke divisi yang tepat, lengkap dengan pemantauan status dan sensor privasi otomatis untuk Kesiswaan &amp; BK.
                </p>
                <div class="pt-3 grid grid-cols-2 gap-4 border-t border-white/10 text-xs">
                    <div>
                        <span class="text-slate-400 uppercase tracking-widest block">Bot AI 24 Jam</span>
                        <span class="text-white font-semibold mt-1 block">Web &amp; Telegram</span>
                    </div>
                    <div>
                        <span class="text-slate-400 uppercase tracking-widest block">Tindak Lanjut</span>
                        <span class="text-[#C5A47E] font-semibold mt-1 block">{{ $tiketSelesai }} Tiket Tuntas / {{ $tiketProses }} Proses</span>
                    </div>
                </div>
            </div>

            <!-- Col 2: Cakupan Layanan / Divisi (Wireframe Icon Stack) -->
            <div class="md:col-span-5 space-y-6">
                <h3 class="font-sans font-bold text-xl text-white leading-snug">
                    cakupan<br>divisi:
                </h3>
                <ul class="space-y-5">
                    <li class="group">
                        <button type="button" onclick="openWebChatbot()" class="flex items-center gap-3.5 text-left">
                            <span class="w-10 h-10 rounded-lg border border-[#C5A47E]/40 text-[#C5A47E] flex items-center justify-center group-hover:bg-[#C5A47E] group-hover:text-[#181818] transition-colors">
                                <i class="fas fa-screwdriver-wrench" aria-hidden="true"></i>
                            </span>
                            <span class="font-arch text-xs uppercase tracking-[0.22em] text-slate-200 group-hover:text-[#C5A47E] transition-colors">
                                Sarana Prasarana
                            </span>
                        </button>
                    </li>
                    <li class="group">
                        <a href="{{ route('barang_hilang') }}" class="flex items-center gap-3.5">
                            <span class="w-10 h-10 rounded-lg border border-[#C5A47E]/40 text-[#C5A47E] flex items-center justify-center group-hover:bg-[#C5A47E] group-hover:text-[#181818] transition-colors">
                                <i class="fas fa-box-open" aria-hidden="true"></i>
                            </span>
                            <span class="font-arch text-xs uppercase tracking-[0.22em] text-slate-200 group-hover:text-[#C5A47E] transition-colors">
                                Barang Hilang
                            </span>
                        </a>
                    </li>
                    <li class="group">
                        <button type="button" onclick="openWebChatbot()" class="flex items-center gap-3.5 text-left">
                            <span class="w-10 h-10 rounded-lg border border-[#C5A47E]/40 text-[#C5A47E] flex items-center justify-center group-hover:bg-[#C5A47E] group-hover:text-[#181818] transition-colors">
                                <i class="fas fa-shield-halved" aria-hidden="true"></i>
                            </span>
                            <span class="font-arch text-xs uppercase tracking-[0.22em] text-slate-200 group-hover:text-[#C5A47E] transition-colors">
                                Keamanan &amp; Temuan
                            </span>
                        </button>
                    </li>
                    <li class="group">
                        <button type="button" onclick="openWebChatbot()" class="flex items-center gap-3.5 text-left">
                            <span class="w-10 h-10 rounded-lg border border-[#C5A47E]/40 text-[#C5A47E] flex items-center justify-center group-hover:bg-[#C5A47E] group-hover:text-[#181818] transition-colors">
                                <i class="fas fa-user-lock" aria-hidden="true"></i>
                            </span>
                            <span class="font-arch text-xs uppercase tracking-[0.22em] text-slate-200 group-hover:text-[#C5A47E] transition-colors">
                                Kesiswaan &amp; BK
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- 3. WORKFLOW PELAPORAN (Connected Horizontal Architectural Pipeline) --}}
@php
    $workflowSteps = [
        [
            'num' => '01',
            'icon' => 'fa-paper-plane',
            'title' => 'Kirim Laporan',
            'tag' => 'Chatbot & Telegram',
            'desc' => 'Pelapor mengirim kendala atau barang hilang lewat Web Chatbot atau @lapwik_bot beserta foto bukti.',
            'action' => 'chat',
        ],
        [
            'num' => '02',
            'icon' => 'fa-microchip',
            'title' => 'Klasifikasi AI',
            'tag' => 'Smart Router',
            'desc' => 'AI menentukan divisi tujuan (Sarpras, Barang Hilang, Keamanan, atau BK rahasia) dan prioritas.',
            'action' => 'none',
        ],
        [
            'num' => '03',
            'icon' => 'fa-screwdriver-wrench',
            'title' => 'Tindak Lanjut',
            'tag' => 'Penanganan Divisi',
            'desc' => 'Petugas menerima tiket di dashboard, memperbarui status progres, dan mengunggah foto bukti.',
            'action' => 'barang',
        ],
        [
            'num' => '04',
            'icon' => 'fa-circle-check',
            'title' => 'Pantau & Rating',
            'tag' => 'Transparansi Publik',
            'desc' => 'Lacak status real-time memakai kode tiket unik dan beri ulasan kepuasan setelah selesai.',
            'action' => 'lacak',
        ],
    ];
@endphp

<section id="alur" class="relative overflow-hidden bg-[#272727] border-t border-white/10 min-h-[calc(100vh-4.5rem)] flex items-center py-20 scroll-mt-[72px]">
    <div class="absolute inset-0 arch-grid-lines pointer-events-none" aria-hidden="true"></div>
    <span class="hidden lg:block pointer-events-none select-none absolute right-6 top-16 font-sans font-extrabold text-[130px] leading-none text-white/[0.025]" aria-hidden="true">
        Workflow
    </span>

    <div class="relative z-10 w-full max-w-6xl mx-auto px-6 sm:px-8 space-y-16 reveal-up">
        <div class="text-center space-y-3">
            <h2 class="font-arch font-medium text-2xl sm:text-3xl uppercase tracking-[0.32em] text-white">
                Workflow <span class="text-[#C5A47E]">Pelaporan</span>
            </h2>
            <p class="text-xs sm:text-sm text-slate-400 max-w-xl mx-auto">
                Alur otomatis dari pesan masuk hingga verifikasi petugas dan ulasan pelapor.
            </p>
        </div>

        <div class="relative grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Horizontal Connector Line (Desktop) -->
            <div class="hidden lg:block absolute top-11 left-[12%] right-[12%] h-px bg-gradient-to-r from-[#C5A47E]/20 via-[#C5A47E]/60 to-[#C5A47E]/20" aria-hidden="true"></div>

            @foreach($workflowSteps as $step)
            <div class="card-elevate relative rounded-2xl bg-[#202020] border border-white/10 hover:border-[#C5A47E]/60 p-6 flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="relative z-10 w-11 h-11 rounded-xl bg-[#272727] border border-[#C5A47E]/50 text-[#C5A47E] flex items-center justify-center text-base shadow-sm">
                            <i class="fas {{ $step['icon'] }}" aria-hidden="true"></i>
                        </span>
                        <span class="font-arch text-2xl font-bold text-[#C5A47E]/80">{{ $step['num'] }}</span>
                    </div>

                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-slate-400 block">{{ $step['tag'] }}</span>
                        <h3 class="font-arch font-medium text-xl uppercase tracking-[0.14em] text-white mt-1">
                            {{ $step['title'] }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300 mt-2.5 leading-relaxed">
                            {{ $step['desc'] }}
                        </p>
                    </div>
                </div>

                <div class="pt-3 border-t border-white/10">
                    @if($step['action'] === 'chat')
                        <button type="button" onclick="openWebChatbot()" class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#C5A47E] hover:underline">
                            Buka Chat Bot <i class="fas fa-arrow-right text-[9px]" aria-hidden="true"></i>
                        </button>
                    @elseif($step['action'] === 'barang')
                        <a href="{{ route('barang_hilang') }}" class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#C5A47E] hover:underline">
                            Lihat Barang Hilang <i class="fas fa-arrow-right text-[9px]" aria-hidden="true"></i>
                        </a>
                    @elseif($step['action'] === 'lacak')
                        <a href="#lacak" data-lenis-scroll="#lacak" class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#C5A47E] hover:underline">
                            Cek Tiket <i class="fas fa-arrow-right text-[9px]" aria-hidden="true"></i>
                        </a>
                    @else
                        <span class="font-mono text-[11px] text-slate-500">Proses Otomatis AI</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. LACAK TIKET (Clipped Stat Typography + Tracking Search) --}}
<section id="lacak" class="relative overflow-hidden bg-[#272727] border-t border-white/10 min-h-[calc(100vh-4.5rem)] flex items-center py-20 scroll-mt-[72px]">
    <div class="absolute inset-0 arch-grid-lines pointer-events-none" aria-hidden="true"></div>
    <span class="hidden lg:block pointer-events-none select-none absolute left-4 bottom-8 font-sans font-extrabold text-[150px] leading-none text-white/[0.025]" aria-hidden="true">
        lacak
    </span>

    <div class="relative z-10 w-full max-w-6xl mx-auto px-6 sm:px-8 space-y-14 reveal-up">
        <!-- Signature Cutout Number Metric + Section Title -->
        <div class="flex flex-col md:flex-row items-center justify-center gap-8 md:gap-14 pb-8 border-b border-white/10">
            <div class="flex items-center gap-4">
                <span class="font-arch font-bold text-[100px] sm:text-[130px] leading-none arch-text-clip select-none"
                      style="background-image: url('{{ asset('images/arch-hero.jpg') }}');">
                    {{ str_pad((string) ($totalTiket ?? 0), 2, '0', STR_PAD_LEFT) }}
                </span>
                <div class="space-y-1">
                    <p class="font-arch text-sm sm:text-base uppercase tracking-[0.22em] text-[#C5A47E]">
                        Laporan Publik Tercatat
                    </p>
                    <p class="font-arch text-sm sm:text-base uppercase tracking-[0.22em] text-white">
                        Dalam Sistem Sekolah
                    </p>
                    <p class="text-xs font-mono text-slate-400">
                        {{ $tiketSelesai ?? 0 }} selesai &middot; {{ $tiketProses ?? 0 }} proses
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center">
            <h2 class="font-arch font-medium text-2xl sm:text-3xl uppercase tracking-[0.32em] text-white">
                Lacak <span class="text-[#C5A47E]">Tiket</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Left: Search Input -->
            <div class="lg:col-span-5 space-y-5">
                <form action="{{ route('lacak_tiket') }}" method="GET" class="space-y-3">
                    <label for="ticket_id" class="block text-xs font-mono uppercase tracking-widest text-[#C5A47E]">
                        Nomor atau Kode Tiket
                    </label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input type="text" id="ticket_id" name="ticket_id" value="{{ request('ticket_id') ?? (isset($ticket) && $ticket ? $ticket->id : '') }}"
                               placeholder="Contoh: TK-00001 atau 1" required
                               class="flex-1 min-h-[48px] px-4 rounded-xl bg-[#202020] border border-white/15 font-mono text-sm text-white placeholder-slate-500 focus:border-[#C5A47E] focus:outline-none">
                        <button type="submit" class="cta-primary px-6 min-h-[48px] rounded-xl text-xs font-bold uppercase tracking-widest shrink-0">
                            Cek Tiket
                        </button>
                    </div>
                </form>

                <div class="p-4 rounded-xl bg-[#202020] border border-white/10 text-xs text-slate-300 space-y-2">
                    <p><strong class="text-[#C5A47E]">Mode Anonim Aktif:</strong> Tiket BK &amp; Kesiswaan otomatis disensor saat dilacak publik.</p>
                    <p>Mencari barang hilang? <a href="{{ route('barang_hilang') }}" class="text-[#C5A47E] font-semibold hover:underline">Buka Halaman Barang Hilang &rsaquo;</a></p>
                </div>
            </div>

            <!-- Right: Ticket Result or Public Activity -->
            <div class="lg:col-span-7">
                @if(session('feedback_success'))
                    <div role="status" class="mb-4 px-4 py-3 rounded-xl bg-emerald-950/80 border border-emerald-500/40 text-emerald-200 text-sm font-medium">
                        {{ session('feedback_success') }}
                    </div>
                @endif

                @if(isset($ticket) && $ticket)
                    @php
                        $isConfidential = (bool) $ticket->is_confidential;
                        $deptName = $ticket->department?->name ?? 'Helpdesk';
                        $petugasNama = $ticket->petugas ?: ($ticket->assignee?->name ?? 'Tim ' . $deptName);
                    @endphp
                    <div class="rounded-2xl bg-[#202020] border border-white/15 p-6 space-y-5 shadow-2xl">
                        <div class="flex items-center justify-between pb-4 border-b border-white/10">
                            <div>
                                <span class="font-mono text-xs font-bold text-[#C5A47E]">{{ $ticket->department?->code ?? 'SARPRAS' }}</span>
                                @if($isConfidential)
                                    <span class="ml-2 px-2 py-0.5 rounded font-mono text-[11px] font-bold bg-rose-950 text-rose-200 border border-rose-500/40">RAHASIA</span>
                                @endif
                                <h3 class="font-mono text-2xl font-bold text-white">{{ $ticket->kode_tiket }}</h3>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#C5A47E]/15 text-[#C5A47E] border border-[#C5A47E]/40">{{ ucfirst($ticket->status) }}</span>
                        </div>

                        <dl class="grid grid-cols-2 gap-4 text-sm border-b border-white/10 pb-4">
                            <div>
                                <dt class="text-xs font-mono text-slate-400">Lokasi</dt>
                                <dd class="font-semibold text-white">{{ $isConfidential ? 'Area Terlindungi (Privasi BK)' : ($ticket->lokasi ?? $ticket->ruangan ?? 'Umum') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-mono text-slate-400">Kategori</dt>
                                <dd class="font-semibold text-white">{{ $isConfidential ? 'Laporan Rahasia' : ($ticket->kategori ?: 'Umum') }}</dd>
                            </div>
                        </dl>

                        @if($isConfidential)
                            <div class="p-4 rounded-xl bg-rose-950/60 border border-rose-500/30 text-sm text-rose-100">
                                <strong>Konten Dilindungi Privasi:</strong> Rincian laporan rahasia disembunyikan dari publik dan hanya dapat diakses oleh petugas BK / Kesiswaan berwenang.
                            </div>
                        @else
                            <p class="text-sm text-slate-200">{{ $ticket->masalah_baku ?: $ticket->masalah_asli }}</p>
                            @if($ticket->attachments && $ticket->attachments->count() > 0)
                                <div class="pt-3 border-t border-white/10 space-y-2">
                                    <span class="text-xs font-mono text-slate-400 block">Dokumentasi Lampiran</span>
                                    @foreach($ticket->attachments as $att)
                                        <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" rel="noopener noreferrer" class="block text-sm text-[#C5A47E] hover:underline">
                                            {{ strtoupper($att->stage) }}: {{ $att->caption ?: basename($att->file_path) }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        @if($ticket->status === 'selesai')
                            <div class="pt-4 border-t border-white/10">
                                @if($ticket->feedback)
                                    <p class="text-sm font-bold text-[#C5A47E]">Ulasan Kepuasan Pelapor (Rating {{ $ticket->feedback->rating }}/5)</p>
                                    @if($ticket->feedback->comment)<p class="text-sm text-slate-300 italic">"{{ $ticket->feedback->comment }}"</p>@endif
                                @else
                                    <form action="{{ route('lacak_tiket.feedback', $ticket->id) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                                        @csrf
                                        <select name="rating" required aria-label="Pilih rating" class="min-h-[44px] px-3 rounded-xl bg-[#272727] border border-white/20 text-sm text-white">
                                            <option value="5">5 / 5</option><option value="4">4 / 5</option><option value="3">3 / 5</option><option value="2">2 / 5</option><option value="1">1 / 5</option>
                                        </select>
                                        <input type="text" name="comment" placeholder="Tulis ulasan kepuasan..." class="flex-1 min-h-[44px] px-3 rounded-xl bg-[#272727] border border-white/20 text-sm text-white placeholder-slate-400">
                                        <button type="submit" class="cta-primary px-4 min-h-[44px] rounded-xl text-xs font-bold uppercase tracking-widest">Kirim Rating</button>
                                    </form>
                                @endif
                            </div>
                        @endif

                        <div class="pt-3 border-t border-white/10 flex justify-between text-xs text-slate-400">
                            <span class="font-mono">{{ $ticket->created_at->format('d M Y, H:i') }} WIB</span>
                            <span>Petugas: <strong class="text-white">{{ $petugasNama }}</strong></span>
                        </div>
                    </div>
                @elseif(isset($searched) && $searched)
                    <div role="alert" class="p-6 rounded-2xl border border-[#C5A47E]/40 bg-[#202020] text-sm text-[#C5A47E]">
                        <strong>Tiket tidak ditemukan:</strong> Kode <span class="font-mono text-white">#{{ request('ticket_id') }}</span> belum terdaftar.
                    </div>
                @else
                    <div class="rounded-2xl bg-[#202020] border border-white/10 p-6 shadow-xl">
                        <h3 class="font-arch font-medium text-lg uppercase tracking-widest text-white pb-3 border-b border-white/10">
                            Aktivitas Publik Terbaru
                        </h3>
                        @forelse($recentTickets ?? [] as $item)
                            <a href="{{ route('lacak_tiket', ['ticket_id' => $item->id]) }}#lacak" class="block py-3.5 border-b last:border-b-0 border-white/10 hover:bg-white/[0.03] px-2 -mx-2 rounded-lg transition-colors">
                                <div class="flex justify-between text-sm">
                                    <span class="font-mono font-bold text-white">{{ $item->kode_tiket }} <span class="font-normal text-slate-400">({{ $item->department?->code ?? 'SARPRAS' }})</span></span>
                                    <span class="font-mono text-xs font-bold text-[#C5A47E]">{{ ucfirst($item->status) }}</span>
                                </div>
                                <p class="text-sm text-slate-300 line-clamp-1 mt-0.5">{{ $item->masalah_baku ?: $item->masalah_asli }}</p>
                            </a>
                        @empty
                            <p class="text-sm text-slate-400 py-6 text-center">Belum ada laporan publik terbaru.</p>
                        @endforelse
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- 5. FLOATING WEB CHATBOT WIDGET --}}
<div class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3">
    <div id="web-chatbot-panel" data-lenis-prevent role="dialog" aria-labelledby="web-chatbot-title"
         class="hidden w-[calc(100vw-2.5rem)] sm:w-[390px] h-[520px] max-h-[78vh] rounded-2xl bg-white border border-slate-200 shadow-2xl flex flex-col overflow-hidden overscroll-contain text-[#0F172A]">
        <div class="px-4 py-3 bg-[#202020] text-white flex items-center justify-between shrink-0 border-b border-white/10">
            <h2 id="web-chatbot-title" class="font-display font-bold text-sm">Asisten Aduanku.AI</h2>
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
            class="relative w-14 h-14 rounded-2xl bg-[#C5A47E] hover:bg-[#D4B692] text-[#181818] shadow-xl flex items-center justify-center border border-white/20">
        <i id="web-chatbot-launcher-icon" class="fas fa-robot text-xl" aria-hidden="true"></i>
        <span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-emerald-500 border-2 border-[#202020]" aria-hidden="true"></span>
    </button>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/chatbot.js') }}" defer></script>
@endpush
