@extends('layouts.frontend')

@section('title', 'Barang Hilang (Sarpras) - Aduanku.AI SMK Wikrama Bogor')

@section('content')
<div class="bg-[#FFFFFF] py-10 sm:py-12 min-h-[calc(100vh-4.5rem)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

        {{-- 1. HERO BANNER ATAS (Kaya Reference Layout) --}}
        <section aria-label="Banner Barang Hilang Sarpras"
                 class="relative overflow-hidden rounded-2xl bg-[#1E3A8A] text-white shadow-md min-h-[300px] sm:min-h-[340px] flex items-center">
            <img src="{{ asset('images/lost-found-banner.jpg') }}" alt="" aria-hidden="true"
                 class="absolute inset-0 w-full h-full object-cover object-right pointer-events-none select-none">
            <div class="absolute inset-0 bg-gradient-to-r from-[#1E3A8A] via-[#1E3A8A]/85 to-[#1D4ED8]/25 pointer-events-none" aria-hidden="true"></div>

            <div class="relative z-10 max-w-xl p-7 sm:p-11 space-y-4">
                <span class="inline-block font-mono text-[11px] font-semibold uppercase tracking-wider text-blue-200">
                    Divisi Sarpras / Lost &amp; Found
                </span>
                <h1 class="font-display font-extrabold text-3xl sm:text-4xl leading-tight text-white">
                    Pusat Informasi Barang Hilang
                </h1>
                <p class="text-sm text-blue-100 leading-relaxed">
                    Semua laporan kehilangan barang di lingkungan SMK Wikrama Bogor yang masuk ke Divisi Sarana &amp; Prasarana otomatis tampil di halaman ini untuk memudahkan pencarian dan klaim kepemilikan.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="https://t.me/lapwik_bot" target="_blank" rel="noopener noreferrer"
                       class="px-5 py-2.5 min-h-[44px] rounded-xl bg-[#2563EB] hover:bg-blue-500 text-white text-xs sm:text-sm font-bold inline-flex items-center gap-2 shadow-sm transition-colors">
                        <i class="fab fa-telegram" aria-hidden="true"></i>
                        <span>Lapor Barang Hilang</span>
                    </a>
                    <a href="#daftar-barang"
                       class="px-5 py-2.5 min-h-[44px] rounded-xl border border-white/40 hover:border-white hover:bg-white/10 text-white text-xs sm:text-sm font-semibold inline-flex items-center transition-colors">
                        Lihat Daftar ({{ $totalBarangHilang }})
                    </a>
                </div>
            </div>
        </section>

        {{-- 2. BARANG HILANG TERBARU (3-Column Light Cards) --}}
        <section id="daftar-barang" class="space-y-6 scroll-mt-24">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-[#0F172A]">Barang Hilang Terbaru</h2>
                    <p class="text-xs sm:text-sm text-[#475569] mt-0.5">
                        Menampilkan {{ $tickets->count() }} laporan dari Divisi Sarpras
                        @if($statusFilter === 'belum') (Status: Belum Ditemukan) @elseif($statusFilter === 'selesai') (Status: Sudah Ditemukan) @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <form action="{{ route('barang_hilang') }}" method="GET" class="flex items-center gap-2">
                        @if($statusFilter)
                            <input type="hidden" name="status" value="{{ $statusFilter }}">
                        @endif
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari barang / lokasi..."
                               class="min-h-[40px] w-44 sm:w-56 px-3.5 rounded-xl bg-[#F1F5F9] border border-slate-200 text-xs sm:text-sm text-[#0F172A] focus:outline-none focus:bg-white focus:border-[#2563EB]">
                        <button type="submit" class="px-4 min-h-[40px] rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-bold transition-colors">
                            Cari
                        </button>
                    </form>
                    <a href="{{ route('barang_hilang') }}"
                       class="px-4 min-h-[40px] rounded-xl bg-[#1E3A8A] hover:bg-[#1D4ED8] text-white text-xs font-bold inline-flex items-center transition-colors">
                        Semua Laporan
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($tickets as $ticket)
                @php
                    $detail = $ticket->lostFoundDetail;
                    $itemName = $detail?->nama_barang ?: 'Barang Hilang';
                    $isFound = $ticket->status === 'selesai' || ($detail?->claim_status === 'claimed');
                    $fotoPath = $ticket->foto ?? $ticket->attachments->first()?->file_path;
                    $lowerName = mb_strtolower($itemName);
                    $itemIcon = match (true) {
                        str_contains($lowerName, 'tumbler') || str_contains($lowerName, 'botol') => 'fa-bottle-water',
                        str_contains($lowerName, 'dompet') => 'fa-wallet',
                        str_contains($lowerName, 'kunci') => 'fa-key',
                        str_contains($lowerName, 'helm') => 'fa-helmet-safety',
                        str_contains($lowerName, 'hp') || str_contains($lowerName, 'handphone') => 'fa-mobile-screen-button',
                        str_contains($lowerName, 'laptop') => 'fa-laptop',
                        str_contains($lowerName, 'tas') => 'fa-bag-shopping',
                        default => 'fa-box-open',
                    };
                @endphp
                <article class="card-elevate rounded-2xl bg-[#F1F5F9] border border-slate-200/80 p-6 flex flex-col justify-between gap-5">
                    <div class="h-44 rounded-xl bg-white/80 border border-slate-200/70 flex items-center justify-center overflow-hidden relative">
                        @if($fotoPath)
                            <img src="{{ asset('storage/' . $fotoPath) }}" alt="{{ $itemName }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-20 h-20 rounded-2xl bg-blue-50 border border-blue-200/70 text-[#1E3A8A] flex items-center justify-center text-3xl" aria-hidden="true">
                                <i class="fas {{ $itemIcon }}"></i>
                            </div>
                        @endif
                        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $isFound ? 'bg-emerald-50 text-[#047857] border-emerald-200' : 'bg-amber-50 text-[#B45309] border-amber-200' }}">
                            {{ $isFound ? 'Sudah Ditemukan' : 'Belum Ditemukan' }}
                        </span>
                    </div>

                    <div class="space-y-1.5">
                        <p class="text-xs text-[#475569]">
                            {{ $detail?->lokasi_kejadian ?: ($ticket->lokasi ?? $ticket->ruangan ?? 'Area Sekolah') }} &middot; {{ $ticket->created_at?->format('d M Y') }}
                        </p>
                        <h3 class="font-display font-extrabold text-lg text-[#0F172A] leading-snug">
                            {{ $itemName }}
                        </h3>
                        <p class="text-xs text-[#475569] line-clamp-2">
                            {{ $detail?->ciri_barang ?: ($ticket->masalah_baku ?: $ticket->masalah_asli) }}
                        </p>
                        <div class="pt-2 flex items-center justify-between">
                            <span class="font-mono text-xs font-bold {{ $isFound ? 'text-[#047857]' : 'text-[#2563EB]' }}">
                                {{ $ticket->kode_tiket }}
                            </span>
                            <a href="{{ route('lacak_tiket', ['ticket_id' => $ticket->id]) }}#lacak" class="text-xs font-bold text-[#1E3A8A] hover:text-[#2563EB]">
                                Cek Detail &rsaquo;
                            </a>
                        </div>
                    </div>
                </article>
                @empty
                <div class="col-span-full rounded-2xl bg-[#F1F5F9] border border-slate-200 p-12 text-center space-y-2">
                    <i class="fas fa-box-open text-2xl text-[#475569]" aria-hidden="true"></i>
                    <h3 class="font-display font-bold text-lg text-[#0F172A]">Belum ada laporan barang hilang</h3>
                    <p class="text-sm text-[#475569]">Belum ada data yang sesuai dengan filter atau pencarian Anda.</p>
                </div>
                @endforelse
            </div>
        </section>

        {{-- 3. TELUSURI BERDASARKAN STATUS / KATEGORI (Bottom Cards Kaya Reference) --}}
        <section class="space-y-6 pb-4">
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-[#0F172A]">Telusuri Berdasarkan Status</h2>
                <div class="flex items-center gap-2 text-xs font-mono text-[#475569]">
                    <span class="px-2.5 py-1 rounded-full bg-[#F1F5F9] border border-slate-200">Total: {{ $totalBarangHilang }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="card-elevate rounded-2xl bg-[#F1F5F9] border border-slate-200/80 p-6 flex flex-col justify-between min-h-[220px]">
                    <div class="space-y-2">
                        <h3 class="font-display font-extrabold text-xl text-[#0F172A]">Masih Dicari</h3>
                        <p class="text-xs sm:text-sm text-[#475569]">
                            Terdapat <strong>{{ $belumDitemukan }} laporan</strong> barang hilang yang masih dalam pencarian oleh tim Sarpras dan warga sekolah.
                        </p>
                        <a href="{{ route('barang_hilang', ['status' => 'belum']) }}#daftar-barang"
                           class="inline-flex items-center gap-1 text-xs font-bold text-[#2563EB] hover:underline pt-1">
                            Lihat Belum Ditemukan &rsaquo;
                        </a>
                    </div>
                    <div class="pt-6 flex justify-end">
                        <span class="w-16 h-16 rounded-2xl bg-white border border-slate-200 text-[#B45309] flex items-center justify-center text-2xl shadow-sm" aria-hidden="true">
                            <i class="fas fa-magnifying-glass"></i>
                        </span>
                    </div>
                </div>

                <div class="card-elevate rounded-2xl bg-[#F1F5F9] border border-slate-200/80 p-6 flex flex-col justify-between min-h-[220px]">
                    <div class="space-y-2">
                        <h3 class="font-display font-extrabold text-xl text-[#0F172A]">Sudah Ditemukan</h3>
                        <p class="text-xs sm:text-sm text-[#475569]">
                            Sebanyak <strong>{{ $sudahDitemukan }} laporan</strong> telah berhasil ditemukan dan diklaim kembali oleh pemiliknya melalui Sarpras.
                        </p>
                        <a href="{{ route('barang_hilang', ['status' => 'selesai']) }}#daftar-barang"
                           class="inline-flex items-center gap-1 text-xs font-bold text-[#2563EB] hover:underline pt-1">
                            Lihat Sudah Ditemukan &rsaquo;
                        </a>
                    </div>
                    <div class="pt-6 flex justify-end">
                        <span class="w-16 h-16 rounded-2xl bg-white border border-slate-200 text-[#047857] flex items-center justify-center text-2xl shadow-sm" aria-hidden="true">
                            <i class="fas fa-circle-check"></i>
                        </span>
                    </div>
                </div>

                <div class="card-elevate rounded-2xl bg-[#F1F5F9] border border-slate-200/80 p-6 flex flex-col justify-between min-h-[220px]">
                    <div class="space-y-2">
                        <h3 class="font-display font-extrabold text-xl text-[#0F172A]">Buat Laporan Baru</h3>
                        <p class="text-xs sm:text-sm text-[#475569]">
                            Kehilangan barang di kelas, lab, atau lapangan? Laporkan lewat Chat Bot Beranda atau Telegram @lapwik_bot agar langsung muncul di sini.
                        </p>
                        <a href="{{ route('home') }}"
                           class="inline-flex items-center gap-1 text-xs font-bold text-[#2563EB] hover:underline pt-1">
                            Lapor via Portal &rsaquo;
                        </a>
                    </div>
                    <div class="pt-6 flex justify-end">
                        <span class="w-16 h-16 rounded-2xl bg-white border border-slate-200 text-[#1E3A8A] flex items-center justify-center text-2xl shadow-sm" aria-hidden="true">
                            <i class="fas fa-robot"></i>
                        </span>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection
