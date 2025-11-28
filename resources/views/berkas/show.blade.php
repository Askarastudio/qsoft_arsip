@extends('layouts.app')

@section('title', 'Detail Berkas')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Detail Berkas</h3>
                <p class="text-subtitle text-muted">Informasi lengkap berkas arsip</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('berkas.index') }}">Daftar Berkas</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <!-- Informasi Berkas -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Informasi Berkas</h5>
                    <div>
                        <a href="{{ route('berkas.edit', $berkas->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('berkas.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Nomor Berkas</th>
                                <td>: {{ $berkas->nomor_berkas }}</td>
                            </tr>
                            <tr>
                                <th>Nama Berkas</th>
                                <td>: {{ $berkas->nama_berkas }}</td>
                            </tr>
                            <tr>
                                <th>Pencipta Arsip</th>
                                <td>: {{ $berkas->pencipta->nama_bagian ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kode Klasifikasi</th>
                                <td>: {{ $berkas->instrument->kode_klasifikasi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Urusan</th>
                                <td>: {{ $berkas->instrument->urusan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Uraian Informasi</th>
                                <td>: {{ $berkas->uraian_informasi }}</td>
                            </tr>
                            <tr>
                                <th>Kurun Waktu</th>
                                <td>: {{ $berkas->kurun_waktu ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Tahun Closed File</th>
                                <td>: {{ $berkas->tahun_closed_file ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah Arsip</th>
                                <td>: <span class="badge bg-info">{{ $berkas->jumlah_arsip }} dokumen</span></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Tingkat Perkembangan</th>
                                <td>: {{ $berkas->tingkat_perkembangan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Hak Akses</th>
                                <td>: {{ $berkas->hak_akses ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Retensi Aktif</th>
                                <td>: {{ $berkas->retensi_aktif ?? '-' }} tahun</td>
                            </tr>
                            <tr>
                                <th>Retensi Inaktif</th>
                                <td>: {{ $berkas->retensi_inaktif ?? '-' }} tahun</td>
                            </tr>
                            <tr>
                                <th>Keterangan JRA</th>
                                <td>: {{ $berkas->ket_jra ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kategori Arsip</th>
                                <td>: 
                                    @if($berkas->kategori_arsip)
                                        <span class="badge bg-primary">{{ $berkas->kategori_arsip }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Status Berkas</th>
                                <td>: 
                                    @php
                                        $badgeClass = match($berkas->status_berkas) {
                                            'Open' => 'bg-success',
                                            'Closed' => 'bg-secondary',
                                            'Dipindahkan' => 'bg-warning',
                                            'Dimusnahkan' => 'bg-danger',
                                            default => 'bg-info'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $berkas->status_berkas }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Status Alih Media</th>
                                <td>: {{ $berkas->alih_media ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Keterangan</th>
                                <td>: {{ $berkas->keterangan ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($berkas->subrak)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-primary"><i class="bi bi-geo-alt"></i> Lokasi Penyimpanan</h6>
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Gudang</th>
                                <td>: {{ $berkas->subrak->rak->gudang->nama_gudang ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Rak</th>
                                <td>: {{ $berkas->subrak->rak->nama_rak ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Subrak</th>
                                <td>: {{ $berkas->subrak->nama_subrak ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                @endif

                @if($berkas->waktu_pemindahan || $berkas->tujuan_uk || $berkas->waktu_penilaian)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-primary"><i class="bi bi-clock-history"></i> Informasi Tambahan</h6>
                        <table class="table table-borderless">
                            @if($berkas->waktu_pemindahan)
                            <tr>
                                <th width="200">Waktu Pemindahan</th>
                                <td>: {{ $berkas->waktu_pemindahan->format('d F Y') }}</td>
                            </tr>
                            @endif
                            @if($berkas->tujuan_uk)
                            <tr>
                                <th>Tujuan UK</th>
                                <td>: {{ $berkas->tujuan_uk }}</td>
                            </tr>
                            @endif
                            @if($berkas->waktu_penilaian)
                            <tr>
                                <th>Waktu Penilaian</th>
                                <td>: {{ $berkas->waktu_penilaian->format('d F Y') }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Daftar Arsip dalam Berkas -->
        <div class="card mt-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Daftar Arsip dalam Berkas</h5>
                    <span class="badge bg-primary">{{ $berkas->arsip->count() }} Arsip</span>
                </div>
            </div>
            <div class="card-body">
                @if($berkas->arsip->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Arsip</th>
                                    <th>Jenis Naskah</th>
                                    <th>Uraian</th>
                                    <th>Tanggal</th>
                                    <th>Media</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($berkas->arsip as $index => $arsip)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $arsip->nomor_arsip ?? '-' }}</td>
                                    <td>{{ $arsip->jenisNaskahDinas->nama_jenis ?? '-' }}</td>
                                    <td>{{ \Str::limit($arsip->perihal ?? '-', 50) }}</td>
                                    <td>{{ $arsip->tanggal_arsip ? $arsip->tanggal_arsip->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $arsip->media_arsip ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $arsip->jumlah }} item</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Belum ada arsip dalam berkas ini.
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
