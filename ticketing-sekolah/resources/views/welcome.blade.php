@extends('layouts.frontend')

@section('title', 'Helpdesk AI Terpadu Sekolah - Portal Pelaporan Multi-Divisi')

@section('content')

<!-- Hero Section (Spacious, Centered, High Whitespace, Zero Clutter) -->
<section class="pt-16 pb-20 lg:pt-24 lg:pb-28 border-b border-stone-200/70 bg-gradient-to-b from-stone-50/50 to-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

        @if(session('success'))
            <div class="mb-6 max-w-2xl mx-auto p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                <i class="fas fa-circle-check mr-1.5"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Subtle Pill Label -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-stone-100 text-stone-700 text-xs font-semibold mb-6 border border-stone-200 shadow-2xs">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Helpdesk AI Terpadu Multi-Divisi</span>
            <span class="text-stone-300">•</span>
            <span class="text-stone-500 font-normal">Sarpras • Keamanan • Kesiswaan/BK</span>
        </div>

        <!-- Main Title -->
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-stone-900 tracking-tight leading-[1.15] font-display max-w-3xl mx-auto">
            Satu Pintu Laporan Sekolah, <br class="hidden sm:inline">
            <span class="text-emerald-700">Dipilah Otomatis oleh AI.</span>
        </h1>

        <!-- Subtitle -->
        <p class="mt-5 text-base sm:text-lg text-stone-500 max-w-2xl mx-auto leading-relaxed">
            Pantau status laporan fasilitas (Sarpras), barang hilang/temuan (Keamanan), maupun aduan konseling rahasia (Kesiswaan &amp; BK) langsung melalui Telegram Bot atau WhatsApp resmi sekolah.
        </p>

        <!-- Centered Universal Search Bar (Pusat Aksi Tunggal) -->
        <div id="lacak" class="mt-10 max-w-2xl mx-auto text-left scroll-mt-28 lg:scroll-mt-36">
            <form id="tracking-form" action="{{ route('lacak_tiket') }}" method="GET" class="relative flex flex-col sm:flex-row items-stretch sm:items-center bg-white rounded-2xl p-2 border border-stone-300 shadow-sm focus-within:border-emerald-600 focus-within:ring-4 focus-within:ring-emerald-500/10 transition-all gap-2 sm:gap-0">
                <div class="hidden sm:flex pl-3 pr-2 text-stone-400 items-center">
                    <i class="fas fa-magnifying-glass text-base"></i>
                </div>
                <input 
                    type="text" 
                    id="ticket_id" 
                    name="ticket_id" 
                    value="{{ request('ticket_id') ?? (isset($ticket) && $ticket ? $ticket->id : '') }}"
                    placeholder="Masukkan nomor tiket Anda (contoh: 1 atau TK-00001)..." 
                    class="w-full py-3 px-3.5 text-stone-900 placeholder-stone-400 text-sm sm:text-base bg-transparent focus:outline-none font-medium"
                    required
                >
                <button 
                    type="submit" 
                    class="px-6 py-3.5 rounded-xl bg-stone-900 hover:bg-emerald-700 text-white text-sm font-semibold transition-colors flex items-center justify-center gap-2 whitespace-nowrap shadow-xs cursor-pointer"
                >
                    <i class="fas fa-search sm:hidden"></i>
                    <span>Lacak Tiket</span>
                    <i class="fas fa-arrow-right text-xs hidden sm:inline"></i>
                </button>
            </form>

            <!-- Quick Bot Action Alternative -->
            <div class="mt-4 flex flex-wrap items-center justify-center gap-3 text-xs sm:text-sm text-stone-500">
                <span>Kirim laporan baru via Bot AI:</span>
                <span class="font-semibold text-sky-700 inline-flex items-center gap-1.5">
                    <i class="fab fa-telegram text-sky-600 text-sm"></i>
                    <span>Telegram Bot (Aktif)</span>
                </span>
                <span class="text-stone-300">•</span>
                <span class="font-semibold text-emerald-700 inline-flex items-center gap-1.5">
                    <i class="fab fa-whatsapp text-emerald-600 text-sm"></i>
                    <span>WhatsApp Fonnte Native</span>
                </span>
            </div>

            <!-- Dynamic Ticket Tracking Result Box -->
            <div id="tracking-result" class="mt-8">
                @if(session('feedback_success'))
                    <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold">
                        <i class="fas fa-star text-amber-500 mr-1.5"></i> {{ session('feedback_success') }}
                    </div>
                @endif

                @if(isset($ticket) && $ticket)
                    @php
                        $isConfidential = (bool) $ticket->is_confidential;
                        $deptName = $ticket->department?->name ?? 'Helpdesk Sekolah';
                        $deptCode = $ticket->department?->code ?? 'SARPRAS';
                        $petugasNama = $ticket->petugas ?: ($ticket->assignee?->name ?? 'Tim ' . $deptName);

                        $isSelesai = ($ticket->status === 'selesai');
                        $isProses = in_array($ticket->status, ['proses', 'dibaca']);
                        $isPending = !$isSelesai && !$isProses;

                        $statusLabel = match($ticket->status) {
                            'selesai' => 'Selesai Ditangani',
                            'proses' => 'Sedang Diproses Petugas',
                            'dibaca' => 'Diverifikasi Divisi',
                            default => 'Menunggu Penanganan'
                        };

                        $statusBadgeClass = match($ticket->status) {
                            'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'proses' => 'bg-blue-50 text-blue-800 border-blue-200',
                            'dibaca' => 'bg-purple-50 text-purple-800 border-purple-200',
                            default => 'bg-amber-50 text-amber-800 border-amber-200'
                        };
                    @endphp

                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-stone-200 shadow-sm space-y-6">
                        <!-- Card Header -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-stone-100 gap-3">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider">ID Laporan</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-stone-100 text-stone-700 border border-stone-200">{{ $deptCode }}</span>
                                    @if($isConfidential)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                            <i class="fas fa-lock mr-1"></i>Rahasia (Disensor)
                                        </span>
                                    @endif
                                </div>
                                <h3 class="font-mono text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">
                                    {{ $ticket->kode_tiket }}
                                </h3>
                            </div>
                            <div>
                                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $statusBadgeClass }}">
                                    <span class="w-2 h-2 rounded-full {{ $isSelesai ? 'bg-emerald-500' : ($isProses ? 'bg-blue-500 animate-pulse' : 'bg-amber-500') }}"></span>
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        </div>

                        <!-- Visual Progress Stepper -->
                        <div>
                            <div class="grid grid-cols-3 gap-2 text-center text-xs font-semibold">
                                <div class="{{ $isPending || $isProses || $isSelesai ? 'text-emerald-700' : 'text-stone-400' }}">1. Diterima</div>
                                <div class="{{ $isProses || $isSelesai ? 'text-emerald-700' : 'text-stone-400' }}">2. Ditangani</div>
                                <div class="{{ $isSelesai ? 'text-emerald-700' : 'text-stone-400' }}">3. Selesai</div>
                            </div>
                            <div class="mt-2 h-2 bg-stone-100 rounded-full overflow-hidden flex">
                                <div class="h-full bg-emerald-600 transition-all duration-500 {{ $isSelesai ? 'w-full' : ($isProses ? 'w-2/3' : 'w-1/3') }}"></div>
                            </div>
                        </div>

                        <!-- Ticket Detail Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 text-xs sm:text-sm">
                            <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-100">
                                <span class="text-stone-400 text-xs block font-medium">Divisi &amp; Lokasi</span>
                                <span class="font-semibold text-stone-800 text-sm mt-0.5 block">
                                    <i class="fas fa-location-dot text-emerald-600 mr-1.5"></i>
                                    {{ $isConfidential ? 'Area Terlindungi (Privasi BK)' : ($ticket->lokasi ?? $ticket->ruangan ?? 'Area Sekolah') }}
                                </span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-100">
                                <span class="text-stone-400 text-xs block font-medium">Kategori Laporan</span>
                                <span class="font-semibold text-stone-800 text-sm mt-0.5 block">
                                    <i class="fas fa-tag text-emerald-600 mr-1.5"></i>
                                    {{ $isConfidential ? 'Aduan Rahasia — ' . $deptName : ($ticket->kategori ?: 'Umum') }}
                                </span>
                            </div>
                        </div>

                        <!-- Keluhan / Masalah (Otomatis Disensor Jika Rahasia) -->
                        <div class="space-y-1">
                            <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Uraian Laporan:</span>
                            @if($isConfidential)
                                <div class="p-4 rounded-xl bg-rose-50/70 border border-rose-200 text-rose-900 text-xs sm:text-sm leading-relaxed flex items-start gap-3">
                                    <i class="fas fa-shield-halved text-rose-600 text-base mt-0.5 shrink-0"></i>
                                    <div>
                                        <strong>Konten Dilindungi Privasi:</strong> Rincian laporan ini bersifat <strong>RAHASIA</strong> dan hanya dapat diakses oleh Guru BK / Admin Kesiswaan yang berwenang. Anda tetap dapat memantau status penanganannya melalui halaman ini.
                                    </div>
                                </div>
                            @else
                                <p class="text-stone-800 text-sm sm:text-base leading-relaxed bg-stone-50/70 p-4 rounded-xl border border-stone-100 font-normal">
                                    {{ $ticket->masalah_baku ?: $ticket->masalah_asli }}
                                </p>

                                @if($ticket->lostFoundDetail)
                                    <div class="mt-2 p-3 rounded-xl bg-sky-50 border border-sky-200 text-xs text-sky-900 flex items-center justify-between">
                                        <span><strong>Barang Lost &amp; Found:</strong> {{ $ticket->lostFoundDetail->nama_barang }}</span>
                                        <span class="px-2 py-0.5 rounded font-bold uppercase {{ $ticket->lostFoundDetail->claim_status === 'claimed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $ticket->lostFoundDetail->claim_status }}
                                        </span>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <!-- Lampiran Foto Bukti (Hanya untuk tiket non-rahasia) -->
                        @if(!$isConfidential && $ticket->attachments && $ticket->attachments->count() > 0)
                        <div class="space-y-2 pt-2">
                            <span class="text-xs font-semibold text-stone-400 uppercase tracking-wider">Dokumentasi Lampiran ({{ $ticket->attachments->count() }}):</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($ticket->attachments as $att)
                                <div class="p-3 rounded-xl bg-stone-50 border border-stone-200 text-xs flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">{{ $att->stage }}</span>
                                        <p class="text-stone-700 font-medium truncate mt-1">{{ $att->caption ?: basename($att->file_path) }}</p>
                                    </div>
                                    <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="text-emerald-700 font-semibold hover:underline shrink-0">Lihat</a>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Form Rating Kepuasan (ticket_feedbacks) untuk Tiket Selesai -->
                        @if($isSelesai)
                        <div class="pt-4 border-t border-stone-100">
                            @if($ticket->feedback)
                                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-xs sm:text-sm">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-bold text-stone-900">Ulasan Kepuasan Pelapor</span>
                                        <span class="text-amber-500 font-bold">
                                            @for($s = 1; $s <= 5; $s++)
                                                <i class="{{ $s <= $ticket->feedback->rating ? 'fas' : 'far' }} fa-star"></i>
                                            @endfor
                                            ({{ $ticket->feedback->rating }}/5)
                                        </span>
                                    </div>
                                    @if($ticket->feedback->comment)
                                        <p class="text-stone-700 italic">"{{ $ticket->feedback->comment }}"</p>
                                    @endif
                                </div>
                            @else
                                <form action="{{ route('lacak_tiket.feedback', $ticket->id) }}" method="POST" class="p-4 rounded-xl bg-stone-50 border border-stone-200 space-y-3">
                                    @csrf
                                    <div class="text-xs font-bold text-stone-800">Puas dengan penanganan laporan ini? Beri rating (1–5 Bintang):</div>
                                    <div class="flex flex-col sm:flex-row gap-2.5">
                                        <select name="rating" required class="bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs font-semibold text-stone-800">
                                            <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                                            <option value="4">⭐⭐⭐⭐ (4 - Puas)</option>
                                            <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                            <option value="2">⭐⭐ (2 - Kurang)</option>
                                            <option value="1">⭐ (1 - Sangat Kurang)</option>
                                        </select>
                                        <input type="text" name="comment" placeholder="Tulis ulasan singkat (opsional)..." class="flex-1 bg-white border border-stone-300 rounded-lg px-3 py-2 text-xs text-stone-800">
                                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold cursor-pointer">
                                            Kirim Rating
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                        @endif

                        <!-- Footer Info (Baca kolom petugas) -->
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between text-xs text-stone-500 pt-3 border-t border-stone-100 gap-2">
                            <span>
                                <i class="far fa-clock mr-1 text-stone-400"></i>
                                Dilaporkan: {{ $ticket->created_at->format('d M Y, H:i') }} WIB
                            </span>
                            <span>
                                Petugas: <strong class="text-stone-800">{{ $petugasNama }}</strong>
                            </span>
                        </div>
                    </div>
                @elseif(isset($searched) && $searched)
                    <!-- Not Found State -->
                    <div class="p-6 rounded-2xl bg-amber-50/60 border border-amber-200 text-stone-700 text-center space-y-2">
                        <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center mx-auto text-base">
                            <i class="fas fa-magnifying-glass"></i>
                        </div>
                        <h4 class="font-bold text-sm text-stone-900">Tiket Tidak Ditemukan</h4>
                        <p class="text-xs text-stone-600 max-w-md mx-auto">
                            Nomor tiket <strong>#{{ request('ticket_id') }}</strong> belum terdaftar di sistem. Mohon pastikan nomor yang dimasukkan sesuai dengan balasan bot Helpdesk AI.
                        </p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</section>

