@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Detail Peminjaman</h3>
                <p class="text-subtitle text-muted">Informasi lengkap peminjaman arsip</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('peminjaman.index') }}">Peminjaman Arsip</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <!-- Action Buttons -->
        @if($peminjaman->status === 'Dipinjam')
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#returnModal">
                        <i class="bi bi-arrow-return-left"></i> Kembalikan Arsip
                    </button>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#lostModal">
                        <i class="bi bi-exclamation-triangle"></i> Tandai Sebagai Hilang
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary ms-auto">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
        @else
        <div class="card mb-3">
            <div class="card-body">
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
        @endif

        <div class="row">
            <!-- Informasi Arsip -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Informasi Arsip</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Nomor Arsip</th>
                                <td>{{ $peminjaman->arsip->nomor_arsip }}</td>
                            </tr>
                            <tr>
                                <th>Nama Arsip</th>
                                <td>{{ $peminjaman->arsip->nama_arsip }}</td>
                            </tr>
                            <tr>
                                <th>Berkas</th>
                                <td>{{ $peminjaman->arsip->berkas->nama_berkas ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Naskah</th>
                                <td>{{ $peminjaman->arsip->jenisNaskahDinas->nama_naskah ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Link Arsip</th>
                                <td>
                                    <a href="{{ route('arsip.show', $peminjaman->arsip->id) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> Lihat Detail Arsip
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Informasi Peminjaman -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Informasi Peminjaman</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Peminjam</th>
                                <td>{{ $peminjaman->peminjam_nama }}</td>
                            </tr>
                            <tr>
                                <th>Unit/Bagian</th>
                                <td>{{ $peminjaman->peminjam_unit }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Pinjam</th>
                                <td>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Kembali</th>
                                <td>
                                    @if($peminjaman->tanggal_kembali)
                                        {{ $peminjaman->tanggal_kembali->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">Belum dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Durasi</th>
                                <td>{{ $peminjaman->duration }} hari</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Status & Keterangan -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Status & Keterangan</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Status</th>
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
                            </tr>
                            <tr>
                                <th>Keterangan Pinjam</th>
                                <td>{{ $peminjaman->keterangan ?? '-' }}</td>
                            </tr>
                            @if($peminjaman->keterangan_kembali)
                            <tr>
                                <th>Keterangan Kembali</th>
                                <td>{{ $peminjaman->keterangan_kembali }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <!-- Audit Information -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Informasi Audit</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Dicatat Oleh</th>
                                <td>{{ $peminjaman->creator->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Dicatat</th>
                                <td>{{ $peminjaman->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($peminjaman->returner)
                            <tr>
                                <th>Diproses Oleh</th>
                                <td>{{ $peminjaman->returner->name }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Diproses</th>
                                <td>{{ $peminjaman->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Return Modal -->
<div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="returnModalLabel">Kembalikan Arsip</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('peminjaman.process-return', $peminjaman->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal_kembali" class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('tanggal_kembali') is-invalid @enderror" 
                               id="tanggal_kembali" 
                               name="tanggal_kembali" 
                               value="{{ old('tanggal_kembali', date('Y-m-d')) }}" 
                               min="{{ $peminjaman->tanggal_pinjam->format('Y-m-d') }}"
                               required>
                        @error('tanggal_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimal: {{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</small>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan_kembali" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan_kembali') is-invalid @enderror" 
                                  id="keterangan_kembali" 
                                  name="keterangan_kembali" 
                                  rows="3">{{ old('keterangan_kembali') }}</textarea>
                        @error('keterangan_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Proses Pengembalian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Mark as Lost Modal -->
<div class="modal fade" id="lostModal" tabindex="-1" aria-labelledby="lostModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="lostModalLabel">Tandai Sebagai Hilang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('peminjaman.mark-as-lost', $peminjaman->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Peringatan!</strong> Tindakan ini akan mengubah status arsip menjadi Hilang.
                    </div>
                    <p>Apakah Anda yakin ingin menandai arsip <strong>{{ $peminjaman->arsip->nomor_arsip }}</strong> sebagai hilang?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Tandai Hilang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session('error') }}',
        timer: 3000,
        showConfirmButton: false
    });
@endif

@if($errors->any())
    $('#returnModal').modal('show');
@endif
</script>
@endpush
