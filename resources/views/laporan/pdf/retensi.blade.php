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
            @if(!empty($filters['status']))
                Status: {{ $filters['status'] }}<br>
            @endif
            @if(!empty($filters['berkas_id']))
                Berkas: {{ \App\Models\Berkas::find($filters['berkas_id'])->nama_berkas ?? '-' }}<br>
            @endif
            @if(!empty($filters['start_date']) && !empty($filters['end_date']))
                Periode: {{ \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') }}<br>
            @endif
        </div>
    @endif

    <div class="summary">
        <strong>Ringkasan:</strong><br>
        Total Arsip: {{ $data->count() }} | 
        Aktif: {{ $data->where('retention_status', 'Aktif')->count() }} | 
        Jatuh Tempo: {{ $data->where('retention_status', 'Jatuh Tempo')->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Nomor Arsip</th>
                <th style="width: 22%;">Nama Arsip</th>
                <th style="width: 15%;">Berkas</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 8%;">Retensi</th>
                <th style="width: 10%;">Jatuh Tempo</th>
                <th style="width: 18%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $arsip)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $arsip->nomor_arsip }}</td>
                    <td>{{ $arsip->nama_arsip }}</td>
                    <td>{{ $arsip->berkas->nama_berkas ?? '-' }}</td>
                    <td>{{ $arsip->tanggal_arsip ? $arsip->tanggal_arsip->format('d/m/Y') : '-' }}</td>
                    <td style="text-align: center;">{{ $arsip->retensi }} tahun</td>
                    <td>{{ $arsip->retention_due_date->format('d/m/Y') }}</td>
                    <td>
                        @if($arsip->retention_status == 'Aktif')
                            <span class="badge badge-success">Aktif</span>
                            ({{ abs($arsip->days_until_due) }} hari lagi)
                        @else
                            <span class="badge badge-danger">Jatuh Tempo</span>
                            ({{ abs($arsip->days_until_due) }} hari lewat)
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total Arsip: {{ $data->count() }} | Dicetak pada {{ $generatedDate }}</p>
    </div>
</body>
</html>
