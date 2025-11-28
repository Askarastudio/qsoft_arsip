@extends('layouts.app')

@section('title', 'Edit Rak')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Rak</h4>
        <a href="{{ route('rak.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('rak.update', $rak->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="gudang_id" class="form-label">Gudang <span class="text-danger">*</span></label>
                        <select class="form-select @error('gudang_id') is-invalid @enderror" 
                                id="gudang_id" 
                                name="gudang_id" 
                                required>
                            <option value="">-- Pilih Gudang --</option>
                            @foreach($gudangs as $gudang)
                                <option value="{{ $gudang->id }}" 
                                    {{ old('gudang_id', $rak->gudang_id) == $gudang->id ? 'selected' : '' }}>
                                    {{ $gudang->nama_gudang }}
                                </option>
                            @endforeach
                        </select>
                        @error('gudang_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nama_rak" class="form-label">Nama Rak <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_rak') is-invalid @enderror" 
                               id="nama_rak" 
                               name="nama_rak" 
                               value="{{ old('nama_rak', $rak->nama_rak) }}"
                               placeholder="Contoh: Rak A"
                               required>
                        @error('nama_rak')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" 
                                  name="keterangan" 
                                  rows="3"
                                  placeholder="Deskripsi singkat tentang rak ini">{{ old('keterangan', $rak->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('rak.index') }}" class="btn btn-secondary">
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
