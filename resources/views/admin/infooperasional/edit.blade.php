@extends('admin.layout')

@section('title', 'Edit Info Operasional')

@section('content')
<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-pencil"></i> Edit Info Operasional</h3>
        <a href="{{ route('admin.infooperasional.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.infooperasional.update', $infoOperasional) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="jenis_info" class="form-label">Jenis Info *</label>
                    <select class="form-select @error('jenis_info') is-invalid @enderror" 
                            id="jenis_info" name="jenis_info" required>
                        <option value="">Pilih Jenis Info</option>
                        <option value="alamat" {{ old('jenis_info', $infoOperasional->jenis_info) == 'alamat' ? 'selected' : '' }}>Alamat</option>
                        <option value="kontak" {{ old('jenis_info', $infoOperasional->jenis_info) == 'kontak' ? 'selected' : '' }}>Kontak</option>
                        <option value="sosial_media" {{ old('jenis_info', $infoOperasional->jenis_info) == 'sosial_media' ? 'selected' : '' }}>Sosial Media</option>
                        <option value="tentang_kami" {{ old('jenis_info', $infoOperasional->jenis_info) == 'tentang_kami' ? 'selected' : '' }}>Tentang Kami</option>
                        <option value="lainnya" {{ old('jenis_info', $infoOperasional->jenis_info) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('jenis_info')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul *</label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                           id="judul" name="judul" value="{{ old('judul', $infoOperasional->judul) }}" required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="konten" class="form-label">Konten *</label>
                    <textarea class="form-control @error('konten') is-invalid @enderror" 
                              id="konten" name="konten" rows="4" required>{{ old('konten', $infoOperasional->konten) }}</textarea>
                    @error('konten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="icon" class="form-label">Icon *</label>
                    <select class="form-select @error('icon') is-invalid @enderror" 
                            id="icon" name="icon" required>
                        <option value="">Pilih Icon</option>
                        <option value="geo-alt" {{ old('icon', $infoOperasional->icon) == 'geo-alt' ? 'selected' : '' }}>📍 Lokasi (geo-alt)</option>
                        <option value="phone" {{ old('icon', $infoOperasional->icon) == 'phone' ? 'selected' : '' }}>📞 Telepon (phone)</option>
                        <option value="whatsapp" {{ old('icon', $infoOperasional->icon) == 'whatsapp' ? 'selected' : '' }}>💚 WhatsApp</option>
                        <option value="instagram" {{ old('icon', $infoOperasional->icon) == 'instagram' ? 'selected' : '' }}>📷 Instagram</option>
                        <option value="facebook" {{ old('icon', $infoOperasional->icon) == 'facebook' ? 'selected' : '' }}>📘 Facebook</option>
                        <option value="mail" {{ old('icon', $infoOperasional->icon) == 'mail' ? 'selected' : '' }}>📧 Email</option>
                        <option value="info" {{ old('icon', $infoOperasional->icon) == 'info' ? 'selected' : '' }}>ℹ️ Info</option>
                        <option value="controller" {{ old('icon', $infoOperasional->icon) == 'controller' ? 'selected' : '' }}>🎮 PlayStation</option>
                        <option value="clock" {{ old('icon', $infoOperasional->icon) == 'clock' ? 'selected' : '' }}>⏰ Jam</option>
                        <option value="map" {{ old('icon', $infoOperasional->icon) == 'map' ? 'selected' : '' }}>🗺️ Peta</option>
                    </select>
                    @error('icon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="urutan" class="form-label">Urutan</label>
                        <input type="number" class="form-control @error('urutan') is-invalid @enderror" 
                               id="urutan" name="urutan" value="{{ old('urutan', $infoOperasional->urutan) }}" min="0">
                        @error('urutan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="aktif" {{ old('status', $infoOperasional->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $infoOperasional->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="{{ route('admin.infooperasional.index') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Info
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection