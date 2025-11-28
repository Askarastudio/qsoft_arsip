@extends('layouts.app')

@section('title', 'Pinjam Arsip')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Pinjam Arsip</h3>
                <p class="text-subtitle text-muted">Form peminjaman arsip baru</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('peminjaman.index') }}">Peminjaman Arsip</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pinjam Arsip</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Peminjaman Arsip</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Arsip Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">Pilih Arsip</h6>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="arsip_id">Arsip <span class="text-danger">*</span></label>
                                <select class="form-select select2 @error('arsip_id') is-invalid @enderror" 
                                        id="arsip_id" name="arsip_id" required>
                                    <option value="">-- Pilih Arsip --</option>
                                    @foreach($availableArsip as $arsip)
                                        <option value="{{ $arsip->id }}" {{ old('arsip_id') == $arsip->id ? 'selected' : '' }}>
                                            {{ $arsip->nomor_arsip }} - {{ $arsip->nama_arsip }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('arsip_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Hanya arsip dengan status "Tersedia" yang dapat dipinjam</small>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Informasi Peminjam Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">Informasi Peminjam</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="peminjam_nama">Nama Peminjam <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('peminjam_nama') is-invalid @enderror" 
                                       id="peminjam_nama" 
                                       name="peminjam_nama" 
                                       value="{{ old('peminjam_nama') }}" 
                                       required>
                                @error('peminjam_nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="peminjam_unit">Unit/Bagian <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('peminjam_unit') is-invalid @enderror" 
                                       id="peminjam_unit" 
                                       name="peminjam_unit" 
                                       value="{{ old('peminjam_unit') }}" 
                                       required>
                                @error('peminjam_unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Detail Peminjaman Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">Detail Peminjaman</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_pinjam">Tanggal Pinjam <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control @error('tanggal_pinjam') is-invalid @enderror" 
                                       id="tanggal_pinjam" 
                                       name="tanggal_pinjam" 
                                       value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" 
                                       required>
                                @error('tanggal_pinjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" 
                                          name="keterangan" 
                                          rows="3">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Keperluan peminjaman atau catatan tambahan</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Peminjaman
                            </button>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: '-- Pilih Arsip --',
        allowClear: true
    });
});
</script>
@endpush
