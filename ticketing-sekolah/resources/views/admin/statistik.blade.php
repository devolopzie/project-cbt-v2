@extends('layouts.admin')

@section('title', 'Analitik')

@section('content')
<div class="mb-6 flex items-center justify-between gap-3">
    <h1 class="text-2xl font-extrabold text-zinc-950 tracking-tight">Analitik</h1>

    <div class="flex items-center gap-2">
        <form action="{{ route('statistik') }}" method="GET">
            <select name="filter" onchange="this.form.submit()" class="bg-white border border-zinc-200 rounded-xl text-xs px-3 py-2 text-zinc-800 font-medium">
                <option value="all" {{ ($filter ?? 'all') == 'all' ? 'selected' : '' }}>Semua Waktu</option>
                <option value="month" {{ ($filter ?? '') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="year" {{ ($filter ?? '') == 'year' ? 'selected' : '' }}>Tahun Ini</option>
            </select>
        </form>
        <a href="{{ route('dashboard.exportPdf', ['filter' => $filter ?? 'all']) }}" class="px-3.5 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-semibold flex items-center gap-1.5">
            <i class="fas fa-file-pdf text-rose-400"></i>
            <span>PDF</span>
        </a>
    </div>
</div>

<!-- 4 Clean KPI Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-zinc-500 block mb-1">Total Laporan</span>
        <div class="text-3xl font-extrabold text-zinc-950 font-display">{{ $totalLaporan }}</div>
    </div>
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-emerald-600 block mb-1">Penyelesaian</span>
        <div class="text-3xl font-extrabold text-emerald-600 font-display">{{ $persenSelesai }}%</div>
    </div>
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-amber-600 block mb-1">Top Kategori</span>
        <div class="text-lg font-extrabold text-zinc-950 font-display truncate" title="{{ $isuTerbanyak }}">{{ $isuTerbanyak }}</div>
        <span class="text-[11px] font-mono text-zinc-400">{{ $isuTerbanyakCount }} tiket</span>
    </div>
    <div class="saas-card p-5">
        <span class="text-xs font-semibold text-sky-600 block mb-1">Lokasi Rawan</span>
        <div class="text-lg font-extrabold text-zinc-950 font-display truncate" title="{{ $wilayahAktif }}">{{ $wilayahAktif }}</div>
        <span class="text-[11px] font-mono text-zinc-400">{{ $wilayahAktifCount }} tiket</span>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
    <div class="saas-card p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-zinc-950">Status Penanganan</h3>
            <span class="text-xs font-mono text-zinc-400">{{ $totalLaporan }}</span>
        </div>
        <div class="relative h-56 w-full">
            <canvas id="statusChart"></canvas>
        </div>
    </div>

    <div class="saas-card p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-zinc-950">Kategori Laporan</h3>
            <span class="text-xs font-mono text-zinc-400">{{ count($kategoriLabels) }}</span>
        </div>
        <div class="relative h-56 w-full">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>

<!-- Kepuasan, Divisi & Aset -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="saas-card p-5 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-sm font-bold text-zinc-950">Rating Kepuasan</h3>
                <span class="text-xs font-mono text-zinc-400">{{ $feedbackCount }} ulasan</span>
            </div>
            <div class="flex items-baseline gap-1.5 my-2">
                <span class="text-4xl font-extrabold text-zinc-950 font-display">{{ number_format($feedbackAvg, 1) }}</span>
                <span class="text-xs text-zinc-400">/ 5.0</span>
            </div>
            <div class="flex gap-1 text-amber-400 text-xs">
                @for($star = 1; $star <= 5; $star++)
                    <i class="{{ $star <= round($feedbackAvg) ? 'fas' : 'far' }} fa-star"></i>
                @endfor
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-zinc-100 flex items-center justify-between text-xs text-zinc-500">
            <span>Tinggi: <strong class="text-rose-600">{{ $priorityCounts['tinggi'] }}</strong></span>
            <span>Sedang: <strong class="text-amber-600">{{ $priorityCounts['sedang'] }}</strong></span>
            <span>Rendah: <strong class="text-zinc-700">{{ $priorityCounts['rendah'] }}</strong></span>
        </div>
    </div>

    <div class="saas-card p-5">
        <h3 class="text-sm font-bold text-zinc-950 mb-3">Per Divisi</h3>
        <div class="space-y-2">
            @forelse($departmentStats as $dept)
            <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-zinc-50 border border-zinc-200/70 text-xs">
                <span class="font-semibold text-zinc-800">{{ $dept->name }}</span>
                <span class="font-mono font-bold text-zinc-950">{{ $dept->total_tickets }}</span>
            </div>
            @empty
            <p class="text-xs text-zinc-400">Belum ada data.</p>
            @endforelse
        </div>
    </div>

    <div class="saas-card p-5">
        <h3 class="text-sm font-bold text-zinc-950 mb-3">Aset Terpantau</h3>
        <div class="space-y-2">
            @forelse($assetSummary as $asset)
            <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-zinc-50 border border-zinc-200/70 text-xs">
                <div class="min-w-0 pr-2">
                    <div class="font-semibold text-zinc-900 truncate">{{ $asset->name }}</div>
                    <div class="text-[10px] font-mono text-zinc-400 truncate">{{ $asset->asset_code }}</div>
                </div>
                <span class="px-2 py-0.5 rounded-md font-mono font-bold text-[11px] bg-white border border-zinc-200 text-zinc-800 shrink-0">{{ $asset->sarpras_details_count }}x</span>
            </div>
            @empty
            <p class="text-xs text-zinc-400">Belum ada aset.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Leaderboard Lokasi -->
<div class="saas-card overflow-hidden">
    <div class="px-5 py-3.5 border-b border-zinc-200">
        <h3 class="text-sm font-bold text-zinc-950">Lokasi Terbanyak</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-zinc-50/80 border-b border-zinc-200 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                    <th class="py-3 px-5 w-12">#</th>
                    <th class="py-3 px-5">Lokasi</th>
                    <th class="py-3 px-5 text-center">Tiket</th>
                    <th class="py-3 px-5">Progres</th>
                    <th class="py-3 px-5 text-right">Tuntas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse($ruanganRanking as $index => $rank)
                @php
                    $persenRuangan = $rank->total > 0 ? round(($rank->selesai_count / $rank->total) * 100) : 0;
                @endphp
                <tr class="hover:bg-zinc-50/70">
                    <td class="py-3 px-5 font-mono font-bold text-zinc-400">{{ $index + 1 }}</td>
                    <td class="py-3 px-5 font-semibold text-zinc-900">{{ $rank->ruangan }}</td>
                    <td class="py-3 px-5 text-center font-mono font-bold text-zinc-950">{{ $rank->total }}</td>
                    <td class="py-3 px-5 min-w-[160px]">
                        <div class="w-full h-1.5 bg-zinc-100 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $persenRuangan }}%"></div>
                        </div>
                    </td>
                    <td class="py-3 px-5 text-right font-mono font-bold text-emerald-600">{{ $persenRuangan }}%</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-zinc-400">Belum ada data lokasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('statusChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Dibaca', 'Proses', 'Selesai'],
            datasets: [{
                data: [{{ $statusCounts['pending'] }}, {{ $statusCounts['dibaca'] }}, {{ $statusCounts['proses'] }}, {{ $statusCounts['selesai'] }}],
                backgroundColor: ['#f59e0b', '#0ea5e9', '#6366f1', '#10b981'],
                borderWidth: 0,
                cutout: '72%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { color: '#52525B', usePointStyle: true, padding: 14, font: { family: 'Plus Jakarta Sans', size: 11 } } }
            }
        }
    });

    new Chart(document.getElementById('categoryChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($kategoriLabels) !!},
            datasets: [{
                data: {!! json_encode($kategoriData) !!},
                backgroundColor: ['#10b981', '#0ea5e9', '#f59e0b', '#f43f5e', '#8b5cf6', '#14b8a6'],
                borderWidth: 0,
                cutout: '72%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { color: '#52525B', usePointStyle: true, padding: 12, font: { family: 'Plus Jakarta Sans', size: 11 } } }
            }
        }
    });
});
</script>
@endpush
@endsection
