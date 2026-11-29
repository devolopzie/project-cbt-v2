<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Helpdesk AI Terpadu Sekolah</title>
    
    <!-- Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons & Chart.js -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Tailwind CSS with Formal Admin Palette (Dark Forest, Solid, No Heavy Blur) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        adm: {
                            bg: '#18201A',      /* Canvas Gelap Formal */
                            sidebar: '#131A15', /* Sidebar Solid */
                            card: '#202A22',    /* Card Solid Tanpa Blur */
                            border: '#324035',  /* Garis Batas Tegas */
                            hover: '#28342B',   /* Hover Row */
                            text: '#F2F5F0',    /* Teks Kontras Tinggi */
                            muted: '#92A294',   /* Teks Sekunder */
                        },
                        sage: {
                            100: '#ebf0e9',
                            200: '#C7D3C0',
                            500: '#8FA28A',
                            600: '#6D8269',
                            700: '#52664F',     /* Sage Pekat */
                            800: '#3D4C3A',     /* Sage Sangat Pekat */
                            900: '#2A3528',
                        },
                        gold: {
                            400: '#d5bc84',
                            500: '#C8A96B',
                            600: '#A48548',     /* Gold Pekat */
                            700: '#846835',
                        },
                        cream: '#F7F4ED',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
        /* Solid Card (NO backdrop blur for fast, lightweight rendering) */
        .admin-glass, .admin-card {
            background-color: #FFFFFF;
            border: 1px solid #C7D3C0;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        html.dark .admin-glass, html.dark .admin-card {
            background-color: #202A22;
            border: 1px solid #324035;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.25);
        }
        .custom-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: #47584B;
            border-radius: 9999px;
        }
    </style>
    <script>
        if (localStorage.getItem('color-theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="antialiased min-h-screen flex flex-col md:flex-row overflow-hidden bg-stone-100 dark:bg-adm-bg text-stone-900 dark:text-adm-text transition-colors duration-200">
    
    <!-- Sidebar Formal (Solid, No Flashy Blurs) -->
    <aside class="w-full md:w-64 bg-white dark:bg-adm-sidebar border-r border-stone-200 dark:border-adm-border flex-shrink-0 flex flex-col hidden md:flex z-30 transition-colors duration-200">
        <!-- Brand Header -->
        <div class="p-5 border-b border-stone-200 dark:border-adm-border flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-sage-700 text-white flex items-center justify-center font-bold text-lg shadow-xs">
                    <i class="fas fa-shield-halved text-gold-400"></i>
                </div>
                <div>
                    <h1 class="font-display font-extrabold text-lg text-stone-900 dark:text-adm-text leading-tight tracking-tight">
                        HELPDESK<span class="text-sage-500">.AI</span>
                    </h1>
                    <p class="text-xs text-stone-600 dark:text-stone-300 font-medium">Multi-Divisi Sekolah</p>
                </div>
            </a>
        </div>

        <!-- Navigation Links (Clean, High Contrast, No Side-Tab Clichés) -->
        <div class="flex-1 px-3 py-5 space-y-1.5 custom-scroll overflow-y-auto">
            <div class="px-3 pb-2 text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-300 font-display">
                MENU UTAMA
            </div>
            
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'bg-sage-800 text-white shadow-xs' : 'text-stone-700 dark:text-stone-300 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-adm-hover' }}">
                <i class="fas fa-table-columns text-base w-5 text-center {{ request()->routeIs('dashboard') ? 'text-gold-400' : 'text-stone-500 dark:text-stone-400' }}"></i>
                <span>Pusat Kendali</span>
            </a>

            <a href="{{ route('tiket.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('tiket.*') ? 'bg-sage-800 text-white shadow-xs' : 'text-stone-700 dark:text-stone-300 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-adm-hover' }}">
                <i class="fas fa-ticket-simple text-base w-5 text-center {{ request()->routeIs('tiket.*') ? 'text-gold-400' : 'text-stone-500 dark:text-stone-400' }}"></i>
                <span>Data Tiket</span>
            </a>

            <a href="{{ route('warga.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('warga.*') ? 'bg-sage-800 text-white shadow-xs' : 'text-stone-700 dark:text-stone-300 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-adm-hover' }}">
                <i class="fas fa-users-gear text-base w-5 text-center {{ request()->routeIs('warga.*') ? 'text-gold-400' : 'text-stone-500 dark:text-stone-400' }}"></i>
                <span>Direktori Warga</span>
            </a>

            <a href="{{ route('log_pesan.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('log_pesan.*') ? 'bg-sage-800 text-white shadow-xs' : 'text-stone-700 dark:text-stone-300 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-adm-hover' }}">
                <i class="far fa-comments text-base w-5 text-center {{ request()->routeIs('log_pesan.*') ? 'text-gold-400' : 'text-stone-500 dark:text-stone-400' }}"></i>
                <span>Log Pesan AI</span>
            </a>

            <a href="{{ route('statistik') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ request()->routeIs('statistik') ? 'bg-sage-800 text-white shadow-xs' : 'text-stone-700 dark:text-stone-300 hover:text-stone-900 dark:hover:text-white hover:bg-stone-100 dark:hover:bg-adm-hover' }}">
                <i class="fas fa-chart-pie text-base w-5 text-center {{ request()->routeIs('statistik') ? 'text-gold-400' : 'text-stone-500 dark:text-stone-400' }}"></i>
                <span>Analitik & Laporan</span>
            </a>
        </div>

        <!-- User Profile & Logout Area (Clean Flat Integration, No Nested Cards) -->
        <div class="p-4 border-t border-stone-200 dark:border-adm-border">
            <div class="flex items-center gap-3 mb-3 px-1">
                <div class="w-8 h-8 rounded-lg bg-sage-700 text-white flex items-center justify-center font-bold text-xs shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs sm:text-sm font-bold text-stone-900 dark:text-adm-text truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[11px] text-gold-500 dark:text-gold-400 font-semibold truncate">
                        @if(auth()->user()?->isSuperAdmin())
                            Super Admin (Semua Divisi)
                        @else
                            Divisi {{ auth()->user()?->department?->name ?? 'Unit' }}
                        @endif
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:hover:bg-rose-900/60 dark:text-rose-300 border border-rose-200 dark:border-rose-900/50 transition-colors">
                    <i class="fas fa-arrow-right-from-bracket text-xs"></i>
                    <span>Keluar Sesi</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <!-- Solid Topbar Header -->
        <header class="h-16 bg-white dark:bg-adm-card border-b border-stone-200 dark:border-adm-border flex items-center justify-between px-4 md:px-8 z-20 transition-colors duration-200">
            <!-- Left Info -->
            <div class="flex items-center gap-4">
                <div class="md:hidden flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="font-display font-bold text-stone-900 dark:text-adm-text">
                        SARPRAS<span class="text-sage-500">.SEKOLAH</span>
                    </a>
                </div>
                
                <div class="hidden sm:flex items-center gap-2 text-xs text-stone-600 dark:text-stone-300 font-medium">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Dispatcher & Database: Aktif</span>
                </div>
            </div>

            <!-- Right Quick Actions -->
            <div class="flex items-center gap-3">
                <div class="hidden lg:flex text-xs text-stone-700 dark:text-stone-300 font-medium bg-stone-100 dark:bg-adm-bg px-3 py-1.5 rounded-lg border border-stone-200 dark:border-adm-border">
                    <i class="far fa-clock mr-1.5 text-sage-500"></i>
                    <span id="live-clock">{{ date('d M Y') }}</span>
                </div>

                <!-- Theme Toggle Button -->
                <button id="theme-toggle" type="button" class="text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-adm-hover focus:outline-none rounded-lg text-sm p-2 transition-colors">
                    <i id="theme-toggle-dark-icon" class="fas fa-moon hidden"></i>
                    <i id="theme-toggle-light-icon" class="fas fa-sun hidden"></i>
                </button>

                <!-- Shortcut to Frontend -->
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg bg-stone-100 dark:bg-adm-bg hover:bg-stone-200 dark:hover:bg-adm-hover text-stone-700 dark:text-stone-200 border border-stone-200 dark:border-adm-border transition-colors">
                    <i class="fas fa-external-link-alt text-xs text-sage-500"></i>
                    <span>Lihat Web Depan</span>
                </a>

                <!-- Mobile Navigation Links -->
                <div class="flex md:hidden items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="p-2 text-stone-600 dark:text-adm-muted"><i class="fas fa-ticket"></i></a>
                    <a href="{{ route('statistik') }}" class="p-2 text-stone-600 dark:text-adm-muted"><i class="fas fa-chart-pie"></i></a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="p-2 text-rose-400"><i class="fas fa-arrow-right-from-bracket"></i></button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Scrollable Body Content -->
        <main class="flex-1 overflow-y-auto p-4 md:p-8 bg-stone-100 dark:bg-adm-bg custom-scroll space-y-6 transition-colors duration-200">
            @if(session('success'))
                <div class="admin-card rounded-xl p-4 border border-emerald-600/40 bg-emerald-950/40 flex items-center justify-between text-emerald-200 text-sm">
                    <div class="flex items-center gap-2.5">
                        <i class="fas fa-circle-check text-emerald-400 text-base"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="admin-card rounded-xl p-4 border border-rose-600/40 bg-rose-950/40 text-rose-200 text-sm space-y-1">
                    <div class="flex items-center gap-2 font-bold mb-1">
                        <i class="fas fa-triangle-exclamation text-rose-400"></i>
                        <span>Perhatian: Terdapat kesalahan input</span>
                    </div>
                    <ul class="list-disc pl-6 text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    <!-- Live Clock & Theme Script -->
    <script>
        function updateClock() {
            const now = new Date();
            const options = { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
            const el = document.getElementById('live-clock');
            if (el) {
                el.innerText = now.toLocaleDateString('id-ID', options) + ' WIB';
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (localStorage.getItem('color-theme') === 'light') {
            themeToggleDarkIcon.classList.remove('hidden');
        } else {
            themeToggleLightIcon.classList.remove('hidden');
        }

        var themeToggleBtn = document.getElementById('theme-toggle');
        themeToggleBtn.addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
