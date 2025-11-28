@extends('layouts.app')

@section('title', 'Edit Pencipta Arsip')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Pencipta Arsip</h4>
        <a href="{{ route('pencipta-arsip.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('pencipta-arsip.update', $penciptaArsip->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_bagian" class="form-label">Nama Bagian/Unit <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_bagian') is-invalid @enderror" 
                               id="nama_bagian" 
                               name="nama_bagian" 
                               value="{{ old('nama_bagian', $penciptaArsip->nama_bagian) }}"
                               placeholder="Contoh: Bagian Umum, Bagian Humas"
                               required>
                        @error('nama_bagian')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" 
                                  name="keterangan" 
                                  rows="3"
                                  placeholder="Deskripsi singkat tentang bagian/unit ini">{{ old('keterangan', $penciptaArsip->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Catatan:</strong> Pencipta arsip adalah unit/bagian yang membuat atau menerima arsip.
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('pencipta-arsip.index') }}" class="btn btn-secondary">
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
