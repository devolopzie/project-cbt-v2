@extends('layouts.frontend')

@section('title', 'Helpdesk.AI - Sistem Pelaporan Sekolah Universal')

@section('content')

<!-- =========================================================
     1. FULL CINEMATIC CENTERED HERO (min-h-[100dvh])
     ========================================================= -->
<section class="relative min-h-[100dvh] flex flex-col justify-between pt-28 sm:pt-32 pb-10 overflow-hidden">
    <!-- Dramatic Centered Stage Radial Lighting -->
    <div class="absolute top-[52%] left-1/2 -translate-x-1/2 -translate-y-1/2 w-[780px] h-[780px] sm:w-[980px] sm:h-[980px] rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(139,92,246,0.28) 0%, rgba(109,40,217,0.12) 38%, rgba(9,9,11,0) 70%); filter: blur(48px);"
         aria-hidden="true"></div>
    <div class="absolute top-[12%] left-1/2 -translate-x-1/2 w-[520px] h-[280px] rounded-full pointer-events-none"
         style="background: radial-gradient(ellipse, rgba(167,139,250,0.14) 0%, rgba(9,9,11,0) 72%); filter: blur(60px);"
         aria-hidden="true"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex flex-col items-center text-center">
        @if(session('success'))
            <div role="status" class="mb-6 max-w-xl px-4 py-3 rounded-xl bg-[#10B981]/15 border border-[#10B981]/35 text-[#FAFAFA] text-xs sm:text-sm font-medium flex items-center gap-2.5">
                <i class="fas fa-circle-check text-[#10B981]" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Hero Headline (Max 2 Short Lines, Monumental Display Scale) -->
        <div class="hero-stagger flex flex-col items-center">
            <h1 class="font-display font-extrabold text-5xl sm:text-7xl lg:text-[88px] text-[#FAFAFA] leading-[0.96] tracking-[-0.04em]">
                Satu Pintu.<br>
                <span class="bg-gradient-to-b from-[#FAFAFA] via-[#DDD6FE] to-[#A78BFA] bg-clip-text text-transparent">
                    Tuntas Otomatis.
                </span>
            </h1>

            <p class="mt-6 text-base sm:text-lg text-[#B4B4BD] max-w-2xl leading-relaxed">
                Laporkan kerusakan fasilitas, keamanan, hingga konseling sensitif lewat satu bot dengan privasi penuh.
            </p>

            <!-- Primary & Secondary CTAs -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a id="cta-report-btn" href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer"
                   class="cta-primary px-8 py-3.5 min-h-[48px] rounded-xl text-sm sm:text-base font-bold inline-flex items-center gap-2.5">
                    <i class="fab fa-telegram text-lg text-[#7C3AED]" aria-hidden="true"></i>
                    <span>Buat Laporan</span>
                </a>
                <a href="#lacak" data-lenis-scroll="#lacak"
                   class="px-7 py-3.5 min-h-[48px] rounded-xl border border-white/15 hover:border-white/35 hover:bg-white/[0.04] text-sm sm:text-base font-semibold text-[#FAFAFA] inline-flex items-center gap-2 transition-colors">
                    <span>Lacak Status</span>
                </a>
            </div>
        </div>

        <!-- Dominant Centered 3D Three.js Mascot Stage -->
        <div class="relative w-full max-w-[540px] sm:max-w-[640px] h-[360px] sm:h-[450px] lg:h-[490px] mt-4 sm:mt-6 flex items-center justify-center select-none hero-mascot-wrap">
            <!-- Concentrated Purple Core Halo Directly Behind Mascot -->
            <div class="absolute inset-x-12 top-1/2 -translate-y-1/2 h-72 sm:h-80 rounded-full pointer-events-none"
                 style="background: radial-gradient(circle, rgba(139,92,246,0.42) 0%, rgba(139,92,246,0.14) 48%, rgba(9,9,11,0) 74%); filter: blur(42px);"
                 aria-hidden="true"></div>

            <!-- Subtle Speech Prompt (Positioned Clear of Robot Head/Eyes, Opens Web Chatbot) -->
            <button type="button" id="mascot-bubble" onclick="openWebChatbot()"
               aria-label="Buka percakapan Chat Bot Helpdesk AI"
               class="absolute top-3 sm:top-8 right-0 sm:-right-4 md:-right-14 lg:-right-20 z-20 max-w-[230px] sm:max-w-none px-4 py-2 min-h-[40px] rounded-2xl rounded-bl-sm bg-[#12121A]/95 border border-[#8B5CF6]/45 text-xs sm:text-sm font-medium text-[#FAFAFA] flex items-center gap-2.5 hover:border-[#A78BFA] transition-colors shadow-[0_12px_30px_rgba(0,0,0,0.5)]">
                <span class="w-2 h-2 rounded-full bg-[#A78BFA]" aria-hidden="true"></span>
                <span id="mascot-bubble-text">Ada kendala di sekolah? Cerita ke aku.</span>
            </button>

            <!-- Three.js Interactive Canvas -->
            <canvas id="mascot-canvas" class="w-full h-full cursor-grab active:cursor-grabbing relative z-10" aria-label="Maskot 3D interaktif Helpdesk AI, klik untuk menyapa"></canvas>

            <!-- Accessible Motion Pause Control (R-39) & Stage Hint -->
            <div class="absolute bottom-2 inset-x-0 z-20 flex items-center justify-center gap-3">
                <span class="text-xs font-mono text-[#A1A1AA]">Gerakkan kursor / Klik maskot</span>
                <button type="button" id="mascot-motion-toggle" aria-pressed="false" aria-label="Jeda animasi maskot 3D"
                        class="px-3 py-1.5 min-h-[36px] rounded-lg border border-white/10 bg-[#09090B]/80 hover:border-white/25 text-[11px] font-mono text-[#D4D4D8] inline-flex items-center gap-1.5 transition-colors">
                    <i class="fas fa-pause text-[10px]" aria-hidden="true"></i>
                    <span id="mascot-motion-label">Jeda</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     2. EDITORIAL LIVE METRICS STRIP (Moved Out of Hero)
     ========================================================= -->
<section aria-label="Ringkasan statistik laporan publik" class="relative border-y border-white/10 bg-[#09090B]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/10">
            <div class="py-8 sm:py-10 lg:pr-8">
                <span class="font-mono font-bold text-3xl sm:text-4xl text-[#FAFAFA] block">{{ $totalTiket }}</span>
                <span class="text-xs sm:text-sm text-[#A1A1AA] mt-1 block">Laporan Publik Tercatat</span>
            </div>
            <div class="py-8 sm:py-10 pl-6 lg:px-8">
                <span class="font-mono font-bold text-3xl sm:text-4xl text-[#10B981] block">{{ $tiketSelesai }}</span>
                <span class="text-xs sm:text-sm text-[#A1A1AA] mt-1 block">Tuntas Ditangani</span>
            </div>
            <div class="py-8 sm:py-10 lg:px-8">
                <span class="font-mono font-bold text-3xl sm:text-4xl text-[#A78BFA] block">{{ $tiketProses }}</span>
                <span class="text-xs sm:text-sm text-[#A1A1AA] mt-1 block">Sedang Diproses</span>
            </div>
            <div class="py-8 sm:py-10 pl-6 lg:pl-8">
                <span class="font-mono font-bold text-3xl sm:text-4xl text-[#FAFAFA] block">04</span>
                <span class="text-xs sm:text-sm text-[#A1A1AA] mt-1 block">Divisi Sekolah Terhubung</span>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     3. SECTION 4 DIVISI LAPORAN (Tall Characterful 3D Flip Cards)
     ========================================================= -->
