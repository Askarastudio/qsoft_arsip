@extends('layouts.app')

@section('title', 'Edit Instrument Klasifikasi')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Instrument Klasifikasi</h4>
        <a href="{{ route('instrument-klasifikasi.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('instrument-klasifikasi.update', $instrumentKlasifikasi->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Urusan -->
                    <div class="col-md-6 mb-3">
                        <label for="urusan" class="form-label">Urusan <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('urusan') is-invalid @enderror" 
                               id="urusan" 
                               name="urusan" 
                               value="{{ old('urusan', $instrumentKlasifikasi->urusan) }}"
                               placeholder="Contoh: Kearsipan, Kepegawaian"
                               required>
                        @error('urusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kode Klasifikasi -->
                    <div class="col-md-6 mb-3">
                        <label for="kode_klasifikasi" class="form-label">Kode Klasifikasi <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('kode_klasifikasi') is-invalid @enderror" 
                               id="kode_klasifikasi" 
                               name="kode_klasifikasi" 
                               value="{{ old('kode_klasifikasi', $instrumentKlasifikasi->kode_klasifikasi) }}"
                               placeholder="Contoh: KA.02.04"
                               required>
                        @error('kode_klasifikasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Hak Akses -->
                    <div class="col-md-6 mb-3">
                        <label for="hak_akses" class="form-label">Hak Akses <span class="text-danger">*</span></label>
                        <select class="form-select @error('hak_akses') is-invalid @enderror" 
                                id="hak_akses" 
                                name="hak_akses" 
                                required>
                            <option value="">-- Pilih Hak Akses --</option>
                            <option value="Umum" {{ old('hak_akses', $instrumentKlasifikasi->hak_akses) == 'Umum' ? 'selected' : '' }}>Umum</option>
                            <option value="Terbatas" {{ old('hak_akses', $instrumentKlasifikasi->hak_akses) == 'Terbatas' ? 'selected' : '' }}>Terbatas</option>
                            <option value="Rahasia" {{ old('hak_akses', $instrumentKlasifikasi->hak_akses) == 'Rahasia' ? 'selected' : '' }}>Rahasia</option>
                        </select>
                        @error('hak_akses')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Keterangan Akhir -->
                    <div class="col-md-6 mb-3">
                        <label for="keterangan_akhir" class="form-label">Keterangan Akhir (JRA) <span class="text-danger">*</span></label>
                        <select class="form-select @error('keterangan_akhir') is-invalid @enderror" 
                                id="keterangan_akhir" 
                                name="keterangan_akhir" 
                                required>
                            <option value="">-- Pilih Keterangan Akhir --</option>
                            <option value="Permanen" {{ old('keterangan_akhir', $instrumentKlasifikasi->keterangan_akhir) == 'Permanen' ? 'selected' : '' }}>Permanen</option>
                            <option value="Musnah" {{ old('keterangan_akhir', $instrumentKlasifikasi->keterangan_akhir) == 'Musnah' ? 'selected' : '' }}>Musnah</option>
                        </select>
                        @error('keterangan_akhir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Retensi Aktif -->
                    <div class="col-md-6 mb-3">
                        <label for="retensi_aktif" class="form-label">Retensi Aktif (Tahun) <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('retensi_aktif') is-invalid @enderror" 
                               id="retensi_aktif" 
                               name="retensi_aktif" 
                               value="{{ old('retensi_aktif', $instrumentKlasifikasi->retensi_aktif) }}"
                               min="0"
                               placeholder="Contoh: 5"
                               required>
                        @error('retensi_aktif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Masa simpan di unit pengolah</small>
                    </div>

                    <!-- Retensi Inaktif -->
                    <div class="col-md-6 mb-3">
                        <label for="retensi_inaktif" class="form-label">Retensi Inaktif (Tahun) <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('retensi_inaktif') is-invalid @enderror" 
                               id="retensi_inaktif" 
                               name="retensi_inaktif" 
                               value="{{ old('retensi_inaktif', $instrumentKlasifikasi->retensi_inaktif) }}"
                               min="0"
                               placeholder="Contoh: 10"
                               required>
                        @error('retensi_inaktif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Masa simpan di unit kearsipan</small>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Catatan:</strong> Pastikan kode klasifikasi unik dan sesuai dengan standar kearsipan yang berlaku.
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('instrument-klasifikasi.index') }}" class="btn btn-secondary">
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
