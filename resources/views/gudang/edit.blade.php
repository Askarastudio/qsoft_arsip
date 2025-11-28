@extends('layouts.app')

@section('title', 'Edit Gudang')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Gudang</h4>
        <a href="{{ route('gudang.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('gudang.update', $gudang->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_gudang" class="form-label">Nama Gudang <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_gudang') is-invalid @enderror" 
                               id="nama_gudang" 
                               name="nama_gudang" 
                               value="{{ old('nama_gudang', $gudang->nama_gudang) }}"
                               placeholder="Contoh: Office Lantai 8"
                               required>
                        @error('nama_gudang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="lokasi" class="form-label">Lokasi</label>
                        <input type="text" 
                               class="form-control @error('lokasi') is-invalid @enderror" 
                               id="lokasi" 
                               name="lokasi" 
                               value="{{ old('lokasi', $gudang->lokasi) }}"
                               placeholder="Contoh: Gedung DPRD Lantai 8">
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" 
                                  name="keterangan" 
                                  rows="3"
                                  placeholder="Deskripsi singkat tentang gudang ini">{{ old('keterangan', $gudang->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('gudang.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
