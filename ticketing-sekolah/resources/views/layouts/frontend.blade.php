<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Layanan Sarana & Prasarana Sekolah')</title>
    
    <!-- Typography: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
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
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FFFFFF;
            color: #1c1917;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            color: #1c1917;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col selection:bg-emerald-500 selection:text-white bg-white text-stone-900">

    <!-- Clean, Air-filled Navbar (No visual clutter) -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-stone-200/80 transition-all">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Brand Identity -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-stone-900 text-white flex items-center justify-center text-base font-bold shadow-xs group-hover:bg-emerald-700 transition-colors">
                        <i class="fas fa-screwdriver-wrench"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-display font-extrabold text-xl tracking-tight text-stone-900">
                                SARPRAS<span class="text-emerald-600 font-bold">.</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-[11px] font-semibold text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Layanan Aktif
                            </span>
                        </div>
                        <p class="text-xs text-stone-500 font-normal">
                            Portal Pemeliharaan Fasilitas Sekolah
                        </p>
                    </div>
                </a>

                <!-- Essential Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold text-stone-900 hover:text-emerald-700 transition-colors">
                        Beranda
                    </a>
                    <a href="{{ route('home') }}#lacak" class="px-3.5 py-2 rounded-lg text-sm font-medium text-stone-600 hover:text-stone-900 transition-colors">
                        Lacak Tiket
                    </a>
                    <a href="{{ route('home') }}#alur" class="px-3.5 py-2 rounded-lg text-sm font-medium text-stone-600 hover:text-stone-900 transition-colors">
                        Alur Layanan
                    </a>
                    <a href="{{ route('home') }}#kategori" class="px-3.5 py-2 rounded-lg text-sm font-medium text-stone-600 hover:text-stone-900 transition-colors">
                        Kategori Fasilitas
                    </a>
                </nav>

                <!-- Clean Actions -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="https://wa.me/628970893030?text=Halo%20Sarpras,%20saya%20ingin%20melaporkan%20kerusakan%20fasilitas" target="_blank" class="px-4 py-2 rounded-xl text-sm font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition-all flex items-center gap-2">
                        <i class="fab fa-whatsapp text-base"></i>
                        <span>Lapor via WA</span>
                    </a>
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-medium text-stone-600 hover:text-stone-900 hover:bg-stone-100 transition-all flex items-center gap-1.5">
                        <i class="fas fa-lock text-xs text-stone-400"></i>
                        <span>Login Petugas</span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden">
                    <button id="mobile-menu-btn" type="button" class="p-2 rounded-lg text-stone-600 hover:text-stone-900 hover:bg-stone-100 focus:outline-none" aria-label="Menu Utama">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden md:hidden px-4 pt-3 pb-6 space-y-2 border-t border-stone-200 bg-white">
            <a href="{{ route('home') }}" class="block px-3.5 py-2 rounded-lg text-sm font-semibold text-stone-900 bg-stone-50">Beranda</a>
            <a href="{{ route('home') }}#lacak" class="block px-3.5 py-2 rounded-lg text-sm font-medium text-stone-600 hover:text-stone-900 hover:bg-stone-50">Lacak Tiket</a>
            <a href="{{ route('home') }}#alur" class="block px-3.5 py-2 rounded-lg text-sm font-medium text-stone-600 hover:text-stone-900 hover:bg-stone-50">Alur Layanan</a>
            <a href="{{ route('home') }}#kategori" class="block px-3.5 py-2 rounded-lg text-sm font-medium text-stone-600 hover:text-stone-900 hover:bg-stone-50">Kategori Fasilitas</a>
            <div class="pt-3 border-t border-stone-200 flex flex-col gap-2">
                <a href="https://wa.me/628970893030?text=Halo%20Sarpras,%20saya%20ingin%20melaporkan%20kerusakan%20fasilitas" target="_blank" class="w-full py-2.5 px-4 rounded-xl text-center text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors flex items-center justify-center gap-2">
                    <i class="fab fa-whatsapp text-lg"></i>
                    <span>Lapor Kerusakan via WhatsApp</span>
                </a>
                <a href="{{ route('login') }}" class="w-full py-2 px-4 rounded-xl text-center text-xs font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 transition-colors">
                    Login Petugas Sarpras
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Clean, Spacious Minimalist Footer -->
    <footer class="mt-24 border-t border-stone-200 bg-[#FAFAF9] text-stone-600">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                <!-- Col 1: Identity & Purpose -->
                <div class="md:col-span-6 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-stone-900 text-white flex items-center justify-center text-sm font-bold">
                            <i class="fas fa-screwdriver-wrench"></i>
                        </div>
                        <span class="font-display font-bold text-lg text-stone-900 tracking-tight">
                            SARPRAS<span class="text-emerald-600">.SEKOLAH</span>
                        </span>
                    </div>
                    <p class="text-sm text-stone-500 leading-relaxed max-w-md">
                        Sistem pelaporan dan pemeliharaan fasilitas sekolah terpadu. Membantu menjaga kenyamanan ruang belajar, laboratorium komputer CBT, dan sarana penunjang lainnya.
                    </p>
                    <p class="text-xs text-stone-400">
                        &copy; {{ date('Y') }} Biro Sarana & Prasarana Sekolah. Seluruh hak cipta dilindungi.
                    </p>
                </div>

                <!-- Col 2: Fast Links -->
                <div class="md:col-span-3 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-stone-900 font-display">Akses Cepat</p>
                    <ul class="space-y-2 text-sm text-stone-500">
                        <li><a href="#lacak" class="hover:text-stone-900 transition-colors">Lacak Status Tiket</a></li>
                        <li><a href="#alur" class="hover:text-stone-900 transition-colors">Standar Prosedur (SOP)</a></li>
                        <li><a href="#kategori" class="hover:text-stone-900 transition-colors">Klasifikasi Fasilitas</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-stone-900 transition-colors">Portal Masuk Petugas</a></li>
                    </ul>
                </div>

                <!-- Col 3: Direct Hotline -->
                <div class="md:col-span-3 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-stone-900 font-display">Hotline & Sekretariat</p>
                    <ul class="space-y-2.5 text-sm text-stone-500">
                        <li class="flex items-center gap-2">
                            <i class="fab fa-whatsapp text-emerald-600"></i>
                            <a href="https://wa.me/628970893030" target="_blank" class="hover:text-stone-900 transition-colors">+62 897-0893-030 (Bot WA)</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-clock text-stone-400"></i>
                            <span>Senin - Jumat (07.00 - 16.00 WIB)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-location-dot text-stone-400"></i>
                            <span>Ruang Sarpras Gedung Pusat</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Toggle Script -->
    <script>
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
