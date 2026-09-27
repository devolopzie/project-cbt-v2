<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Laporan PDF</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; padding: 20px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #222; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; font-size: 14px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 13px; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        th { background-color: #f4f4f4; font-weight: bold; text-transform: uppercase; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .badge.selesai { background-color: #d4edda; color: #155724; }
        .badge.proses { background-color: #fff3cd; color: #856404; }
        .badge.pending { background-color: #f8d7da; color: #721c24; }
        .badge.dibaca { background-color: #cce5ff; color: #004085; }
        .footer { margin-top: 50px; text-align: right; font-size: 12px; font-style: italic; color: #777; }
        
        @media print {
            body { padding: 0; }
            .btn-print { display: none; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
        }
        
        .btn-print {
            display: inline-block; padding: 10px 20px;
            background-color: #007bff; color: white;
            text-decoration: none; border-radius: 5px;
            font-weight: bold; margin-bottom: 20px;
            cursor: pointer; border: none;
        }
        .btn-print:hover { background-color: #0056b3; }
    </style>
</head>
<body>

    <button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>

    <div class="header">
        <h2>Laporan Data Ticketing Sarpras</h2>
        <p>Periode: 
            @if(!empty($customDate))
                {{ \Carbon\Carbon::parse($customDate)->format('d F Y') }}
            @elseif($filter == 'week') 
                Minggu Ini
            @elseif($filter == 'month') 
                Bulan Ini
            @elseif($filter == 'year') 
                Tahun Ini
            @else 
                Semua Waktu
            @endif
        </p>
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Tiket</th>
                <th>Tanggal</th>
                <th>Pelapor</th>
                <th>Kategori</th>
                <th>Ruangan</th>
                <th>Kendala</th>
                <th>Status</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $index => $ticket)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>#TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $ticket->user->name ?? 'User' }}</td>
                <td>{{ $ticket->kategori }}</td>
                <td>{{ $ticket->ruangan }}</td>
                <td>{{ $ticket->masalah_baku ?: $ticket->masalah_asli }}</td>
                <td>
                    <span class="badge {{ $ticket->status }}">
                        {{ strtoupper($ticket->status) }}
                    </span>
                </td>
                <td>{{ $ticket->petugas ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center; padding: 20px;">Tidak ada data laporan untuk periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh Sistem Informasi Sarpras Sekolah
    </div>

</body>
</html>
