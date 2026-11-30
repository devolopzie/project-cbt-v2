<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Warga — Helpdesk.AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAFAFA;
            background-image: radial-gradient(#e4e4e7 1px, transparent 1px);
            background-size: 24px 24px;
            color: #09090B;
        }
        h1 { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-zinc-900 selection:text-white">

    <div class="bg-white border border-zinc-200 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-7 sm:p-9 max-w-md w-full">

        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-zinc-950 text-white text-base mb-3">
                <i class="fas fa-user-plus"></i>
            </a>
            <h1 class="text-2xl font-extrabold text-zinc-950 tracking-tight">Daftar Akun Warga</h1>
            <p class="text-zinc-500 text-xs mt-1">Siswa &amp; warga sekolah</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Nama Anda"
                    class="w-full bg-white border {{ $errors->has('name') ? 'border-rose-400' : 'border-zinc-300' }} rounded-xl py-2.5 px-3.5 text-sm text-zinc-950 focus:outline-none focus:border-zinc-950">
                @error('name')<p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1">Email</label>
                <input type="email" name="email" required value="{{ old('email') }}" placeholder="nama@wikrama.sch.id"
                    class="w-full bg-white border {{ $errors->has('email') ? 'border-rose-400' : 'border-zinc-300' }} rounded-xl py-2.5 px-3.5 text-sm text-zinc-950 focus:outline-none focus:border-zinc-950">
                @error('email')<p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="Minimal 8 karakter"
                    class="w-full bg-white border {{ $errors->has('password') ? 'border-rose-400' : 'border-zinc-300' }} rounded-xl py-2.5 px-3.5 text-sm text-zinc-950 focus:outline-none focus:border-zinc-950">
                @error('password')<p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi password"
                    class="w-full bg-white border border-zinc-300 rounded-xl py-2.5 px-3.5 text-sm text-zinc-950 focus:outline-none focus:border-zinc-950">
            </div>

            <button type="submit" class="w-full py-2.5 px-4 mt-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white font-semibold text-sm transition-colors cursor-pointer">
                Buat Akun
            </button>
        </form>

        <div class="mt-6 flex items-center justify-between text-xs text-zinc-500">
            <a href="{{ route('home') }}" class="hover:text-zinc-950 transition-colors">← Beranda</a>
            <a href="{{ route('login') }}" class="hover:text-zinc-950 transition-colors">Masuk Admin →</a>
        </div>
    </div>

</body>
</html>