<!-- Section: Alur Layanan (Sangat Ramah Pengguna & Lansia Friendly) -->
<section id="alur" class="py-20 sm:py-24 bg-stone-50/60 border-b border-stone-200/70 relative">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs sm:text-sm font-bold tracking-wide uppercase">
                <i class="fas fa-route text-emerald-600"></i> Panduan Alur
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-stone-900 font-display tracking-tight">
                3 Langkah Mudah Lapor Fasilitas
            </h2>
            <p class="text-stone-600 text-base sm:text-lg leading-relaxed font-normal">
                Alur sederhana dan jelas. Siapa saja, baik guru, staf, maupun murid, bisa melapor tanpa ribet.
            </p>
        </div>

        <!-- Process Visual Line Indicator (Garis Penghubung Jelas) -->
        <div class="hidden md:flex items-center justify-between max-w-3xl mx-auto mb-12 relative px-4">
            <!-- Continuous Connecting Line -->
            <div class="absolute left-12 right-12 top-1/2 -translate-y-1/2 h-1 bg-stone-200 z-0">
                <div class="h-full bg-gradient-to-r from-emerald-500 via-blue-500 to-emerald-600 rounded-full"></div>
            </div>
            
            <!-- Step Point 1 -->
            <div class="relative z-10 flex items-center gap-2.5 bg-white px-4 py-2 rounded-full border-2 border-emerald-500 shadow-sm">
                <span class="w-7 h-7 rounded-full bg-emerald-600 text-white font-black text-xs flex items-center justify-center">1</span>
                <span class="font-bold text-xs sm:text-sm text-stone-900">Kirim WhatsApp</span>
            </div>

            <!-- Step Point 2 -->
            <div class="relative z-10 flex items-center gap-2.5 bg-white px-4 py-2 rounded-full border-2 border-blue-500 shadow-sm">
                <span class="w-7 h-7 rounded-full bg-blue-600 text-white font-black text-xs flex items-center justify-center">2</span>
                <span class="font-bold text-xs sm:text-sm text-stone-900">Teknisi Datang</span>
            </div>

            <!-- Step Point 3 -->
            <div class="relative z-10 flex items-center gap-2.5 bg-white px-4 py-2 rounded-full border-2 border-emerald-600 shadow-sm">
                <span class="w-7 h-7 rounded-full bg-emerald-700 text-white font-black text-xs flex items-center justify-center">3</span>
                <span class="font-bold text-xs sm:text-sm text-stone-900">Beres & Selesai</span>
            </div>
        </div>

        <!-- 3 Connected Steps Cards -->
        <div class="relative">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 relative z-10">
                
                <!-- STEP 1 -->
                <div class="bg-white rounded-2xl p-7 sm:p-8 border-2 border-emerald-200/90 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <!-- Step Badge & Circle -->
                        <div class="flex items-center justify-between">
                            <div class="w-16 h-16 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-2xl font-bold shadow-md ring-4 ring-emerald-100">
                                <i class="fab fa-whatsapp text-3xl"></i>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold tracking-wider uppercase">
                                Langkah 1
                            </span>
                        </div>

                        <!-- Title -->
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-stone-900 font-display">
                                Kirim Pesan WhatsApp
                            </h3>
                            <p class="text-stone-700 text-sm sm:text-base leading-relaxed mt-2 font-normal">
                                Buka WhatsApp dan chat nomor resmi Sarpras. Cukup sebutkan <strong>ruangan</strong> dan <strong>kerusakan fasilitasnya</strong>.
                            </p>
                        </div>
                    </div>

                    <!-- Concrete Example for Elderly / Non-Tech Users -->
                    <div class="pt-2">
                        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-stone-800 text-xs sm:text-sm">
                            <div class="flex items-center gap-2 font-bold text-emerald-800 mb-1">
                                <i class="fas fa-comment-dots text-emerald-600"></i>
                                <span>Contoh Pesan:</span>
                            </div>
                            <p class="italic text-stone-700 font-medium leading-relaxed bg-white/70 p-2.5 rounded-lg border border-emerald-100">
                                "Ruangan: Ruang Guru 2<br>Laporan: AC menetes air cukup deras"
                            </p>
                        </div>
                    </div>
                </div>

                <!-- STEP 2 -->
                <div class="bg-white rounded-2xl p-7 sm:p-8 border-2 border-stone-200/90 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <!-- Step Badge & Circle -->
                        <div class="flex items-center justify-between">
                            <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl font-bold shadow-md ring-4 ring-blue-100">
                                <i class="fas fa-screwdriver-wrench text-2xl"></i>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-full bg-blue-100 text-blue-800 text-xs font-extrabold tracking-wider uppercase">
                                Langkah 2
                            </span>
                        </div>

                        <!-- Title -->
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-stone-900 font-display">
                                Teknisi Datang ke Lokasi
                            </h3>
                            <p class="text-stone-700 text-sm sm:text-base leading-relaxed mt-2 font-normal">
                                Sistem otomatis menerbitkan <strong>nomor tiket</strong> dan petugas Sarpras langsung mengirimkan teknisi ke ruangan Anda.
                            </p>
                        </div>
                    </div>

                    <!-- What Happens Next -->
                    <div class="pt-2">
                        <div class="p-3.5 rounded-xl bg-blue-50/80 border border-blue-200 text-stone-800 text-xs sm:text-sm">
                            <div class="flex items-center gap-2 font-bold text-blue-800 mb-1">
                                <i class="fas fa-clipboard-check text-blue-600"></i>
                                <span>Yang Anda Dapatkan:</span>
                            </div>
                            <p class="text-stone-700 leading-relaxed font-medium bg-white/70 p-2.5 rounded-lg border border-blue-100">
                                Balasan WhatsApp berisi nomor tiket (misal: <strong>#TK-00018</strong>) untuk memantau status secara langsung di website ini.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="bg-white rounded-2xl p-7 sm:p-8 border-2 border-stone-200/90 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <!-- Step Badge & Circle -->
                        <div class="flex items-center justify-between">
                            <div class="w-16 h-16 rounded-2xl bg-emerald-700 text-white flex items-center justify-center text-2xl font-bold shadow-md ring-4 ring-emerald-100">
                                <i class="fas fa-circle-check text-3xl"></i>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-full bg-stone-100 text-stone-800 text-xs font-extrabold tracking-wider uppercase">
                                Langkah 3
                            </span>
                        </div>

                        <!-- Title -->
                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-stone-900 font-display">
                                Selesai & Normal Kembali
                            </h3>
                            <p class="text-stone-700 text-sm sm:text-base leading-relaxed mt-2 font-normal">
                                Kerusakan diperbaiki sampai tuntas. Status tiket ditutup menjadi <strong>Selesai</strong> dan ruangan siap dipakai kembali.
                            </p>
                        </div>
                    </div>

                    <!-- Outcome -->
                    <div class="pt-2">
                        <div class="p-3.5 rounded-xl bg-stone-100 border border-stone-200 text-stone-800 text-xs sm:text-sm">
                            <div class="flex items-center gap-2 font-bold text-stone-900 mb-1">
                                <i class="fas fa-thumbs-up text-emerald-600"></i>
                                <span>Hasil Akhir:</span>
                            </div>
                            <p class="text-stone-700 leading-relaxed font-medium bg-white/70 p-2.5 rounded-lg border border-stone-200">
                                Fasilitas sekolah terpelihara prima. Riwayat perbaikan tersimpan rapi sebagai arsip resmi sekolah.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bottom Guidance Help Banner for Seniors -->
        <div class="mt-12 text-center">
            <div class="inline-flex flex-col sm:flex-row items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-stone-300 shadow-2xs text-stone-700 text-sm">
                <span class="flex items-center gap-2 font-semibold text-stone-900">
                    <i class="fas fa-question-circle text-emerald-600 text-base"></i>
                    Masih bingung cara kirim laporannya?
                </span>
                <span class="hidden sm:inline text-stone-300">•</span>
                <a href="#lacak" class="font-bold text-emerald-700 hover:text-emerald-800 underline underline-offset-2 flex items-center gap-1">
                    <i class="fab fa-telegram"></i> Gunakan Bot Telegram / WhatsApp Helpdesk AI
                </a>
            </div>
        </div>

    </div>
</section>

<!-- Section: Kategori Fasilitas (Sleek & Minimalist) -->
<section id="kategori" class="py-20 bg-[#FAFAF9] border-b border-stone-200/60">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-14 space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">
                Cakupan Layanan
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-stone-900 font-display">
                Fasilitas yang Kami Tangani
            </h2>
            <p class="text-stone-500 text-sm">
                Bidang pemeliharaan berkala dan perbaikan cepat oleh tim teknisi sekolah.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
            <!-- Kategori 1 -->
            <div class="p-5 rounded-2xl bg-white border border-stone-200/80 hover:border-emerald-600 transition-colors space-y-2">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-desktop"></i>
                </div>
                <h3 class="font-bold text-sm text-stone-900">Lab Komputer & CBT</h3>
                <p class="text-xs text-stone-500 leading-relaxed">
                    PC client, switch jaringan, koneksi LAN, dan server ujian.
                </p>
            </div>

            <!-- Kategori 2 -->
            <div class="p-5 rounded-2xl bg-white border border-stone-200/80 hover:border-emerald-600 transition-colors space-y-2">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-fan"></i>
                </div>
                <h3 class="font-bold text-sm text-stone-900">Tata Udara & AC</h3>
                <p class="text-xs text-stone-500 leading-relaxed">
                    Filter AC ruangan, perbaikan bocor, dan kipas angin ventilasi.
                </p>
            </div>

            <!-- Kategori 3 -->
            <div class="p-5 rounded-2xl bg-white border border-stone-200/80 hover:border-emerald-600 transition-colors space-y-2">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="font-bold text-sm text-stone-900">Kelistrikan & Lampu</h3>
                <p class="text-xs text-stone-500 leading-relaxed">
                    Lampu ruang kelas, saklar, stop kontak meja, dan panel MCB.
                </p>
            </div>

            <!-- Kategori 4 -->
            <div class="p-5 rounded-2xl bg-white border border-stone-200/80 hover:border-emerald-600 transition-colors space-y-2">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-video"></i>
                </div>
                <h3 class="font-bold text-sm text-stone-900">Proyektor & Audio</h3>
                <p class="text-xs text-stone-500 leading-relaxed">
                    Tampilan proyektor kelas, kabel HDMI/VGA, dan audio speaker.
                </p>
            </div>

            <!-- Kategori 5 -->
            <div class="p-5 rounded-2xl bg-white border border-stone-200/80 hover:border-emerald-600 transition-colors space-y-2">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-faucet-drip"></i>
                </div>
                <h3 class="font-bold text-sm text-stone-900">Sanitasi & Air</h3>
                <p class="text-xs text-stone-500 leading-relaxed">
                    Keran air patah, saluran pembuangan toilet, dan pompa air.
                </p>
            </div>

            <!-- Kategori 6 -->
            <div class="p-5 rounded-2xl bg-white border border-stone-200/80 hover:border-emerald-600 transition-colors space-y-2">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-chair"></i>
                </div>
                <h3 class="font-bold text-sm text-stone-900">Mebel & Ruang Belajar</h3>
                <p class="text-xs text-stone-500 leading-relaxed">
                    Meja kursi kelas, engsel pintu, kunci jendela, dan papan tulis.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Section: Transparansi Aktivitas Terkini (Clean, Minimalist Cards) -->
@if(isset($recentTickets) && $recentTickets->count() > 0)
<section class="py-20 bg-white border-b border-stone-200/60">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-2">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Transparansi Layanan</span>
                <h2 class="text-2xl font-extrabold text-stone-900 font-display mt-1">
                    Aktivitas Penanganan Terkini
                </h2>
            </div>
            <p class="text-xs sm:text-sm text-stone-500">
                Pembaruan laporan fasilitas yang baru diterima
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($recentTickets as $item)
                @php
                    $badge = match($item->status) {
                        'selesai' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'label' => 'Selesai'],
                        'proses' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'label' => 'Dikerjakan'],
                        'dibaca' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'border' => 'border-purple-200', 'label' => 'Diverifikasi'],
                        default => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'label' => 'Menunggu']
                    };
                @endphp
                <div class="rounded-2xl p-5 bg-[#FAFAF9] border border-stone-200/70 flex flex-col justify-between space-y-4 hover:border-stone-300 transition-colors">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-1.5">
                                <span class="font-mono font-bold text-stone-900">{{ $item->kode_tiket }}</span>
                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-stone-200/80 text-stone-700">{{ $item->department?->code ?? 'SARPRAS' }}</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full font-medium {{ $badge['bg'] }} {{ $badge['text'] }} border {{ $badge['border'] }}">
                                {{ $badge['label'] }}
                            </span>
                        </div>
                        <div class="text-xs font-semibold text-stone-800 flex items-center gap-1.5">
                            <i class="fas fa-location-dot text-emerald-600 text-xs"></i>
                            <span>{{ $item->ruangan ?? $item->lokasi ?? 'Area Sekolah' }}</span>
                            <span class="text-stone-300">•</span>
                            <span class="text-stone-500 font-normal">{{ $item->kategori ?: 'Fasilitas' }}</span>
                        </div>
                        <p class="text-xs text-stone-600 line-clamp-2 leading-relaxed">
                            {{ $item->masalah_baku ?: $item->masalah_asli }}
                        </p>
                    </div>
                    <div class="pt-3 border-t border-stone-200/60 flex items-center justify-between text-xs text-stone-400">
                        <span><i class="far fa-clock mr-1"></i> {{ $item->created_at->diffForHumans() }}</span>
                        <a href="{{ route('lacak_tiket', ['ticket_id' => $item->id]) }}#lacak" class="text-emerald-700 font-semibold hover:text-stone-900 transition-colors flex items-center gap-1">
                            <span>Detail</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Section: Hubungi Pelayanan & Bantuan Siaga (Clear, Simpel & Menarik) -->