<section id="divisi" class="py-28 sm:py-36 relative overflow-hidden scroll-mt-20">
    <!-- Soft Ambient Multi-Hue Backdrop Behind Division Stage -->
    <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-[560px] h-[560px] rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(139,92,246,0.12) 0%, rgba(9,9,11,0) 70%); filter: blur(80px);"
         aria-hidden="true"></div>
    <div class="absolute bottom-0 right-[12%] w-[480px] h-[480px] rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(245,158,11,0.08) 0%, rgba(9,9,11,0) 70%); filter: blur(90px);"
         aria-hidden="true"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14 gsap-reveal-divisi-head">
            <div class="max-w-xl">
                <p class="font-mono text-xs text-[#A78BFA] mb-3">01 / Empat Pilar Layanan</p>
                <h2 class="font-display font-extrabold text-4xl sm:text-5xl text-[#FAFAFA] leading-[1.06]">
                    Setiap laporan langsung menuju tim yang tepat.
                </h2>
            </div>
            <p class="text-sm text-[#A1A1AA] max-w-sm">
                Klik atau tekan Enter pada tiap kartu untuk membalik dan melihat cakupan laporan yang ditangani.
            </p>
        </div>

        @php
            $divisions = [
                [
                    'index' => '01',
                    'name' => 'Sapras',
                    'full' => 'Sarana & Prasarana',
                    'icon' => 'fa-screwdriver-wrench',
                    'hex' => '#F59E0B',
                    'textAccent' => '#FBBF24',
                    'mesh' => 'radial-gradient(circle at 85% 15%, rgba(245,158,11,0.28) 0%, rgba(180,83,9,0.10) 42%, rgba(15,15,20,0.96) 82%)',
                    'borderRest' => 'rgba(245, 158, 11, 0.22)',
                    'borderHover' => 'rgba(245, 158, 11, 0.65)',
                    'hoverGlow' => '0 24px 60px -12px rgba(245, 158, 11, 0.34)',
                    'tagline' => 'Perbaikan fasilitas kelas, lab komputer, kelistrikan, dan aset sekolah.',
                    'examples' => [
                        'AC ruang kelas atau lab bocor',
                        'Proyektor dan kabel HDMI mati',
                        'WiFi atau PC lab bermasalah',
                        'Meja, kursi, atau pintu rusak',
                    ],
                    'pattern' => 'sapras',
                    'botLink' => 'https://t.me/lapwik_bot',
                ],
                [
                    'index' => '02',
                    'name' => 'BK',
                    'full' => 'Bimbingan Konseling',
                    'icon' => 'fa-comments',
                    'hex' => '#8B5CF6',
                    'textAccent' => '#C4B5FD',
                    'mesh' => 'radial-gradient(circle at 20% 20%, rgba(139,92,246,0.34) 0%, rgba(91,33,182,0.14) 44%, rgba(15,15,20,0.96) 84%)',
                    'borderRest' => 'rgba(139, 92, 246, 0.26)',
                    'borderHover' => 'rgba(167, 139, 250, 0.72)',
                    'hoverGlow' => '0 24px 60px -12px rgba(139, 92, 246, 0.42)',
                    'tagline' => 'Ruang cerita aman, pendampingan mental, dan konseling privat siswa.',
                    'examples' => [
                        'Jadwal konseling tatap muka',
                        'Tekanan akademik dan motivasi',
                        'Mediasi masalah pertemanan',
                        'Curhat aman dengan mode anonim',
                    ],
                    'pattern' => 'bk',
                    'botLink' => 'https://t.me/lapwik_bot',
                ],
                [
                    'index' => '03',
                    'name' => 'Kesiswaan',
                    'full' => 'Kesiswaan & Disiplin',
                    'icon' => 'fa-user-shield',
                    'hex' => '#10B981',
                    'textAccent' => '#34D399',
                    'mesh' => 'radial-gradient(circle at 80% 80%, rgba(16,185,129,0.28) 0%, rgba(6,95,70,0.12) 45%, rgba(15,15,20,0.96) 84%)',
                    'borderRest' => 'rgba(16, 185, 129, 0.22)',
                    'borderHover' => 'rgba(52, 211, 153, 0.65)',
                    'hoverGlow' => '0 24px 60px -12px rgba(16, 185, 129, 0.34)',
                    'tagline' => 'Penanganan perundungan, perlindungan siswa, dan etika lingkungan.',
                    'examples' => [
                        'Laporan bullying atau intimidasi',
                        'Pemalakan di lingkungan sekolah',
                        'Pelanggaran tata tertib sekolah',
                        'Aspirasi kegiatan ekstrakurikuler',
                    ],
                    'pattern' => 'kesiswaan',
                    'botLink' => 'https://t.me/lapwik_bot',
                ],
                [
                    'index' => '04',
                    'name' => 'Keamanan',
                    'full' => 'Keamanan & Lost-Found',
                    'icon' => 'fa-shield-halved',
                    'hex' => '#F43F5E',
                    'textAccent' => '#FDA4AF',
                    'mesh' => 'radial-gradient(circle at 50% 10%, rgba(244,63,94,0.28) 0%, rgba(159,18,57,0.12) 44%, rgba(15,15,20,0.96) 84%)',
                    'borderRest' => 'rgba(244, 63, 94, 0.22)',
                    'borderHover' => 'rgba(251, 113, 133, 0.68)',
                    'hoverGlow' => '0 24px 60px -12px rgba(244, 63, 94, 0.36)',
                    'tagline' => 'Pusat laporan barang hilang, barang temuan, dan pengamanan area.',
                    'examples' => [
                        'Kehilangan tumbler, dompet, atau HP',
                        'Penemuan kunci atau flashdisk',
                        'Area parkir atau gerbang rawan',
                        'Klaim barang di Pos Satpam',
                    ],
                    'pattern' => 'keamanan',
                    'botLink' => 'https://t.me/lapwik_bot',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
            @foreach($divisions as $div)
            <div class="divisi-card-wrap perspective-1000 min-h-[430px] sm:aspect-[3/4] gsap-flip-card select-none rounded-3xl"
                 role="button"
                 tabindex="0"
                 aria-pressed="false"
                 aria-label="Kartu divisi {{ $div['name'] }} ({{ $div['full'] }}), tekan untuk membalik dan melihat contoh laporan"
                 style="--divisi-hover-glow: {{ $div['hoverGlow'] }}; --divisi-border-hover: {{ $div['borderHover'] }};"
                 onclick="toggleFlipCard(this)"
                 onkeydown="handleFlipCardKeydown(event, this)">
                <div class="flip-card-inner relative w-full h-full preserve-3d transition-transform duration-700 ease-out">

                    <!-- FRONT FACE -->
                    <div class="divisi-face-front absolute inset-0 backface-hidden rounded-3xl p-7 flex flex-col justify-between overflow-hidden transition-[box-shadow,border-color] duration-300"
                         style="background: {{ $div['mesh'] }}; border: 1px solid {{ $div['borderRest'] }};">

                        <!-- Distinct Per-Division Transparent SVG Geometric Motif -->
                        <div class="absolute inset-0 pointer-events-none opacity-35" aria-hidden="true">
                            @if($div['pattern'] === 'sapras')
                                <svg class="w-full h-full" viewBox="0 0 300 400" fill="none" preserveAspectRatio="xMidYMid slice">
                                    <path d="M-20 90 L320 -10 M-20 170 L320 70 M-20 250 L320 150 M-20 330 L320 230" stroke="#F59E0B" stroke-opacity="0.22" stroke-width="1"/>
                                    <rect x="175" y="28" width="96" height="96" rx="14" stroke="#F59E0B" stroke-opacity="0.25" stroke-width="1.2" transform="rotate(14 175 28)"/>
                                    <rect x="195" y="48" width="56" height="56" rx="8" stroke="#F59E0B" stroke-opacity="0.18" stroke-width="1" transform="rotate(14 195 48)"/>
                                </svg>
                            @elseif($div['pattern'] === 'bk')
                                <svg class="w-full h-full" viewBox="0 0 300 400" fill="none" preserveAspectRatio="xMidYMid slice">
                                    <circle cx="70" cy="85" r="55" stroke="#A78BFA" stroke-opacity="0.26" stroke-width="1.2"/>
                                    <circle cx="70" cy="85" r="98" stroke="#A78BFA" stroke-opacity="0.18" stroke-width="1"/>
                                    <circle cx="70" cy="85" r="145" stroke="#8B5CF6" stroke-opacity="0.14" stroke-width="1"/>
                                    <circle cx="70" cy="85" r="196" stroke="#8B5CF6" stroke-opacity="0.09" stroke-width="1"/>
                                </svg>
                            @elseif($div['pattern'] === 'kesiswaan')
                                <svg class="w-full h-full" viewBox="0 0 300 400" fill="none" preserveAspectRatio="xMidYMid slice">
                                    <polygon points="220,30 278,64 278,132 220,166 162,132 162,64" stroke="#10B981" stroke-opacity="0.24" stroke-width="1.2"/>
                                    <polygon points="150,150 208,184 208,252 150,286 92,252 92,184" stroke="#10B981" stroke-opacity="0.15" stroke-width="1"/>
                                    <polygon points="240,210 298,244 298,312 240,346 182,312 182,244" stroke="#34D399" stroke-opacity="0.18" stroke-width="1"/>
                                </svg>
                            @else
                                <svg class="w-full h-full" viewBox="0 0 300 400" fill="none" preserveAspectRatio="xMidYMid slice">
                                    <circle cx="240" cy="60" r="90" stroke="#F43F5E" stroke-opacity="0.24" stroke-width="1.2" stroke-dasharray="6 6"/>
                                    <circle cx="240" cy="60" r="148" stroke="#F43F5E" stroke-opacity="0.14" stroke-width="1"/>
                                    <line x1="240" y1="0" x2="240" y2="210" stroke="#F43F5E" stroke-opacity="0.18" stroke-width="1"/>
                                    <line x1="90" y1="60" x2="300" y2="60" stroke="#F43F5E" stroke-opacity="0.18" stroke-width="1"/>
                                </svg>
                            @endif
                        </div>

                        <!-- Giant Transparent Background Index Numeral -->
                        <span class="absolute -bottom-6 -right-3 font-display font-extrabold text-[140px] leading-none tracking-tighter pointer-events-none select-none"
                              style="color: {{ $div['hex'] }}; opacity: 0.08;"
                              aria-hidden="true">{{ $div['index'] }}</span>

                        <!-- Top Bar: Division Icon + Index -->
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg bg-[#09090B]/65"
                                  style="color: {{ $div['textAccent'] }}; border: 1px solid {{ $div['borderRest'] }};"
                                  aria-hidden="true">
                                <i class="fas {{ $div['icon'] }}"></i>
                            </span>
                            <span class="font-mono text-xs font-semibold" style="color: {{ $div['textAccent'] }};">{{ $div['index'] }}</span>
                        </div>

                        <!-- Center/Bottom Division Copy -->
                        <div class="relative z-10 mt-auto pt-12">
                            <p class="font-mono text-xs font-medium mb-1.5" style="color: {{ $div['textAccent'] }};">{{ $div['full'] }}</p>
                            <h3 class="font-display font-extrabold text-3xl text-[#FAFAFA] tracking-tight">{{ $div['name'] }}</h3>
                            <p class="text-sm text-[#D4D4D8] mt-3 leading-relaxed">
                                {{ $div['tagline'] }}
                            </p>

                            <div class="mt-7 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-[#D4D4D8]">
                                <span>Lihat contoh kasus</span>
                                <span class="w-8 h-8 rounded-full border border-white/15 bg-[#09090B]/50 flex items-center justify-center text-[#FAFAFA]" aria-hidden="true">
                                    <i class="fas fa-rotate text-[11px]"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- BACK FACE -->
                    <div class="absolute inset-0 backface-hidden rotate-y-180 rounded-3xl p-7 flex flex-col justify-between bg-[#111116] overflow-hidden"
                         style="border: 1px solid {{ $div['borderHover'] }}; box-shadow: {{ $div['hoverGlow'] }};">
                        <!-- Top Color Edge Accent -->
                        <div class="absolute top-0 inset-x-0 h-1" style="background: {{ $div['hex'] }};" aria-hidden="true"></div>

                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="font-display font-bold text-base" style="color: {{ $div['textAccent'] }};">
                                    <i class="fas {{ $div['icon'] }} mr-2" aria-hidden="true"></i>{{ $div['name'] }}
                                </span>
                                <span class="text-[11px] font-mono text-[#A1A1AA]">Balik kartu</span>
                            </div>

                            <p class="text-xs font-mono text-[#A1A1AA] mb-4">Cakupan laporan:</p>
                            <ul class="space-y-3 text-sm text-[#E4E4E7]">
                                @foreach($div['examples'] as $ex)
                                <li class="flex items-start gap-2.5">
                                    <i class="fas fa-check text-xs mt-1 shrink-0" style="color: {{ $div['textAccent'] }};" aria-hidden="true"></i>
                                    <span>{{ $ex }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        <a href="{{ $div['botLink'] }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()"
                           class="w-full py-3 px-4 min-h-[44px] rounded-xl text-sm font-bold text-[#09090B] bg-white hover:bg-[#F4F4F5] text-center inline-flex items-center justify-center gap-2 transition-colors">
                            <span>Lapor ke {{ $div['name'] }}</span>
                        </a>
                    </div>

                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- =========================================================
     4. SECTION ALUR & PRIVASI (Editorial Hairlines, No Nested Cards)
     ========================================================= -->
<section id="alur" class="py-28 sm:py-36 border-t border-white/10 relative overflow-hidden scroll-mt-20">
    <!-- Subtle Atmospheric Radial Light -->
    <div class="absolute top-1/3 right-[-10%] w-[620px] h-[620px] rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(16,185,129,0.08) 0%, rgba(139,92,246,0.08) 45%, rgba(9,9,11,0) 72%); filter: blur(90px);"
         aria-hidden="true"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <!-- Left Column: Editorial Headline & Privacy Guarantee -->
            <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-6 gsap-reveal-left">
                <p class="font-mono text-xs text-[#A78BFA]">02 / Alur &amp; Privasi</p>
                <h2 class="font-display font-extrabold text-4xl sm:text-5xl text-[#FAFAFA] leading-[1.06]">
                    Lapor tanpa form panjang. Privasi otomatis terlindungi.
                </h2>
                <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                    Cukup kirim cerita atau foto lewat bot. Sistem memisahkan laporan fasilitas umum dan laporan sensitif secara otomatis agar identitas pelapor tetap aman.
                </p>

                <!-- Hairline Privacy Comparison (No Box-in-Box) -->
                <div class="pt-6 border-t border-white/10 space-y-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-display font-bold text-base text-[#FAFAFA]">Laporan Publik (Sapras / Keamanan)</h3>
                            <p class="text-xs sm:text-sm text-[#A1A1AA] mt-1">Status dan lokasi tampil transparan di pelacakan agar warga sekolah tahu progres perbaikan.</p>
                        </div>
                        <span class="font-mono text-xs text-[#10B981] shrink-0 pt-0.5">Terbuka</span>
                    </div>
                    <div class="border-t border-white/[0.08] pt-5 flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-display font-bold text-base text-[#FAFAFA]">Laporan Sensitif (BK / Kesiswaan)</h3>
                            <p class="text-xs sm:text-sm text-[#A1A1AA] mt-1">Otomatis ditandai rahasia. Rincian masalah dan lokasi disensor penuh dari halaman publik.</p>
                        </div>
                        <span class="font-mono text-xs text-[#FDA4AF] shrink-0 pt-0.5">Tersensor</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Spacious Hairline Editorial Steps -->
            <div class="lg:col-span-7 divide-y divide-white/10 border-y border-white/10 gsap-reveal-right">
                <div class="py-8 sm:py-10 grid grid-cols-1 sm:grid-cols-12 gap-4 items-baseline">
                    <span class="sm:col-span-2 font-mono text-sm font-semibold text-[#A78BFA]">01</span>
                    <div class="sm:col-span-10 space-y-2">
                        <h3 class="font-display font-bold text-2xl sm:text-3xl text-[#FAFAFA]">Kirim Pesan atau Foto</h3>
                        <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                            Sampaikan keluhan dengan bahasa sehari-hari ke <span class="font-mono text-[#FAFAFA]">@lapwik_bot</span>. Tidak perlu memilih kategori manual atau mengisi formulir berulang.
                        </p>
                    </div>
                </div>

                <div class="py-8 sm:py-10 grid grid-cols-1 sm:grid-cols-12 gap-4 items-baseline">
                    <span class="sm:col-span-2 font-mono text-sm font-semibold text-[#A78BFA]">02</span>
                    <div class="sm:col-span-10 space-y-2">
                        <h3 class="font-display font-bold text-2xl sm:text-3xl text-[#FAFAFA]">Klasifikasi &amp; Proteksi Otomatis</h3>
                        <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                            Sistem mengarahkan tiket ke Sapras, BK, Kesiswaan, atau Keamanan, sekaligus mengaktifkan sensor privasi jika mendeteksi topik konseling atau perundungan.
                        </p>
                    </div>
                </div>

                <div class="py-8 sm:py-10 grid grid-cols-1 sm:grid-cols-12 gap-4 items-baseline">
                    <span class="sm:col-span-2 font-mono text-sm font-semibold text-[#10B981]">03</span>
                    <div class="sm:col-span-10 space-y-2">
                        <h3 class="font-display font-bold text-2xl sm:text-3xl text-[#FAFAFA]">Pantau Hingga Tuntas</h3>
                        <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                            Gunakan kode tiket unik dari balasan bot untuk memantau progres penanganan, melihat dokumentasi penyelesaian, dan memberi penilaian layanan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     5. SECTION LACAK STATUS (Open Architectural Layout, No Nested Cards)
     ========================================================= -->
<section id="lacak" class="py-28 sm:py-36 border-t border-white/10 relative overflow-hidden scroll-mt-20">
    <!-- Ambient Purple Glow Behind Tracking Section -->
    <div class="absolute bottom-0 left-[-8%] w-[560px] h-[560px] rounded-full pointer-events-none"
         style="background: radial-gradient(circle, rgba(139,92,246,0.16) 0%, rgba(9,9,11,0) 70%); filter: blur(90px);"
         aria-hidden="true"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 gsap-reveal-up">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <!-- Left Column: Open Search Header & Form -->
            <div class="lg:col-span-5 space-y-8">
                <div>
                    <p class="font-mono text-xs text-[#A78BFA] mb-3">03 / Pelacakan Real-Time</p>
                    <h2 class="font-display font-extrabold text-4xl sm:text-5xl text-[#FAFAFA] leading-[1.06]">
                        Lacak Status Tiket
                    </h2>
                    <p class="text-sm sm:text-base text-[#A1A1AA] mt-4 leading-relaxed">
                        Masukkan kode tiket dari balasan bot untuk memeriksa perkembangan penanganan secara langsung.
                    </p>
                </div>

                <!-- Tracking Form (Existing Route Intact, Visible Label for R-39) -->
                <form id="tracking-form" action="{{ route('lacak_tiket') }}" method="GET" class="space-y-3">
                    <label for="ticket_id" class="block text-xs font-mono text-[#D4D4D8]">
                        Nomor atau Kode Tiket
                    </label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1 flex items-center bg-[#12121A] rounded-xl border border-white/15 focus-within:border-[#A78BFA] transition-colors px-4 min-h-[48px]">
                            <i class="fas fa-hashtag text-xs text-[#A1A1AA] mr-2.5" aria-hidden="true"></i>
                            <input
                                type="text"
                                id="ticket_id"
                                name="ticket_id"
                                value="{{ request('ticket_id') ?? (isset($ticket) && $ticket ? $ticket->id : '') }}"
                                placeholder="Contoh: TK-00001 atau 1"
                                class="w-full py-3 text-[#FAFAFA] placeholder-[#A1A1AA] text-sm font-mono bg-transparent focus:outline-none"
                                required
                            >
                        </div>
                        <button type="submit" id="tracking-submit-btn" class="cta-primary px-6 py-3 min-h-[48px] rounded-xl text-sm font-bold shrink-0">
                            Cek Tiket
                        </button>
                    </div>
                </form>

                <!-- Hairline Privacy Note (No Extra Box) -->
                <div class="pt-6 border-t border-white/10 flex items-start gap-3.5">
                    <i class="fas fa-lock text-[#A78BFA] text-sm mt-1 shrink-0" aria-hidden="true"></i>
                    <p class="text-xs sm:text-sm text-[#A1A1AA] leading-relaxed">
                        <strong class="text-[#FAFAFA]">Mode Anonim Aktif:</strong> Tiket BK dan Kesiswaan otomatis menyembunyikan isi laporan serta lokasi saat dilacak secara publik.
                    </p>
                </div>
            </div>

            <!-- Right Column: Active Ticket Result OR Hairline Public Feed -->
            <div class="lg:col-span-7" id="tracking-result">
                @if(session('feedback_success'))
                    <div role="status" class="mb-6 px-4 py-3.5 rounded-xl bg-[#10B981]/15 border border-[#10B981]/35 text-[#FAFAFA] text-sm font-medium flex items-center gap-2.5">
                        <i class="fas fa-circle-check text-[#10B981]" aria-hidden="true"></i>
                        <span>{{ session('feedback_success') }}</span>
                    </div>
                @endif

                @if(isset($ticket) && $ticket)
                    @php
                        $isConfidential = (bool) $ticket->is_confidential;
                        $deptName = $ticket->department?->name ?? 'Helpdesk';
                        $deptCode = $ticket->department?->code ?? 'SARPRAS';
                        $petugasNama = $ticket->petugas ?: ($ticket->assignee?->name ?? 'Tim ' . $deptName);

                        $isSelesai = ($ticket->status === 'selesai');
                        $isProses = in_array($ticket->status, ['proses', 'dibaca']);

                        $statusBadge = match($ticket->status) {
                            'selesai' => ['cls' => 'text-[#34D399] border-[#10B981]/40 bg-[#10B981]/15', 'icon' => 'fa-circle-check', 'label' => 'Selesai'],
                            'proses' => ['cls' => 'text-[#C4B5FD] border-[#8B5CF6]/45 bg-[#8B5CF6]/15', 'icon' => 'fa-spinner', 'label' => 'Diproses'],
                            'dibaca' => ['cls' => 'text-[#C4B5FD] border-[#8B5CF6]/45 bg-[#8B5CF6]/15', 'icon' => 'fa-eye', 'label' => 'Diverifikasi'],
                            default => ['cls' => 'text-[#FBBF24] border-[#F59E0B]/40 bg-[#F59E0B]/15', 'icon' => 'fa-clock', 'label' => 'Pending'],
                        };
                    @endphp

                    <!-- Single-Surface Active Ticket Detail (No Card-Inside-Card) -->
                    <div class="rounded-2xl bg-[#12121A] border border-white/15 p-6 sm:p-8 space-y-6">
                        <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-white/10">
                            <div>
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="font-mono text-xs font-semibold text-[#D4D4D8]">{{ $deptCode }}</span>
                                    @if($isConfidential)
                                        <span class="px-2 py-0.5 rounded font-mono text-[11px] font-bold bg-[#F43F5E]/20 text-[#FDA4AF] border border-[#F43F5E]/40">
                                            <i class="fas fa-lock mr-1" aria-hidden="true"></i>RAHASIA
                                        </span>
                                    @endif
                                </div>
                                <h3 class="font-mono text-3xl font-bold text-[#FAFAFA]">{{ $ticket->kode_tiket }}</h3>
                            </div>

                            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-semibold border {{ $statusBadge['cls'] }}">
                                <i class="fas {{ $statusBadge['icon'] }}" aria-hidden="true"></i>
                                <span>{{ $statusBadge['label'] }}</span>
                            </span>
                        </div>

                        <!-- Progress Indicator -->
                        <div>
                            <div class="flex justify-between text-xs font-mono text-[#A1A1AA] mb-2">
                                <span class="text-[#FAFAFA]">01. Diterima</span>
                                <span class="{{ $isProses || $isSelesai ? 'text-[#FAFAFA]' : '' }}">02. Ditangani</span>
                                <span class="{{ $isSelesai ? 'text-[#34D399]' : '' }}">03. Selesai</span>
                            </div>
                            <div class="h-1.5 bg-white/10 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-[#8B5CF6] to-[#10B981] rounded-full transition-all duration-500 {{ $isSelesai ? 'w-full' : ($isProses ? 'w-2/3' : 'w-1/3') }}"></div>
                            </div>
                        </div>

                        <!-- Hairline Metadata Row (No Nested Boxes) -->
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-4 border-y border-white/10 text-sm">
                            <div>
                                <dt class="text-xs font-mono text-[#A1A1AA]">Lokasi</dt>
                                <dd class="font-semibold text-[#FAFAFA] mt-1">
                                    {{ $isConfidential ? 'Area Terlindungi (Privasi BK)' : ($ticket->lokasi ?? $ticket->ruangan ?? 'Umum') }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-mono text-[#A1A1AA]">Kategori</dt>
                                <dd class="font-semibold text-[#FAFAFA] mt-1">
                                    {{ $isConfidential ? 'Laporan Rahasia' : ($ticket->kategori ?: 'Umum') }}
                                </dd>
                            </div>
                        </dl>

                        <!-- Privacy Sensor OR Ticket Content -->
                        @if($isConfidential)
                            <div class="p-4 rounded-xl bg-[#F43F5E]/10 border border-[#F43F5E]/35 text-sm text-[#FAFAFA] flex items-start gap-3">
                                <i class="fas fa-shield-halved text-[#FDA4AF] mt-1 shrink-0" aria-hidden="true"></i>
                                <div>
                                    <strong>Konten Dilindungi Privasi:</strong> Rincian laporan rahasia disembunyikan dari publik dan hanya dapat diakses oleh petugas BK / Kesiswaan berwenang.
                                </div>
                            </div>
                        @else
                            <div class="space-y-2">
                                <span class="text-xs font-mono text-[#A1A1AA] block">Rincian Laporan</span>
                                <p class="text-sm sm:text-base text-[#FAFAFA] leading-relaxed">
                                    {{ $ticket->masalah_baku ?: $ticket->masalah_asli }}
                                </p>
                            </div>

                            @if($ticket->lostFoundDetail)
                                <div class="pt-4 border-t border-white/10 text-sm text-[#FAFAFA] flex flex-wrap items-center justify-between gap-2">
                                    <span><strong class="text-[#A1A1AA] font-normal mr-1.5">Barang:</strong>{{ $ticket->lostFoundDetail->nama_barang }}</span>
                                    <span class="font-mono font-bold uppercase text-[#FBBF24]">{{ $ticket->lostFoundDetail->claim_status }}</span>
                                </div>
                            @endif
                        @endif

                        @if(!$isConfidential && $ticket->attachments && $ticket->attachments->count() > 0)
                            <div class="pt-4 border-t border-white/10 space-y-3">
                                <span class="text-xs font-mono text-[#A1A1AA] block">Dokumentasi Lampiran</span>
                                <div class="divide-y divide-white/10 border-y border-white/10">
                                    @foreach($ticket->attachments as $att)
                                    <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" rel="noopener noreferrer"
                                       class="py-3 min-h-[44px] flex items-center justify-between gap-3 text-sm text-[#FAFAFA] hover:text-[#C4B5FD] transition-colors">
                                        <span class="truncate font-medium">{{ strtoupper($att->stage) }}: {{ $att->caption ?: basename($att->file_path) }}</span>
                                        <i class="fas fa-arrow-up-right-from-square text-xs text-[#A78BFA] shrink-0" aria-hidden="true"></i>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($isSelesai)
                            <div class="pt-5 border-t border-white/10">
                                @if($ticket->feedback)
                                    <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
                                        <div>
                                            <span class="font-bold text-[#FAFAFA] block">Ulasan Kepuasan Pelapor</span>
                                            @if($ticket->feedback->comment)
                                                <span class="text-[#D4D4D8] italic">"{{ $ticket->feedback->comment }}"</span>
                                            @endif
                                        </div>
                                        <span class="font-mono font-bold text-[#FBBF24] shrink-0">Rating {{ $ticket->feedback->rating }}/5</span>
                                    </div>
                                @else
                                    <form action="{{ route('lacak_tiket.feedback', $ticket->id) }}" method="POST" class="space-y-3">
                                        @csrf
                                        <p class="text-xs font-mono text-[#A1A1AA]">Ulasan Kepuasan Pelapor</p>
                                        <div class="flex flex-col sm:flex-row gap-3">
                                            <div>
                                                <label for="feedback_rating" class="sr-only">Pilih rating kepuasan</label>
                                                <select id="feedback_rating" name="rating" required class="w-full sm:w-auto min-h-[44px] bg-[#09090B] border border-white/15 rounded-xl px-3.5 py-2 text-sm font-semibold text-[#FAFAFA]">
                                                    <option value="5">5 / 5 - Sangat Puas</option>
                                                    <option value="4">4 / 5 - Puas</option>
                                                    <option value="3">3 / 5 - Cukup</option>
                                                    <option value="2">2 / 5 - Kurang</option>
                                                    <option value="1">1 / 5 - Buruk</option>
                                                </select>
                                            </div>
                                            <div class="flex-1">
                                                <label for="feedback_comment" class="sr-only">Ulasan singkat</label>
                                                <input id="feedback_comment" type="text" name="comment" placeholder="Tulis ulasan singkat..." class="w-full min-h-[44px] bg-[#09090B] border border-white/15 rounded-xl px-3.5 py-2 text-sm text-[#FAFAFA] placeholder-[#A1A1AA]">
                                            </div>
                                            <button type="submit" class="cta-primary px-5 py-2.5 min-h-[44px] rounded-xl text-sm font-bold shrink-0">
                                                Kirim Rating
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endif

                        <div class="pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-[#A1A1AA]">
                            <span class="font-mono">{{ $ticket->created_at->format('d M Y, H:i') }} WIB</span>
                            <span>Petugas: <strong class="text-[#FAFAFA]">{{ $petugasNama }}</strong></span>
                        </div>
                    </div>

                @elseif(isset($searched) && $searched)
                    <div role="alert" class="py-8 px-6 rounded-2xl border border-[#F59E0B]/40 bg-[#F59E0B]/10 text-sm text-[#FAFAFA] flex items-start gap-3.5">
                        <i class="fas fa-triangle-exclamation text-[#FBBF24] text-lg mt-0.5 shrink-0" aria-hidden="true"></i>
                        <div>
                            <p class="font-bold">Tiket tidak ditemukan</p>
                            <p class="text-[#D4D4D8] mt-1">Kode tiket <strong class="font-mono text-[#FAFAFA]">#{{ request('ticket_id') }}</strong> belum terdaftar dalam sistem. Periksa kembali angka tiket dari balasan bot.</p>
                        </div>
                    </div>

                @else
                    <!-- Default State: Open Hairline Public Activity Feed (Zero Nested Cards) -->
                    <div>
                        <div class="flex items-center justify-between pb-4 border-b border-white/15">
                            <h3 class="font-display font-bold text-lg text-[#FAFAFA]">Aktivitas Publik Terbaru</h3>
                            <span class="font-mono text-xs text-[#34D399]">Live Feed</span>
                        </div>

                        @if(isset($recentTickets) && $recentTickets->count() > 0)
                            <div class="divide-y divide-white/10">
                                @foreach($recentTickets as $item)
                                    @php
                                        $bCls = match($item->status) {
                                            'selesai' => 'text-[#34D399]',
                                            'proses', 'dibaca' => 'text-[#C4B5FD]',
                                            default => 'text-[#FBBF24]',
                                        };
                                    @endphp
                                    <a href="{{ route('lacak_tiket', ['ticket_id' => $item->id]) }}#lacak"
                                       class="group block py-5 px-2 -mx-2 rounded-xl hover:bg-white/[0.03] transition-colors">
                                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                            <div class="flex items-center gap-3">
                                                <span class="font-mono font-bold text-base text-[#FAFAFA] group-hover:text-[#C4B5FD] transition-colors">{{ $item->kode_tiket }}</span>
                                                <span class="font-mono text-xs text-[#A1A1AA]">{{ $item->department?->code ?? 'SAPRAS' }}</span>
                                            </div>
                                            <span class="font-mono text-xs font-semibold {{ $bCls }}">{{ ucfirst($item->status) }}</span>
                                        </div>
                                        <p class="text-sm text-[#D4D4D8] line-clamp-1">{{ $item->masalah_baku ?: $item->masalah_asli }}</p>
                                        <div class="mt-2 flex items-center justify-between text-xs text-[#A1A1AA]">
                                            <span><i class="fas fa-location-dot text-[#A78BFA] mr-1.5" aria-hidden="true"></i>{{ $item->ruangan }}</span>
                                            <span class="font-mono text-[#C4B5FD] group-hover:underline">Lihat detail</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="py-12 text-center border-b border-white/10">
                                <p class="text-sm text-[#A1A1AA]">Belum ada laporan publik terbaru yang tercatat.</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     6. FLOATING BOTTOM-RIGHT GEMINI WEB CHATBOT WIDGET
     ========================================================= -->
<div class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3">
    <!-- Chat Conversation Panel (data-lenis-prevent isolates scroll from background page) -->
    <div id="web-chatbot-panel"
         data-lenis-prevent
         role="dialog"
         aria-modal="false"
         aria-labelledby="web-chatbot-title"
         class="hidden w-[calc(100vw-2.5rem)] sm:w-[400px] h-[540px] max-h-[78vh] rounded-2xl bg-[#12121A] border border-white/15 shadow-[0_24px_70px_rgba(0,0,0,0.75)] flex flex-col overflow-hidden overscroll-contain">

        <!-- Chat Header -->
        <div class="px-4 py-3.5 bg-[#09090B] border-b border-white/10 flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-10 h-10 rounded-xl bg-[#8B5CF6]/20 border border-[#8B5CF6]/45 text-[#C4B5FD] flex items-center justify-center shrink-0" aria-hidden="true">
                    <i class="fas fa-robot text-base"></i>
                </span>
                <div class="min-w-0">
                    <h2 id="web-chatbot-title" class="font-display font-bold text-sm text-[#FAFAFA] truncate">
                        Asisten Helpdesk.AI
                    </h2>
                    <p class="text-[11px] font-mono text-[#34D399] flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#34D399]" aria-hidden="true"></span>
                        <span>Gemini AI Smart Router</span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-1.5 shrink-0">
                <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer"
                   aria-label="Buka bot di Telegram"
                   title="Lanjut di Telegram @lapwik_bot"
                   class="w-9 h-9 rounded-lg border border-white/10 hover:border-white/25 text-[#A1A1AA] hover:text-[#FAFAFA] inline-flex items-center justify-center transition-colors">
                    <i class="fab fa-telegram text-sm" aria-hidden="true"></i>
                </a>
                <button type="button" id="web-chatbot-close" aria-label="Tutup jendela chat bot"
                        class="w-9 h-9 rounded-lg border border-white/10 hover:border-white/25 text-[#A1A1AA] hover:text-[#FAFAFA] inline-flex items-center justify-center transition-colors">
                    <i class="fas fa-xmark text-sm" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Optional Reporter Name Bar -->
        <div class="px-4 py-2 bg-[#09090B]/60 border-b border-white/[0.06] flex items-center gap-2 shrink-0">
            <label for="chat-sender-name" class="text-[11px] font-mono text-[#A1A1AA] shrink-0">Nama:</label>
            <input type="text" id="chat-sender-name" maxlength="100" placeholder="Warga Sekolah (opsional / anonim)"
                   class="w-full bg-transparent text-xs text-[#FAFAFA] placeholder-[#A1A1AA]/70 focus:outline-none">
        </div>

        <!-- Messages Feed (Isolated Scroll Area) -->
        <div id="web-chatbot-messages" data-lenis-prevent class="flex-1 min-h-0 overflow-y-auto overscroll-contain p-4 space-y-3.5 text-sm">
            <!-- Initial Bot Greeting -->
            <div class="flex items-start gap-2.5">
                <span class="w-7 h-7 rounded-lg bg-[#8B5CF6]/20 border border-[#8B5CF6]/40 text-[#C4B5FD] flex items-center justify-center text-xs shrink-0 mt-0.5" aria-hidden="true">
                    <i class="fas fa-robot"></i>
                </span>
                <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-[#181820] border border-white/10 px-3.5 py-2.5 text-xs sm:text-sm text-[#FAFAFA] leading-relaxed space-y-2">
                    <p>Halo! Saya asisten <strong>Helpdesk.AI</strong>. Ceritakan langsung kendala fasilitas, barang hilang, atau laporan sensitif BK/Kesiswaan di sini.</p>
                    <p class="text-[11px] text-[#A1A1AA]">Contoh cepat (klik untuk kirim):</p>
                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                        <button type="button" class="chat-quick-chip px-2.5 py-1.5 min-h-[32px] rounded-lg bg-[#8B5CF6]/15 hover:bg-[#8B5CF6]/30 border border-[#8B5CF6]/35 text-[11px] text-[#DDD6FE] text-left transition-colors"
                                data-prompt="AC di Lab PPLG 1 bocor dan menetes ke meja komputer">
                            AC Lab PPLG 1 bocor
                        </button>
                        <button type="button" class="chat-quick-chip px-2.5 py-1.5 min-h-[32px] rounded-lg bg-[#F43F5E]/15 hover:bg-[#F43F5E]/25 border border-[#F43F5E]/35 text-[11px] text-[#FDA4AF] text-left transition-colors"
                                data-prompt="Saya kehilangan botol minum biru di area kantin">
                            Barang hilang di kantin
                        </button>
                        <button type="button" class="chat-quick-chip px-2.5 py-1.5 min-h-[32px] rounded-lg bg-[#10B981]/15 hover:bg-[#10B981]/25 border border-[#10B981]/35 text-[11px] text-[#6EE7B7] text-left transition-colors"
                                data-prompt="Bu saya mau lapor rahasia, ada siswa yang memalak di koridor lantai 2">
                            Lapor rahasia BK
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Photo Preview Chip (if selected) -->
        <div id="chat-photo-preview" class="hidden px-4 py-2 bg-[#09090B] border-t border-white/10 flex items-center justify-between gap-2 text-xs">
            <span id="chat-photo-name" class="truncate text-[#C4B5FD] font-mono"></span>
            <button type="button" id="chat-photo-clear" aria-label="Hapus foto lampiran" class="text-[#A1A1AA] hover:text-[#FAFAFA] px-2 py-1">
                <i class="fas fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Composer Form -->
        <form id="web-chatbot-form" class="p-3 bg-[#09090B] border-t border-white/10 flex items-end gap-2 shrink-0">
            <label for="chat-photo-input" title="Lampirkan foto bukti"
                   class="w-11 h-11 rounded-xl border border-white/15 hover:border-[#A78BFA] text-[#A1A1AA] hover:text-[#FAFAFA] inline-flex items-center justify-center shrink-0 cursor-pointer transition-colors">
                <i class="fas fa-camera text-sm" aria-hidden="true"></i>
                <span class="sr-only">Lampirkan foto bukti</span>
            </label>
            <input type="file" id="chat-photo-input" accept="image/*" class="hidden">

            <div class="flex-1">
                <label for="web-chatbot-input" class="sr-only">Tulis pesan atau laporan</label>
                <input type="text" id="web-chatbot-input" maxlength="1500"
                       placeholder="Tulis laporan atau sapa bot..."
                       class="w-full min-h-[44px] px-3.5 py-2 rounded-xl bg-[#12121A] border border-white/15 focus:border-[#A78BFA] text-xs sm:text-sm text-[#FAFAFA] placeholder-[#A1A1AA] focus:outline-none">
            </div>

            <button type="submit" id="web-chatbot-send" aria-label="Kirim pesan"
                    class="cta-primary w-11 h-11 rounded-xl inline-flex items-center justify-center shrink-0">
                <i class="fas fa-paper-plane text-sm" aria-hidden="true"></i>
            </button>
        </form>
    </div>

    <!-- Floating Logo Launcher Button -->
    <button type="button" id="web-chatbot-launcher"
            aria-expanded="false"
            aria-controls="web-chatbot-panel"
            aria-label="Buka Chat Bot Helpdesk AI"
            class="group relative w-14 h-14 rounded-2xl bg-[#8B5CF6] hover:bg-[#7C3AED] text-white border border-[#C4B5FD]/40 shadow-[0_14px_36px_rgba(139,92,246,0.48)] flex items-center justify-center transition-all hover:-translate-y-0.5">
        <i id="web-chatbot-launcher-icon" class="fas fa-robot text-xl" aria-hidden="true"></i>
        <span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-[#10B981] border-2 border-[#09090B]" aria-hidden="true"></span>
    </button>
</div>

@endsection

@push('scripts')
<!-- Three.js 0.160.0 for Interactive 3D Mascot -->
<script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js" defer></script>
<script>
// 3D Flip Card Toggle (Click + Keyboard)
function toggleFlipCard(cardEl) {
    const inner = cardEl.querySelector('.flip-card-inner');
    if (inner) {
        const isFlipped = inner.classList.toggle('rotate-y-180');
        cardEl.setAttribute('aria-pressed', isFlipped ? 'true' : 'false');
    }
}

function handleFlipCardKeydown(event, cardEl) {
    if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        toggleFlipCard(cardEl);
    }
}

// Floating Web Chatbot Controls
function openWebChatbot() {
    const panel = document.getElementById('web-chatbot-panel');
    const launcher = document.getElementById('web-chatbot-launcher');
    const icon = document.getElementById('web-chatbot-launcher-icon');
    const input = document.getElementById('web-chatbot-input');
    if (panel && launcher) {
        panel.classList.remove('hidden');
        launcher.setAttribute('aria-expanded', 'true');
        if (icon) icon.className = 'fas fa-xmark text-xl';
        setTimeout(() => input && input.focus(), 60);
    }
}

function closeWebChatbot() {
    const panel = document.getElementById('web-chatbot-panel');
    const launcher = document.getElementById('web-chatbot-launcher');
    const icon = document.getElementById('web-chatbot-launcher-icon');
    if (panel && launcher) {
        panel.classList.add('hidden');
        launcher.setAttribute('aria-expanded', 'false');
        if (icon) icon.className = 'fas fa-robot text-xl';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ================= FLOATING WEB CHATBOT LOGIC =================
    const chatPanel = document.getElementById('web-chatbot-panel');
    const chatLauncher = document.getElementById('web-chatbot-launcher');
    const chatClose = document.getElementById('web-chatbot-close');
    const chatForm = document.getElementById('web-chatbot-form');
    const chatInput = document.getElementById('web-chatbot-input');
    const chatSendBtn = document.getElementById('web-chatbot-send');
    const chatMessages = document.getElementById('web-chatbot-messages');
    const chatSenderName = document.getElementById('chat-sender-name');
    const chatPhotoInput = document.getElementById('chat-photo-input');
    const chatPhotoPreview = document.getElementById('chat-photo-preview');
    const chatPhotoName = document.getElementById('chat-photo-name');
    const chatPhotoClear = document.getElementById('chat-photo-clear');

    if (chatLauncher && chatPanel) {
        chatLauncher.addEventListener('click', function () {
            if (chatPanel.classList.contains('hidden')) openWebChatbot();
            else closeWebChatbot();
        });
        // Prevent Lenis smooth scroll on window from hijacking wheel/touch scroll inside the chat panel
        chatPanel.addEventListener('wheel', function (e) {
            e.stopPropagation();
        }, { passive: true });
        chatPanel.addEventListener('touchmove', function (e) {
            e.stopPropagation();
        }, { passive: true });
    }
    if (chatClose) {
        chatClose.addEventListener('click', closeWebChatbot);
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && chatPanel && !chatPanel.classList.contains('hidden')) {
            closeWebChatbot();
            chatLauncher && chatLauncher.focus();
        }
    });

    if (chatPhotoInput && chatPhotoPreview && chatPhotoName) {
        chatPhotoInput.addEventListener('change', function () {
            const file = chatPhotoInput.files && chatPhotoInput.files[0];
            if (file) {
                chatPhotoName.textContent = 'Lampiran: ' + file.name;
                chatPhotoPreview.classList.remove('hidden');
            } else {
                chatPhotoPreview.classList.add('hidden');
            }
        });
    }
    if (chatPhotoClear && chatPhotoInput && chatPhotoPreview) {
        chatPhotoClear.addEventListener('click', function () {
            chatPhotoInput.value = '';
            chatPhotoPreview.classList.add('hidden');
        });
    }

    function appendChatUserMessage(text, photoLabel) {
        if (!chatMessages) return;
        const wrap = document.createElement('div');
        wrap.className = 'flex justify-end';
        const bubble = document.createElement('div');
        bubble.className = 'max-w-[85%] rounded-2xl rounded-tr-sm bg-[#8B5CF6] text-white px-3.5 py-2.5 text-xs sm:text-sm leading-relaxed space-y-1';
        const p = document.createElement('p');
        p.textContent = text;
        bubble.appendChild(p);
        if (photoLabel) {
            const tag = document.createElement('span');
            tag.className = 'block text-[11px] font-mono text-white/85';
            tag.textContent = '[Foto: ' + photoLabel + ']';
            bubble.appendChild(tag);
        }
        wrap.appendChild(bubble);
        chatMessages.appendChild(wrap);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function appendChatLoading() {
        if (!chatMessages) return null;
        const wrap = document.createElement('div');
        wrap.className = 'flex items-start gap-2.5';
        wrap.innerHTML = '<span class="w-7 h-7 rounded-lg bg-[#8B5CF6]/20 border border-[#8B5CF6]/40 text-[#C4B5FD] flex items-center justify-center text-xs shrink-0 mt-0.5" aria-hidden="true"><i class="fas fa-robot"></i></span>'
            + '<div class="rounded-2xl rounded-tl-sm bg-[#181820] border border-white/10 px-3.5 py-2.5 text-xs text-[#A1A1AA] font-mono">Menganalisis dengan AI...</div>';
        chatMessages.appendChild(wrap);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        return wrap;
    }

    function appendChatBotReply(data) {
        if (!chatMessages) return;
        const wrap = document.createElement('div');
        wrap.className = 'flex items-start gap-2.5';

        const avatar = document.createElement('span');
        avatar.className = 'w-7 h-7 rounded-lg bg-[#8B5CF6]/20 border border-[#8B5CF6]/40 text-[#C4B5FD] flex items-center justify-center text-xs shrink-0 mt-0.5';
        avatar.setAttribute('aria-hidden', 'true');
        avatar.innerHTML = '<i class="fas fa-robot"></i>';

        const bubble = document.createElement('div');
        bubble.className = 'max-w-[85%] rounded-2xl rounded-tl-sm bg-[#181820] border border-white/10 px-3.5 py-2.5 text-xs sm:text-sm text-[#FAFAFA] leading-relaxed space-y-2.5';

        const replyText = document.createElement('p');
        replyText.className = 'whitespace-pre-line';
        replyText.textContent = data.reply || 'Terima kasih, pesan kamu telah diterima.';
        bubble.appendChild(replyText);

        if (data.type === 'ask_photo') {
            const actionWrap = document.createElement('div');
            actionWrap.className = 'flex flex-wrap gap-2 pt-1';

            const uploadBtn = document.createElement('button');
            uploadBtn.type = 'button';
            uploadBtn.className = 'px-3 py-1.5 min-h-[36px] rounded-lg bg-[#8B5CF6]/20 hover:bg-[#8B5CF6]/35 border border-[#8B5CF6]/45 text-xs font-semibold text-[#DDD6FE] inline-flex items-center gap-1.5 transition-colors';
            uploadBtn.innerHTML = '<i class="fas fa-camera text-[11px]" aria-hidden="true"></i><span>Unggah Foto</span>';
            uploadBtn.addEventListener('click', function () {
                if (chatPhotoInput) chatPhotoInput.click();
            });

            const skipPhotoBtn = document.createElement('button');
            skipPhotoBtn.type = 'button';
            skipPhotoBtn.className = 'px-3 py-1.5 min-h-[36px] rounded-lg bg-white hover:bg-[#F4F4F5] text-xs font-bold text-[#09090B] inline-flex items-center justify-center transition-colors';
            skipPhotoBtn.textContent = 'Tidak Ada Foto, Buat Tiket';
            skipPhotoBtn.addEventListener('click', function () {
                sendChatMessage('Tidak ada foto');
            });

            actionWrap.append(uploadBtn, skipPhotoBtn);
            bubble.appendChild(actionWrap);
        }

        if (data.type === 'ticket_created' && data.ticket) {
            const t = data.ticket;
            const card = document.createElement('div');
            card.className = 'rounded-xl bg-[#09090B] border border-[#8B5CF6]/40 p-3 space-y-2 text-xs';

            const topRow = document.createElement('div');
            topRow.className = 'flex items-center justify-between gap-2';
            const codeEl = document.createElement('span');
            codeEl.className = 'font-mono font-bold text-sm text-[#FAFAFA]';
            codeEl.textContent = t.kode_tiket;
            const deptEl = document.createElement('span');
            deptEl.className = 'font-mono text-[10px] px-2 py-0.5 rounded bg-[#8B5CF6]/20 text-[#C4B5FD] border border-[#8B5CF6]/35';
            deptEl.textContent = t.department_code;
            topRow.append(codeEl, deptEl);

            const metaEl = document.createElement('div');
            metaEl.className = 'text-[#A1A1AA] space-y-0.5';
            metaEl.textContent = 'Kategori: ' + t.kategori + ' | Prioritas: ' + t.prioritas + ' | Lokasi: ' + t.lokasi;

            const aiBadge = document.createElement('div');
            aiBadge.className = 'font-mono text-[10px] text-[#34D399]';
            aiBadge.textContent = (t.ai_provider === 'gemini' ? 'Diproses via Gemini AI' : 'Diproses via Hybrid AI')
                + (t.has_photo ? ' | Foto Terlampir' : '')
                + (t.is_confidential ? ' | Mode Rahasia Aktif' : '');

            const trackLink = document.createElement('a');
            trackLink.href = t.track_url;
            trackLink.className = 'mt-1 w-full py-2 px-3 min-h-[36px] rounded-lg bg-white text-[#09090B] font-bold text-xs inline-flex items-center justify-center hover:bg-[#F4F4F5] transition-colors';
            trackLink.textContent = 'Lacak Tiket ' + t.kode_tiket;

            card.append(topRow, metaEl, aiBadge, trackLink);
            bubble.appendChild(card);
        }

        wrap.append(avatar, bubble);
        chatMessages.appendChild(wrap);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    async function sendChatMessage(messageText) {
        const file = chatPhotoInput && chatPhotoInput.files ? chatPhotoInput.files[0] : null;
        const trimmed = (messageText || '').trim();
        if (!trimmed && !file) return;

        const outgoingText = trimmed || 'Ini fotonya';
        appendChatUserMessage(outgoingText, file ? file.name : null);

        const formData = new FormData();
        formData.append('message', outgoingText);
        if (chatSenderName && chatSenderName.value.trim()) {
            formData.append('sender_name', chatSenderName.value.trim());
        }
        if (file) {
            formData.append('foto', file);
        }

        if (chatInput) chatInput.value = '';
        if (chatPhotoInput) chatPhotoInput.value = '';
        if (chatPhotoPreview) chatPhotoPreview.classList.add('hidden');
        if (chatSendBtn) chatSendBtn.disabled = true;

        const loadingNode = appendChatLoading();

        try {
            const res = await fetch("{{ route('web_chat', [], false) }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json'
                },
                body: formData
            });

            const json = await res.json();
            if (loadingNode) loadingNode.remove();

            if (!res.ok || !json.ok) {
                appendChatBotReply({ reply: json.message || 'Maaf, terjadi gangguan saat memproses pesan. Coba kirim ulang.' });
            } else {
                appendChatBotReply(json);
            }
        } catch (err) {
            if (loadingNode) loadingNode.remove();
            appendChatBotReply({ reply: 'Koneksi gagal. Pastikan server aktif lalu coba kirim pesan kembali.' });
        } finally {
            if (chatSendBtn) chatSendBtn.disabled = false;
            if (chatInput) chatInput.focus();
        }
    }

    if (chatForm) {
        chatForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (chatInput) sendChatMessage(chatInput.value);
        });
    }

    document.querySelectorAll('.chat-quick-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            const promptText = chip.getAttribute('data-prompt');
            if (promptText) sendChatMessage(promptText);
        });
    });

    // Auto-scroll to #lacak when searching a ticket or submitting feedback
    @if((isset($searched) && $searched) || session('feedback_success'))
        const lacakEl = document.getElementById('lacak');
        if (lacakEl) {
            setTimeout(() => lacakEl.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' }), 150);
        }
    @endif

    // Loading State on Ticket Search Form (R-27)
    const trackingForm = document.getElementById('tracking-form');
    const trackingSubmitBtn = document.getElementById('tracking-submit-btn');
    if (trackingForm && trackingSubmitBtn) {
        trackingForm.addEventListener('submit', function () {
            trackingSubmitBtn.textContent = 'Mencari...';
            trackingSubmitBtn.setAttribute('aria-busy', 'true');
        });
    }

    // GSAP + ScrollTrigger Storytelling Animations (Disabled when prefers-reduced-motion)
    if (!prefersReducedMotion && typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.from('.hero-stagger > *', {
            y: 28,
            opacity: 0,
            duration: 0.85,
            stagger: 0.1,
            ease: 'power3.out'
        });

        gsap.from('.hero-mascot-wrap', {
            scale: 0.94,
            opacity: 0,
            duration: 1,
            delay: 0.18,
            ease: 'power3.out'
        });

        gsap.from('.gsap-reveal-divisi-head', {
            scrollTrigger: { trigger: '#divisi', start: 'top 82%' },
            y: 30,
            opacity: 0,
            duration: 0.8,
            ease: 'power3.out'
        });

        gsap.from('.gsap-flip-card', {
            scrollTrigger: { trigger: '#divisi', start: 'top 78%' },
            y: 44,
            opacity: 0,
            duration: 0.78,
            stagger: 0.1,
            ease: 'power3.out'
        });

        gsap.from('.gsap-reveal-left', {
            scrollTrigger: { trigger: '#alur', start: 'top 80%' },
            y: 32,
            opacity: 0,
            duration: 0.8,
            ease: 'power3.out'
        });

        gsap.from('.gsap-reveal-right', {
            scrollTrigger: { trigger: '#alur', start: 'top 80%' },
            y: 32,
            opacity: 0,
            duration: 0.85,
            delay: 0.12,
            ease: 'power3.out'
        });

        gsap.from('.gsap-reveal-up', {
            scrollTrigger: { trigger: '#lacak', start: 'top 84%' },
            y: 36,
            opacity: 0,
            duration: 0.85,
            ease: 'power3.out'
        });
    }

    // ================= THREE.JS 3D CHIBI HOODIE ROBOT MASCOT =================
    const canvas = document.getElementById('mascot-canvas');
    if (!canvas || typeof THREE === 'undefined') return;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, Math.max(canvas.clientWidth, 1) / Math.max(canvas.clientHeight, 1), 0.1, 100);
    camera.position.set(0, 0.04, 6.15);

    const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);

    // Procedural Ribbed Fabric Texture for Hoodie
    const ribCanvas = document.createElement('canvas');
    ribCanvas.width = 64;
    ribCanvas.height = 64;
    const rCtx = ribCanvas.getContext('2d');
    rCtx.fillStyle = '#b4b8c2';
    rCtx.fillRect(0, 0, 64, 64);
    rCtx.fillStyle = '#9ea3ae';
    for (let x = 0; x < 64; x += 4) {
        rCtx.fillRect(x, 0, 2, 64);
    }
    const ribTex = new THREE.CanvasTexture(ribCanvas);
    ribTex.wrapS = THREE.RepeatWrapping;
    ribTex.wrapT = THREE.RepeatWrapping;
    ribTex.repeat.set(14, 10);

    // Cinematic Dark-Stage Studio Lighting + Dramatic Purple Rim
    scene.add(new THREE.AmbientLight(0xffffff, 1.15));

    const keyLight = new THREE.DirectionalLight(0xffffff, 1.5);
    keyLight.position.set(2.8, 4.6, 5.2);
    scene.add(keyLight);

    const purpleRim = new THREE.DirectionalLight(0xa78bfa, 1.85);
    purpleRim.position.set(-3.6, 2.8, -2.2);
    scene.add(purpleRim);

    const warmRim = new THREE.DirectionalLight(0xffb4a6, 0.75);
    warmRim.position.set(3.2, -1.5, -2);
    scene.add(warmRim);

    // Materials
    const hoodieMat = new THREE.MeshStandardMaterial({
        color: 0xb8bcc6,
        bumpMap: ribTex,
        bumpScale: 0.018,
        roughness: 0.8,
        metalness: 0.05,
        side: THREE.DoubleSide
    });
    const hoodieDarkMat = new THREE.MeshStandardMaterial({
        color: 0x969ba6,
        bumpMap: ribTex,
        bumpScale: 0.02,
        roughness: 0.84,
        metalness: 0.05
    });
    const visorMat = new THREE.MeshStandardMaterial({
        color: 0x14151b,
        roughness: 0.42,
        metalness: 0.14
    });
    const mechMat = new THREE.MeshStandardMaterial({ color: 0x23252c, roughness: 0.35, metalness: 0.7 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: 0x1b1d24, roughness: 0.8 });
    const shoeWhiteMat = new THREE.MeshStandardMaterial({ color: 0xf4f4f6, roughness: 0.4 });
    const peachMat = new THREE.MeshStandardMaterial({ color: 0xf4b6a8, roughness: 0.5 });

    const eyeOuterGlowMat = new THREE.MeshBasicMaterial({ color: 0xff6e59, transparent: true, opacity: 0.42 });
    const eyeGlowMat = new THREE.MeshBasicMaterial({ color: 0xff9380 });
    const eyeCoreMat = new THREE.MeshBasicMaterial({ color: 0xfff5f2 });

    // Root Character Group (Scaled up for Dominant Center Stage)
    const robot = new THREE.Group();
    robot.position.y = 0.04;
    robot.scale.setScalar(1.08);
    scene.add(robot);

    // Subtle Purple Ground Halo Disc
    const shadowGeo = new THREE.CircleGeometry(1.05, 32);
    const shadowMat = new THREE.MeshBasicMaterial({ color: 0x8b5cf6, transparent: true, opacity: 0.22 });
    const groundShadow = new THREE.Mesh(shadowGeo, shadowMat);
    groundShadow.rotation.x = -Math.PI / 2;
    groundShadow.position.y = -1.24;
    scene.add(groundShadow);

    // HEAD & OPEN HOOD
    const headGroup = new THREE.Group();
    headGroup.position.y = 0.62;
    robot.add(headGroup);

    const hoodShellGeo = new THREE.SphereGeometry(0.84, 40, 32, Math.PI * 0.80, Math.PI * 1.40, 0, Math.PI * 0.86);
    const hoodOuter = new THREE.Mesh(hoodShellGeo, hoodieMat);
    hoodOuter.scale.set(1.1, 0.98, 1.02);
    headGroup.add(hoodOuter);

    const hoodRim = new THREE.Mesh(new THREE.TorusGeometry(0.66, 0.16, 24, 48), hoodieMat);
    hoodRim.position.set(0, 0.0, 0.36);
    hoodRim.scale.set(1.12, 0.92, 0.72);
    headGroup.add(hoodRim);

    const visor = new THREE.Mesh(new THREE.SphereGeometry(0.68, 36, 32), visorMat);
    visor.scale.set(1.08, 0.9, 0.86);
    visor.position.set(0, -0.01, 0.14);
    headGroup.add(visor);

    const eyesGroup = new THREE.Group();
    eyesGroup.position.set(0, -0.01, 0.735);
    headGroup.add(eyesGroup);

    function createGlowingEye(xPos, rotY) {
        const g = new THREE.Group();
        g.position.set(xPos, 0, -Math.abs(xPos) * 0.12);
        g.rotation.y = rotY;

        const outer = new THREE.Mesh(new THREE.CapsuleGeometry(0.092, 0.145, 14, 20), eyeOuterGlowMat);
        outer.scale.set(1, 1, 0.25);
        const mid = new THREE.Mesh(new THREE.CapsuleGeometry(0.068, 0.128, 14, 20), eyeGlowMat);
        mid.scale.set(1, 1, 0.28);
        mid.position.z = 0.008;
        const core = new THREE.Mesh(new THREE.CapsuleGeometry(0.044, 0.1, 14, 20), eyeCoreMat);
        core.scale.set(1, 1, 0.3);
        core.position.z = 0.016;

        g.add(outer, mid, core);
        return g;
    }
    const leftEye = createGlowingEye(-0.23, -0.18);
    const rightEye = createGlowingEye(0.23, 0.18);
    eyesGroup.add(leftEye, rightEye);

    // OVERSIZED HOODIE TORSO
    const bodyGroup = new THREE.Group();
    bodyGroup.position.y = -0.3;
    robot.add(bodyGroup);

    const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.48, 0.64, 0.82, 36), hoodieMat);
    torso.scale.set(1.08, 1, 0.86);
    bodyGroup.add(torso);

    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.32, 0.22, 24), mechMat);
    neck.position.set(0, 0.44, 0);
    bodyGroup.add(neck);

    const hem = new THREE.Mesh(new THREE.CylinderGeometry(0.63, 0.61, 0.12, 36), hoodieDarkMat);
    hem.position.y = -0.42;
    hem.scale.set(1.08, 1, 0.86);
    bodyGroup.add(hem);

    const pocket = new THREE.Mesh(new THREE.CapsuleGeometry(0.13, 0.32, 12, 20), hoodieDarkMat);
    pocket.rotation.z = Math.PI / 2;
    pocket.scale.set(1, 1, 0.55);
    pocket.position.set(0, -0.18, 0.5);
    bodyGroup.add(pocket);

    function createDrawstring(xPos, rotZ) {
        const grp = new THREE.Group();
        const cord = new THREE.Mesh(new THREE.CapsuleGeometry(0.02, 0.42, 8, 12), peachMat);
        cord.position.set(xPos, 0.12, 0.53);
        cord.rotation.z = rotZ;
        const tip = new THREE.Mesh(new THREE.CylinderGeometry(0.022, 0.022, 0.05, 12), mechMat);
        tip.position.set(xPos - rotZ * 0.2, -0.11, 0.53);
        grp.add(cord, tip);
        return grp;
    }
    bodyGroup.add(createDrawstring(-0.11, 0.06), createDrawstring(0.11, -0.06));

    // ARMS & ROBOTIC HANDS
    function createArm(side) {
        const pivot = new THREE.Group();
        pivot.position.set(side * 0.54, 0.28, 0.02);

        const sleeve = new THREE.Mesh(new THREE.CapsuleGeometry(0.18, 0.36, 14, 20), hoodieMat);
        sleeve.position.set(side * 0.13, -0.22, 0.04);
        sleeve.rotation.z = side * 0.28;
        pivot.add(sleeve);

        const cuff = new THREE.Mesh(new THREE.CylinderGeometry(0.135, 0.135, 0.08, 20), hoodieDarkMat);
        cuff.position.set(side * 0.22, -0.45, 0.06);
        cuff.rotation.z = side * 0.28;
        pivot.add(cuff);

        const hand = new THREE.Group();
        hand.position.set(side * 0.25, -0.55, 0.08);
        hand.add(new THREE.Mesh(new THREE.SphereGeometry(0.095, 16, 16), mechMat));
        for (let f = -1; f <= 1; f++) {
            const finger = new THREE.Mesh(new THREE.CapsuleGeometry(0.022, 0.055, 6, 8), mechMat);
            finger.position.set(f * 0.04, -0.08, 0.03);
            hand.add(finger);
        }
        pivot.add(hand);

        return pivot;
    }
    const leftArm = createArm(-1);
    const rightArm = createArm(1);
    bodyGroup.add(leftArm, rightArm);

    // PANTS & SNEAKERS (Seamlessly Tucked)
    function createLeg(side) {
        const legGroup = new THREE.Group();
        legGroup.position.set(side * 0.25, -0.58, 0.02);

        const pant = new THREE.Mesh(new THREE.CylinderGeometry(0.20, 0.215, 0.42, 24), pantsMat);
        pant.position.y = 0.04;
        legGroup.add(pant);

        const cuff = new THREE.Mesh(new THREE.CylinderGeometry(0.23, 0.23, 0.09, 24), hoodieDarkMat);
        cuff.position.y = -0.15;
        legGroup.add(cuff);

        const shoeUpper = new THREE.Mesh(new THREE.SphereGeometry(0.2, 24, 20), peachMat);
        shoeUpper.scale.set(1.02, 0.62, 1.32);
        shoeUpper.position.set(0, -0.27, 0.08);
        legGroup.add(shoeUpper);

        const shoeCap = new THREE.Mesh(new THREE.SphereGeometry(0.188, 24, 18), shoeWhiteMat);
        shoeCap.scale.set(1.0, 0.52, 0.92);
        shoeCap.position.set(0, -0.29, 0.16);
        legGroup.add(shoeCap);

        const sole = new THREE.Mesh(new THREE.CylinderGeometry(0.21, 0.21, 0.065, 24), shoeWhiteMat);
        sole.scale.set(1.02, 1, 1.35);
        sole.position.set(0, -0.34, 0.08);
        legGroup.add(sole);

        return legGroup;
    }
    bodyGroup.add(createLeg(-1), createLeg(1));

    // INTERACTION & ANIMATION WITH PAUSE CONTROL (R-39)
    let isMotionPaused = prefersReducedMotion;
    let targetMouseX = 0;
    let targetMouseY = 0;
    let waveTimer = prefersReducedMotion ? 0 : 2.4;
    let bounceVel = 0;
    let bounceOffset = 0;
    let blinkTimer = 0;
    let nextBlink = 2.2;

    const motionToggleBtn = document.getElementById('mascot-motion-toggle');
    const motionToggleLabel = document.getElementById('mascot-motion-label');
    function syncMotionButton() {
        if (!motionToggleBtn || !motionToggleLabel) return;
        motionToggleBtn.setAttribute('aria-pressed', isMotionPaused ? 'true' : 'false');
        motionToggleBtn.setAttribute('aria-label', isMotionPaused ? 'Lanjutkan animasi maskot 3D' : 'Jeda animasi maskot 3D');
        motionToggleLabel.textContent = isMotionPaused ? 'Putar' : 'Jeda';
        const icon = motionToggleBtn.querySelector('i');
        if (icon) {
            icon.className = isMotionPaused ? 'fas fa-play text-[10px]' : 'fas fa-pause text-[10px]';
        }
    }
    syncMotionButton();

    if (motionToggleBtn) {
        motionToggleBtn.addEventListener('click', function () {
            isMotionPaused = !isMotionPaused;
            syncMotionButton();
        });
    }

    const bubbleText = document.getElementById('mascot-bubble-text');
    const phrases = [
        'Ada kendala di sekolah? Cerita ke aku.',
        'Sapras, BK, Kesiswaan, atau Keamanan.',
        'Mode anonim aktif otomatis untuk BK.',
        'Klik Buat Laporan untuk mulai chat bot.'
    ];
    let phraseIdx = 0;

    function triggerWave(customText) {
        if (!isMotionPaused) {
            waveTimer = 2.2;
            bounceVel = 0.045;
        }
        if (bubbleText) {
            bubbleText.textContent = customText || phrases[(++phraseIdx) % phrases.length];
        }
    }

    window.addEventListener('pointermove', function (e) {
        if (isMotionPaused) return;
        targetMouseX = (e.clientX / window.innerWidth) * 2 - 1;
        targetMouseY = -(e.clientY / window.innerHeight) * 2 + 1;
    });

    canvas.addEventListener('click', function () {
        triggerWave();
    });

    const ctaBtn = document.getElementById('cta-report-btn');
    if (ctaBtn) {
        ctaBtn.addEventListener('mouseenter', function () {
            triggerWave('Kirim laporanmu lewat @lapwik_bot.');
        });
    }

    const ticketInput = document.getElementById('ticket_id');
    if (ticketInput) {
        ticketInput.addEventListener('focus', function () {
            if (!isMotionPaused) targetMouseX = -0.3;
            if (bubbleText) bubbleText.textContent = 'Masukkan kode tiketmu di bawah.';
        });
    }

    function onResize() {
        const w = canvas.clientWidth;
        const h = canvas.clientHeight;
        if (w > 0 && h > 0) {
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        }
    }
    window.addEventListener('resize', onResize);

    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const dt = Math.min(clock.getDelta(), 0.05);

        if (!isMotionPaused) {
            const elapsed = clock.getElapsedTime();

            bounceOffset += bounceVel;
            bounceVel -= bounceOffset * 0.18;
            bounceVel *= 0.82;
            const floatY = Math.sin(elapsed * 2.2) * 0.045 + bounceOffset;
            robot.position.y = 0.04 + floatY;
            groundShadow.scale.setScalar(1 - floatY * 0.42);

            const desiredRotY = THREE.MathUtils.clamp(targetMouseX * 0.45, -0.5, 0.5);
            const desiredRotX = THREE.MathUtils.clamp(-targetMouseY * 0.25, -0.28, 0.28);
            headGroup.rotation.y = THREE.MathUtils.lerp(headGroup.rotation.y, desiredRotY, 0.08);
            headGroup.rotation.x = THREE.MathUtils.lerp(headGroup.rotation.x, desiredRotX, 0.08);
            robot.rotation.y = THREE.MathUtils.lerp(robot.rotation.y, desiredRotY * 0.35, 0.05);

            eyesGroup.position.x = THREE.MathUtils.lerp(eyesGroup.position.x, targetMouseX * 0.06, 0.12);
            eyesGroup.position.y = THREE.MathUtils.lerp(eyesGroup.position.y, -0.01 + targetMouseY * 0.04, 0.12);

            blinkTimer += dt;
            if (blinkTimer > nextBlink) {
                const blinkProgress = (blinkTimer - nextBlink) / 0.16;
                if (blinkProgress < 1) {
                    const scaleY = Math.max(0.08, Math.abs(Math.cos(blinkProgress * Math.PI)));
                    leftEye.scale.y = scaleY;
                    rightEye.scale.y = scaleY;
                } else {
                    leftEye.scale.y = 1;
                    rightEye.scale.y = 1;
                    blinkTimer = 0;
                    nextBlink = 2.5 + Math.random() * 2.8;
                }
            }

            if (waveTimer > 0) {
                waveTimer -= dt;
                const waveAngle = -2.25 + Math.sin(elapsed * 14) * 0.35;
                rightArm.rotation.z = THREE.MathUtils.lerp(rightArm.rotation.z, waveAngle, 0.18);
                rightArm.rotation.x = THREE.MathUtils.lerp(rightArm.rotation.x, -0.25, 0.18);
                headGroup.rotation.z = THREE.MathUtils.lerp(headGroup.rotation.z, 0.1, 0.1);
            } else {
                rightArm.rotation.z = THREE.MathUtils.lerp(rightArm.rotation.z, Math.sin(elapsed * 2) * 0.05, 0.1);
                rightArm.rotation.x = THREE.MathUtils.lerp(rightArm.rotation.x, 0, 0.1);
                headGroup.rotation.z = THREE.MathUtils.lerp(headGroup.rotation.z, 0, 0.08);
            }
            leftArm.rotation.z = -Math.sin(elapsed * 2) * 0.05;
        }

        renderer.render(scene, camera);
    }

    onResize();
    animate();
});
</script>
@endpush
