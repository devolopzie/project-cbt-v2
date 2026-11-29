<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Helpdesk AI Terpadu Sekolah</title>
    <style>
        @page { margin: 22px 24px; }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            color: #1f2937;
            font-size: 10px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #2A3528;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #18201A;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header .sub {
            margin: 3px 0 0;
            font-size: 10px;
            color: #4b5563;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }
        .meta-table td {
            border: none;
            padding: 2px 0;
            font-size: 9.5px;
            color: #374151;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.data th {
            background-color: #2A3528;
            color: #F7F4ED;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8.5px;
            padding: 7px 6px;
            border: 1px solid #3D4C3A;
            text-align: left;
        }
        table.data td {
            border: 1px solid #d1d5db;
            padding: 6px;
            vertical-align: top;
            font-size: 9px;
        }
        table.data tr:nth-child(even) td {
            background-color: #f9fafb;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-selesai { background-color: #d1fae5; color: #065f46; }
        .status-proses { background-color: #dbeafe; color: #1e40af; }
        .status-dibaca { background-color: #e0f2fe; color: #075985; }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        .prio-tinggi { background-color: #fee2e2; color: #991b1b; }
        .prio-sedang { background-color: #fef3c7; color: #92400e; }
        .prio-rendah { background-color: #e5e7eb; color: #374151; }
        .secret {
            color: #991b1b;
            font-weight: bold;
            font-size: 8px;
        }
        .footer {
            margin-top: 18px;
            border-top: 1px solid #d1d5db;
            padding-top: 8px;
            font-size: 8.5px;
            color: #6b7280;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Helpdesk AI Terpadu — SMK Wikrama Bogor</h1>
        <p class="sub">Dokumen Rekapitulasi Tiket Multi-Divisi (Digenerate Resmi via Laravel DomPDF)</p>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>Cakupan Akses:</strong> {{ $scopeLabel ?? 'Seluruh Divisi' }}</td>
            <td style="text-align: right;"><strong>Dicetak Pada:</strong> {{ now()->format('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td>
                <strong>Periode:</strong>
                @if(!empty($customDate))
                    {{ \Carbon\Carbon::parse($customDate)->format('d F Y') }}
                @elseif($filter === 'week')
                    Minggu Ini
                @elseif($filter === 'month')
                    Bulan Ini
                @elseif($filter === 'year')
                    Tahun Ini
                @else
                    Semua Waktu
                @endif
            </td>
            <td style="text-align: right;"><strong>Total Tiket:</strong> {{ $tickets->count() }} Laporan</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th style="width: 68px;">Kode</th>
                <th style="width: 72px;">Divisi</th>
                <th style="width: 56px;">Channel</th>
                <th style="width: 85px;">Pelapor</th>
                <th style="width: 90px;">Lokasi / Kategori</th>
                <th>Ringkasan Masalah</th>
                <th style="width: 55px;">Prioritas</th>
                <th style="width: 58px;">Status</th>
                <th style="width: 75px;">Petugas</th>
                <th style="width: 72px;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $index => $ticket)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $ticket->kode_tiket }}</strong>
                    @if($ticket->is_confidential)
                        <div class="secret">[RAHASIA]</div>
                    @endif
                </td>
                <td>{{ $ticket->department?->name ?? 'Umum' }}</td>
                <td>{{ strtoupper($ticket->source_channel ?? 'telegram') }}</td>
                <td>{{ $ticket->is_confidential ? 'Anonim (Terlindungi)' : ($ticket->user?->name ?? 'Warga') }}</td>
                <td>
                    <strong>{{ $ticket->ruangan }}</strong><br>
                    <span style="color:#4b5563;">{{ $ticket->kategori }}</span>
                </td>
                <td>
                    {{ $ticket->masalah_baku ?: $ticket->masalah_asli }}
                    @if($ticket->lostFoundDetail)
                        <br><span style="color:#0369a1;">Lost &amp; Found: {{ $ticket->lostFoundDetail->nama_barang }} ({{ strtoupper($ticket->lostFoundDetail->claim_status) }})</span>
                    @endif
                </td>
                <td>
                    <span class="badge prio-{{ strtolower($ticket->prioritas ?? 'sedang') }}">{{ $ticket->prioritas }}</span>
                </td>
                <td>
                    <span class="badge status-{{ $ticket->status }}">{{ strtoupper($ticket->status) }}</span>
                </td>
                <td>{{ $ticket->petugas ?? '-' }}</td>
                <td>{{ $ticket->created_at?->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="11" style="text-align: center; padding: 18px; color: #6b7280;">
                    Tidak ada data tiket pada periode yang dipilih.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Sistem Helpdesk AI Terpadu Multi-Divisi — SMK Wikrama Bogor | Dicetak otomatis oleh sistem
    </div>
</body>
</html>
