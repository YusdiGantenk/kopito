@extends('admin.layout')

@section('title', 'Edit Event')

@section('content')
<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-pencil"></i> Edit Event</h3>
        <a href="{{ route('admin.event.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.event.update', $event) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="nama_event" class="form-label">Nama Event *</label>
                            <input type="text" class="form-control @error('nama_event') is-invalid @enderror" 
                                   id="nama_event" name="nama_event" value="{{ old('nama_event', $event->nama_event) }}" required>
                            @error('nama_event')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $event->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai *</label>
                                <input type="date" class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                                       id="tanggal_mulai" name="tanggal_mulai" 
                                       value="{{ old('tanggal_mulai', $event->tanggal_mulai) }}" required>
                                @error('tanggal_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                       id="tanggal_selesai" name="tanggal_selesai" 
                                       value="{{ old('tanggal_selesai', $event->tanggal_selesai) }}">
                                @error('tanggal_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                                <input type="time" class="form-control @error('waktu_mulai') is-invalid @enderror" 
                                       id="waktu_mulai" name="waktu_mulai" 
                                       value="{{ old('waktu_mulai', $event->waktu_mulai) }}">
                                @error('waktu_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
                                <input type="time" class="form-control @error('waktu_selesai') is-invalid @enderror" 
                                       id="waktu_selesai" name="waktu_selesai" 
                                       value="{{ old('waktu_selesai', $event->waktu_selesai) }}">
                                @error('waktu_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                                   id="lokasi" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}">
                            @error('lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="aktif" {{ old('status', $event->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="selesai" {{ old('status', $event->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ old('status', $event->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label d-block">Foto Banner Saat Ini</label>
                            @if($event->foto_banner)
                            <div class="text-center mb-3">
                                <img src="{{ asset('storage/' . $event->foto_banner) }}" alt="{{ $event->nama_event }}" 
                                     style="max-width: 100%; max-height: 200px; border-radius: 5px; border: 1px solid #ddd; padding: 5px;">
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $event->foto_banner) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </div>
                            </div>
                            @else
                            <div class="text-center mb-3">
                                <div style="width: 100%; height: 200px; background: #f0f0f0; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-image" style="font-size: 48px; color: #ccc;"></i>
                                </div>
                                <p class="text-muted mt-2">Belum ada foto banner</p>
                            </div>
                            @endif
                            
                            <label for="foto_banner" class="form-label">Ganti Foto Banner</label>
                            <input type="file" class="form-control @error('foto_banner') is-invalid @enderror" 
                                   id="foto_banner" name="foto_banner" accept="image/*">
                            @error('foto_banner')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                            
                            <div class="mt-3 text-center">
                                <div id="preview-container" style="display: none;">
                                    <img id="preview" src="" alt="Preview" 
                                         style="max-width: 100%; max-height: 200px; border-radius: 5px; border: 1px solid #ddd; padding: 5px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="{{ route('admin.event.index') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Event
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
// Preview image sebelum upload
document.getElementById('foto_banner').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('preview-container');
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
    } else {
        previewContainer.style.display = 'none';
        preview.src = '';
    }
});
</script>
@endsection
@endsection