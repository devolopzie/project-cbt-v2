@extends('layouts.admin')

@section('title', 'Analitik Helpdesk Multi-Divisi')

@section('content')

<!-- Header & Period Filter -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-stone-900 dark:text-adm-text font-display flex items-center gap-2">
            <span>Analitik Helpdesk Multi-Divisi</span>
            <span class="text-lg">📊</span>
        </h2>
        <p class="text-stone-600 dark:text-stone-300 text-xs sm:text-sm mt-1">
            Pemetaan laporan lintas divisi, tingkat penyelesaian, kepuasan pelapor, dan evaluasi aset sekolah.
        </p>
    </div>

    <!-- Actions: Period Filter & Export PDF (DomPDF) -->
    <div class="flex items-center gap-2.5">
        <form action="{{ route('statistik') }}" method="GET" class="flex items-center">
            <select name="filter" onchange="this.form.submit()" class="bg-white dark:bg-adm-sidebar border border-stone-300 dark:border-adm-border rounded-xl text-xs sm:text-sm px-3.5 py-2 focus:outline-none focus:border-sage-500 text-stone-800 dark:text-adm-text font-medium shadow-xs cursor-pointer">
                <option value="all" {{ ($filter ?? 'all') == 'all' ? 'selected' : '' }}>📅 Semua Waktu</option>
                <option value="month" {{ ($filter ?? '') == 'month' ? 'selected' : '' }}>📅 Bulan Ini</option>
                <option value="year" {{ ($filter ?? '') == 'year' ? 'selected' : '' }}>📅 Tahun Ini</option>
            </select>
        </form>
        <a href="{{ route('dashboard.exportPdf', ['filter' => $filter ?? 'all']) }}" class="px-3.5 py-2 rounded-xl bg-sage-700 hover:bg-sage-600 text-cream border border-sage-600 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-xs transition-colors" title="Unduh Laporan PDF via DomPDF">
            <i class="fas fa-file-pdf text-gold-400"></i>
            <span class="hidden sm:inline">Export PDF</span>
        </a>
    </div>
</div>

<!-- 4 KPI Summary Cards (Full Text, No Truncation Glitches) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
    
    <!-- Card 1: Total Laporan -->
    <div class="admin-card rounded-2xl p-5 sm:p-6 flex items-center justify-between relative overflow-hidden group">
        <div>
            <div class="text-xs sm:text-sm text-stone-600 dark:text-adm-muted mb-1 font-medium">Total Laporan Masuk</div>
            <div class="text-3xl font-extrabold text-stone-900 dark:text-adm-text font-display">{{ $totalLaporan }}</div>
            <div class="text-[11px] text-stone-500 dark:text-stone-400 mt-1">Seluruh tiket tercatat</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-stone-100 dark:bg-stone-800 flex items-center justify-center text-xl text-stone-600 dark:text-stone-300 flex-shrink-0">
            <i class="fas fa-folder-open"></i>
        </div>
    </div>
    
    <!-- Card 2: Persentase Selesai -->
    <div class="admin-card rounded-2xl p-5 sm:p-6 flex items-center justify-between relative overflow-hidden group">
        <div>
            <div class="text-xs sm:text-sm text-stone-600 dark:text-adm-muted mb-1 font-medium">Tingkat Penyelesaian</div>
            <div class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 font-display">{{ $persenSelesai }}%</div>
            <div class="text-[11px] text-emerald-700 dark:text-emerald-300 mt-1 font-medium">{{ $statusCounts['selesai'] }} dari {{ $totalLaporan }} tiket rampung</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 flex items-center justify-center text-xl text-emerald-600 dark:text-emerald-400 flex-shrink-0">
            <i class="fas fa-circle-check"></i>
        </div>
    </div>

    <!-- Card 3: Kategori Terbanyak (Tanpa terpotong w-32) -->
    <div class="admin-card rounded-2xl p-5 sm:p-6 flex items-center justify-between relative overflow-hidden group">
        <div class="min-w-0 pr-2">
            <div class="text-xs sm:text-sm text-stone-600 dark:text-adm-muted mb-1 font-medium">Kategori Terbanyak</div>
            <div class="text-xl sm:text-2xl font-extrabold text-amber-600 dark:text-amber-400 font-display truncate" title="{{ $isuTerbanyak }}">
                {{ $isuTerbanyak }}
            </div>
            <div class="text-[11px] text-stone-500 dark:text-stone-400 mt-1">{{ $isuTerbanyakCount }} kendala dilaporkan</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/60 flex items-center justify-center text-xl text-amber-600 dark:text-amber-400 flex-shrink-0">
            <i class="fas fa-tags"></i>
        </div>
    </div>

    <!-- Card 4: Ruangan Paling Rawan (Tanpa terpotong w-32) -->
    <div class="admin-card rounded-2xl p-5 sm:p-6 flex items-center justify-between relative overflow-hidden group">
        <div class="min-w-0 pr-2">
            <div class="text-xs sm:text-sm text-stone-600 dark:text-adm-muted mb-1 font-medium">Ruangan Paling Rawan</div>
            <div class="text-xl sm:text-2xl font-extrabold text-blue-600 dark:text-sky-400 font-display truncate" title="{{ $wilayahAktif }}">
                {{ $wilayahAktif }}
            </div>
            <div class="text-[11px] text-stone-500 dark:text-stone-400 mt-1">{{ $wilayahAktifCount }} laporan perbaikan</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/60 flex items-center justify-center text-xl text-blue-600 dark:text-sky-400 flex-shrink-0">
            <i class="fas fa-door-open"></i>
        </div>
    </div>
