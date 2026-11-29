<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - Helpdesk AI Terpadu Sekolah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        adm: {
                            bg: '#18201A',
                            card: '#202A22',
                            border: '#324035',
                            hover: '#28342B',
                            text: '#F2F5F0',
                            muted: '#92A294',
                        },
                        sage: {
                            100: '#ebf0e9',
                            200: '#C7D3C0',
                            500: '#8FA28A',
                            600: '#6D8269',
                            700: '#52664F',
                            800: '#3D4C3A',
                            900: '#2A3528',
                        },
                        gold: {
                            400: '#d5bc84',
                            500: '#C8A96B',
                            600: '#A48548',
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
            background-color: #18201A;
            color: #F2F5F0;
            overflow-x: hidden;
        }
        h1, h2, h3 {
            font-family: 'Outfit', sans-serif;
        }
        .admin-login-card {
            background-color: #202A22;
            border: 1px solid #324035;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative selection:bg-sage-600 selection:text-cream">

    <div class="fixed inset-0 pointer-events-none overflow-hidden opacity-30">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-sage-800 rounded-full blur-[100px]"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-sage-900 rounded-full blur-[100px]"></div>
    </div>

    <div class="admin-login-card p-8 sm:p-10 rounded-2xl shadow-2xl max-w-lg w-full relative z-10">

        <div class="text-center mb-7">
            <div class="w-14 h-14 rounded-xl bg-sage-900 border border-sage-700/60 flex items-center justify-center mx-auto mb-4 shadow-md text-gold-500">
                <i class="fas fa-shield-halved text-2xl"></i>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-cream tracking-tight font-display">Helpdesk AI Terpadu</h1>
            <p class="text-adm-muted text-xs sm:text-sm mt-1.5">Portal Admin Multi-Divisi — Sarpras, Keamanan, &amp; Kesiswaan/BK</p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-950/60 border border-red-800/60 text-red-200 text-xs flex items-center gap-3">
                <i class="fas fa-circle-exclamation text-red-400 text-sm flex-shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-sage-200 mb-2 uppercase tracking-wider">Email Akun</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-sage-500 text-sm">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <input type="email" name="email" id="email" required
                        class="w-full bg-[#18201A] border border-adm-border rounded-xl py-3 pl-10 pr-4 text-sm text-cream placeholder-[#5a6b5c] focus:outline-none focus:border-sage-500 focus:ring-1 focus:ring-sage-500 transition-colors"
                        placeholder="superadmin@wikrama.sch.id" value="{{ old('email') }}">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-sage-200 mb-2 uppercase tracking-wider">Kata Sandi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-sage-500 text-sm">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input type="password" name="password" id="password" required
                        class="w-full bg-[#18201A] border border-adm-border rounded-xl py-3 pl-10 pr-4 text-sm text-cream placeholder-[#5a6b5c] focus:outline-none focus:border-sage-500 focus:ring-1 focus:ring-sage-500 transition-colors"
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-sage-700 hover:bg-sage-600 text-cream font-bold text-sm tracking-wide transition-colors border border-sage-600 shadow-lg cursor-pointer flex items-center justify-center gap-2">
                <i class="fas fa-right-to-bracket"></i>
                <span>Masuk ke Panel Admin</span>
            </button>
        </form>

        <!-- Quick Demo Switcher (4 Akun RBAC) -->
        <div class="mt-7 pt-6 border-t border-adm-border">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold-400">
                    <i class="fas fa-bolt mr-1"></i> Quick Demo Switcher (RBAC)
                </span>
                <span class="text-[10px] font-mono text-adm-muted">Pass: password123</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                @php
                    $demoButtons = [
                        ['email' => 'superadmin@wikrama.sch.id', 'title' => 'Super Admin', 'desc' => 'Semua Divisi + Oper Tiket', 'icon' => 'fa-crown', 'accent' => 'text-gold-400 border-gold-600/40'],
                        ['email' => 'sarpras@wikrama.sch.id', 'title' => 'Admin Sarpras', 'desc' => 'Fasilitas & Aset Sekolah', 'icon' => 'fa-screwdriver-wrench', 'accent' => 'text-emerald-400 border-emerald-700/40'],
                        ['email' => 'keamanan@wikrama.sch.id', 'title' => 'Admin Keamanan', 'desc' => 'Lost & Found Sekolah', 'icon' => 'fa-shield-cat', 'accent' => 'text-sky-400 border-sky-700/40'],
                        ['email' => 'kesiswaan@wikrama.sch.id', 'title' => 'Admin BK/Kesiswaan', 'desc' => 'Aduan Rahasia & Konseling', 'icon' => 'fa-user-lock', 'accent' => 'text-rose-400 border-rose-700/40'],
                    ];
                @endphp

                @foreach($demoButtons as $btn)
                <form method="POST" action="{{ route('login.demo') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ $btn['email'] }}">
                    <button type="submit" class="w-full text-left p-3 rounded-xl bg-[#18201A] hover:bg-adm-hover border {{ $btn['accent'] }} transition-colors cursor-pointer group">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-adm-card border border-adm-border flex items-center justify-center shrink-0">
                                <i class="fas {{ $btn['icon'] }} text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-cream truncate group-hover:text-gold-400 transition-colors">{{ $btn['title'] }}</div>
                                <div class="text-[10px] text-adm-muted truncate">{{ $btn['desc'] }}</div>
                            </div>
                        </div>
                    </button>
                </form>
                @endforeach
            </div>
        </div>

        <div class="mt-6 text-center text-xs text-adm-muted flex items-center justify-between">
            <a href="{{ route('home') }}" class="hover:text-cream transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> Beranda Publik
            </a>
            <a href="{{ route('register') }}" class="hover:text-cream transition-colors">
                Daftar Akun Warga <i class="fas fa-user-plus ml-1"></i>
            </a>
        </div>
    </div>

</body>
</html>
