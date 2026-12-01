<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Helpdesk.AI - Sistem Pelaporan Sekolah Universal')</title>

    <!-- Google Fonts: Outfit, Plus Jakarta Sans, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome 6.5.1 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Tailwind CSS CDN + Custom Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        obsidian: '#09090B',
                        surface: '#12121A',
                        accent: {
                            DEFAULT: '#8B5CF6',
                            soft: '#A78BFA',
                        },
                        divisi: {
                            sapras: '#F59E0B',
                            bk: '#8B5CF6',
                            kesiswaan: '#10B981',
                            keamanan: '#F43F5E',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        html.lenis, html.lenis body {
            height: auto;
        }
        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #09090B;
            color: #FAFAFA;
            line-height: 1.6;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, .font-display {
            font-family: 'Outfit', sans-serif;
            letter-spacing: -0.025em;
        }

        /* Accessible Interaction Affordances & Focus Ring (R-32, R-39) */
        a[href],
        button:not(:disabled),
        [role="button"]:not([aria-disabled="true"]),
        select:not(:disabled),
        summary,
        label[for] {
            cursor: pointer;
        }
        button:disabled,
        [aria-disabled="true"] {
            cursor: not-allowed;
            opacity: 0.55;
        }
        a:focus-visible,
        button:focus-visible,
        [role="button"]:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 2px solid #A78BFA;
            outline-offset: 3px;
        }

        /* Subtle Full-Viewport Cinema Film Grain Overlay */
        .film-grain-overlay {
            position: fixed;
            inset: 0;
            z-index: 60;
            pointer-events: none;
            opacity: 0.04;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 240 240' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            background-repeat: repeat;
            background-size: 240px 240px;
        }

        /* Manual 3D Flip Utilities (SKILL.md) */
        .perspective-1000 {
            perspective: 1200px;
        }
        .preserve-3d {
            transform-style: preserve-3d;
        }
        .backface-hidden {
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        .rotate-y-180 {
            transform: rotateY(180deg);
        }

        /* Primary High-Contrast CTA */
        .cta-primary {
            background-color: #FFFFFF;
            color: #09090B;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, background-color 0.2s ease;
        }
        .cta-primary:hover {
            background-color: #F4F4F5;
            box-shadow: 0 0 32px rgba(139, 92, 246, 0.45);
            transform: translateY(-2px);
        }
        .cta-primary:active {
            transform: translateY(0);
        }

        /* Division Card Hover Lift + Color-Keyed Glow */
        .divisi-card-wrap {
            transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .divisi-card-wrap:hover {
            transform: translateY(-10px);
        }
        .divisi-card-wrap:hover .divisi-face-front {
            box-shadow: var(--divisi-hover-glow);
            border-color: var(--divisi-border-hover);
        }

        @media (prefers-reduced-motion: reduce) {
            .divisi-card-wrap,
            .flip-card-inner,
            .cta-primary {
                transition: none !important;
            }
            .divisi-card-wrap:hover,
            .cta-primary:hover {
                transform: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased min-h-screen flex flex-col bg-obsidian text-[#FAFAFA] overflow-x-hidden selection:bg-[#8B5CF6] selection:text-white">

    <!-- Skip to Main Content (R-32) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[70] focus:px-4 focus:py-2.5 focus:rounded-lg focus:bg-white focus:text-[#09090B] focus:font-bold focus:text-sm">
        Lewati ke konten utama
    </a>

    <!-- Subtle Cinema Film Grain Overlay -->
    <div class="film-grain-overlay" aria-hidden="true"></div>

    <!-- Floating Glassmorphism Navbar (Single Glass Accent Element) -->
    <header class="fixed top-4 inset-x-0 z-50 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto rounded-2xl bg-[#12121A]/80 backdrop-blur-xl border border-white/[0.08] px-4 sm:px-6 h-16 flex items-center justify-between shadow-[0_12px_36px_rgba(0,0,0,0.45)]">
            <!-- Left: Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-h-[44px] group">
                <span class="w-8 h-8 rounded-lg bg-[#8B5CF6]/20 border border-[#8B5CF6]/45 text-[#A78BFA] flex items-center justify-center text-xs group-hover:bg-[#8B5CF6] group-hover:text-white transition-colors" aria-hidden="true">
                    <i class="fas fa-shield-halved"></i>
                </span>
                <span class="font-display font-extrabold text-lg text-[#FAFAFA]">
                    Helpdesk<span class="text-[#A78BFA]">.AI</span>
                </span>
            </a>

            <!-- Center: Quick Nav -->
            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1 text-sm font-medium text-[#A1A1AA]">
                <a href="{{ route('home') }}#alur" data-lenis-scroll="#alur" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-xl hover:text-[#FAFAFA] hover:bg-white/[0.05] transition-colors">Alur</a>
                <a href="{{ route('home') }}#divisi" data-lenis-scroll="#divisi" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-xl hover:text-[#FAFAFA] hover:bg-white/[0.05] transition-colors">Divisi</a>
                <a href="{{ route('home') }}#lacak" data-lenis-scroll="#lacak" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-xl hover:text-[#FAFAFA] hover:bg-white/[0.05] transition-colors">Lacak Laporan</a>
            </nav>

            <!-- Right: Auth, Primary CTA & Mobile Toggle -->
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-3.5 py-2.5 min-h-[44px] rounded-xl text-sm font-medium text-[#A1A1AA] hover:text-[#FAFAFA] hover:bg-white/[0.05] transition-colors">
                    Masuk
                </a>
                <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer" class="cta-primary px-4 py-2.5 min-h-[44px] rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-2">
                    <span>Lapor Sekarang</span>
                </a>
                <button type="button" id="mobile-nav-toggle" aria-expanded="false" aria-controls="mobile-nav-panel" aria-label="Buka menu navigasi" class="md:hidden w-11 h-11 rounded-xl border border-white/10 text-[#FAFAFA] hover:bg-white/[0.06] inline-flex items-center justify-center transition-colors">
                    <i class="fas fa-bars text-sm" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Panel -->
        <div id="mobile-nav-panel" class="hidden md:hidden max-w-6xl mx-auto mt-2 rounded-2xl bg-[#12121A] border border-white/10 p-3 shadow-2xl">
            <nav aria-label="Navigasi mobile" class="flex flex-col gap-1 text-sm font-medium text-[#D4D4D8]">
                <a href="{{ route('home') }}#alur" data-lenis-scroll="#alur" class="mobile-nav-link px-4 py-3 min-h-[44px] rounded-xl hover:bg-white/[0.06] hover:text-[#FAFAFA] transition-colors">Alur &amp; Privasi</a>
                <a href="{{ route('home') }}#divisi" data-lenis-scroll="#divisi" class="mobile-nav-link px-4 py-3 min-h-[44px] rounded-xl hover:bg-white/[0.06] hover:text-[#FAFAFA] transition-colors">Empat Divisi</a>
                <a href="{{ route('home') }}#lacak" data-lenis-scroll="#lacak" class="mobile-nav-link px-4 py-3 min-h-[44px] rounded-xl hover:bg-white/[0.06] hover:text-[#FAFAFA] transition-colors">Lacak Laporan</a>
                <div class="my-1 border-t border-white/[0.08]"></div>
                <a href="{{ route('login') }}" class="px-4 py-3 min-h-[44px] rounded-xl hover:bg-white/[0.06] hover:text-[#FAFAFA] transition-colors">Masuk Portal Admin</a>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-grow">
        @yield('content')
    </main>

    <!-- Minimalist Dark Editorial Footer -->
    <footer class="border-t border-white/10 bg-[#09090B] pt-16 pb-12 relative z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-white/[0.08]">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-[#8B5CF6]/20 border border-[#8B5CF6]/40 text-[#A78BFA] flex items-center justify-center text-xs" aria-hidden="true">
                            <i class="fas fa-shield-halved"></i>
                        </span>
                        <span class="font-display font-extrabold text-lg text-[#FAFAFA]">Helpdesk<span class="text-[#A78BFA]">.AI</span></span>
                    </div>
                    <p class="text-sm text-[#A1A1AA] max-w-sm">
                        Sistem pelaporan terpadu SMK Wikrama Bogor dengan klasifikasi divisi otomatis dan perlindungan privasi pelapor.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-3 text-sm">
                    <h2 class="font-display font-bold text-[#FAFAFA] text-sm">Navigasi Cepat</h2>
                    <ul class="space-y-2 text-[#A1A1AA]">
                        <li><a href="{{ route('home') }}#alur" data-lenis-scroll="#alur" class="hover:text-[#FAFAFA] transition-colors py-1 inline-block">Alur &amp; Privasi</a></li>
                        <li><a href="{{ route('home') }}#divisi" data-lenis-scroll="#divisi" class="hover:text-[#FAFAFA] transition-colors py-1 inline-block">4 Divisi Laporan</a></li>
                        <li><a href="{{ route('home') }}#lacak" data-lenis-scroll="#lacak" class="hover:text-[#FAFAFA] transition-colors py-1 inline-block">Lacak Status Tiket</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#FAFAFA] transition-colors py-1 inline-block">Portal Admin</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-3 text-sm">
                    <h2 class="font-display font-bold text-[#FAFAFA] text-sm">Kontak Darurat Sekolah</h2>
                    <ul class="space-y-2.5 text-[#A1A1AA]">
                        <li class="flex items-center gap-2.5">
                            <i class="fab fa-telegram text-[#A78BFA] w-4" aria-hidden="true"></i>
                            <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer" class="hover:text-[#FAFAFA] font-mono text-xs sm:text-sm">@lapwik_bot (Bot 24 Jam)</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-phone-volume text-[#F43F5E] w-4" aria-hidden="true"></i>
                            <span class="font-mono text-xs sm:text-sm">(0251) 8242411 | Pos Siaga Sekolah</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-location-dot text-[#10B981] w-4" aria-hidden="true"></i>
                            <span>Jl. Raya Wangun, Kota Bogor</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#A1A1AA]">
                <span>&copy; {{ date('Y') }} SMK Wikrama Bogor. Sistem Pelaporan Sekolah Universal.</span>
                <span class="font-mono text-[#A78BFA]">Sapras / BK / Kesiswaan / Keamanan</span>
            </div>
        </div>
    </footer>

    <!-- GSAP + ScrollTrigger & Lenis Smooth Scroll via CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Mobile Navigation Menu Toggle (Keyboard & Escape Support)
            const mobileBtn = document.getElementById('mobile-nav-toggle');
            const mobilePanel = document.getElementById('mobile-nav-panel');
            if (mobileBtn && mobilePanel) {
                function setMenuOpen(isOpen) {
                    mobilePanel.classList.toggle('hidden', !isOpen);
                    mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    mobileBtn.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
                    const icon = mobileBtn.querySelector('i');
                    if (icon) {
                        icon.className = isOpen ? 'fas fa-xmark text-base' : 'fas fa-bars text-sm';
                    }
                }

                mobileBtn.addEventListener('click', function () {
                    const isCurrentlyOpen = !mobilePanel.classList.contains('hidden');
                    setMenuOpen(!isCurrentlyOpen);
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && !mobilePanel.classList.contains('hidden')) {
                        setMenuOpen(false);
                        mobileBtn.focus();
                    }
                });

                mobilePanel.querySelectorAll('.mobile-nav-link').forEach(function (link) {
                    link.addEventListener('click', function () {
                        setMenuOpen(false);
                    });
                });
            }

            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
            }

            if (!prefersReducedMotion && typeof Lenis !== 'undefined') {
                const lenis = new Lenis({
                    duration: 1.1,
                    smoothWheel: true,
                });

                if (typeof ScrollTrigger !== 'undefined') {
                    lenis.on('scroll', ScrollTrigger.update);
                }

                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);

                document.querySelectorAll('[data-lenis-scroll]').forEach(function (anchor) {
                    anchor.addEventListener('click', function (e) {
                        const targetSel = anchor.getAttribute('data-lenis-scroll');
                        const targetEl = targetSel ? document.querySelector(targetSel) : null;
                        if (targetEl && window.location.pathname === '/') {
                            e.preventDefault();
                            lenis.scrollTo(targetEl, { offset: -88 });
                        }
                    });
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