</div>

<!-- Charts & Urgensi Section -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
    
    <!-- Chart 1: Rasio Status Penanganan (Donut Chart) -->
    <div class="lg:col-span-6 admin-card rounded-2xl p-5 sm:p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-stone-900 dark:text-adm-text text-sm sm:text-base flex items-center gap-2">
                <i class="fas fa-chart-pie text-emerald-600"></i>
                <span>Rasio Status Penanganan</span>
            </h3>
            <span class="text-xs text-stone-500 font-mono">{{ $totalLaporan }} Tiket</span>
        </div>
        <div class="relative h-64 w-full flex items-center justify-center">
            <canvas id="statusChart"></canvas>
        </div>
    </div>

    <!-- Chart 2: Distribusi Kategori Masalah (Pie Chart) -->
    <div class="lg:col-span-6 admin-card rounded-2xl p-5 sm:p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-stone-900 dark:text-adm-text text-sm sm:text-base flex items-center gap-2">
                <i class="fas fa-layer-group text-blue-600"></i>
                <span>Distribusi Kategori Kerusakan</span>
            </h3>
            <span class="text-xs text-stone-500 font-mono">{{ count($kategoriLabels) }} Kategori</span>
        </div>
        <div class="relative h-64 w-full flex items-center justify-center">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>

<!-- Sebaran Tingkat Urgensi & Prioritas Penanganan -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 mb-8">
    <!-- Prioritas Tinggi -->
    <div class="admin-card rounded-2xl p-5 border-l-4 border-l-rose-500 relative overflow-hidden group">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-rose-600 dark:text-rose-400 uppercase tracking-wider">Prioritas Tinggi (Darurat)</span>
                <div class="text-2xl font-extrabold text-stone-900 dark:text-adm-text mt-1">
                    {{ $priorityCounts['tinggi'] }} <span class="text-xs font-normal text-stone-500">tiket</span>
                </div>
                <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-1">Asesmen CBT, listrik utama, server lab.</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center text-lg flex-shrink-0 group-hover:scale-105 transition-transform">
                <i class="fas fa-fire-flame-curved"></i>
            </div>
        </div>
    </div>

    <!-- Prioritas Sedang -->
    <div class="admin-card rounded-2xl p-5 border-l-4 border-l-amber-500 relative overflow-hidden group">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-amber-600 dark:text-amber-400 uppercase tracking-wider">Prioritas Sedang</span>
                <div class="text-2xl font-extrabold text-stone-900 dark:text-adm-text mt-1">
                    {{ $priorityCounts['sedang'] }} <span class="text-xs font-normal text-stone-500">tiket</span>
                </div>
                <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-1">AC bocor, proyektor redup, mik kelas.</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg flex-shrink-0 group-hover:scale-105 transition-transform">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>

    <!-- Prioritas Rendah -->
    <div class="admin-card rounded-2xl p-5 border-l-4 border-l-emerald-500 relative overflow-hidden group">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">Prioritas Rendah</span>
                <div class="text-2xl font-extrabold text-stone-900 dark:text-adm-text mt-1">
                    {{ $priorityCounts['rendah'] }} <span class="text-xs font-normal text-stone-500">tiket</span>
                </div>
                <p class="text-[11px] text-stone-500 dark:text-stone-400 mt-1">Gagang pintu longgar, cat pudar, mebel.</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-lg flex-shrink-0 group-hover:scale-105 transition-transform">
                <i class="fas fa-circle-info"></i>
            </div>
        </div>
    </div>
</div>

