@extends('layouts.app')

@section('title', 'Edit Jenis Naskah Dinas')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Jenis Naskah Dinas</h4>
        <a href="{{ route('jenis-naskah-dinas.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('jenis-naskah-dinas.update', $jenisNaskahDina->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_jenis" class="form-label">Nama Jenis <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_jenis') is-invalid @enderror" 
                               id="nama_jenis" 
                               name="nama_jenis" 
                               value="{{ old('nama_jenis', $jenisNaskahDina->nama_jenis) }}"
                               placeholder="Contoh: Surat, Nota Dinas, SPK"
                               required>
                        @error('nama_jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="3"
                                  placeholder="Deskripsi singkat tentang jenis naskah ini">{{ old('deskripsi', $jenisNaskahDina->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Catatan:</strong> Nama jenis harus unik dan tidak boleh sama dengan yang sudah ada.
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('jenis-naskah-dinas.index') }}" class="btn btn-secondary">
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
