<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aduanku.AI - Portal Pelaporan Terpadu SMK Wikrama Bogor')</title>

    <!-- Google Fonts: Oswald, Montserrat, Outfit, Plus Jakarta Sans, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&family=Oswald:wght@400;500;600;700&family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome 6.5.1 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Tailwind CSS CDN + Custom Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Montserrat', '"Plus Jakarta Sans"', 'sans-serif'],
                        arch: ['Oswald', 'Outfit', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        arch: {
                            bg: '#272727',
                            rail: '#202020',
                            card: '#2F2F2F',
                            gold: '#C5A47E',
                            goldHover: '#D4B692',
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
            font-family: 'Montserrat', 'Plus Jakarta Sans', sans-serif;
            background-color: #272727;
            color: #F8FAFC;
            line-height: 1.65;
            overflow-x: hidden;
        }
        .font-arch {
            font-family: 'Oswald', 'Outfit', sans-serif;
        }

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
            outline: 2px solid #C5A47E;
            outline-offset: 3px;
        }

        /* Architectural Gold & Charcoal CTA */
        .cta-primary {
            background-color: #C5A47E;
            color: #181818;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, background-color 0.2s ease;
        }
        .cta-primary:hover {
            background-color: #D4B692;
            box-shadow: 0 12px 26px -8px rgba(197, 164, 126, 0.38);
            transform: translateY(-1px);
        }

        /* Vertical architectural grid lines */
        .arch-grid-lines {
            background-image: linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 25% 100%;
        }

        /* Clipped image typography for signature stat */
        .arch-text-clip {
            background-size: cover;
            background-position: center;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Shared page utility classes (also used on /barang-hilang) */
        .bg-dot-grid {
            background-image: radial-gradient(#CBD5E1 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .card-elevate {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.25s ease;
        }
        .card-elevate:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px -14px rgba(0, 0, 0, 0.35);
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
    </style>
    @stack('styles')
</head>
<body class="antialiased min-h-screen flex flex-col bg-[#272727] text-slate-100 selection:bg-[#C5A47E] selection:text-[#181818]">

    <!-- Architectural Top Navbar -->
    <header class="fixed top-0 inset-x-0 z-50 bg-[#202020]/90 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center min-h-[44px] group shrink-0">
                <div class="leading-tight">
                    <span class="font-arch font-bold text-lg tracking-wider uppercase text-white block">
                        aduanku<span class="text-[#C5A47E]">.ai</span>
                    </span>
                    <span class="text-[10px] font-mono tracking-widest uppercase text-slate-400 block">SMK Wikrama Bogor</span>
                </div>
            </a>

            <!-- Center Spaced Uppercase Links -->
            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-300">
                <a href="{{ route('home') }}" class="py-2 transition-colors {{ request()->routeIs('home') ? 'text-[#C5A47E]' : 'hover:text-[#C5A47E]' }}">Beranda</a>
                <a href="{{ route('home') }}#about" data-lenis-scroll="#about" class="py-2 hover:text-[#C5A47E] transition-colors">Tentang</a>
                <a href="{{ route('home') }}#alur" data-lenis-scroll="#alur" class="py-2 hover:text-[#C5A47E] transition-colors">Alur Pelaporan</a>
                <a href="{{ route('barang_hilang') }}" class="py-2 transition-colors {{ request()->routeIs('barang_hilang') ? 'text-[#C5A47E]' : 'hover:text-[#C5A47E]' }}">Barang Hilang</a>
                <a href="{{ route('home') }}#lacak" data-lenis-scroll="#lacak" class="py-2 hover:text-[#C5A47E] transition-colors">Lacak Tiket</a>
            </nav>

            <!-- Right Controls -->
            <div class="flex items-center gap-2.5">
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-4 py-2 min-h-[40px] rounded-full text-[11px] font-bold uppercase tracking-widest text-slate-200 border border-white/20 hover:border-[#C5A47E] hover:text-[#C5A47E] transition-colors">
                    Admin
                </a>
                <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer" class="cta-primary px-4 py-2 min-h-[40px] rounded-full text-[11px] font-bold uppercase tracking-widest inline-flex items-center gap-1.5">
                    <span>Lapor</span>
                    <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
                </a>
                <button type="button" id="mobile-nav-toggle" aria-expanded="false" aria-controls="mobile-nav-panel" aria-label="Buka menu navigasi" class="md:hidden w-10 h-10 rounded-lg border border-white/20 text-white hover:border-[#C5A47E] inline-flex items-center justify-center transition-colors">
                    <i class="fas fa-bars text-sm" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Panel -->
        <div id="mobile-nav-panel" class="hidden md:hidden border-t border-white/10 bg-[#202020] px-4 py-3 shadow-2xl">
            <nav aria-label="Navigasi mobile" class="flex flex-col gap-1 text-xs font-semibold uppercase tracking-widest text-slate-200">
                <a href="{{ route('home') }}" class="mobile-nav-link px-3 py-3 min-h-[44px] rounded-lg hover:bg-white/5 hover:text-[#C5A47E]">Beranda</a>
                <a href="{{ route('home') }}#about" data-lenis-scroll="#about" class="mobile-nav-link px-3 py-3 min-h-[44px] rounded-lg hover:bg-white/5 hover:text-[#C5A47E]">Tentang Aduanku.AI</a>
                <a href="{{ route('home') }}#alur" data-lenis-scroll="#alur" class="mobile-nav-link px-3 py-3 min-h-[44px] rounded-lg hover:bg-white/5 hover:text-[#C5A47E]">Alur Pelaporan</a>
                <a href="{{ route('barang_hilang') }}" class="mobile-nav-link px-3 py-3 min-h-[44px] rounded-lg hover:bg-white/5 hover:text-[#C5A47E]">Barang Hilang (Sarpras)</a>
                <a href="{{ route('home') }}#lacak" data-lenis-scroll="#lacak" class="mobile-nav-link px-3 py-3 min-h-[44px] rounded-lg hover:bg-white/5 hover:text-[#C5A47E]">Lacak Status Tiket</a>
                <div class="my-1 border-t border-white/10"></div>
                <a href="{{ route('login') }}" class="px-3 py-3 min-h-[44px] rounded-lg text-[#C5A47E] hover:bg-white/5">Masuk Portal Admin</a>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-grow pt-[72px]">
        @yield('content')
    </main>

    <!-- Architectural Dark Footer -->
    <footer class="border-t border-white/10 bg-[#202020] py-12 relative z-10 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-white/10">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="font-arch font-bold text-xl tracking-wider uppercase text-white">aduanku<span class="text-[#C5A47E]">.ai</span></span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-400 max-w-sm leading-relaxed">
                        Portal resmi layanan pelaporan dan penanganan terpadu warga SMK Wikrama Bogor berbasis AI Smart Router dan perlindungan privasi penuh.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2.5 text-xs uppercase tracking-widest">
                    <h2 class="font-arch font-semibold text-[#C5A47E] text-sm">Navigasi</h2>
                    <ul class="space-y-2 text-slate-300">
                        <li><a href="{{ route('home') }}#about" data-lenis-scroll="#about" class="hover:text-[#C5A47E] transition-colors">About Aduanku.AI</a></li>
                        <li><a href="{{ route('home') }}#alur" data-lenis-scroll="#alur" class="hover:text-[#C5A47E] transition-colors">Alur Pelaporan</a></li>
                        <li><a href="{{ route('barang_hilang') }}" class="hover:text-[#C5A47E] transition-colors">Barang Hilang</a></li>
                        <li><a href="{{ route('home') }}#lacak" data-lenis-scroll="#lacak" class="hover:text-[#C5A47E] transition-colors">Lacak Tiket</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#C5A47E] transition-colors">Portal Admin</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-2.5 text-xs sm:text-sm">
                    <h2 class="font-arch font-semibold text-[#C5A47E] text-sm uppercase tracking-widest">Kontak &amp; Pos Siaga</h2>
                    <ul class="space-y-2 text-slate-300">
                        <li class="flex items-center gap-2.5">
                            <i class="fab fa-telegram text-[#C5A47E] w-4" aria-hidden="true"></i>
                            <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer" class="hover:text-[#C5A47E] font-mono">@lapwik_bot (Bot 24 Jam)</a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-phone-volume text-[#C5A47E] w-4" aria-hidden="true"></i>
                            <span class="font-mono">(0251) 8242411 | Pos Siaga Sekolah</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-location-dot text-[#C5A47E] w-4" aria-hidden="true"></i>
                            <span>Jl. Raya Wangun, Kel. Sindangsari, Kota Bogor</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <span>&copy; {{ date('Y') }} SMK Wikrama Bogor. Aduanku.AI Multi-Divisi.</span>
                <span class="font-mono text-[#C5A47E]">Sarpras / Keamanan / Kesiswaan &amp; BK</span>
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

            const mobileBtn = document.getElementById('mobile-nav-toggle');
            const mobilePanel = document.getElementById('mobile-nav-panel');
            if (mobileBtn && mobilePanel) {
                function setMenuOpen(isOpen) {
                    mobilePanel.classList.toggle('hidden', !isOpen);
                    mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    const icon = mobileBtn.querySelector('i');
                    if (icon) icon.className = isOpen ? 'fas fa-xmark text-base' : 'fas fa-bars text-sm';
                }

                mobileBtn.addEventListener('click', () => setMenuOpen(mobilePanel.classList.contains('hidden')));
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !mobilePanel.classList.contains('hidden')) {
                        setMenuOpen(false);
                        mobileBtn.focus();
                    }
                });
                mobilePanel.querySelectorAll('.mobile-nav-link').forEach((link) => {
                    link.addEventListener('click', () => setMenuOpen(false));
                });
            }

            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
            }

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
                const lenis = new Lenis({ duration: 1.05, smoothWheel: true });
                if (typeof ScrollTrigger !== 'undefined') lenis.on('scroll', ScrollTrigger.update);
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
                            lenis.scrollTo(targetEl, { offset: -72 });
                        }
                    });
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
