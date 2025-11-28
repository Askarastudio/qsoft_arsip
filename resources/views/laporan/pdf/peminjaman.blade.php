<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
        }
        .metadata {
            margin-bottom: 15px;
            font-size: 10px;
        }
        .filters {
            background-color: #f5f5f5;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
        }
        .summary {
            background-color: #e7f3ff;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #b3d9ff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table thead {
            background-color: #343a40;
            color: white;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        table th {
            font-weight: bold;
            font-size: 10px;
        }
        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #000;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .footer {
            text-align: center;
            font-size: 9px;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $title }}</h2>
    </div>

    <div class="metadata">
        <strong>Tanggal Generate:</strong> {{ $generatedDate }}
    </div>

    @if(!empty($filters) && array_filter($filters))
        <div class="filters">
            <strong>Filter yang Diterapkan:</strong><br>
            @if(!empty($filters['start_date']) && !empty($filters['end_date']))
                Periode: {{ \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') }}<br>
            @endif
            @if(!empty($filters['peminjam_nama']))
                Peminjam: {{ $filters['peminjam_nama'] }}<br>
            @endif
            @if(!empty($filters['status']))
                Status: {{ $filters['status'] }}<br>
            @endif
        </div>
    @endif

    <div class="summary">
        <strong>Ringkasan:</strong><br>
        Total Peminjaman: {{ $data->count() }} | 
        Dipinjam: {{ $data->where('status', 'Dipinjam')->count() }} | 
        Dikembalikan: {{ $data->where('status', 'Dikembalikan')->count() }} | 
        Hilang: {{ $data->where('status', 'Hilang')->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Arsip</th>
                <th style="width: 15%;">Peminjam</th>
                <th style="width: 12%;">Unit</th>
                <th style="width: 10%;">Tgl Pinjam</th>
                <th style="width: 10%;">Tgl Kembali</th>
                <th style="width: 8%;">Durasi</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $peminjaman)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $peminjaman->arsip->nomor_arsip }}</strong><br>
                        <small>{{ $peminjaman->arsip->nama_arsip }}</small>
                    </td>
                    <td>{{ $peminjaman->peminjam_nama }}</td>
                    <td>{{ $peminjaman->peminjam_unit }}</td>
                    <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                    <td style="text-align: center;">{{ $peminjaman->duration }} hari</td>
                    <td>
                        @if($peminjaman->status == 'Dipinjam')
                            <span class="badge badge-warning">Dipinjam</span>
                        @elseif($peminjaman->status == 'Dikembalikan')
                            <span class="badge badge-success">Dikembalikan</span>
                        @else
                            <span class="badge badge-danger">Hilang</span>
                        @endif
                    </td>
                    <td>{{ $peminjaman->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total Peminjaman: {{ $data->count() }} | Dicetak pada {{ $generatedDate }}</p>
    </div>
</body>
</html>
