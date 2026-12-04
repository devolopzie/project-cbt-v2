<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aduanku.AI - Portal Pelaporan Terpadu SMK Wikrama Bogor')</title>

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
                        navy: {
                            DEFAULT: '#0F172A',
                            brand: '#1E3A8A',
                            royal: '#1D4ED8',
                        },
                        surface: {
                            DEFAULT: '#F8FAFC',
                            subtle: '#F1F5F9',
                        },
                        divisi: {
                            sapras: '#B45309',
                            bk: '#4338CA',
                            kesiswaan: '#047857',
                            keamanan: '#BE123C',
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
            background-color: #FFFFFF;
            color: #0F172A;
            line-height: 1.65;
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
            outline: 2px solid #1D4ED8;
            outline-offset: 3px;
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

        /* Primary Institutional CTA */
        .cta-primary {
            background-color: #1E3A8A;
            color: #FFFFFF;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, background-color 0.2s ease;
        }
        .cta-primary:hover {
            background-color: #1D4ED8;
            box-shadow: 0 12px 26px -8px rgba(29, 78, 216, 0.42);
            transform: translateY(-1px);
        }
        .cta-primary:active {
            transform: translateY(0);
        }

        /* Subtle Architectural Backgrounds & Smooth Motion */
        .bg-dot-grid {
            background-image: radial-gradient(#CBD5E1 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .bg-blueprint-dark {
            background-color: #0F172A;
            background-image:
                linear-gradient(to right, rgba(148, 163, 184, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.08) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .card-elevate {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.25s ease;
        }
        .card-elevate:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px -14px rgba(15, 23, 42, 0.12);
        }
        .reveal-up {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-up.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        @media (prefers-reduced-motion: reduce) {
            .reveal-up {
                opacity: 1;
                transform: none;
                transition: none;
            }
            .card-elevate:hover {
                transform: none;
            }
        }

        /* Division Card Hover Lift + Subtle Color-Keyed Shadow */
        .divisi-card-wrap {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .divisi-card-wrap:hover {
            transform: translateY(-8px);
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
<body class="antialiased min-h-screen flex flex-col bg-white text-[#0F172A] overflow-x-hidden selection:bg-[#1D4ED8] selection:text-white">

    <!-- Skip to Main Content (R-32) -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[70] focus:px-4 focus:py-2.5 focus:rounded-lg focus:bg-[#1E3A8A] focus:text-white focus:font-bold focus:text-sm">
        Lewati ke konten utama
    </a>

    <!-- Formal Institutional Header / Navbar -->
    <header class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/90">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">
            <!-- Left: Institutional Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-h-[44px] group shrink-0">
                <span class="w-10 h-10 rounded-xl bg-[#1E3A8A] text-white flex items-center justify-center text-sm shadow-sm group-hover:bg-[#1D4ED8] transition-colors" aria-hidden="true">
                    <i class="fas fa-shield-halved"></i>
                </span>
                <div class="leading-tight">
                    <span class="font-display font-extrabold text-lg text-[#0F172A] block">
                        Aduanku<span class="text-[#1D4ED8]">.AI</span>
                    </span>
                    <span class="text-[11px] font-medium text-[#475569] block">SMK Wikrama Bogor</span>
                </div>
            </a>

            <!-- Center: Quick Nav -->
            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1 text-sm font-semibold text-[#475569]">
                <a href="{{ route('home') }}#about" data-lenis-scroll="#about" class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg hover:text-[#0F172A] hover:bg-slate-100 transition-colors">Tentang</a>
                <a href="{{ route('home') }}#divisi" data-lenis-scroll="#divisi" class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg hover:text-[#0F172A] hover:bg-slate-100 transition-colors">Divisi</a>
                <a href="{{ route('home') }}#alur" data-lenis-scroll="#alur" class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg hover:text-[#0F172A] hover:bg-slate-100 transition-colors">Alur Layanan</a>
                <a href="{{ route('home') }}#lacak" data-lenis-scroll="#lacak" class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg hover:text-[#0F172A] hover:bg-slate-100 transition-colors">Lacak Tiket</a>
                <a href="{{ route('barang_hilang') }}" class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg transition-colors {{ request()->routeIs('barang_hilang') ? 'text-[#1D4ED8] bg-blue-50' : 'hover:text-[#0F172A] hover:bg-slate-100' }}">Barang Hilang</a>
            </nav>

            <!-- Right: Auth, Primary CTA & Mobile Toggle -->
            <div class="flex items-center gap-2.5">
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-semibold text-[#334155] border border-slate-300 hover:border-slate-400 hover:bg-slate-50 transition-colors">
                    Portal Admin
                </a>
                <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer" class="cta-primary px-4 py-2.5 min-h-[44px] rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-2">
                    <span>Lapor Sekarang</span>
                </a>
                <button type="button" id="mobile-nav-toggle" aria-expanded="false" aria-controls="mobile-nav-panel" aria-label="Buka menu navigasi" class="md:hidden w-11 h-11 rounded-xl border border-slate-300 text-[#0F172A] hover:bg-slate-100 inline-flex items-center justify-center transition-colors">
                    <i class="fas fa-bars text-sm" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Panel -->
        <div id="mobile-nav-panel" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 shadow-lg">
            <nav aria-label="Navigasi mobile" class="flex flex-col gap-1 text-sm font-semibold text-[#334155]">
                <a href="{{ route('home') }}#about" data-lenis-scroll="#about" class="mobile-nav-link px-3.5 py-3 min-h-[44px] rounded-lg hover:bg-slate-100 hover:text-[#0F172A] transition-colors">Tentang Sistem</a>
                <a href="{{ route('home') }}#divisi" data-lenis-scroll="#divisi" class="mobile-nav-link px-3.5 py-3 min-h-[44px] rounded-lg hover:bg-slate-100 hover:text-[#0F172A] transition-colors">Empat Divisi Layanan</a>
                <a href="{{ route('home') }}#alur" data-lenis-scroll="#alur" class="mobile-nav-link px-3.5 py-3 min-h-[44px] rounded-lg hover:bg-slate-100 hover:text-[#0F172A] transition-colors">Alur &amp; Privasi</a>
                <a href="{{ route('home') }}#lacak" data-lenis-scroll="#lacak" class="mobile-nav-link px-3.5 py-3 min-h-[44px] rounded-lg hover:bg-slate-100 hover:text-[#0F172A] transition-colors">Lacak Status Tiket</a>
                <a href="{{ route('barang_hilang') }}" class="mobile-nav-link px-3.5 py-3 min-h-[44px] rounded-lg hover:bg-slate-100 hover:text-[#0F172A] transition-colors">Barang Hilang (Sarpras)</a>
                <div class="my-1 border-t border-slate-200"></div>
                <a href="{{ route('login') }}" class="px-3.5 py-3 min-h-[44px] rounded-lg text-[#1E3A8A] hover:bg-blue-50 transition-colors">Masuk Portal Admin</a>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-grow pt-[72px]">
        @yield('content')
    </main>

    <!-- Formal Institutional Footer -->
    <footer class="border-t border-slate-200 bg-[#F8FAFC] pt-16 pb-12 relative z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-slate-200">
                <div class="md:col-span-5 space-y-3.5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#1E3A8A] text-white flex items-center justify-center text-xs" aria-hidden="true">
                            <i class="fas fa-shield-halved"></i>
                        </span>
                        <div class="leading-tight">
                            <span class="font-display font-extrabold text-lg text-[#0F172A] block">Aduanku<span class="text-[#1D4ED8]">.AI</span></span>
                            <span class="text-[11px] font-medium text-[#475569] block">SMK Wikrama Bogor</span>
                        </div>
                    </div>
                    <p class="text-sm text-[#475569] max-w-sm leading-relaxed">
                        Portal resmi layanan pelaporan dan tindak lanjut terpadu warga SMK Wikrama Bogor dengan klasifikasi divisi otomatis serta jaminan kerahasiaan data pelapor.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-3 text-sm">
                    <h2 class="font-display font-bold text-[#0F172A] text-sm">Navigasi Portal</h2>
                    <ul class="space-y-2 text-[#475569]">
                        <li><a href="{{ route('home') }}#about" data-lenis-scroll="#about" class="hover:text-[#1D4ED8] transition-colors py-1 inline-block">Tentang Aduanku.AI</a></li>
                        <li><a href="{{ route('home') }}#divisi" data-lenis-scroll="#divisi" class="hover:text-[#1D4ED8] transition-colors py-1 inline-block">4 Divisi Layanan</a></li>
                        <li><a href="{{ route('home') }}#alur" data-lenis-scroll="#alur" class="hover:text-[#1D4ED8] transition-colors py-1 inline-block">Alur &amp; Privasi</a></li>
                        <li><a href="{{ route('home') }}#lacak" data-lenis-scroll="#lacak" class="hover:text-[#1D4ED8] transition-colors py-1 inline-block">Lacak Status Tiket</a></li>
                        <li><a href="{{ route('barang_hilang') }}" class="hover:text-[#1D4ED8] transition-colors py-1 inline-block">Barang Hilang (Sarpras)</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#1D4ED8] transition-colors py-1 inline-block">Portal Admin</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-3 text-sm">
                    <h2 class="font-display font-bold text-[#0F172A] text-sm">Kontak Resmi &amp; Pos Siaga</h2>
                    <ul class="space-y-2.5 text-[#475569]">
                        <li class="flex items-center gap-2.5">
                            <i class="fab fa-telegram text-[#1D4ED8] w-4" aria-hidden="true"></i>
                            <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer" class="hover:text-[#1D4ED8] font-mono text-xs sm:text-sm">@lapwik_bot (Bot 24 Jam)</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-phone-volume text-[#BE123C] w-4" aria-hidden="true"></i>
                            <span class="font-mono text-xs sm:text-sm">(0251) 8242411 | Pos Siaga Sekolah</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-location-dot text-[#047857] w-4" aria-hidden="true"></i>
                            <span>Jl. Raya Wangun, Kel. Sindangsari, Kota Bogor</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#475569]">
                <span>&copy; {{ date('Y') }} SMK Wikrama Bogor. Sistem Pelaporan Sekolah Universal.</span>
                <span class="font-mono font-medium text-[#1E3A8A]">Sapras / BK / Kesiswaan / Keamanan</span>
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

            // Smooth reveal-on-scroll for .reveal-up blocks
            const revealEls = document.querySelectorAll('.reveal-up');
            if (revealEls.length > 0) {
                if (prefersReducedMotion || !('IntersectionObserver' in window)) {
                    revealEls.forEach(el => el.classList.add('is-visible'));
                } else {
                    const io = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                io.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.12 });
                    revealEls.forEach(el => io.observe(el));
                }
            }

            if (!prefersReducedMotion && typeof Lenis !== 'undefined') {
                const lenis = new Lenis({
                    duration: 1.05,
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
                            lenis.scrollTo(targetEl, { offset: -80 });
                        }
                    });
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
