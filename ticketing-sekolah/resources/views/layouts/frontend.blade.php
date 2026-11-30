<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Helpdesk AI Sekolah')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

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
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FFFFFF;
            color: #09090B;
            overflow-x: hidden;
        }
        h1, h2, h3, h4 {
            font-family: 'Outfit', sans-serif;
        }
        .dot-grid {
            background-image: radial-gradient(#e4e4e7 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased min-h-screen flex flex-col bg-white text-zinc-950 selection:bg-zinc-900 selection:text-white">

    <!-- Minimal Clean Navbar -->
    <header class="sticky top-0 z-50 bg-white/85 backdrop-blur-md border-b border-zinc-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="w-8 h-8 rounded-lg bg-zinc-950 text-white flex items-center justify-center text-xs font-bold shadow-2xs group-hover:bg-emerald-600 transition-colors">
                    <i class="fas fa-robot"></i>
                </div>
                <span class="font-display font-extrabold text-lg tracking-tight text-zinc-950">
                    Helpdesk<span class="text-emerald-600">.AI</span>
                </span>
                <span class="hidden sm:inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-[11px] font-semibold text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Online
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-1 text-sm font-medium text-zinc-600">
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg hover:text-zinc-950 hover:bg-zinc-100/80 transition-colors">Beranda</a>
                <a href="{{ route('home') }}#lacak" class="px-3 py-1.5 rounded-lg hover:text-zinc-950 hover:bg-zinc-100/80 transition-colors">Lacak Tiket</a>
                <a href="{{ route('home') }}#divisi" class="px-3 py-1.5 rounded-lg hover:text-zinc-950 hover:bg-zinc-100/80 transition-colors">3 Divisi</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="https://t.me/lapwik_bot" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 transition-colors">
                    <i class="fab fa-telegram text-sm"></i>
                    <span>Lapor Bot</span>
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-white bg-zinc-950 hover:bg-zinc-800 transition-colors shadow-2xs">
                    <span>Admin</span>
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Ultra-Minimal Footer -->
    <footer class="border-t border-zinc-200/80 bg-zinc-50/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
            <div class="flex items-center gap-2">
                <span class="font-display font-bold text-zinc-900">Helpdesk<span class="text-emerald-600">.AI</span></span>
                <span>•</span>
                <span>SMK Wikrama Bogor</span>
            </div>
            <div class="flex items-center gap-4">
                <span>Sarpras</span>
                <span>•</span>
                <span>Keamanan</span>
                <span>•</span>
                <span>Kesiswaan &amp; BK</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
