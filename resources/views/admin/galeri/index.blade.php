@extends('admin.layout')

@section('title', 'Kelola Galeri')

@section('content')
<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-images"></i> Kelola Galeri</h3>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Upload Foto
        </a>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
            
            <div class="row" id="gallery-grid">
                @forelse($galeris as $galeri)
                <div class="col-md-4 col-lg-3 mb-4 gallery-item" data-category="{{ $galeri->kategori }}">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $galeri->foto) }}" 
                                 class="card-img-top" 
                                 alt="{{ $galeri->judul }}"
                                 style="height: 200px; object-fit: cover; cursor: pointer;"
                                 onclick="viewImage('{{ asset('storage/' . $galeri->foto) }}', '{{ $galeri->judul }}')">
                            <span class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-{{ $galeri->status == 'aktif' ? 'success' : 'secondary' }}">
                                    {{ $galeri->status }}
                                </span>
                            </span>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title mb-1">{{ $galeri->judul }}</h6>
                            <small class="text-muted d-block mb-2">
                                <i class="bi bi-tag"></i> {{ ucfirst($galeri->kategori) }}
                            </small>
                            @if($galeri->deskripsi)
                            <p class="card-text small mb-2">{{ Str::limit($galeri->deskripsi, 60) }}</p>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <small class="text-muted">
                                    <i class="bi bi-sort-numeric-down"></i> {{ $galeri->urutan }}
                                </small>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-secondary" 
                                            onclick="updateStatus({{ $galeri->id }}, '{{ $galeri->status }}')">
                                        <i class="bi bi-toggle-{{ $galeri->status == 'aktif' ? 'on' : 'off' }}"></i>
                                    </button>
                                    <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="btn btn-outline-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" 
                                                onclick="return confirm('Yakin hapus foto ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-images" style="font-size: 80px; color: #ddd;"></i>
                    <h4 class="mt-3">Belum ada foto</h4>
                    <p class="text-muted">Upload foto untuk menampilkan galeri</p>
                    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Upload Foto Pertama
                    </a>
                </div>
                @endforelse
            </div>
            
            <!-- PERUBAHAN DI SINI: Gunakan $galeris->total() bukan $galeris->count() -->
            @if($galeris->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div>
                    <small class="text-muted">
                        Menampilkan {{ $galeris->firstItem() }} - {{ $galeris->lastItem() }} dari {{ $galeris->total() }} foto
                    </small>
                </div>
                <div>
                    {{ $galeris->links() }}
                </div>
            </div>
            @elseif($galeris->count() > 0)
            <div class="mt-4">
                <small class="text-muted">Total: {{ $galeris->count() }} foto</small>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal View Image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
// Filter kategori
function filterCategory(category) {
    const items = document.querySelectorAll('.gallery-item');
    const buttons = document.querySelectorAll('.btn-group .btn');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Filter items
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// View image in modal
function viewImage(src, title) {
    document.getElementById('modalImage').src = src;
    document.getElementById('modalTitle').textContent = title;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

// Update status
function updateStatus(id, currentStatus) {
    const newStatus = currentStatus === 'aktif' ? 'nonaktif' : 'aktif';
    
    fetch(`/admin/galeri/${id}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection
@endsection