<section id="kontak" class="py-20 bg-stone-50/50 border-t border-stone-200/70">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-emerald-900 via-stone-900 to-stone-950 rounded-3xl p-8 sm:p-12 text-white shadow-lg relative overflow-hidden">
            
            <!-- Ambient Glow Effects -->
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 space-y-8">
                <!-- Header Text -->
                <div class="max-w-2xl space-y-3">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-sm text-emerald-300 text-xs font-semibold border border-white/10">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Pusat Bantuan & Layanan Siaga</span>
                    </div>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl lg:text-4xl text-white tracking-tight">
                        Butuh Bantuan Cepat atau Laporan Darurat?
                    </h2>
                    <p class="text-stone-300 text-sm sm:text-base leading-relaxed font-normal">
                        Untuk kendala mendesak yang mengganggu jalannya asesmen CBT, kelistrikan darurat, atau jika Anda butuh panduan langsung, tim Sarpras siap melayani Anda.
                    </p>
                </div>

                <!-- 2 Interactive Contact Channels (Simpel & Menarik) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                    
                    <!-- Channel 1: Telegram & WhatsApp Bot AI -->
                    <a href="#lacak" class="p-6 rounded-2xl bg-white/5 hover:bg-emerald-600 border border-white/10 hover:border-emerald-500 transition-all duration-200 flex items-center justify-between group shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-sky-500/20 group-hover:bg-white text-sky-400 group-hover:text-emerald-700 flex items-center justify-center text-2xl transition-colors">
                                <i class="fab fa-telegram"></i>
                            </div>
                            <div>
                                <span class="text-xs text-emerald-400 group-hover:text-emerald-100 font-semibold uppercase tracking-wider block">Bot Multi-Channel AI</span>
                                <h4 class="font-display font-bold text-lg text-white group-hover:text-white mt-0.5">
                                    Telegram &amp; WhatsApp Bot
                                </h4>
                                <span class="text-xs text-stone-400 group-hover:text-emerald-100">Routing otomatis Sarpras, Keamanan &amp; BK</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-white/10 group-hover:bg-white/20 flex items-center justify-center text-white text-sm transition-colors">
                            <i class="fas fa-arrow-right text-xs group-hover:translate-x-0.5 transition-transform"></i>
                        </div>
                    </a>

                    <!-- Channel 2: Telepon Sekretariat -->
                    <a href="tel:02112345678" class="p-6 rounded-2xl bg-white/5 hover:bg-stone-800 border border-white/10 hover:border-stone-600 transition-all duration-200 flex items-center justify-between group shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-white/10 group-hover:bg-white text-stone-300 group-hover:text-stone-900 flex items-center justify-center text-2xl transition-colors">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <span class="text-xs text-stone-400 group-hover:text-stone-300 font-semibold uppercase tracking-wider block">Sekretariat Sarpras</span>
                                <h4 class="font-display font-bold text-lg text-white mt-0.5">
                                    (021) 1234-5678
                                </h4>
                                <span class="text-xs text-stone-400">Senin - Jumat (07.00 - 16.00 WIB)</span>
                            </div>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-white/10 group-hover:bg-white/20 flex items-center justify-center text-white text-sm transition-colors">
                            <i class="fas fa-arrow-right text-xs group-hover:translate-x-0.5 transition-transform"></i>
                        </div>
                    </a>

                </div>

                <!-- Reassuring Note Footer -->
                <div class="pt-4 border-t border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between text-xs text-stone-400 gap-2">
                    <span class="flex items-center gap-2 text-stone-300 font-medium">
                        <i class="fas fa-bolt text-amber-400 text-sm"></i>
                        Respons penanganan kendala darurat diprioritaskan oleh tim teknisi sekolah.
                    </span>
                    <span class="text-stone-400">
                        Lokasi: Gedung Pusat Administrasi Lt. 1
                    </span>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Smooth scrolling to #lacak and auto-focus ticket input field
    document.addEventListener('DOMContentLoaded', function() {
        const scrollToLacak = function(e) {
            const target = document.getElementById('lacak');
            const input = document.getElementById('ticket_id');
            if (target) {
                if (e) e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (input) {
                    setTimeout(function() {
                        input.focus();
                        input.classList.add('ring-4', 'ring-emerald-500/20');
                        setTimeout(function() {
                            input.classList.remove('ring-4', 'ring-emerald-500/20');
                        }, 1200);
                    }, 400);
                }
            }
        };

        // Attach click listener to all links pointing to #lacak
        document.querySelectorAll('a[href*="#lacak"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const currentPath = window.location.pathname;
                const linkPath = anchor.pathname;
                if (currentPath === linkPath || anchor.getAttribute('href').startsWith('#')) {
                    scrollToLacak(e);
                }
            });
        });

        // Form whitespace trim
        const form = document.getElementById('tracking-form');
        if (form) {
            form.addEventListener('submit', function() {
                const input = document.getElementById('ticket_id');
                if (input) {
                    input.value = input.value.trim();
                }
            });
        }
    });
</script>
@endpush
