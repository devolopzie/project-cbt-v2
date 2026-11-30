<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Helpdesk.AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAFAFA;
            background-image: radial-gradient(#e4e4e7 1px, transparent 1px);
            background-size: 24px 24px;
            color: #09090B;
        }
        h1, h2 { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-zinc-900 selection:text-white">

    <div class="bg-white border border-zinc-200 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-7 sm:p-9 max-w-md w-full">

        <div class="text-center mb-7">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-zinc-950 text-white text-base mb-3 shadow-xs">
                <i class="fas fa-robot"></i>
            </a>
            <h1 class="text-2xl font-extrabold text-zinc-950 tracking-tight">Masuk Workspace</h1>
            <p class="text-zinc-500 text-xs mt-1">Panel Admin Multi-Divisi</p>
        </div>

        @if($errors->any())
            <div class="mb-5 px-3.5 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-center gap-2">
                <i class="fas fa-circle-exclamation text-rose-500"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-zinc-700 mb-1.5">Email</label>
                <input type="email" name="email" id="email" required
                    class="w-full bg-white border border-zinc-300 rounded-xl py-2.5 px-3.5 text-sm text-zinc-950 placeholder-zinc-400 focus:outline-none focus:border-zinc-950 focus:ring-2 focus:ring-zinc-950/10 transition-all"
                    placeholder="superadmin@wikrama.sch.id" value="{{ old('email') }}">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-zinc-700 mb-1.5">Password</label>
                <input type="password" name="password" id="password" required
                    class="w-full bg-white border border-zinc-300 rounded-xl py-2.5 px-3.5 text-sm text-zinc-950 placeholder-zinc-400 focus:outline-none focus:border-zinc-950 focus:ring-2 focus:ring-zinc-950/10 transition-all"
                    placeholder="••••••••">
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white font-semibold text-sm transition-colors cursor-pointer">
                Masuk
            </button>
        </form>

        <!-- Quick Demo Switcher (RBAC) -->
        <div class="mt-6 pt-5 border-t border-zinc-200">
            <div class="flex items-center justify-between mb-2.5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-zinc-500">Quick Demo Switcher</span>
                <span class="text-[10px] font-mono text-zinc-400">password123</span>
            </div>

            <div class="grid grid-cols-2 gap-2">
                @php
                    $demoButtons = [
                        ['email' => 'superadmin@wikrama.sch.id', 'title' => 'Super Admin', 'sub' => 'Semua Divisi', 'icon' => 'fa-crown', 'color' => 'text-amber-600 bg-amber-50 border-amber-200'],
                        ['email' => 'sarpras@wikrama.sch.id', 'title' => 'Sarpras', 'sub' => 'Fasilitas & Aset', 'icon' => 'fa-screwdriver-wrench', 'color' => 'text-emerald-600 bg-emerald-50 border-emerald-200'],
                        ['email' => 'keamanan@wikrama.sch.id', 'title' => 'Keamanan', 'sub' => 'Lost & Found', 'icon' => 'fa-shield-halved', 'color' => 'text-sky-600 bg-sky-50 border-sky-200'],
                        ['email' => 'kesiswaan@wikrama.sch.id', 'title' => 'BK / Kesiswaan', 'sub' => 'Aduan Rahasia', 'icon' => 'fa-lock', 'color' => 'text-rose-600 bg-rose-50 border-rose-200'],
                    ];
                @endphp

                @foreach($demoButtons as $btn)
                <form method="POST" action="{{ route('login.demo') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ $btn['email'] }}">
                    <button type="submit" class="w-full text-left p-2.5 rounded-xl bg-white hover:bg-zinc-50 border border-zinc-200 hover:border-zinc-400 transition-all cursor-pointer flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg border {{ $btn['color'] }} flex items-center justify-center shrink-0">
                            <i class="fas {{ $btn['icon'] }} text-[11px]"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-zinc-900 truncate">{{ $btn['title'] }}</div>
                            <div class="text-[10px] text-zinc-500 truncate">{{ $btn['sub'] }}</div>
                        </div>
                    </button>
                </form>
                @endforeach
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between text-xs text-zinc-500">
            <a href="{{ route('home') }}" class="hover:text-zinc-950 transition-colors">← Beranda</a>
            <a href="{{ route('register') }}" class="hover:text-zinc-950 transition-colors">Daftar Warga →</a>
        </div>
    </div>

</body>
</html>
