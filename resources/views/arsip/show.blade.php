@extends('layouts.app')

@section('title', 'Detail Arsip')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Detail Arsip</h3>
                <p class="text-subtitle text-muted">Informasi lengkap arsip dokumen</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('arsip.index') }}">Daftar Arsip</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <!-- Action Buttons -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ $arsip->nama_arsip }}</h5>
                    <div>
                        <a href="{{ route('arsip.edit', $arsip->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('arsip.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Berkas Induk -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-folder"></i> Informasi Berkas Induk</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Nomor Berkas</th>
                                <td>: {{ $arsip->berkas->nomor_berkas ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nama Berkas</th>
                                <td>: 
                                    <a href="{{ route('berkas.show', $arsip->berkas->id) }}" class="text-primary">
                                        {{ $arsip->berkas->nama_berkas ?? '-' }}
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Tahun Closed File</th>
                                <td>: {{ $arsip->berkas->tahun_closed_file ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status Berkas</th>
                                <td>: 
                                    @if($arsip->berkas)
                                        @php
                                            $statusBadge = match($arsip->berkas->status_berkas ?? '') {
                                                'Open' => 'bg-success',
                                                'Closed' => 'bg-secondary',
                                                'Dipindahkan' => 'bg-warning',
                                                'Dimusnahkan' => 'bg-danger',
                                                default => 'bg-info'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusBadge }}">{{ $arsip->berkas->status_berkas }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Dasar Arsip -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-file-earmark-text"></i> Informasi Dasar Arsip</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Nomor Arsip</th>
                                <td>: <strong>{{ $arsip->nomor_arsip }}</strong></td>
                            </tr>
                            <tr>
                                <th>Nama Arsip</th>
                                <td>: {{ $arsip->nama_arsip }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Arsip</th>
                                <td>: {{ $arsip->tanggal_arsip ? $arsip->tanggal_arsip->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Naskah</th>
                                <td>: {{ $arsip->jenisNaskahDinas->nama_jenis ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Pencipta Arsip</th>
                                <td>: {{ $arsip->pencipta->nama_bagian ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Unit Pengolah</th>
                                <td>: {{ $arsip->unit_pengolah ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kode Klasifikasi</th>
                                <td>: {{ $arsip->kode_klasifikasi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Tingkat Perkembangan</th>
                                <td>: {{ $arsip->tingkat_perkembangan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-muted">Perihal / Uraian:</h6>
                        <p>{{ $arsip->perihal ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Arsip -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-info-circle"></i> Detail Arsip</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Media Arsip</th>
                                <td>: 
                                    @if($arsip->media_arsip)
                                        @php
                                            $mediaBadge = match($arsip->media_arsip) {
                                                'Kertas' => 'bg-secondary',
                                                'Digital' => 'bg-primary',
                                                'Video' => 'bg-danger',
                                                'Audio' => 'bg-warning',
                                                'Foto' => 'bg-info',
                                                default => 'bg-dark'
                                            };
                                        @endphp
                                        <span class="badge {{ $mediaBadge }}">{{ $arsip->media_arsip }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <td>: <span class="badge bg-info">{{ $arsip->jumlah }} item</span></td>
                            </tr>
                            <tr>
                                <th>Retensi</th>
                                <td>: {{ $arsip->retensi ? $arsip->retensi . ' tahun' : '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">File Dokumen</th>
                                <td>: 
                                    @if($arsip->lokasi_file)
                                        @php
                                            $fileService = new \App\Services\FileUploadService();
                                            $fileSize = $fileService->getFileSize($arsip->lokasi_file);
                                            $extension = strtolower(pathinfo($arsip->lokasi_file, PATHINFO_EXTENSION));
                                            $isPdf = $extension === 'pdf';
                                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif']);
                                        @endphp
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark-{{ $isPdf ? 'pdf' : ($isImage ? 'image' : 'text') }} fs-4 text-primary"></i>
                                            <div>
                                                <div><strong>{{ basename($arsip->lokasi_file) }}</strong></div>
                                                <small class="text-muted">{{ $fileSize }}</small>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <a href="{{ route('arsip.download', $arsip->id) }}" class="btn btn-sm btn-success">
                                                <i class="bi bi-download"></i> Download
                                            </a>
                                            @if($isPdf || $isImage)
                                                <a href="{{ route('arsip.preview', $arsip->id) }}" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="bi bi-eye"></i> Preview
                                                </a>
                                            @endif
                                        </div>
                                        @if($isImage)
                                            <div class="mt-3">
                                                <img src="{{ asset('storage/' . $arsip->lokasi_file) }}" 
                                                     alt="Preview" 
                                                     class="img-thumbnail" 
                                                     style="max-width: 300px; max-height: 200px;">
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted">Tidak ada file</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Link File (GDrive/URL)</th>
                                <td>: 
                                    @if($arsip->file_url)
                                        <a href="{{ $arsip->file_url }}" target="_blank" class="btn btn-sm btn-primary">
                                            <i class="bi bi-link-45deg"></i> Buka Link
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat Oleh</th>
                                <td>: {{ $arsip->creator->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Dibuat</th>
                                <td>: {{ $arsip->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($arsip->keterangan)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-muted">Keterangan:</h6>
                        <p>{{ $arsip->keterangan }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Riwayat Peminjaman -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="bi bi-clock-history"></i> Riwayat Peminjaman</h5>
            </div>
            <div class="card-body">
                @if($arsip->peminjaman->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Unit</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($arsip->peminjaman()->orderBy('tanggal_pinjam', 'desc')->get() as $peminjaman)
                            <tr>
                                <td>{{ $peminjaman->peminjam_nama }}</td>
                                <td>{{ $peminjaman->peminjam_unit }}</td>
                                <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td>
                                    @if($peminjaman->tanggal_kembali)
                                        {{ $peminjaman->tanggal_kembali->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $badges = [
                                            'Dipinjam' => 'warning',
                                            'Dikembalikan' => 'success',
                                            'Hilang' => 'danger',
                                        ];
                                        $color = $badges[$peminjaman->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ $peminjaman->status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('peminjaman.show', $peminjaman->id) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Belum ada riwayat peminjaman untuk arsip ini.
                </div>
                @endif
            </div>
        </div>

        <!-- Informasi Update -->
        @if($arsip->updated_at != $arsip->created_at)
        <div class="card mt-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="bi bi-clock-history"></i> 
                            Terakhir diupdate: {{ $arsip->updated_at->format('d/m/Y H:i') }}
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            <i class="bi bi-person"></i> 
                            Oleh: {{ $arsip->updater->name ?? '-' }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </section>
</div>
@endsection
