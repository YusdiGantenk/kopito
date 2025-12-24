@extends('frontend.layout')

@section('title', 'Galeri Foto - KOPITO Coffee')

@section('content')
<!-- Page Header -->
<section class="py-5" style="background: linear-gradient(135deg, #2c2013 0%, #CD853F 100%); color: white;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3" data-aos="fade-down">Galeri Foto</h1>
        <p class="lead" data-aos="fade-up">Suasana dan momen di KOPITO Coffee</p>
    </div>
</section>

<!-- Gallery Content -->
<section class="py-5">
    <div class="container">
        @if($galleries->count() > 0)
        <div class="row g-4">
            @foreach($galleries as $gallery)
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 50 }}">
                <div class="card h-100 shadow-sm gallery-card">
                    @if($gallery->foto)
                    <img src="{{ asset('storage/' . $gallery->foto) }}" 
                         class="card-img-top" 
                         alt="{{ $gallery->judul }}" 
                         style="height: 200px; object-fit: cover; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                    @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                        <i class="bi bi-image" style="font-size: 3rem; color: var(--primary);"></i>
                    </div>
                    @endif
                    
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2 text-muted small">
                            <i class="bi bi-calendar me-2"></i>
                            <span>{{ date('d M Y', strtotime($gallery->created_at)) }}</span>
                        </div>
                        
                        <h5 class="card-title">{{ $gallery->judul }}</h5>
                        
                        @if($gallery->kategori)
                        <div class="d-flex align-items-center mb-2 text-muted small">
                            <i class="bi bi-tag me-2"></i>
                            <span>{{ ucfirst($gallery->kategori) }}</span>
                        </div>
                        @endif
                        
                        <p class="card-text text-muted">{{ Str::limit($gallery->deskripsi, 100) }}</p>
                    </div>
                    
                    <div class="card-footer bg-transparent border-top-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">
                                <i class="bi bi-images me-1"></i> Foto
                            </span>
                            
                            @if($gallery->status == 'aktif')
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i> Aktif
                            </span>
                            @else
                            <span class="badge bg-secondary">
                                <i class="bi bi-x-circle me-1"></i> Tidak Aktif
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($galleries->hasPages())
        <div class="mt-5" data-aos="fade-up">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    {{-- Previous Page Link --}}
                    @if($galleries->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    </li>
                    @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $galleries->previousPageUrl() }}" rel="prev">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    @endif

                    {{-- Pagination Numbers --}}
                    @for($i = 1; $i <= $galleries->lastPage(); $i++)
                    <li class="page-item {{ $galleries->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link" href="{{ $galleries->url($i) }}">{{ $i }}</a>
                    </li>
                    @endfor

                    {{-- Next Page Link --}}
                    @if($galleries->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $galleries->nextPageUrl() }}" rel="next">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                    @else
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </li>
                    @endif
                </ul>
            </nav>
        </div>
        @endif
        
        @else
        <div class="text-center py-5" data-aos="fade-up">
            <div class="py-5">
                <i class="bi bi-images" style="font-size: 4rem; color: #ddd;"></i>
                <h4 class="mt-3 text-muted">Belum ada galeri foto</h4>
                <p class="text-muted">Foto-foto akan segera diupload</p>
            </div>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #2c2013 0%, #CD853F 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4" data-aos="fade-up">Lihat Lebih Banyak</h2>
        <p class="lead mb-4" data-aos="fade-up">Ikuti Instagram kami untuk foto-foto terbaru</p>
        <a href="https://www.instagram.com/psknkpt?igsh=MXJiMGh0cG5tMXlxcw={{ \App\Models\Setting::get('instagram') }}" 
           class="btn btn-danger btn-lg" data-aos="zoom-in" target="_blank">
            <i class="bi bi-instagram"></i> Follow Instagram
        </a>
    </div>
</section>

<style>
.gallery-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 0.5rem;
}

.gallery-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.card-img-top {
    transition: transform 0.3s ease;
}

.gallery-card:hover .card-img-top {
    transform: scale(1.05);
}

.page-item.active .page-link {
    background-color: var(--primary);
    border-color: var(--primary);
}

.page-link {
    color: var(--primary);
}

.page-link:hover {
    color: var(--primary-dark);
}
</style>
@endsection