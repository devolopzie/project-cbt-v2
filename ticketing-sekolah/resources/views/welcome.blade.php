@extends('layouts.frontend')

@section('title', 'Helpdesk.AI — Portal Pelaporan Multi-Divisi')

@section('content')

<!-- Hero Section: Clean SaaS + Interactive 3D Hoodie Robot Mascot -->
<section class="relative dot-grid border-b border-zinc-200/80 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-transparent to-white pointer-events-none"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        @if(session('success'))
            <div class="mb-6 max-w-xl px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                <i class="fas fa-circle-check text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center">
            <!-- Left: Minimal Copy + Command Search -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-zinc-200 shadow-2xs text-xs font-semibold text-zinc-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>AI Smart Router</span>
                    <span class="text-zinc-300">•</span>
                    <span class="text-zinc-500 font-medium">3 Divisi Sekolah</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-zinc-950 tracking-tight leading-[1.08]">
                    Lapor cepat.<br>
                    <span class="text-emerald-600">Beres otomatis.</span>
                </h1>

                <p class="text-sm sm:text-base text-zinc-500 max-w-md mx-auto lg:mx-0">
                    Satu bot cerdas untuk Sarpras, Keamanan, dan Kesiswaan/BK.
                </p>

                <!-- Command Tracking Bar -->
                <div id="lacak" class="max-w-xl mx-auto lg:mx-0 scroll-mt-28">
                    <form id="tracking-form" action="{{ route('lacak_tiket') }}" method="GET" class="flex items-center bg-white rounded-2xl p-1.5 border border-zinc-300 shadow-[0_4px_20px_rgb(0,0,0,0.04)] focus-within:border-zinc-950 focus-within:ring-4 focus-within:ring-zinc-950/5 transition-all">
                        <div class="pl-3.5 pr-2 text-zinc-400">
                            <i class="fas fa-magnifying-glass text-sm"></i>
                        </div>
                        <input
                            type="text"
                            id="ticket_id"
                            name="ticket_id"
                            value="{{ request('ticket_id') ?? (isset($ticket) && $ticket ? $ticket->id : '') }}"
                            placeholder="Lacak kode tiket (contoh: TK-00001)..."
                            class="w-full py-2.5 px-2 text-zinc-950 placeholder-zinc-400 text-sm bg-transparent focus:outline-none font-medium"
                            required
                        >
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer shrink-0">
                            Lacak
                        </button>
                    </form>

                    <!-- Action Pills -->
                    <div class="mt-3.5 flex flex-wrap items-center justify-center lg:justify-start gap-2.5">
                        <a id="cta-report-btn" href="https://t.me/lapwik_bot" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-all">
                            <i class="fab fa-telegram text-sm"></i>
                            <span>Buat Laporan via Bot</span>
                        </a>
                        <div class="inline-flex items-center gap-4 px-3.5 py-2 rounded-xl bg-white/90 border border-zinc-200 text-xs text-zinc-600">
                            <span><strong class="font-mono text-zinc-950">{{ $totalTiket }}</strong> Tiket</span>
                            <span class="text-zinc-300">•</span>
                            <span><strong class="font-mono text-emerald-600">{{ $tiketSelesai }}</strong> Selesai</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Interactive 3D Three.js Mascot Stage -->
            <div class="lg:col-span-5 relative flex items-center justify-center">
                <div class="relative w-full max-w-[380px] h-[360px] sm:h-[400px] flex items-center justify-center select-none">
                    <!-- Interactive Speech Pill -->
                    <a href="https://t.me/lapwik_bot" target="_blank" id="mascot-bubble" class="absolute top-3 right-2 sm:right-4 z-20 px-3.5 py-2 rounded-2xl rounded-bl-sm bg-white/95 backdrop-blur border border-zinc-200 shadow-md text-xs font-semibold text-zinc-800 flex items-center gap-2 hover:border-emerald-400 transition-all duration-300">
                        <span class="w-2 h-2 rounded-full bg-rose-400 animate-ping"></span>
                        <span id="mascot-bubble-text">Ada kendala? Lapor yuk! 👋</span>
                    </a>

                    <!-- Soft Ambient Halo Behind Mascot -->
                    <div class="absolute w-56 h-56 rounded-full bg-gradient-to-tr from-zinc-200/70 via-rose-100/50 to-emerald-100/50 blur-2xl pointer-events-none"></div>

                    <!-- Three.js Canvas -->
                    <canvas id="mascot-canvas" class="w-full h-full cursor-grab active:cursor-grabbing relative z-10" title="Klik maskot untuk menyapa!"></canvas>

                    <!-- Subtle Interaction Hint -->
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 z-20 px-2.5 py-1 rounded-full bg-zinc-100/90 border border-zinc-200 text-[10px] font-medium text-zinc-500 pointer-events-none">
                        Gerakkan kursor • Klik robot
                    </div>
                </div>
            </div>
        </div>

        <!-- Tracking Result Card (Clean & Minimal) -->
        @if((isset($ticket) && $ticket) || (isset($searched) && $searched) || session('feedback_success'))
        <div id="tracking-result" class="mt-8 max-w-2xl">
            @if(session('feedback_success'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                    <i class="fas fa-star text-amber-500"></i>
                    <span>{{ session('feedback_success') }}</span>
                </div>
            @endif

            @if(isset($ticket) && $ticket)
                @php
                    $isConfidential = (bool) $ticket->is_confidential;
                    $deptName = $ticket->department?->name ?? 'Helpdesk';
                    $deptCode = $ticket->department?->code ?? 'SARPRAS';
                    $petugasNama = $ticket->petugas ?: ($ticket->assignee?->name ?? 'Tim ' . $deptName);

                    $isSelesai = ($ticket->status === 'selesai');
                    $isProses = in_array($ticket->status, ['proses', 'dibaca']);

                    $statusBadge = match($ticket->status) {
                        'selesai' => ['cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500', 'label' => 'Selesai'],
                        'proses' => ['cls' => 'bg-sky-50 text-sky-700 border-sky-200', 'dot' => 'bg-sky-500 animate-pulse', 'label' => 'Diproses'],
                        'dibaca' => ['cls' => 'bg-sky-50 text-sky-700 border-sky-200', 'dot' => 'bg-sky-500', 'label' => 'Diverifikasi'],
                        default => ['cls' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500', 'label' => 'Pending'],
                    };
                @endphp

                <div class="bg-white rounded-2xl p-6 border border-zinc-200 shadow-sm space-y-5">
                    <div class="flex items-center justify-between gap-3 pb-4 border-b border-zinc-100">
                        <div>
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-zinc-100 text-zinc-700 border border-zinc-200">{{ $deptCode }}</span>
                                @if($isConfidential)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="fas fa-lock mr-1"></i>Rahasia
                                    </span>
                                @endif
                            </div>
                            <h3 class="font-mono text-xl font-bold text-zinc-950">{{ $ticket->kode_tiket }}</h3>
                        </div>

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $statusBadge['cls'] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $statusBadge['dot'] }}"></span>
                            {{ $statusBadge['label'] }}
                        </span>
                    </div>

                    <!-- Slim Progress Bar -->
                    <div>
                        <div class="flex justify-between text-[11px] font-semibold text-zinc-500 mb-1.5">
                            <span class="text-zinc-950">Diterima</span>
                            <span class="{{ $isProses || $isSelesai ? 'text-zinc-950' : '' }}">Ditangani</span>
                            <span class="{{ $isSelesai ? 'text-emerald-600' : '' }}">Selesai</span>
                        </div>
                        <div class="h-1.5 bg-zinc-100 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-600 rounded-full transition-all duration-500 {{ $isSelesai ? 'w-full' : ($isProses ? 'w-2/3' : 'w-1/3') }}"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-zinc-50 border border-zinc-200/70">
                            <span class="text-zinc-400 block">Lokasi</span>
                            <span class="font-semibold text-zinc-900 mt-0.5 block truncate">
                                {{ $isConfidential ? 'Area Terlindungi (Privasi BK)' : ($ticket->lokasi ?? $ticket->ruangan ?? 'Umum') }}
                            </span>
                        </div>
                        <div class="p-3 rounded-xl bg-zinc-50 border border-zinc-200/70">
                            <span class="text-zinc-400 block">Kategori</span>
                            <span class="font-semibold text-zinc-900 mt-0.5 block truncate">
                                {{ $isConfidential ? 'Laporan Rahasia' : ($ticket->kategori ?: 'Umum') }}
                            </span>
                        </div>
                    </div>

                    <!-- Content / Privacy Sensor -->
                    @if($isConfidential)
                        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2.5">
                            <i class="fas fa-shield-halved text-rose-600 mt-0.5"></i>
                            <div>
                                <strong>Konten Dilindungi Privasi:</strong> Detail laporan rahasia disembunyikan dari publik dan hanya diakses oleh tim Kesiswaan &amp; BK.
                            </div>
                        </div>
                    @else
                        <div class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-200/70 text-sm text-zinc-800">
                            {{ $ticket->masalah_baku ?: $ticket->masalah_asli }}
                        </div>

                        @if($ticket->lostFoundDetail)
                            <div class="px-3.5 py-2.5 rounded-xl bg-sky-50 border border-sky-200 text-xs text-sky-900 flex items-center justify-between">
                                <span><strong>Barang:</strong> {{ $ticket->lostFoundDetail->nama_barang }}</span>
                                <span class="font-mono font-bold uppercase">{{ $ticket->lostFoundDetail->claim_status }}</span>
                            </div>
                        @endif
                    @endif

                    @if(!$isConfidential && $ticket->attachments && $ticket->attachments->count() > 0)
                        <div class="space-y-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Dokumentasi Lampiran</span>
                            <div class="grid grid-cols-2 gap-2.5">
                                @foreach($ticket->attachments as $att)
                                <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="p-2.5 rounded-xl bg-zinc-50 border border-zinc-200 hover:border-zinc-400 text-xs flex items-center justify-between gap-2 transition-colors">
                                    <span class="truncate font-medium text-zinc-700">{{ strtoupper($att->stage) }} — {{ $att->caption ?: basename($att->file_path) }}</span>
                                    <i class="fas fa-arrow-up-right-from-square text-[10px] text-zinc-400"></i>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($isSelesai)
                        <div class="pt-3 border-t border-zinc-100">
                            @if($ticket->feedback)
                                <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 text-xs flex items-center justify-between gap-3">
                                    <div>
                                        <span class="font-bold text-zinc-900 block">Ulasan Kepuasan Pelapor</span>
                                        @if($ticket->feedback->comment)
                                            <span class="text-zinc-600 italic">"{{ $ticket->feedback->comment }}"</span>
                                        @endif
                                    </div>
                                    <span class="font-mono font-bold text-amber-600 shrink-0">★ {{ $ticket->feedback->rating }}/5</span>
                                </div>
                            @else
                                <form action="{{ route('lacak_tiket.feedback', $ticket->id) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                                    @csrf
                                    <select name="rating" required class="bg-zinc-50 border border-zinc-300 rounded-xl px-3 py-2 text-xs font-semibold text-zinc-900">
                                        <option value="5">★★★★★ (5)</option>
                                        <option value="4">★★★★☆ (4)</option>
                                        <option value="3">★★★☆☆ (3)</option>
                                        <option value="2">★★☆☆☆ (2)</option>
                                        <option value="1">★☆☆☆☆ (1)</option>
                                    </select>
                                    <input type="text" name="comment" placeholder="Tulis ulasan singkat..." class="flex-1 bg-zinc-50 border border-zinc-300 rounded-xl px-3 py-2 text-xs text-zinc-900">
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold cursor-pointer">
                                        Kirim Rating
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif

                    <div class="pt-3 border-t border-zinc-100 flex items-center justify-between text-xs text-zinc-500">
                        <span class="font-mono">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                        <span>Petugas: <strong class="text-zinc-900">{{ $petugasNama }}</strong></span>
                    </div>
                </div>
            @elseif(isset($searched) && $searched)
                <div class="p-5 rounded-2xl bg-white border border-zinc-200 text-xs text-zinc-600 flex items-center gap-3">
                    <i class="fas fa-circle-info text-amber-500 text-base"></i>
                    <span>Tiket <strong class="font-mono text-zinc-950">#{{ request('ticket_id') }}</strong> tidak ditemukan.</span>
                </div>
            @endif
        </div>
        @endif
    </div>
</section>

<!-- 3 Divisi Cards (Minimal Text) -->
<section id="divisi" class="py-14 bg-zinc-50/60 border-b border-zinc-200/80">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg sm:text-xl font-bold text-zinc-950">3 Divisi Otomatis</h2>
            <span class="text-xs text-zinc-400 font-mono">AI Routing</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0">
                    <i class="fas fa-screwdriver-wrench"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-zinc-950">Sarpras</h3>
                    <p class="text-xs text-zinc-500 mt-0.5">AC, proyektor, jaringan IT, &amp; ruang kelas.</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-sky-50 border border-sky-200 text-sky-600 flex items-center justify-center shrink-0">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-zinc-950">Keamanan</h3>
                    <p class="text-xs text-zinc-500 mt-0.5">Barang hilang &amp; temuan (Lost &amp; Found).</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-zinc-200/90 flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0">
                    <i class="fas fa-user-lock"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-zinc-950">Kesiswaan &amp; BK</h3>
                    <p class="text-xs text-zinc-500 mt-0.5">Konseling &amp; aduan siswa (otomatis rahasia).</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Public Tickets (Compact & Clean) -->
@if(isset($recentTickets) && $recentTickets->count() > 0)
<section class="py-14 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg sm:text-xl font-bold text-zinc-950">Laporan Terbaru</h2>
            <span class="text-xs text-zinc-400">Publik</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($recentTickets as $item)
                @php
                    $b = match($item->status) {
                        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'proses', 'dibaca' => 'bg-sky-50 text-sky-700 border-sky-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                @endphp
                <a href="{{ route('lacak_tiket', ['ticket_id' => $item->id]) }}#lacak" class="group p-5 rounded-2xl bg-zinc-50/70 hover:bg-white border border-zinc-200/90 hover:border-zinc-400 transition-all flex flex-col justify-between gap-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-mono font-bold text-zinc-950">{{ $item->kode_tiket }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $b }}">{{ ucfirst($item->status) }}</span>
                        </div>
                        <p class="text-xs text-zinc-600 line-clamp-2">{{ $item->masalah_baku ?: $item->masalah_asli }}</p>
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-zinc-400 pt-2 border-t border-zinc-200/60">
                        <span class="truncate">{{ $item->ruangan }}</span>
                        <span class="font-semibold text-zinc-700 group-hover:text-emerald-600 transition-colors">Detail →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@push('scripts')
<!-- Three.js for Interactive 3D Chibi Hoodie Robot Mascot -->
<script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('mascot-canvas');
    if (!canvas || typeof THREE === 'undefined') return;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, canvas.clientWidth / canvas.clientHeight, 0.1, 100);
    camera.position.set(0, -0.05, 6.1);

    const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);

    // Procedural Ribbed Fabric Texture for Hoodie
    const ribCanvas = document.createElement('canvas');
    ribCanvas.width = 64;
    ribCanvas.height = 64;
    const rCtx = ribCanvas.getContext('2d');
    rCtx.fillStyle = '#b4b8c2';
    rCtx.fillRect(0, 0, 64, 64);
    rCtx.fillStyle = '#9ea3ae';
    for (let x = 0; x < 64; x += 4) {
        rCtx.fillRect(x, 0, 2, 64);
    }
    const ribTex = new THREE.CanvasTexture(ribCanvas);
    ribTex.wrapS = THREE.RepeatWrapping;
    ribTex.wrapT = THREE.RepeatWrapping;
    ribTex.repeat.set(14, 10);

    // Studio Soft Lighting
    scene.add(new THREE.AmbientLight(0xffffff, 1.25));

    const keyLight = new THREE.DirectionalLight(0xffffff, 1.5);
    keyLight.position.set(2.8, 4.5, 5);
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0xffb4a6, 0.85);
    rimLight.position.set(-3.5, 2, -2);
    scene.add(rimLight);

    // Materials (Grey Ribbed Hoodie + Glossy Black Visor + Coral-Pink Glowing Eyes)
    const hoodieMat = new THREE.MeshStandardMaterial({
        color: 0xb8bcc6,
        bumpMap: ribTex,
        bumpScale: 0.018,
        roughness: 0.82,
        metalness: 0.03,
        side: THREE.DoubleSide
    });
    const hoodieDarkMat = new THREE.MeshStandardMaterial({
        color: 0x969ba6,
        bumpMap: ribTex,
        bumpScale: 0.02,
        roughness: 0.85,
        metalness: 0.04
    });
    const visorMat = new THREE.MeshStandardMaterial({
        color: 0x18191f,
        roughness: 0.42,
        metalness: 0.12
    });
    const mechMat = new THREE.MeshStandardMaterial({ color: 0x23252c, roughness: 0.35, metalness: 0.7 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: 0x1f2128, roughness: 0.8 });
    const shoeWhiteMat = new THREE.MeshStandardMaterial({ color: 0xf6f6f8, roughness: 0.4 });
    const peachMat = new THREE.MeshStandardMaterial({ color: 0xf4b6a8, roughness: 0.5 });

    const eyeOuterGlowMat = new THREE.MeshBasicMaterial({ color: 0xff6e59, transparent: true, opacity: 0.42 });
    const eyeGlowMat = new THREE.MeshBasicMaterial({ color: 0xff9380 });
    const eyeCoreMat = new THREE.MeshBasicMaterial({ color: 0xfff5f2 });

    // Root Character Group (Centered so full head-to-sneakers fits cleanly)
    const robot = new THREE.Group();
    robot.position.y = 0.08;
    scene.add(robot);

    // Ground Contact Shadow Disc
    const shadowGeo = new THREE.CircleGeometry(0.92, 32);
    const shadowMat = new THREE.MeshBasicMaterial({ color: 0x09090b, transparent: true, opacity: 0.08 });
    const groundShadow = new THREE.Mesh(shadowGeo, shadowMat);
    groundShadow.rotation.x = -Math.PI / 2;
    groundShadow.position.y = -1.42;
    scene.add(groundShadow);

    // ================= HEAD, OPEN HOOD & GLOWING VISOR =================
    const headGroup = new THREE.Group();
    headGroup.position.y = 0.62;
    robot.add(headGroup);

    // Open Hoodie Shell (Covers back, top, and sides — wide 108deg front opening at +Z!)
    const hoodShellGeo = new THREE.SphereGeometry(0.84, 40, 32, Math.PI * 0.80, Math.PI * 1.40, 0, Math.PI * 0.86);
    const hoodOuter = new THREE.Mesh(hoodShellGeo, hoodieMat);
    hoodOuter.scale.set(1.1, 0.98, 1.02);
    headGroup.add(hoodOuter);

    // Thick Soft Hood Opening Frame around the Visor
    const hoodRim = new THREE.Mesh(new THREE.TorusGeometry(0.66, 0.16, 24, 48), hoodieMat);
    hoodRim.position.set(0, 0.0, 0.36);
    hoodRim.scale.set(1.12, 0.92, 0.72);
    headGroup.add(hoodRim);

    // Black Visor Face Sitting Snugly Inside the Hood Opening
    const visor = new THREE.Mesh(new THREE.SphereGeometry(0.68, 36, 32), visorMat);
    visor.scale.set(1.08, 0.9, 0.86);
    visor.position.set(0, -0.01, 0.14);
    headGroup.add(visor);

    // Glowing Rounded Capsule Eyes (Smooth soft halo, no sharp box or glare dot)
    const eyesGroup = new THREE.Group();
    eyesGroup.position.set(0, -0.01, 0.735);
    headGroup.add(eyesGroup);

    function createGlowingEye(xPos, rotY) {
        const g = new THREE.Group();
        g.position.set(xPos, 0, -Math.abs(xPos) * 0.12);
        g.rotation.y = rotY;

        // Smooth rounded capsule outer bloom (no sharp rectangle!)
        const outer = new THREE.Mesh(new THREE.CapsuleGeometry(0.092, 0.145, 14, 20), eyeOuterGlowMat);
        outer.scale.set(1, 1, 0.25);
        // Mid coral-pink neon bar
        const mid = new THREE.Mesh(new THREE.CapsuleGeometry(0.068, 0.128, 14, 20), eyeGlowMat);
        mid.scale.set(1, 1, 0.28);
        mid.position.z = 0.008;
        // Bright warm white-pink core
        const core = new THREE.Mesh(new THREE.CapsuleGeometry(0.044, 0.1, 14, 20), eyeCoreMat);
        core.scale.set(1, 1, 0.3);
        core.position.z = 0.016;

        g.add(outer, mid, core);
        return g;
    }
    const leftEye = createGlowingEye(-0.23, -0.18);
    const rightEye = createGlowingEye(0.23, 0.18);
    eyesGroup.add(leftEye, rightEye);

    // ================= OVERSIZED HOODIE TORSO =================
    const bodyGroup = new THREE.Group();
    bodyGroup.position.y = -0.3;
    robot.add(bodyGroup);

    const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.48, 0.64, 0.82, 36), hoodieMat);
    torso.scale.set(1.08, 1, 0.86);
    bodyGroup.add(torso);

    // Internal Neck Joint (Tucked cleanly inside collar, no chin bump)
    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.32, 0.22, 24), mechMat);
    neck.position.set(0, 0.44, 0);
    bodyGroup.add(neck);

    // Ribbed Bottom Hem
    const hem = new THREE.Mesh(new THREE.CylinderGeometry(0.63, 0.61, 0.12, 36), hoodieDarkMat);
    hem.position.y = -0.42;
    hem.scale.set(1.08, 1, 0.86);
    bodyGroup.add(hem);

    // Rounded Kangaroo Front Pocket
    const pocket = new THREE.Mesh(new THREE.CapsuleGeometry(0.13, 0.32, 12, 20), hoodieDarkMat);
    pocket.rotation.z = Math.PI / 2;
    pocket.scale.set(1, 1, 0.55);
    pocket.position.set(0, -0.18, 0.5);
    bodyGroup.add(pocket);

    // Peach Hoodie Drawstrings + Aglet Tips
    function createDrawstring(xPos, rotZ) {
        const grp = new THREE.Group();
        const cord = new THREE.Mesh(new THREE.CapsuleGeometry(0.02, 0.42, 8, 12), peachMat);
        cord.position.set(xPos, 0.12, 0.53);
        cord.rotation.z = rotZ;
        const tip = new THREE.Mesh(new THREE.CylinderGeometry(0.022, 0.022, 0.05, 12), mechMat);
        tip.position.set(xPos - rotZ * 0.2, -0.11, 0.53);
        grp.add(cord, tip);
        return grp;
    }
    bodyGroup.add(createDrawstring(-0.11, 0.06), createDrawstring(0.11, -0.06));

    // ================= ARMS + ARTICULATED ROBOTIC FINGERS =================
    function createArm(side) {
        const pivot = new THREE.Group();
        pivot.position.set(side * 0.54, 0.28, 0.02);

        const sleeve = new THREE.Mesh(new THREE.CapsuleGeometry(0.18, 0.36, 14, 20), hoodieMat);
        sleeve.position.set(side * 0.13, -0.22, 0.04);
        sleeve.rotation.z = side * 0.28;
        pivot.add(sleeve);

        const cuff = new THREE.Mesh(new THREE.CylinderGeometry(0.135, 0.135, 0.08, 20), hoodieDarkMat);
        cuff.position.set(side * 0.22, -0.45, 0.06);
        cuff.rotation.z = side * 0.28;
        pivot.add(cuff);

        // Mechanical Palm + 3 Cute Robot Fingers
        const hand = new THREE.Group();
        hand.position.set(side * 0.25, -0.55, 0.08);
        const palm = new THREE.Mesh(new THREE.SphereGeometry(0.095, 16, 16), mechMat);
        hand.add(palm);
        for (let f = -1; f <= 1; f++) {
            const finger = new THREE.Mesh(new THREE.CapsuleGeometry(0.022, 0.055, 6, 8), mechMat);
            finger.position.set(f * 0.04, -0.08, 0.03);
            hand.add(finger);
        }
        pivot.add(hand);

        return pivot;
    }
    const leftArm = createArm(-1);
    const rightArm = createArm(1);
    bodyGroup.add(leftArm, rightArm);

    // ================= PANTS & SNEAKERS (Tucked seamlessly into Hoodie Hem!) =================
    function createLeg(side) {
        const legGroup = new THREE.Group();
        legGroup.position.set(side * 0.25, -0.58, 0.02);

        const pant = new THREE.Mesh(new THREE.CylinderGeometry(0.20, 0.215, 0.42, 24), pantsMat);
        pant.position.y = 0.04;
        legGroup.add(pant);

        const cuff = new THREE.Mesh(new THREE.CylinderGeometry(0.23, 0.23, 0.09, 24), hoodieDarkMat);
        cuff.position.y = -0.15;
        legGroup.add(cuff);

        // Sneaker (Pastel Peach Upper + Crisp White Toe Cap & Sole)
        const shoeUpper = new THREE.Mesh(new THREE.SphereGeometry(0.2, 24, 20), peachMat);
        shoeUpper.scale.set(1.02, 0.62, 1.32);
        shoeUpper.position.set(0, -0.27, 0.08);
        legGroup.add(shoeUpper);

        const shoeCap = new THREE.Mesh(new THREE.SphereGeometry(0.188, 24, 18), shoeWhiteMat);
        shoeCap.scale.set(1.0, 0.52, 0.92);
        shoeCap.position.set(0, -0.29, 0.16);
        legGroup.add(shoeCap);

        const sole = new THREE.Mesh(new THREE.CylinderGeometry(0.21, 0.21, 0.065, 24), shoeWhiteMat);
        sole.scale.set(1.02, 1, 1.35);
        sole.position.set(0, -0.34, 0.08);
        legGroup.add(sole);

        return legGroup;
    }
    bodyGroup.add(createLeg(-1), createLeg(1));

    // ================= INTERACTION & ANIMATION STATE =================
    let targetMouseX = 0;
    let targetMouseY = 0;
    let waveTimer = 2.6; // Greet user immediately on page load!
    let bounceVel = 0;
    let bounceOffset = 0;
    let blinkTimer = 0;
    let nextBlink = 2.2;

    const bubbleText = document.getElementById('mascot-bubble-text');
    const phrases = [
        'Ada kendala? Lapor yuk! 👋',
        'AC rusak atau barang hilang?',
        'Curhat BK otomatis rahasia 🔒',
        'Klik tombol hijau buat lapor!'
    ];
    let phraseIdx = 0;

    function triggerWave(customText) {
        waveTimer = 2.4;
        bounceVel = 0.045;
        if (bubbleText) {
            bubbleText.textContent = customText || phrases[(++phraseIdx) % phrases.length];
        }
    }

    window.addEventListener('pointermove', function (e) {
        targetMouseX = (e.clientX / window.innerWidth) * 2 - 1;
        targetMouseY = -(e.clientY / window.innerHeight) * 2 + 1;
    });

    canvas.addEventListener('click', function () {
        triggerWave();
    });

    const ctaBtn = document.getElementById('cta-report-btn');
    if (ctaBtn) {
        ctaBtn.addEventListener('mouseenter', function () {
            triggerWave('Langsung chat aku di Telegram! 🚀');
        });
    }

    const ticketInput = document.getElementById('ticket_id');
    if (ticketInput) {
        ticketInput.addEventListener('focus', function () {
            targetMouseX = -0.45;
            if (bubbleText) bubbleText.textContent = 'Ketik nomor tiketmu ya! 🔎';
        });
        ticketInput.addEventListener('blur', function () {
            if (bubbleText) bubbleText.textContent = phrases[0];
        });
    }

    // Periodic friendly wave every 9 seconds
    setInterval(function () {
        if (waveTimer <= 0) waveTimer = 1.8;
    }, 9000);

    // Responsive Resize
    function onResize() {
        const w = canvas.clientWidth;
        const h = canvas.clientHeight;
        if (w > 0 && h > 0) {
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        }
    }
    window.addEventListener('resize', onResize);

    // 60fps Animation Loop
    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const dt = Math.min(clock.getDelta(), 0.05);
        const elapsed = clock.getElapsedTime();

        // Smooth floating + click bounce
        bounceOffset += bounceVel;
        bounceVel -= bounceOffset * 0.18;
        bounceVel *= 0.82;
        const floatY = Math.sin(elapsed * 2.2) * 0.045 + bounceOffset;
        robot.position.y = 0.02 + floatY;
        groundShadow.position.y = -1.16;
        groundShadow.scale.setScalar(1 - floatY * 0.45);

        // Smooth cursor tracking for Head & Eyes
        const desiredRotY = THREE.MathUtils.clamp(targetMouseX * 0.45, -0.5, 0.5);
        const desiredRotX = THREE.MathUtils.clamp(-targetMouseY * 0.25, -0.28, 0.28);
        headGroup.rotation.y = THREE.MathUtils.lerp(headGroup.rotation.y, desiredRotY, 0.08);
        headGroup.rotation.x = THREE.MathUtils.lerp(headGroup.rotation.x, desiredRotX, 0.08);
        robot.rotation.y = THREE.MathUtils.lerp(robot.rotation.y, desiredRotY * 0.35, 0.05);

        eyesGroup.position.x = THREE.MathUtils.lerp(eyesGroup.position.x, targetMouseX * 0.06, 0.12);
        eyesGroup.position.y = THREE.MathUtils.lerp(eyesGroup.position.y, -0.01 + targetMouseY * 0.04, 0.12);

        // Natural Eye Blinking
        blinkTimer += dt;
        if (blinkTimer > nextBlink) {
            const blinkProgress = (blinkTimer - nextBlink) / 0.16;
            if (blinkProgress < 1) {
                const scaleY = Math.max(0.08, Math.abs(Math.cos(blinkProgress * Math.PI)));
                leftEye.scale.y = scaleY;
                rightEye.scale.y = scaleY;
            } else {
                leftEye.scale.y = 1;
                rightEye.scale.y = 1;
                blinkTimer = 0;
                nextBlink = 2.5 + Math.random() * 2.8;
            }
        }

        // Right Arm Wave Animation ("Ngajak Lapor")
        if (waveTimer > 0) {
            waveTimer -= dt;
            const waveAngle = -2.25 + Math.sin(elapsed * 14) * 0.35;
            rightArm.rotation.z = THREE.MathUtils.lerp(rightArm.rotation.z, waveAngle, 0.18);
            rightArm.rotation.x = THREE.MathUtils.lerp(rightArm.rotation.x, -0.25, 0.18);
            headGroup.rotation.z = THREE.MathUtils.lerp(headGroup.rotation.z, 0.1, 0.1);
        } else {
            rightArm.rotation.z = THREE.MathUtils.lerp(rightArm.rotation.z, Math.sin(elapsed * 2) * 0.05, 0.1);
            rightArm.rotation.x = THREE.MathUtils.lerp(rightArm.rotation.x, 0, 0.1);
            headGroup.rotation.z = THREE.MathUtils.lerp(headGroup.rotation.z, 0, 0.08);
        }
        leftArm.rotation.z = -Math.sin(elapsed * 2) * 0.05;

        renderer.render(scene, camera);
    }

    onResize();
    animate();
});
</script>
@endpush
