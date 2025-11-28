@extends('layouts.app')

@section('title', 'Laporan Arsip')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">📊 Laporan Arsip</h5>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form action="{{ route('laporan.arsip.generate') }}" method="GET" id="filterForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="berkas_id" class="form-label">Berkas</label>
                                <select class="form-select" id="berkas_id" name="berkas_id">
                                    <option value="">-- Semua Berkas --</option>
                                    @foreach($berkas as $b)
                                        <option value="{{ $b->id }}" {{ (isset($filters['berkas_id']) && $filters['berkas_id'] == $b->id) ? 'selected' : '' }}>
                                            {{ $b->nama_berkas }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                       value="{{ $filters['start_date'] ?? '' }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                       value="{{ $filters['end_date'] ?? '' }}">
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-file-earmark-text"></i> Generate Laporan
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ route('laporan.arsip') }}'">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </button>
                            @if(isset($data) && $data->count() > 0)
                                <a href="{{ route('laporan.arsip.export-pdf') }}?{{ http_build_query($filters ?? []) }}" 
                                   class="btn btn-danger" target="_blank">
                                    <i class="bi bi-file-pdf"></i> Export PDF
                                </a>
                            @endif
                        </div>
                    </form>

                    @if(isset($data))
                        <hr class="my-4">
                        
                        @if($data->count() > 0)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">Total Arsip: <span class="badge bg-primary">{{ $data->count() }}</span></h6>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No</th>
                                            <th>Nomor Arsip</th>
                                            <th>Nama Arsip</th>
                                            <th>Berkas</th>
                                            <th>Jenis Naskah</th>
                                            <th>Tanggal</th>
                                            <th>Pencipta</th>
                                            <th>Lokasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($data as $index => $arsip)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $arsip->nomor_arsip }}</td>
                                                <td>{{ $arsip->nama_arsip }}</td>
                                                <td>{{ $arsip->berkas->nama_berkas ?? '-' }}</td>
                                                <td>{{ $arsip->jenisNaskahDinas->nama_naskah ?? '-' }}</td>
                                                <td>{{ $arsip->tanggal_arsip ? $arsip->tanggal_arsip->format('d/m/Y') : '-' }}</td>
                                                <td>{{ $arsip->pencipta->nama_bagian ?? '-' }}</td>
                                                <td>
                                                    @if($arsip->berkas && $arsip->berkas->subrak)
                                                        {{ $arsip->berkas->subrak->rak->gudang->nama_gudang }} / 
                                                        {{ $arsip->berkas->subrak->rak->nama_rak }} / 
                                                        {{ $arsip->berkas->subrak->nama_subrak }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Tidak ada data arsip yang sesuai dengan filter yang dipilih.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
