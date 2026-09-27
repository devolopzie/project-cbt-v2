<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - Portal Admin SARPRAS</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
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

    <!-- Subtle Background Pattern / Ambient (Formal & Solid, Non-heavy) -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden opacity-30">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-sage-800 rounded-full blur-[100px]"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-sage-900 rounded-full blur-[100px]"></div>
    </div>

    <div class="admin-login-card p-8 sm:p-10 rounded-2xl shadow-2xl max-w-md w-full relative z-10">
        
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-xl bg-sage-900 border border-sage-700/60 flex items-center justify-center mx-auto mb-4 shadow-md text-gold-500">
                <i class="fas fa-shield-halved text-2xl"></i>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-cream tracking-tight font-display">Portal Admin Sarpras</h1>
            <p class="text-adm-muted text-xs sm:text-sm mt-1.5">Masuk untuk mengelola dan memproses tiket perbaikan</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-950/60 border border-red-800/60 text-red-200 text-xs flex items-center gap-3">
                <i class="fas fa-circle-exclamation text-red-400 text-sm flex-shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            
            <div>
                <label for="email" class="block text-xs font-semibold text-sage-200 mb-2 uppercase tracking-wider">Email Akun</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-sage-500 text-sm">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <input type="email" name="email" id="email" required 
                        class="w-full bg-[#18201A] border border-adm-border rounded-xl py-3 pl-10 pr-4 text-sm text-cream placeholder-[#5a6b5c] focus:outline-none focus:border-sage-500 focus:ring-1 focus:ring-sage-500 transition-colors" 
                        placeholder="admin@sekolah.com" value="{{ old('email', 'admin@sekolah.com') }}">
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
                        placeholder="••••••••" value="admin123">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 px-6 rounded-xl font-bold text-sm text-cream bg-sage-700 hover:bg-sage-600 border border-sage-600 active:scale-[0.99] transition-all duration-150 flex items-center justify-center gap-2 shadow-lg shadow-black/20">
                    <span>Masuk ke Dashboard</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </button>
            </div>
        </form>

        <!-- Quick Demo Hint & Back to Front -->
        <!-- <div class="mt-8 pt-6 border-t border-adm-border flex flex-col items-center gap-3 text-xs text-adm-muted">
            <div class="bg-[#18201A] px-3.5 py-2.5 rounded-lg border border-adm-border text-[11px] text-center w-full flex items-center justify-center gap-1.5">
                <span class="text-adm-muted">Akun Demo Default:</span>
                <span class="text-gold-500 font-mono font-semibold">admin@sekolah.com</span>
                <span class="text-adm-muted">/</span>
                <span class="text-gold-500 font-mono font-semibold">admin123</span>
            </div>
            
            <a href="{{ route('home') }}" class="text-adm-muted hover:text-sage-200 transition-colors flex items-center gap-2 mt-3 font-medium">
                <i class="fas fa-arrow-left text-[11px]"></i>
                <span>Kembali ke Beranda Utama</span>
            </a>
        </div> -->

    </div>

</body>
</html>