<!-- NEW SECTION: Peringkat Ruangan Paling Rawan & Evaluasi Aset (Leaderboard) -->
<div class="admin-card rounded-2xl overflow-hidden shadow-xs mb-8">
    <div class="p-5 border-b border-stone-200 dark:border-adm-border flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-stone-50/50 dark:bg-[#1A221C]">
        <div>
            <h3 class="font-bold text-stone-900 dark:text-adm-text text-base flex items-center gap-2">
                <i class="fas fa-ranking-star text-amber-500"></i>
                <span>Peringkat Ruangan Paling Sering Bermasalah</span>
            </h3>
            <p class="text-xs text-stone-500 dark:text-adm-muted mt-0.5">
                Evaluasi titik ruangan sekolah yang paling sering membutuhkan perbaikan fasilitas.
            </p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-sage-700 dark:text-sage-400 hover:underline flex items-center gap-1">
            <span>Buka Antrean Tiket</span>
            <i class="fas fa-arrow-right text-[10px]"></i>
        </a>
    </div>

    <div class="overflow-x-auto custom-scroll">
        <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <thead>
                <tr class="border-b border-stone-200 dark:border-adm-border bg-stone-100/70 dark:bg-[#151D17] text-xs font-semibold uppercase tracking-wider text-stone-700 dark:text-stone-300">
                    <th class="py-3 px-4 sm:px-5 w-16 text-center">No</th>
                    <th class="py-3 px-4 sm:px-5">Ruangan / Fasilitas</th>
                    <th class="py-3 px-4 sm:px-5 text-center">Total Laporan</th>
                    <th class="py-3 px-4 sm:px-5">Progres Penyelesaian</th>
                    <th class="py-3 px-4 sm:px-5 text-center">Tingkat Tuntas</th>
                    <th class="py-3 px-4 sm:px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200 dark:divide-adm-border/70">
                @forelse($ruanganRanking as $index => $rank)
                @php
                    $persenRuangan = $rank->total > 0 ? round(($rank->selesai_count / $rank->total) * 100) : 0;
                @endphp
                <tr class="hover:bg-stone-50 dark:hover:bg-adm-hover transition-colors">
                    <!-- Rank Number -->
                    <td class="py-4 px-4 sm:px-5 text-center">
                        <span class="w-7 h-7 rounded-lg font-bold flex items-center justify-center mx-auto text-xs {{ $index === 0 ? 'bg-amber-100 text-amber-900 border border-amber-300 font-extrabold' : 'bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300' }}">
                            #{{ $index + 1 }}
                        </span>
                    </td>

                    <!-- Ruangan Name -->
                    <td class="py-4 px-4 sm:px-5 whitespace-nowrap">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300 flex items-center justify-center text-xs">
                                <i class="fas fa-door-closed"></i>
                            </span>
                            <span class="font-bold text-stone-900 dark:text-adm-text text-sm">
                                {{ $rank->ruangan }}
                            </span>
                        </div>
                    </td>

                    <!-- Total Laporan -->
                    <td class="py-4 px-4 sm:px-5 text-center font-bold text-stone-900 dark:text-adm-text font-mono text-sm">
                        {{ $rank->total }}
                    </td>

                    <!-- Progress Bar -->
                    <td class="py-4 px-4 sm:px-5 min-w-[180px]">
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-xs text-stone-500">
                                <span>{{ $rank->selesai_count }} selesai</span>
                                <span>{{ $rank->total - $rank->selesai_count }} tertunda</span>
                            </div>
                            <div class="w-full h-2 bg-stone-100 dark:bg-stone-800 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $persenRuangan }}%"></div>
                            </div>
                        </div>
                    </td>

                    <!-- Persentase Tuntas Badge -->
                    <td class="py-4 px-4 sm:px-5 text-center whitespace-nowrap">
                        <span class="px-2.5 py-1 rounded-md text-xs font-bold font-mono {{ $persenRuangan == 100 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' }}">
                            {{ $persenRuangan }}%
                        </span>
                    </td>

                    <!-- Action Link -->
                    <td class="py-4 px-4 sm:px-5 text-right whitespace-nowrap">
                        <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg bg-white dark:bg-adm-card hover:bg-stone-50 text-stone-700 dark:text-stone-200 border border-stone-300 dark:border-adm-border text-xs font-semibold transition-colors shadow-2xs">
                            Cek Antrean
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-10 text-center text-stone-500 text-xs sm:text-sm">
                        Belum ada riwayat ruangan tercatat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Rekap Multi-Divisi, Kepuasan Pelapor & Inventaris Aset Sekolah -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8 mb-8">
    <!-- Kepuasan Pelapor (ticket_feedbacks) -->
    <div class="admin-card rounded-2xl p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-stone-900 dark:text-adm-text text-sm sm:text-base flex items-center gap-2">
                    <i class="fas fa-star text-gold-400"></i>
                    <span>Kepuasan Pelapor</span>
                </h3>
                <span class="text-xs font-mono text-stone-500 dark:text-adm-muted">{{ $feedbackCount }} Ulasan</span>
            </div>
            <div class="flex items-baseline gap-2 my-3">
                <span class="text-4xl font-extrabold text-gold-500 font-display">{{ number_format($feedbackAvg, 1) }}</span>
                <span class="text-sm text-stone-500 dark:text-adm-muted">/ 5.0 Bintang</span>
            </div>
            <div class="flex items-center gap-1 text-gold-400 text-sm mb-3">
                @for($star = 1; $star <= 5; $star++)
                    <i class="{{ $star <= round($feedbackAvg) ? 'fas' : 'far' }} fa-star"></i>
                @endfor
            </div>
        </div>
        <p class="text-xs text-stone-500 dark:text-adm-muted">Dihitung langsung dari tabel <code>ticket_feedbacks</code> yang diisi warga di halaman lacak tiket.</p>
    </div>

    <!-- Distribusi per Divisi -->
    <div class="admin-card rounded-2xl p-6">
        <h3 class="font-bold text-stone-900 dark:text-adm-text text-sm sm:text-base flex items-center gap-2 mb-4">
            <i class="fas fa-building-shield text-sage-500"></i>
            <span>Distribusi per Divisi</span>
        </h3>
        <div class="space-y-3">
            @forelse($departmentStats as $dept)
            <div class="flex items-center justify-between p-3 rounded-xl bg-stone-50 dark:bg-[#141B15] border border-stone-200 dark:border-adm-border">
                <div>
                    <div class="text-xs font-bold text-stone-900 dark:text-adm-text">{{ $dept->name }}</div>
                    <div class="text-[10px] font-mono text-stone-500 dark:text-adm-muted">{{ $dept->code }}</div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-sage-800 text-cream font-mono font-bold text-xs">{{ $dept->total_tickets }} Tiket</span>
            </div>
            @empty
            <p class="text-xs text-stone-500 dark:text-adm-muted">Belum ada data divisi.</p>
            @endforelse
        </div>
    </div>

    <!-- Rekap Aset Sekolah (school_assets) -->
    <div class="admin-card rounded-2xl p-6">
        <h3 class="font-bold text-stone-900 dark:text-adm-text text-sm sm:text-base flex items-center gap-2 mb-4">
            <i class="fas fa-boxes-stacked text-sky-500"></i>
            <span>Aset Sekolah Terpantau</span>
        </h3>
        <div class="space-y-2.5">
            @forelse($assetSummary as $asset)
            <div class="flex items-center justify-between p-2.5 rounded-xl bg-stone-50 dark:bg-[#141B15] border border-stone-200 dark:border-adm-border">
                <div class="min-w-0 pr-2">
                    <div class="text-xs font-bold text-stone-900 dark:text-adm-text truncate">{{ $asset->name }}</div>
                    <div class="text-[10px] text-stone-500 dark:text-adm-muted truncate">{{ $asset->asset_code }} • {{ $asset->location?->name ?? '-' }}</div>
                </div>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono bg-amber-950/60 text-gold-400 shrink-0">{{ $asset->sarpras_details_count }}x</span>
            </div>
            @empty
            <p class="text-xs text-stone-500 dark:text-adm-muted">Belum ada data aset terdaftar.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Rasio Status Penanganan (Donut Chart)
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Dibaca', 'Proses', 'Selesai'],
            datasets: [{
                data: [{{ $statusCounts['pending'] }}, {{ $statusCounts['dibaca'] }}, {{ $statusCounts['proses'] }}, {{ $statusCounts['selesai'] }}],
                backgroundColor: [
                    '#f59e0b', // amber-500 (pending)
                    '#3b82f6', // blue-500 (dibaca)
                    '#6366f1', // indigo-500 (proses)
                    '#10b981', // emerald-500 (selesai)
                ],
                borderWidth: 0,
                cutout: '70%' // Donut thickness
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        padding: 16,
                        font: {
                            family: "'Plus Jakarta Sans', sans-serif",
                            size: 12
                        }
                    }
                }
            }
        }
    });

    // 2. Distribusi Kategori Masalah (Pie Chart)
    const ctxCategory = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCategory, {
        type: 'pie',
        data: {
            labels: {!! json_encode($kategoriLabels) !!},
            datasets: [{
                data: {!! json_encode($kategoriData) !!},
                backgroundColor: [
                    '#3b82f6', // blue-500
                    '#10b981', // emerald-500
                    '#f59e0b', // amber-500
                    '#8b5cf6', // purple-500
                    '#ec4899', // pink-500
                    '#06b6d4', // cyan-500
                ],
                borderWidth: 1,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        padding: 14,
                        boxWidth: 8,
                        font: {
                            family: "'Plus Jakarta Sans', sans-serif",
                            size: 11
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection
