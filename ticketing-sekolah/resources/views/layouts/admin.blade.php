<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Helpdesk.AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAFAFA;
            color: #09090B;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
        .saas-card {
            background-color: #FFFFFF;
            border: 1px solid #E4E4E7;
            border-radius: 1rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.03);
        }
        .custom-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: #D4D4D8;
            border-radius: 9999px;
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased min-h-screen flex flex-col md:flex-row bg-zinc-50 text-zinc-950 selection:bg-zinc-900 selection:text-white">

    <!-- Clean White Sidebar -->
    <aside id="admin-sidebar" class="w-full md:w-60 bg-white border-r border-zinc-200 flex-shrink-0 flex-col hidden md:flex z-30">
        <div class="h-16 px-5 border-b border-zinc-200 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-zinc-950 text-white flex items-center justify-center text-xs font-bold">
                    <i class="fas fa-robot"></i>
                </div>
                <div>
                    <span class="font-display font-extrabold text-base tracking-tight text-zinc-950 block leading-none">
                        Helpdesk<span class="text-emerald-600">.AI</span>
                    </span>
                    <span class="text-[11px] text-zinc-500 font-medium">Workspace</span>
                </div>
            </a>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto custom-scroll">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-zinc-100 text-zinc-950 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}">
                <i class="fas fa-inbox w-4 text-center {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-zinc-400' }}"></i>
                <span>Overview</span>
            </a>

            <a href="{{ route('tiket.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('tiket.*') ? 'bg-zinc-100 text-zinc-950 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}">
                <i class="fas fa-ticket-simple w-4 text-center {{ request()->routeIs('tiket.*') ? 'text-emerald-600' : 'text-zinc-400' }}"></i>
                <span>Tiket</span>
            </a>

            <a href="{{ route('warga.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('warga.*') ? 'bg-zinc-100 text-zinc-950 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}">
                <i class="fas fa-user-group w-4 text-center {{ request()->routeIs('warga.*') ? 'text-emerald-600' : 'text-zinc-400' }}"></i>
                <span>Warga</span>
            </a>

            <a href="{{ route('log_pesan.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('log_pesan.*') ? 'bg-zinc-100 text-zinc-950 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}">
                <i class="fas fa-bolt w-4 text-center {{ request()->routeIs('log_pesan.*') ? 'text-emerald-600' : 'text-zinc-400' }}"></i>
                <span>Log AI</span>
            </a>

            <a href="{{ route('statistik') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('statistik') ? 'bg-zinc-100 text-zinc-950 font-semibold' : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}">
                <i class="fas fa-chart-simple w-4 text-center {{ request()->routeIs('statistik') ? 'text-emerald-600' : 'text-zinc-400' }}"></i>
                <span>Analitik</span>
            </a>
        </nav>

        <div class="p-3 border-t border-zinc-200 space-y-2">
            <div class="flex items-center gap-2.5 px-2 py-1.5">
                <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-zinc-950 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[11px] text-emerald-700 font-medium truncate">
                        @if(auth()->user()?->isSuperAdmin())
                            Super Admin
                        @else
                            {{ auth()->user()?->department?->name ?? 'Admin Divisi' }}
                        @endif
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-semibold text-zinc-600 hover:text-rose-600 hover:bg-rose-50 border border-zinc-200 hover:border-rose-200 transition-colors flex items-center justify-center gap-2 cursor-pointer">
                    <i class="fas fa-arrow-right-from-bracket text-[11px]"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        <!-- Minimal Topbar -->
        <header class="h-16 bg-white/90 backdrop-blur-md border-b border-zinc-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button type="button" onclick="document.getElementById('admin-sidebar').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg text-zinc-600 hover:bg-zinc-100">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>@yield('title', 'Overview')</span>
                </span>
            </div>

            <div class="flex items-center gap-3">
                <span id="live-clock" class="hidden sm:inline-block font-mono text-xs text-zinc-500"></span>
                <a href="{{ route('home') }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-xs font-semibold text-zinc-700 flex items-center gap-1.5 transition-colors">
                    <span>Web Publik</span>
                    <i class="fas fa-arrow-up-right-from-square text-[10px] text-zinc-400"></i>
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                    <i class="fas fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
                    <i class="fas fa-circle-exclamation text-rose-600"></i>
                    <span>{{ session('error') ?? $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function updateClock() {
            const el = document.getElementById('live-clock');
            if (!el) return;
            const now = new Date();
            el.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
        }
        updateClock();
        setInterval(updateClock, 15000);
    </script>
    @stack('scripts')
</body>
</html>
